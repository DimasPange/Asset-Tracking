<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Fines;
use App\Models\Loan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RekapController extends Controller
{
    public function index(Request $request): View
    {
        $periode = $request->get('periode', 'semua');

        $loanQuery = Loan::query();
        $fineQuery = Fines::query();

        if ($periode === 'bulan_ini') {
            $start = now()->startOfMonth()->toDateString();
            $end = now()->endOfMonth()->toDateString();
            $loanQuery->whereBetween('created_at', [$start . ' 00:00:00', $end . ' 23:59:59']);
        } elseif ($periode === 'semester_ini') {
            $month = (int) now()->month;
            $year = (int) now()->year;
            // Semester 1: Jan-Jun, Semester 2: Jul-Des
            $start = $month <= 6 ? "{$year}-01-01 00:00:00" : "{$year}-07-01 00:00:00";
            $end = $month <= 6 ? "{$year}-06-30 23:59:59" : "{$year}-12-31 23:59:59";
            $loanQuery->whereBetween('created_at', [$start, $end]);
        }

        $loanIds = (clone $loanQuery)->pluck('id');
        $totalPengajuan = max(0, (clone $loanQuery)->count());

        $totalItemPinjam = DB::table('loan__items')
            ->when($periode !== 'semua', fn($q) => $q->whereIn('loan_id', $loanIds))
            ->count();

        $rataItemPerPengajuan = $totalPengajuan > 0 ? $totalItemPinjam / $totalPengajuan : 0;

        // Hitung persentase pengembalian tepat waktu dari loan yang sudah dikembalikan
        $returnedLoans = (clone $loanQuery)
            ->where('status', 'dikembalikan')
            ->whereNotNull('tanggal_kembali')
            ->whereNotNull('tanggal_jatuh_tempo')
            ->get(['tanggal_kembali', 'tanggal_jatuh_tempo']);

        $totalKembali = $returnedLoans->count();
        $tepatWaktuCount = $returnedLoans->filter(function ($l) {
            return $l->tanggal_kembali <= $l->tanggal_jatuh_tempo;
        })->count();

        $persenTepatWaktu = $totalKembali > 0 ? ($tepatWaktuCount / $totalKembali) * 100 : 0;

        // Data aset & kondisi (mengacu ke enum tabel assets)
        $totalAset = Asset::count();
        $asetDipinjam = Asset::where('status', 'dipinjam')->count();
        $asetPerawatan = Asset::where('status', 'perawatan')->count();

        $asetBaik = Asset::whereRaw("LOWER(kondisi) = 'baik'")->count();
        $asetRusakRingan = Asset::whereRaw("LOWER(kondisi) = 'rusak ringan'")->count();
        $asetRusakBerat = Asset::whereRaw("LOWER(kondisi) = 'rusak berat'")->count();

        $persenPemanfaatan = $totalAset > 0 ? ($asetDipinjam / $totalAset) * 100 : 0;
        $jumlahAsetBermasalah = Asset::where(function ($q) {
            $q->where('status', 'perawatan')
                ->orWhereRaw("LOWER(kondisi) IN ('rusak ringan', 'rusak berat')");
        })->count();

        $rincianMasalah = "{$asetRusakBerat} rusak berat, {$asetRusakRingan} rusak ringan, {$asetPerawatan} perawatan";

        // Peminjaman per kategori dari loan__items -> assets -> categories
        $kategoriStats = DB::table('loan__items')
            ->join('assets', 'loan__items.asset_id', '=', 'assets.id')
            ->join('categories', 'assets.category_id', '=', 'categories.id')
            ->when($periode !== 'semua', fn($q) => $q->whereIn('loan__items.loan_id', $loanIds))
            ->select('categories.id', 'categories.nama_kategori', DB::raw('COUNT(loan__items.id) as total'))
            ->groupBy('categories.id', 'categories.nama_kategori')
            ->orderByDesc('total')
            ->get();

        // Rekap denda dari tabel fines
        $totalDendaNominal = (clone $fineQuery)
            ->when($periode !== 'semua', fn($q) => $q->whereIn('loan_id', $loanIds))
            ->sum('total_denda');

        $dendaBelumBayar = (clone $fineQuery)
            ->when($periode !== 'semua', fn($q) => $q->whereIn('loan_id', $loanIds))
            ->where('status_bayar', 'belum_bayar')
            ->sum('total_denda');

        // Daftar transaksi terbaru untuk tabel ringkasan di bawah
        $rekapTransaksi = (clone $loanQuery)
            ->with(['user', 'items.asset', 'fine'])
            ->withCount('items')
            ->latest('id')
            ->limit(15)
            ->get();

        return view('admin.rekap', compact(
            'periode',
            'totalItemPinjam',
            'rataItemPerPengajuan',
            'persenTepatWaktu',
            'persenPemanfaatan',
            'jumlahAsetBermasalah',
            'rincianMasalah',
            'kategoriStats',
            'asetBaik',
            'asetRusakRingan',
            'asetRusakBerat',
            'asetDipinjam',
            'totalAset',
            'totalDendaNominal',
            'dendaBelumBayar',
            'rekapTransaksi'
        ));
    }
}