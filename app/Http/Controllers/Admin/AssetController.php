<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use App\Models\Category;
use BaconQrCode\Common\ErrorCorrectionLevel;
use BaconQrCode\Encoder\Encoder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use RuntimeException;

class AssetController extends Controller
{
    public function index(Request $request)
    {
        $query = Asset::with('category');

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('kode_barang', 'like', "%{$search}%")
                    ->orWhere('nama_barang', 'like', "%{$search}%")
                    ->orWhere('merk', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('category_id')) {
            $query->where('category_id', $request->input('category_id'));
        }

        if ($request->filled('lokasi')) {
            $query->where('lokasi', $request->input('lokasi'));
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $assets = $query->latest()->get();
        $categories = Category::orderBy('nama_kategori', 'asc')->get();
        $locations = Asset::whereNotNull('lokasi')
            ->where('lokasi', '!=', '')
            ->distinct()
            ->orderBy('lokasi', 'asc')
            ->pluck('lokasi');

        $counts = [
            'all' => Asset::count(),
            'tersedia' => Asset::where('status', 'Tersedia')->count(),
            'dipinjam' => Asset::where('status', 'Dipinjam')->count(),
            'perawatan' => Asset::where('status', 'Perawatan')->count(),
            'rusak' => Asset::where('kondisi', 'like', '%Rusak%')->count(),
        ];

        return view('admin.asset', compact('assets', 'categories', 'locations', 'counts'));
    }

    public function create()
    {
        $categories = Category::orderBy('nama_kategori', 'asc')->get();

        return view('admin.asset-create', compact('categories'));
    }

    public function store(Request $request)
    {
        $kondisiOptions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
        $statusOptions = ['tersedia', 'dipinjam', 'perawatan'];

        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'kode_barang' => ['required', 'string', 'max:50', 'unique:assets,kode_barang'],
            'nama_barang' => ['required', 'string', 'max:150'],
            'merk' => ['nullable', 'string', 'max:100'],
            'kondisi' => ['required', 'string', Rule::in($kondisiOptions)],
            'status' => ['required', 'string', Rule::in($statusOptions)],
            'lokasi' => ['required', 'string', 'max:120'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'qr_code' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('assets/foto', 'public');
        }

        $qrPayload = trim($validated['qr_code'] ?? '') !== ''
            ? trim($validated['qr_code'])
            : $validated['kode_barang'];

        $validated['qr_code'] = $this->generateQrCodeImage($validated['kode_barang'], $qrPayload);

        Asset::create($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset dan QR code berhasil dibuat.');
    }
    public function edit(Asset $asset)
    {
        $categories = Category::orderBy('nama_kategori', 'asc')->get();

        return view('admin.asset-edit', compact('asset', 'categories'));
    }

    public function update(Request $request, Asset $asset)
    {
        $kondisiOptions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
        $statusOptions = ['tersedia', 'dipinjam', 'perawatan'];


        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'kode_barang' => [
                'required',
                'string',
                'max:50',
                Rule::unique('assets', 'kode_barang')->ignore($asset->id),
            ],
            'nama_barang' => ['required', 'string', 'max:150'],
            'merk' => ['nullable', 'string', 'max:100'],
            'kondisi' => ['required', 'string', Rule::in($kondisiOptions)],
            'status' => ['required', 'string', Rule::in($statusOptions)],
            'lokasi' => ['required', 'string', 'max:120'],
            'foto' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'qr_code' => ['nullable', 'string', 'max:255'],
        ]);

        if ($request->hasFile('foto')) {
            if ($asset->foto && Storage::disk('public')->exists($asset->foto)) {
                Storage::disk('public')->delete($asset->foto);
            }
            $validated['foto'] = $request->file('foto')->store('assets/foto', 'public');
        }

        $qrPayload = trim($validated['qr_code'] ?? '') !== ''
            ? trim($validated['qr_code'])
            : $validated['kode_barang'];

        if ($asset->qr_code && Storage::disk('public')->exists($asset->qr_code)) {
            Storage::disk('public')->delete($asset->qr_code);
        }

        $validated['qr_code'] = $this->generateQrCodeImage($validated['kode_barang'], $qrPayload);

        $asset->update($validated);

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset dan QR code berhasil diperbarui.');
    }

    public function destroy(Asset $asset)
    {
        if ($asset->foto && Storage::disk('public')->exists($asset->foto)) {
            Storage::disk('public')->delete($asset->foto);
        }

        if ($asset->qr_code && Storage::disk('public')->exists($asset->qr_code)) {
            Storage::disk('public')->delete($asset->qr_code);
        }

        $asset->delete();

        return redirect()
            ->route('assets.index')
            ->with('success', 'Data aset berhasil dihapus.');
    }

    private function generateQrCodeImage(string $kodeBarang, string $payload): string
    {
        $fileName = 'assets/qr/' . Str::slug($kodeBarang) . '-' . time() . '.png';

        if (!function_exists('imagecreatetruecolor') || !function_exists('imagepng')) {
            throw new RuntimeException('Ekstensi GD (imagecreatetruecolor / imagepng) belum aktif di PHP.');
        }

        $qrCode = Encoder::encode($payload, ErrorCorrectionLevel::M());
        $matrix = $qrCode->getMatrix();
        $matrixWidth = $matrix->getWidth();

        $marginModules = 2;
        $totalModules = $matrixWidth + ($marginModules * 2);
        $moduleSize = max(1, intdiv(240, $totalModules));
        $imageSize = $totalModules * $moduleSize;

        $image = \imagecreatetruecolor($imageSize, $imageSize);
        if ($image === false) {
            throw new RuntimeException('Gagal membuat canvas gambar GD.');
        }

        $white = \imagecolorallocate($image, 255, 255, 255);
        $black = \imagecolorallocate($image, 0, 0, 0);

        \imagefilledrectangle($image, 0, 0, $imageSize, $imageSize, $white);

        for ($y = 0; $y < $matrixWidth; $y++) {
            for ($x = 0; $x < $matrixWidth; $x++) {
                if ($matrix->get($x, $y) === 1) {
                    $x1 = ($x + $marginModules) * $moduleSize;
                    $y1 = ($y + $marginModules) * $moduleSize;
                    $x2 = $x1 + $moduleSize - 1;
                    $y2 = $y1 + $moduleSize - 1;

                    \imagefilledrectangle($image, $x1, $y1, $x2, $y2, $black);
                }
            }
        }

        \ob_start();
        \imagepng($image);
        $pngBinary = \ob_get_clean();
        \imagedestroy($image);

        Storage::disk('public')->put($fileName, $pngBinary);

        return $fileName;
    }
}