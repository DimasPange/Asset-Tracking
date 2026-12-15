@extends('layouts.app')

@section('title', 'Ubah Aset')
@section('breadcrumb', 'MASTER DATA / ASSET / UBAH')

@push('styles')
    <style>
        .as-form-card {
            max-width: 780px;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            padding: 24px;
        }

        .as-form-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 16px;
        }

        .as-form-full {
            grid-column: 1 / -1;
        }

        .as-field {
            display: flex;
            flex-direction: column;
            gap: 6px;
        }

        .as-field label {
            font-size: 0.85rem;
            font-weight: 600;
            color: #1e293b;
        }

        .as-field input,
        .as-field select {
            padding: 9px 12px;
            border: 1px solid #cbd5e1;
            border-radius: 8px;
            font-size: 0.85rem;
            color: #0f172a;
            background: #ffffff;
        }

        .as-error {
            color: #dc2626;
            font-size: 0.78rem;
        }

        .as-form-actions {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
            margin-top: 20px;
        }

        .as-btn {
            display: inline-flex;
            align-items: center;
            padding: 8px 14px;
            border-radius: 8px;
            font-size: 0.85rem;
            font-weight: 600;
            text-decoration: none;
            cursor: pointer;
            border: 1px solid transparent;
        }

        .as-btn-primary {
            background: #0f766e;
            color: #ffffff;
        }

        .as-btn-outline {
            background: #ffffff;
            color: #334155;
            border-color: #cbd5e1;
        }

        @media (max-width: 640px) {
            .as-form-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
@endpush

@section('content')
    <section class="as-page">
        <div
            style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 12px; margin-bottom: 16px;">
            <div>
                <p class="eyebrow">MASTER DATA <span>·</span> TABEL ASSETS</p>
                <h1 style="margin: 4px 0 0;">Ubah Aset</h1>
            </div>
            <a href="{{ route('assets.index') }}" class="as-btn as-btn-outline">Kembali ke Daftar</a>
        </div>

        <div class="as-form-card">
            <form action="{{ route('assets.update', $asset->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="as-form-grid">
                    <div class="as-field">
                        <label for="category_id">Kategori <span style="color: #dc2626;">*</span></label>
                        <select id="category_id" name="category_id" required>
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" {{ (string) old('category_id', $asset->category_id) === (string) $category->id ? 'selected' : '' }}>
                                    {{ $category->nama_kategori }}
                                </option>
                            @endforeach
                        </select>
                        @error('category_id') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="as-field">
                        <label for="kode_barang">Kode Barang <span style="color: #dc2626;">*</span></label>
                        <input id="kode_barang" type="text" name="kode_barang"
                            value="{{ old('kode_barang', $asset->kode_barang) }}" required>
                        @error('kode_barang') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="as-field">
                        <label for="nama_barang">Nama Barang <span style="color: #dc2626;">*</span></label>
                        <input id="nama_barang" type="text" name="nama_barang"
                            value="{{ old('nama_barang', $asset->nama_barang) }}" required>
                        @error('nama_barang') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="as-field">
                        <label for="merk">Merk</label>
                        <input id="merk" type="text" name="merk" value="{{ old('merk', $asset->merk) }}">
                        @error('merk') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                @php
    $kondisiOptions = ['Baik', 'Rusak Ringan', 'Rusak Berat'];
    $selectedKondisi = old('kondisi', $asset->kondisi ?? 'Baik');
@endphp

<div class="as-field">
    <label for="kondisi">Kondisi <span style="color: #dc2626;">*</span></label>
    <select id="kondisi" name="kondisi" required>
        @foreach ($kondisiOptions as $kondisi)
            <option value="{{ $kondisi }}" {{ $selectedKondisi === $kondisi ? 'selected' : '' }}>
                {{ $kondisi }}
            </option>
        @endforeach
    </select>
    @error('kondisi') <span class="as-error">{{ $message }}</span> @enderror
</div>

                 @php
    $statusOptions = ['tersedia', 'dipinjam', 'perawatan'];
    $selectedStatus = old('status', isset($asset) ? $asset->status : 'tersedia');
@endphp

<div class="as-field">
    <label for="status">Status <span style="color: #dc2626;">*</span></label>
    <select id="status" name="status" required>
        @foreach ($statusOptions as $status)
            <option value="{{ $status }}" {{ $selectedStatus === $status ? 'selected' : '' }}>
                {{ ucfirst($status) }}
            </option>
        @endforeach
    </select>
    @error('status') <span class="as-error">{{ $message }}</span> @enderror
</div>

                    <div class="as-field as-form-full">
                        <label for="lokasi">Lokasi <span style="color: #dc2626;">*</span></label>
                        <input id="lokasi" type="text" name="lokasi" value="{{ old('lokasi', $asset->lokasi) }}" required>
                        @error('lokasi') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="as-field">
                        <label for="foto">Foto Aset</label>
                        @if ($asset->foto)
                            <div style="margin-bottom: 6px;">
                                <img src="{{ asset('storage/' . $asset->foto) }}" alt="{{ $asset->nama_barang }}"
                                    style="width: 64px; height: 64px; object-fit: cover; border-radius: 8px;">
                            </div>
                        @endif
                        <input id="foto" type="file" name="foto" accept="image/*">
                        @error('foto') <span class="as-error">{{ $message }}</span> @enderror
                    </div>

                    <div class="as-field">
                        <label for="qr_code">QR Code</label>
                        <input id="qr_code" type="text" name="qr_code" value="{{ old('qr_code', $asset->qr_code) }}">
                        @error('qr_code') <span class="as-error">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="as-form-actions">
                    <a href="{{ route('assets.index') }}" class="as-btn as-btn-outline">Batal</a>
                    <button type="submit" class="as-btn as-btn-primary">Perbarui aset</button>
                </div>
            </form>
        </div>
    </section>
@endsection