<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Asset;
use Illuminate\View\View;

class SirkulasiQrController extends Controller
{
    public function index(): View
    {
        $assets = Asset::with('category')
            ->get(['id', 'category_id', 'kode_barang', 'nama_barang', 'merk', 'kondisi', 'status', 'lokasi']);

        return view('admin.scan', [
            'assets' => $assets,
        ]);
    }
}