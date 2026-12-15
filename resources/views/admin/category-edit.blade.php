@extends('layouts.app')

@section('title', 'Ubah Kategori')
@section('breadcrumb', 'MASTER DATA / KATEGORI / UBAH')

@section('content')
    <div class="category-content">
        <section class="category-heading">
            <div>
                <p class="eyebrow">MASTER DATA <span>·</span> TABEL CATEGORIES</p>
                <div class="heading-row">
                    <h1>Ubah Kategori</h1>
                </div>
            </div>
            <a href="{{ route('categories.index') }}" class="secondary-button">
                Kembali ke Daftar
            </a>
        </section>

        <section class="panel" style="max-width: 680px; padding: 24px;">
            <form id="categoryEditForm" action="{{ route('categories.update', $category->id) }}" method="POST" novalidate>
                @csrf
                @method('PUT')

                <label class="category-form-field">
                    <span>Nama kategori <b>*</b></span>
                    <input id="categoryName" name="nama_kategori" type="text" maxlength="100"
                        value="{{ old('nama_kategori', $category->nama_kategori) }}"
                        placeholder="Contoh: Elektronika & Laboratorium" required />
                    <small id="categoryNameError" style="color: #dc2626;">
                        @error('nama_kategori') {{ $message }} @enderror
                    </small>
                </label>

                <label class="category-form-field">
                    <span>Deskripsi <em>opsional</em></span>
                    <textarea id="categoryDescription" name="deskripsi" rows="4" maxlength="500"
                        placeholder="Jelaskan jenis aset yang termasuk dalam kategori ini...">{{ old('deskripsi', $category->deskripsi) }}</textarea>
                    <small class="character-count">
                        <span id="descriptionLength">{{ strlen(old('deskripsi', $category->deskripsi ?? '')) }}</span>/500
                    </small>
                    @error('deskripsi')
                        <small style="color: #dc2626;">{{ $message }}</small>
                    @enderror
                </label>

                <div class="category-form-actions">
                    <a href="{{ route('categories.index') }}" class="secondary-button">Batal</a>
                    <button type="submit" class="primary-button" data-testid="update-category-button">
                        Perbarui kategori
                    </button>
                </div>
            </form>
        </section>
    </div>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const form = document.getElementById('categoryEditForm');
            const nameInput = document.getElementById('categoryName');
            const descInput = document.getElementById('categoryDescription');
            const nameError = document.getElementById('categoryNameError');
            const descCounter = document.getElementById('descriptionLength');

            descInput?.addEventListener('input', function () {
                if (descCounter) descCounter.textContent = descInput.value.length;
            });

            form?.addEventListener('submit', function (e) {
                if (!nameInput.value.trim()) {
                    e.preventDefault();
                    if (nameError) nameError.textContent = 'Nama kategori wajib diisi.';
                    nameInput.focus();
                }
            });
        });
    </script>
@endpush