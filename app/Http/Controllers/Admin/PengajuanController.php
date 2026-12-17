<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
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

            // Sinkronkan status aset di tabel assets & kondisi kembali di loan__items
            foreach ($loan->items as $item) {
                $asset = $item->asset;
                if (!$asset) {
                    continue;
                }

                if ($newStatus === 'dipinjam') {
                    $asset->update(['status' => 'dipinjam']);
                } elseif ($newStatus === 'dikembalikan') {
                    $kondisiKembali = $validated['kondisi_kembali'][$item->id] ?? 'baik';
                    $item->update(['kondisi_kembali' => $kondisiKembali]);

                    $asset->update([
                        'status' => 'tersedia',
                        'kondisi' => $kondisiKembali,
                    ]);
                }
            }
        });

        return back()->with('success', "Status pengajuan {$loan->kode_pinjam} diperbarui menjadi {$validated['status']}.");
    }
}