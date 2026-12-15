@extends('layouts.app')

@section('title', 'Kategori Aset')
@section('breadcrumb', 'MASTER DATA / KATEGORI')

@section('content')
  <div class="category-content" id="categoryPage">
    <section class="category-heading">
      <div>
        <p class="eyebrow">MASTER DATA <span>·</span> TABEL CATEGORIES</p>
        <div class="heading-row">
          <h1>Kategori Aset</h1>
          <span class="category-count" id="categoryCountLabel">{{ $categories->count() }} kategori</span>
          <span class="category-unit">· {{ $categories->count() }} data</span>
        </div>
      </div>
      <a href="{{ route('categories.create') }}" class="primary-button" id="addCategoryButton"
        data-testid="add-category-button">
        <span>+</span> Tambah kategori
      </a>
    </section>

    <div class="category-layout">
      <section class="panel category-list-panel" data-testid="category-list-panel">
        <div class="panel-header category-list-header">
          <h2>Daftar kategori</h2>
          <span class="sort-copy">Urut berdasarkan nama</span>
        </div>

        <div class="category-search">
          <svg viewBox="0 0 24 24">
            <circle cx="10.8" cy="10.8" r="6.8" />
            <path d="m16 16 5 5" />
          </svg>
          <input id="categorySearch" type="search" value="{{ request('search') }}"
            placeholder="Cari nama atau deskripsi kategori..." aria-label="Cari kategori" />
        </div>

        <div class="category-table-heading">
          <span>NAMA KATEGORI</span>
          <span>DESKRIPSI</span>
          <span>DIPERBARUI</span>
        </div>

        <div class="category-list" id="categoryList" data-testid="category-list">
          {{-- Diisi otomatis dari data database --}}
        </div>

        <div class="category-rule">
          <svg viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="9" />
            <path d="M12 8v4M12 16h.01" />
          </svg>
          <p>Kategori tidak dapat dihapus selama masih ada aset yang merujuk. Relasi aset harus dipindahkan terlebih
            dahulu.</p>
        </div>
      </section>

      <aside class="panel category-detail-panel" data-testid="category-detail-panel">
        <div class="panel-header">
          <h2>Detail kategori</h2>
          <span class="detail-status">● Aktif</span>
        </div>
        <div id="categoryDetail" data-testid="category-detail"></div>
      </aside>
    </div>
  </div>
@endsection

@push('styles')
  <style>
    #categoryPage .category-table-heading {
      display: grid;
      grid-template-columns: minmax(170px, 1.3fr) minmax(180px, 1.5fr) 115px 115px;
      gap: 12px;
      align-items: center;
      margin-top: 14px;
      padding: 0 17px 10px;
      border-bottom: 1px solid #e7edef;
      color: #7d8e94;
      font-family: monospace;
      font-size: 9px;
      letter-spacing: 0.1em;
    }

    #categoryPage .category-table-heading span:last-child {
      text-align: right;
    }

    #categoryPage .category-row {
      width: 100%;
      min-height: 72px;
      display: grid;
      grid-template-columns: minmax(170px, 1.3fr) minmax(180px, 1.5fr) 115px 115px;
      gap: 12px;
      align-items: center;
      padding: 12px 17px;
      border-bottom: 1px solid #edf1f2;
      background: var(--white);
      color: var(--ink);
      transition: background-color 0.18s ease, box-shadow 0.18s ease;
    }

    #categoryPage .category-row:hover {
      background: #f7fbfa;
    }

    #categoryPage .category-row.is-selected {
      background: #f0f9f6;
      box-shadow: inset 3px 0 0 var(--teal);
    }

    #categoryPage .category-name-cell {
      display: flex;
      align-items: center;
      gap: 10px;
      min-width: 0;
    }

    #categoryPage .category-avatar {
      width: 30px;
      height: 30px;
      flex: 0 0 auto;
      display: grid;
      place-items: center;
      border-radius: 7px;
      background: #e7f5f0;
      color: var(--teal-dark);
      font-size: 11px;
      font-weight: 700;
    }

    #categoryPage .category-name-cell strong {
      font-size: 12px;
      color: #22353f;
      white-space: nowrap;
      overflow: hidden;
      text-overflow: ellipsis;
    }

    #categoryPage .category-desc-cell {
      min-width: 0;
      font-size: 11px;
      color: #6f8088;
      line-height: 1.4;
      display: -webkit-box;
      -webkit-line-clamp: 2;
      -webkit-box-orient: vertical;
      overflow: hidden;
    }

    #categoryPage .category-updated-cell small {
      font-size: 10px;
      color: #819096;
      white-space: nowrap;
    }

    #categoryPage .category-actions-cell {
      display: flex;
      align-items: center;
      justify-content: flex-end;
      gap: 6px;
      white-space: nowrap;
    }

    #categoryPage .category-actions-cell .row-action {
      text-decoration: none;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      background: #f4f8f7;
      color: var(--ink);
      border: 1px solid #d7e1e3;
    }

    #categoryPage .category-actions-cell .row-action:hover {
      border-color: var(--teal);
      color: var(--teal);
    }

    #categoryPage .category-actions-cell .delete-category-btn {
      background: #fff5f4;
      border-color: #efc4c0;
    }

    #categoryPage .category-actions-cell .delete-category-btn:hover {
      background: #ffe8e6;
      border-color: #dd9f99;
    }

    #categoryPage #categoryDetail {
      padding: 20px 18px;
    }

    #categoryPage #categoryDetail h3 {
      margin: 0 0 8px;
      font-size: 18px;
      color: #223740;
      letter-spacing: -0.02em;
    }

    #categoryPage #categoryDetail>p {
      margin: 0;
      font-size: 12px;
      color: #6f8088;
      line-height: 1.6;
    }

    #categoryPage .ln-detail-meta {
      display: grid;
      gap: 8px;
      margin-top: 16px;
      padding: 12px;
      border: 1px solid #e1e8e9;
      border-radius: 8px;
      background: #f9fbfb;
      font-size: 11px;
      color: #53666c;
    }

    #categoryPage .ln-detail-actions {
      display: flex;
      gap: 8px;
      margin-top: 18px;
      flex-wrap: wrap;
    }

    #categoryPage .ln-detail-actions .secondary-button,
    #categoryPage .ln-detail-actions .danger-button {
      flex: 1;
      display: inline-flex;
      align-items: center;
      justify-content: center;
      text-decoration: none;
    }

    @media (max-width: 900px) {
      #categoryPage .category-layout {
        grid-template-columns: 1fr;
      }

      #categoryPage .category-list-panel,
      #categoryPage .category-detail-panel {
        min-height: auto;
      }
    }

    @media (max-width: 700px) {
      #categoryPage .category-table-heading {
        display: none;
      }

      #categoryPage .category-row {
        grid-template-columns: 1fr;
        gap: 8px;
      }

      #categoryPage .category-actions-cell {
        justify-content: flex-start;
      }
    }
  </style>
@endpush

@push('scripts')
  <script>
    document.addEventListener('DOMContentLoaded', function () {
      const categories = @json($categoryItems ?? []);
      const csrfToken = "{{ csrf_token() }}";

      const listEl = document.getElementById('categoryList');
      const detailEl = document.getElementById('categoryDetail');
      const searchInput = document.getElementById('categorySearch');

      let selectedId = categories.length ? categories[0].id : null;

      function escapeHtml(text) {
        return String(text ?? '')
          .replace(/&/g, '&amp;')
          .replace(/</g, '&lt;')
          .replace(/>/g, '&gt;')
          .replace(/"/g, '&quot;')
          .replace(/'/g, '&#039;');
      }

      function getInitials(name) {
        const initials = String(name ?? '')
          .trim()
          .split(/\s+/)
          .filter(Boolean)
          .slice(0, 2)
          .map((part) => part[0])
          .join('')
          .toUpperCase();
        return initials || 'KT';
      }

      function renderDetail(item) {
        if (!detailEl) return;

        if (!item) {
          detailEl.innerHTML = '<p>Pilih kategori untuk melihat detailnya.</p>';
          return;
        }

        const safeNameAttr = escapeHtml(item.nama_kategori);

        detailEl.innerHTML = `
                  <h3>${escapeHtml(item.nama_kategori)}</h3>
                  <p>${escapeHtml(item.deskripsi || 'Tidak ada deskripsi untuk kategori ini.')}</p>
                  <div class="ln-detail-meta">
                    <div><strong>ID:</strong> #${escapeHtml(item.id)}</div>
                    <div><strong>Dibuat:</strong> ${escapeHtml(item.created_at || '-')}</div>
                    <div><strong>Diperbarui:</strong> ${escapeHtml(item.updated_at || '-')}</div>
                  </div>
                  <div class="ln-detail-actions">
                    ${item.edit_url ? `<a href="${escapeHtml(item.edit_url)}" class="secondary-button">Ubah kategori</a>` : ''}
                    ${item.delete_url ? `
                      <form action="${escapeHtml(item.delete_url)}" method="POST" style="flex: 1; display: flex;" onsubmit="return confirm('Yakin ingin menghapus kategori ${safeNameAttr}?');">
                        <input type="hidden" name="_token" value="${escapeHtml(csrfToken)}">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="danger-button" style="width: 100%;">Hapus</button>
                      </form>
                    ` : ''}
                  </div>
                `;
      }

      function renderList() {
        if (!listEl) return;

        const keyword = (searchInput?.value || '').trim().toLowerCase();
        const filtered = categories.filter((item) => {
          if (!keyword) return true;
          return (
            String(item.nama_kategori || '').toLowerCase().includes(keyword) ||
            String(item.deskripsi || '').toLowerCase().includes(keyword)
          );
        });

        if (!filtered.length) {
          listEl.innerHTML = '<div class="empty-state" style="padding: 24px; text-align: center;">Belum ada data kategori.</div>';
          renderDetail(null);
          return;
        }

        if (!filtered.some((item) => item.id === selectedId)) {
          selectedId = filtered[0].id;
        }

        listEl.innerHTML = filtered.map((item) => {
          const isSelected = item.id === selectedId;
          const safeNameAttr = escapeHtml(item.nama_kategori);
          return `
                    <div class="category-row ${isSelected ? 'is-selected' : ''}" data-id="${item.id}" style="cursor: pointer;">
                      <div class="category-name-cell">
                        <span class="category-avatar">${escapeHtml(getInitials(item.nama_kategori))}</span>
                        <strong>${escapeHtml(item.nama_kategori)}</strong>
                      </div>
                      <div class="category-desc-cell">
                        <span>${escapeHtml(item.deskripsi || 'Tidak ada deskripsi')}</span>
                      </div>
                      <div class="category-updated-cell">
                        <small>${escapeHtml(item.updated_human || item.updated_at || '-')}</small>
                      </div>

                    </div>
                  `;
        }).join('');

        const activeItem = filtered.find((item) => item.id === selectedId) || filtered[0];
        renderDetail(activeItem);

        listEl.querySelectorAll('.category-row').forEach((row) => {
          row.addEventListener('click', function () {
            selectedId = Number(this.dataset.id);
            renderList();
          });
        });
      }

      searchInput?.addEventListener('input', renderList);
      renderList();
    });
  </script>
@endpush