<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fines;
use App\Models\Loan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PengembalianController extends Controller
{
    public function index(Request $request): View
    {
        $loans = Loan::with(['user', 'items.asset'])
            ->whereIn('status', ['dipinjam', 'dikembalikan'])
            ->latest('id')
            ->get();

        $tab = $request->get('tab', 'aktif');
        $listLoans = $tab === 'riwayat'
            ? $loans->where('status', 'dikembalikan')->values()
            : $loans->where('status', 'dipinjam')->values();

        $selectedLoan = $listLoans->firstWhere('id', (int) $request->get('loan_id'))
            ?? $listLoans->first()
            ?? $loans->first();

        return view('admin.pengembalian', compact('loans', 'selectedLoan'));
    }

    public function store(Request $request, Loan $loan): RedirectResponse
    {
        if ($loan->status !== 'dipinjam') {
            return back()->withErrors([
                'status' => 'Hanya peminjaman berstatus dipinjam yang dapat diproses pengembaliannya.',
            ]);
        }

        $validated = $request->validate([
            'kondisi_kembali' => ['required', 'array'],
            'kondisi_kembali.*' => ['required', 'in:baik,rusak_ringan,rusak_berat'],
            'jumlah_hari_terlambat' => ['nullable', 'integer', 'min:0'],
            'tarif_per_hari' => ['nullable', 'numeric', 'min:0'],
            'status_bayar' => ['nullable', 'in:belum_bayar,lunas'],
        ]);

        DB::transaction(function () use ($validated, $loan) {
            $loan->loadMissing('items.asset');

            $loan->update([
                'status' => 'dikembalikan',
                'tanggal_kembali' => now()->toDateString(),
            ]);

            foreach ($loan->items as $item) {
                $kondisiKembali = $validated['kondisi_kembali'][$item->id] ?? 'baik';

                $item->update([
                    'kondisi_kembali' => $kondisiKembali,
                ]);

                if ($item->asset) {
                    $statusAsetBaru = $kondisiKembali === 'rusak_berat' ? 'rusak' : 'tersedia';

                    $item->asset->update([
                        'status' => $statusAsetBaru,
                        'kondisi' => $kondisiKembali,
                    ]);
                }
            }

            $hariTelat = (int) ($validated['jumlah_hari_terlambat'] ?? 0);
            $tarifHari = (float) ($validated['tarif_per_hari'] ?? 0);
            $totalDenda = $hariTelat * $tarifHari;

            if ($totalDenda > 0) {
                Fines::updateOrCreate(
                    ['loan_id' => $loan->id],
                    [
                        'jumlah_hari_terlambat' => $hariTelat,
                        'tarif_per_hari' => $tarifHari,
                        'total_denda' => $totalDenda,
                        'status_bayar' => $validated['status_bayar'] ?? 'belum_bayar',
                    ]
                );
            }
        });

        return redirect()
            ->route('admin.pengembalian.index', ['tab' => 'riwayat', 'loan_id' => $loan->id])
            ->with('success', "Pengembalian pinjaman {$loan->kode_pinjam} berhasil disimpan.");
    }
}