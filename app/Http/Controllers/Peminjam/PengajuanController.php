<?php

namespace App\Http\Controllers\Peminjam;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Loan;
use App\Models\Loan_Item;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengajuanController extends Controller
{
    private const SESSION_CART_KEY = 'peminjaman_qr_cart_ids';

    public function create(Request $request): View
    {
        $cartIds = collect($request->session()->get(self::SESSION_CART_KEY, []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        $cartAssets = $cartIds->isNotEmpty()
            ? Asset::with('category')
                ->whereIn('id', $cartIds)
                ->get()
                ->sortBy(fn ($asset) => $cartIds->search($asset->id))
                ->values()
            : collect();

        $similarAssets = Asset::with('category')
            ->whereRaw('LOWER(status) = ?', ['tersedia'])
            ->whereIn(DB::raw('LOWER(kondisi)'), ['baik', 'normal'])
            ->when($cartIds->isNotEmpty(), fn ($query) => $query->whereNotIn('id', $cartIds))
            ->orderBy('nama_barang')
            ->limit(6)
            ->get();

        $quickAssets = Asset::whereRaw('LOWER(status) = ?', ['tersedia'])
            ->whereIn(DB::raw('LOWER(kondisi)'), ['baik', 'normal'])
            ->orderBy('kode_barang')
            ->limit(3)
            ->get();

        $kodePinjam = 'PNJ-' . now()->format('Y') . '-' . str_pad((string) ((Loan::max('id') ?? 0) + 232), 4, '0', STR_PAD_LEFT);

        return view('peminjam.pengajuan', [
            'kodePinjam' => $kodePinjam,
            'cartAssets' => $cartAssets,
            'similarAssets' => $similarAssets,
            'quickAssets' => $quickAssets,
        ]);
    }

    public function addAsset(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'kode_aset' => ['nullable', 'string', 'max:100'],
            'asset_id' => ['nullable', 'integer', 'exists:assets,id'],
        ]);

        $asset = null;

        if (! empty($validated['asset_id'])) {
            $asset = Asset::find((int) $validated['asset_id']);
        } elseif (! empty($validated['kode_aset'])) {
            $rawCode = trim($validated['kode_aset']);
            $asset = Asset::whereRaw('UPPER(kode_barang) = ?', [strtoupper($rawCode)])->first();

            if (! $asset) {
                return redirect()
                    ->route('peminjam.pengajuan.create')
                    ->withInput()
                    ->with('scan_error', "Aset dengan kode \"{$rawCode}\" tidak ditemukan.")
                    ->with('open_scan_modal', true);
            }
        } else {
            return redirect()
                ->route('peminjam.pengajuan.create')
                ->withInput()
                ->with('scan_error', 'Masukkan atau pilih kode aset terlebih dahulu.')
                ->with('open_scan_modal', true);
        }

        $isAvailable = strtolower((string) $asset->status) === 'tersedia';
        $isGoodCondition = in_array(strtolower((string) $asset->kondisi), ['baik', 'normal'], true);

        if (! $isAvailable || ! $isGoodCondition) {
            return redirect()
                ->route('peminjam.pengajuan.create')
                ->withInput()
                ->with('scan_error', "Aset {$asset->kode_barang} tidak tersedia atau kondisinya belum Baik.")
                ->with('open_scan_modal', true);
        }

        $cartIds = collect($request->session()->get(self::SESSION_CART_KEY, []))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        if ($cartIds->contains($asset->id)) {
            return redirect()
                ->route('peminjam.pengajuan.create')
                ->withInput()
                ->with('scan_error', "Aset {$asset->kode_barang} sudah ada di daftar pengajuan.")
                ->with('open_scan_modal', true);
        }

        $cartIds->push($asset->id);
        $request->session()->put(self::SESSION_CART_KEY, $cartIds->all());

        return redirect()
            ->route('peminjam.pengajuan.create')
            ->withInput()
            ->with('scan_success', "Aset {$asset->kode_barang} ({$asset->nama_barang}) ditambahkan ke pengajuan.");
    }

    public function removeAsset(Request $request, int $assetId): RedirectResponse
    {
        $cartIds = collect($request->session()->get(self::SESSION_CART_KEY, []))
            ->map(fn ($id) => (int) $id)
            ->reject(fn ($id) => $id === $assetId)
            ->values()
            ->all();

        $request->session()->put(self::SESSION_CART_KEY, $cartIds);

        return redirect()
            ->route('peminjam.pengajuan.create')
            ->withInput();
    }

    public function store(Request $request): RedirectResponse
    {
        $cartIds = collect($request->input('asset_ids', $request->session()->get(self::SESSION_CART_KEY, [])))
            ->map(fn ($id) => (int) $id)
            ->filter()
            ->unique()
            ->values();

        $request->merge(['asset_ids' => $cartIds->all()]);

        $validated = $request->validate([
            'kode_pinjam' => ['nullable', 'string', 'max:50'],
            'keperluan' => ['required', 'string', 'max:255'],
            'unit_kegiatan' => ['nullable', 'string', 'max:150'],
            'tanggal_pinjam' => ['nullable', 'date'],
            'tanggal_jatuh_tempo' => ['nullable', 'date', 'after_or_equal:tanggal_pinjam'],
            'catatan' => ['nullable', 'string', 'max:500'],
            'lokasi_pengambilan' => ['nullable', 'string', 'max:150'],
            'asset_ids' => ['required', 'array', 'min:1'],
            'asset_ids.*' => ['required', 'integer', 'exists:assets,id'],
        ], [
            'asset_ids.required' => 'Tambahkan minimal satu aset terlebih dahulu.',
            'asset_ids.min' => 'Tambahkan minimal satu aset terlebih dahulu.',
            'tanggal_jatuh_tempo.after_or_equal' => 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal pinjam.',
        ]);

        $keperluanGabungan = trim(implode(' | ', array_filter([
            $validated['keperluan'],
            $validated['unit_kegiatan'] ?? null,
            $validated['lokasi_pengambilan'] ?? null,
            $validated['catatan'] ?? null,
        ])));

        $loan = DB::transaction(function () use ($validated, $request, $keperluanGabungan) {
            $assets = Asset::whereIn('id', $validated['asset_ids'])
                ->lockForUpdate()
                ->get();

            foreach ($assets as $asset) {
                if (strtolower((string) $asset->status) !== 'tersedia') {
                    throw new \RuntimeException("Aset {$asset->kode_barang} sudah tidak tersedia.");
                }
            }

            $kodePinjam = ! empty($validated['kode_pinjam'])
                ? $validated['kode_pinjam']
                : 'PNJ-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4));

            $loan = Loan::create([
                'user_id' => $request->user()->id,
                'approved_by' => null,
                'kode_pinjam' => $kodePinjam,
                'tanggal_pengajuan' => now()->toDateString(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'] ?? null,
                'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'] ?? null,
                'tanggal_kembali' => null,
                'status' => 'diajukan',
                'keperluan' => $keperluanGabungan,
            ]);

            foreach ($assets as $asset) {
                Loan_Item::create([
                    'loan_id' => $loan->id,
                    'asset_id' => $asset->id,
                    'kondisi_kembali' => null,
                ]);
            }

            return $loan;
        });

        $request->session()->forget(self::SESSION_CART_KEY);

        return redirect()
            ->route('peminjam.pengajuan.create')
            ->with('success', "Pengajuan {$loan->kode_pinjam} berhasil dikirim.");
    }
}