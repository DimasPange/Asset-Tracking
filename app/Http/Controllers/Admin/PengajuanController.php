<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Fines;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::with(['user', 'approver', 'items.asset'])
            ->latest('id')
            ->get();

        return view('admin.pengajuan', compact('loans'));
    }

    public function updateStatus(Request $request, Loan $loan): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:disetujui,dipinjam,dikembalikan,ditolak'],
            'kondisi_kembali' => ['nullable', 'array'],
            'kondisi_kembali.*' => ['nullable', 'in:baik,rusak_ringan,rusak_berat'],
            'denda_rusak' => ['nullable', 'array'],
            'denda_rusak.*' => ['nullable', 'numeric', 'min:0'],
            'jumlah_hari_terlambat' => ['nullable', 'integer', 'min:0'],
            'tarif_per_hari' => ['nullable', 'numeric', 'min:0'],
            'status_bayar' => ['nullable', 'in:belum_bayar,lunas'],
        ]);

        DB::transaction(function () use ($validated, $request, $loan) {
            $newStatus = $validated['status'];

            $updateData = [
                'status' => $newStatus,
            ];

            if (in_array($newStatus, ['disetujui', 'ditolak'], true)) {
                $updateData['approved_by'] = $request->user()->id;
            }

            if ($newStatus === 'dipinjam' && empty($loan->tanggal_pinjam)) {
                $updateData['tanggal_pinjam'] = now()->toDateString();
            }

            if ($newStatus === 'dikembalikan') {
                $updateData['tanggal_kembali'] = now()->toDateString();
            }

            $loan->update($updateData);

            if ($newStatus === 'dikembalikan') {
                $loan->loadMissing('items.asset');

                $dendaKerusakan = 0;
                $tarifRusakRingan = 25000; // sesuaikan bila perlu
                $tarifRusakBerat = 100000; // sesuaikan bila perlu

                foreach ($loan->items as $item) {
                    $kondisiKembali = $validated['kondisi_kembali'][$item->id] ?? 'baik';
                    $inputRusak = (float) ($validated['denda_rusak'][$item->id] ?? 0);

                    $item->update([
                        'kondisi_kembali' => $kondisiKembali,
                    ]);

                    if ($item->asset) {
                        $kondisiAset = match ($kondisiKembali) {
                            'rusak_ringan' => 'Rusak Ringan',
                            'rusak_berat' => 'Rusak Berat',
                            default => 'Baik',
                        };

                        $statusAsetBaru = $kondisiKembali === 'rusak_berat' ? 'perawatan' : 'tersedia';

                        $item->asset->update([
                            'status' => $statusAsetBaru,
                            'kondisi' => $kondisiAset,
                        ]);
                    }

                    if ($kondisiKembali === 'rusak_ringan') {
                        $dendaKerusakan += $inputRusak > 0 ? $inputRusak : $tarifRusakRingan;
                    } elseif ($kondisiKembali === 'rusak_berat') {
                        $dendaKerusakan += $inputRusak > 0 ? $inputRusak : $tarifRusakBerat;
                    }
                }

                // Hitung denda keterlambatan (bisa dari input form atau otomatis dari jatuh tempo)
                if ($request->filled('jumlah_hari_terlambat')) {
                    $hariTelat = max(0, (int) $request->input('jumlah_hari_terlambat', 0));
                } elseif (!empty($loan->tanggal_jatuh_tempo)) {
                    $due = \Carbon\Carbon::parse($loan->tanggal_jatuh_tempo)->startOfDay();
                    $returned = now()->startOfDay();
                    $hariTelat = $returned->gt($due) ? $due->diffInDays($returned) : 0;
                } else {
                    $hariTelat = 0;
                }

                $tarifPerHari = (float) ($validated['tarif_per_hari'] ?? 0);
                $dendaKeterlambatan = $hariTelat * $tarifPerHari;
                $totalDenda = $dendaKeterlambatan + $dendaKerusakan;

                if ($totalDenda > 0) {
                    Fines::updateOrCreate(
                        ['loan_id' => $loan->id],
                        [
                            'jumlah_hari_terlambat' => $hariTelat,
                            'tarif_per_hari' => $tarifPerHari,
                            'total_denda' => $totalDenda,
                            'status_bayar' => $validated['status_bayar'] ?? 'belum_bayar',
                        ]
                    );
                }
            }
        });

        return back()->with('success', "Status pengajuan {$loan->kode_pinjam} diperbarui menjadi {$validated['status']}.");
    }
}