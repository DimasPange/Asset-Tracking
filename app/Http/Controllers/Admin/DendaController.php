<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Fines;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DendaController extends Controller
{
    public function index(Request $request): View
    {
        $currentStatus = $request->get('status', 'semua');
        $currentSort = $request->get('sort', 'terbaru');

        $query = Fines::with(['loan.user', 'loan.items.asset']);

        if (in_array($currentStatus, ['belum_bayar', 'lunas'], true)) {
            $query->where('status_bayar', $currentStatus);
        }

        if ($currentSort === 'terbesar') {
            $query->orderByDesc('total_denda');
        } elseif ($currentSort === 'terkecil') {
            $query->orderBy('total_denda');
        } else {
            $query->latest('id');
        }

        $fines = $query->get();

        $totalTagihan = Fines::sum('total_denda');
        $totalBelumBayar = Fines::where('status_bayar', 'belum_bayar')->sum('total_denda');
        $totalLunas = Fines::where('status_bayar', 'lunas')->sum('total_denda');

        return view('admin.denda', compact(
            'fines',
            'currentStatus',
            'currentSort',
            'totalTagihan',
            'totalBelumBayar',
            'totalLunas'
        ));
    }

    public function update(Request $request, Fines $fine): RedirectResponse
    {
        $validated = $request->validate([
            'status_bayar' => ['required', 'in:belum_bayar,lunas'],
        ]);

        $fine->update([
            'status_bayar' => $validated['status_bayar'],
        ]);

        return back()->with('success', "Status bayar denda #{$fine->id} diperbarui menjadi {$validated['status_bayar']}.");
    }
}