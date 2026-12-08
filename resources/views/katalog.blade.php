@extends('layout')

@section('title', 'Katalog Pakan Surplus - FoodRescue')

@section('content')
@php
    $products = [];
    foreach (($produks ?? collect()) as $p) {
        $stokVal = (float) ($p->stok ?? 0);
        $hargaAngka = (int) ($p->harga ?? 0);
        $hargaNormalAngka = (int) ($p->harga_normal ?? 0);

        $rawJam = $p->batas_pengambilan ?: ($p->mulai_pengambilan ?: '');
        $jamStr = $rawJam ? substr(trim($rawJam), 0, 5) : '';
        $jamNum = $jamStr !== '' ? (int) substr($jamStr, 0, 2) : 14;

        if ($jamNum < 11) {
            $waktuKategori = 'Pagi';
        } elseif ($jamNum < 15) {
            $waktuKategori = 'Siang';
        } else {
            $waktuKategori = 'Sore';
        }

        $mitraObj = $p->mitra ?? null;
        $lokasiNama = $mitraObj->nama_toko ?? ($p->link_eksternal ?? 'Mitra FoodRescue');
        $jarakKm = is_numeric($mitraObj->jarak_km ?? null)
            ? (float) $mitraObj->jarak_km
            : (is_numeric($p->jarak_km ?? null) ? (float) $p->jarak_km : 5.0);

        $products[] = [
            'id' => $p->id_produk ?? $p->id ?? null,
            'nama' => $p->nama_produk ?? 'Produk Pakan',
            'kategori' => $p->nama_kategori_lengkap ?? ($p->kategori->nama_kategori ?? 'Campuran'),
            'sisa' => 'Sisa ' . (rtrim(rtrim(number_format($stokVal, 1, ',', '.'), '0'), ',') ?: 0) . ' kg',
            'lokasi' => $lokasiNama,
            'jarak_km' => $jarakKm,
            'harga' => 'Rp' . number_format($hargaAngka, 0, ',', '.'),
            'harga_angka' => $hargaAngka,
            'harga_coret' => ($hargaNormalAngka > $hargaAngka)
                ? 'Rp' . number_format($hargaNormalAngka, 0, ',', '.')
                : '',
            'satuan' => '/kg',
            'waktu_ambil' => $waktuKategori,
            'batas' => $jamStr !== '' ? 'Ambil s/d ' . $jamStr : 'Siap Diambil',
            'gambar' => $p->foto_utama_url ?? asset('images/logo-foodrescue.png'),
            'url' => url('/produk/' . ($p->id_produk ?? $p->id ?? 1)),
        ];
    }
@endphp

<style>
    .fr-katalog-page,
    .fr-katalog-page * {
        box-sizing: border-box;
        pointer-events: auto;
    }

    .fr-katalog-page {
        background: #f8fafc;
        padding: 28px 0 56px;
        min-height: 75vh;
        position: relative;
        z-index: 1;
    }

    .fr-container {
        max-width: 1240px;
        margin: 0 auto;
        padding: 0 20px;
    }

    .fr-breadcrumb {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 13px;
        color: #64748b;
        margin-bottom: 14px;
    }

    .fr-breadcrumb a {
        color: #475569;
        text-decoration: none;
        font-weight: 500;
        cursor: pointer;
    }

    .fr-breadcrumb a:hover {
        color: #134e2b;
    }

    .fr-breadcrumb .fr-current {
        color: #134e2b;
        font-weight: 700;
    }

    .fr-header {
        display: flex;
        align-items: flex-end;
        justify-content: space-between;
        gap: 16px;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }

    .fr-title {
        margin: 0 0 4px;
        font-size: 32px;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    .fr-subtitle {
        margin: 0;
        font-size: 14px;
        color: #64748b;
    }

    .fr-sort-box {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        padding: 8px 12px;
        font-size: 13px;
        color: #475569;
    }

    .fr-sort-select {
        border: none;
        background: transparent;
        font-family: inherit;
        font-size: 13px;
        font-weight: 600;
        color: #0f172a;
        cursor: pointer;
        outline: none;
    }

    .fr-active-bar {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        flex-wrap: wrap;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 12px;
        padding: 10px 14px;
        margin-bottom: 18px;
    }

    .fr-active-tags {
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        gap: 8px;
    }

    .fr-filter-label {
        font-size: 11px;
        font-weight: 700;
        letter-spacing: 0.05em;
        color: #64748b;
    }

    .fr-chip {
        display: inline-flex;
        align-items: center;
        gap: 6px;
        background: #ecfdf5;
        color: #134e2b;
        border: 1px solid #a7f3d0;
        border-radius: 999px;
        padding: 4px 10px;
        font-size: 12px;
        font-weight: 600;
    }

    .fr-chip button {
        border: none;
        background: transparent;
        color: #134e2b;
        font-weight: 700;
        font-size: 14px;
        line-height: 1;
        padding: 0 2px;
        cursor: pointer;
    }

    .fr-clear-btn {
        border: none;
        background: transparent;
        color: #dc2626;
        font-family: inherit;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        padding: 4px 8px;
        border-radius: 8px;
    }

    .fr-clear-btn:hover {
        background: #fef2f2;
    }

    .fr-layout {
        display: grid;
        grid-template-columns: 270px minmax(0, 1fr);
        gap: 22px;
        align-items: start;
    }

    .fr-sidebar {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 16px;
        padding: 18px;
        position: relative;
        z-index: 2;
    }

    .fr-sidebar-head {
        display: flex;
        align-items: flex-start;
        justify-content: space-between;
        gap: 8px;
        padding-bottom: 14px;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 14px;
    }

    .fr-sidebar-head h3 {
        margin: 0 0 3px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
    }

    .fr-sidebar-head p {
        margin: 0;
        font-size: 12px;
        color: #64748b;
        line-height: 1.4;
    }

    .fr-reset-btn {
        border: none;
        background: transparent;
        color: #15803d;
        font-family: inherit;
        font-size: 12px;
        font-weight: 700;
        cursor: pointer;
        padding: 2px 4px;
        flex-shrink: 0;
    }

    .fr-reset-btn:hover {
        text-decoration: underline;
    }

    .fr-group {
        padding: 12px 0;
        border-bottom: 1px solid #f1f5f9;
    }

    .fr-group:last-of-type {
        border-bottom: none;
    }

    .fr-group-title {
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-size: 13px;
        font-weight: 700;
        color: #1e293b;
        margin-bottom: 8px;
    }

    .fr-badge-count {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 8px;
        border-radius: 999px;
    }

    .fr-helper {
        margin: 0 0 8px;
        font-size: 11px;
        color: #64748b;
        line-height: 1.35;
    }

    .fr-pill-wrap {
        display: flex;
        flex-wrap: wrap;
        gap: 7px;
    }

    .fr-pill-grid-3 {
        display: grid;
        grid-template-columns: repeat(3, 1fr);
        gap: 7px;
    }

    .fr-pill {
        appearance: none;
        -webkit-appearance: none;
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        border-radius: 999px;
        padding: 6px 10px;
        font-family: inherit;
        font-size: 11.5px;
        font-weight: 600;
        line-height: 1.25;
        text-align: center;
        cursor: pointer;
        transition: all 0.15s ease;
    }

    .fr-pill:hover {
        border-color: #134e2b;
        color: #134e2b;
        background: #f0fdf4;
    }

    .fr-pill.is-active {
        background: #134e2b;
        color: #ffffff;
        border-color: #134e2b;
    }

    .fr-apply-btn {
        width: 100%;
        margin-top: 14px;
        padding: 11px 14px;
        border: none;
        border-radius: 10px;
        background: #134e2b;
        color: #ffffff;
        font-family: inherit;
        font-size: 13px;
        font-weight: 700;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .fr-apply-btn:hover {
        background: #0e3a20;
    }

    .fr-main {
        min-width: 0;
        position: relative;
        z-index: 2;
    }

    .fr-grid {
        display: grid;
        grid-template-columns: repeat(4, minmax(0, 1fr));
        gap: 16px;
    }

    .fr-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
        transition: transform 0.15s ease, box-shadow 0.15s ease;
    }

    .fr-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.06);
    }

    .fr-thumb {
        position: relative;
        height: 132px;
        background: #f1f5f9;
        overflow: hidden;
    }

    .fr-thumb img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }

    .fr-time-badge {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.94);
        color: #1e293b;
        font-size: 10.5px;
        font-weight: 700;
        padding: 3px 8px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }

    .fr-body {
        padding: 12px;
        display: flex;
        flex-direction: column;
        flex: 1;
    }

    .fr-meta {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 6px;
        font-size: 11px;
        margin-bottom: 6px;
    }

    .fr-cat {
        color: #15803d;
        font-weight: 700;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fr-stock {
        color: #d97706;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .fr-card-title {
        margin: 0 0 3px;
        font-size: 15px;
        font-weight: 700;
        color: #0f172a;
        line-height: 1.3;
    }

    .fr-vendor {
        margin: 0 0 10px;
        font-size: 11.5px;
        color: #64748b;
        overflow: hidden;
        text-overflow: ellipsis;
        white-space: nowrap;
    }

    .fr-price-row {
        display: flex;
        align-items: baseline;
        gap: 4px;
        flex-wrap: wrap;
        margin-top: auto;
        margin-bottom: 10px;
    }

    .fr-price {
        font-size: 15px;
        font-weight: 800;
        color: #134e2b;
    }

    .fr-unit {
        font-size: 11px;
        color: #64748b;
    }

    .fr-old-price {
        font-size: 11px;
        color: #94a3b8;
        text-decoration: line-through;
    }

    .fr-detail-btn {
        display: block;
        width: 100%;
        text-align: center;
        padding: 8px 10px;
        border-radius: 8px;
        background: #134e2b;
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        text-decoration: none;
        cursor: pointer;
        transition: background 0.15s ease;
    }

    .fr-detail-btn:hover {
        background: #0e3a20;
    }

    .fr-empty {
        text-align: center;
        padding: 44px 16px;
        color: #64748b;
        font-size: 14px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        margin-top: 12px;
    }

    .fr-pagination {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        margin-top: 24px;
        font-size: 12.5px;
        color: #64748b;
        flex-wrap: wrap;
    }

    .fr-page-btns {
        display: inline-flex;
        align-items: center;
        gap: 6px;
    }

    .fr-page-btn {
        min-width: 32px;
        height: 32px;
        padding: 0 8px;
        border-radius: 8px;
        border: 1px solid #cbd5e1;
        background: #ffffff;
        color: #334155;
        font-family: inherit;
        font-size: 12.5px;
        font-weight: 600;
        cursor: pointer;
    }

    .fr-page-btn:hover:not(:disabled) {
        border-color: #134e2b;
        color: #134e2b;
    }

    .fr-page-btn.is-active {
        background: #134e2b;
        color: #ffffff;
        border-color: #134e2b;
    }

    .fr-page-btn:disabled {
        opacity: 0.45;
        cursor: not-allowed;
    }

    @media (max-width: 1100px) {
        .fr-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr));
        }
    }

    @media (max-width: 900px) {
        .fr-layout {
            grid-template-columns: 1fr;
        }
        .fr-grid {
            grid-template-columns: repeat(2, minmax(0, 1fr));
        }
    }

    @media (max-width: 540px) {
        .fr-grid {
            grid-template-columns: 1fr;
        }
    }
</style>

<section class="fr-katalog-page">
    <div class="fr-container">

        <!-- Breadcrumb -->
        <div class="fr-breadcrumb">
            <a href="{{ url('/') }}">🏠 Beranda</a>
            <span>›</span>
            <span class="fr-current">Katalog Pakan</span>
        </div>

        <!-- Header & Urutkan -->
        <div class="fr-header">
            <div>
                <h1 class="fr-title">Katalog Pakan Surplus</h1>
                <p class="fr-subtitle">
                    Menampilkan <strong id="fr-shown-count">{{ count($products) }}</strong> dari
                    <strong>{{ count($products) }}</strong> produk pakan ternak
                </p>
            </div>
            <div class="fr-sort-box">
                <span>⇅ Urutkan:</span>
                <select class="fr-sort-select" id="fr-sort-select">
                    <option value="newest">Terbaru Diunggah</option>
                    <option value="asc">Harga Termurah</option>
                    <option value="desc">Harga Termahal</option>
                </select>
            </div>
        </div>

        <!-- Filter Aktif Bar -->
        <div class="fr-active-bar" id="fr-active-bar" style="display:none;">
            <div class="fr-active-tags">
                <span class="fr-filter-label">FILTER AKTIF:</span>
                <span id="fr-filter-chips" style="display:contents;"></span>
            </div>
            <button type="button" class="fr-clear-btn" id="fr-clear-filter-btn">🗑 Hapus Semua Filter</button>
        </div>

        <!-- Layout Grid: Sidebar Kiri + Produk Kanan -->
        <div class="fr-layout">

            <!-- SIDEBAR FILTER -->
            <aside class="fr-sidebar">
                <div class="fr-sidebar-head">
                    <div>
                        <h3>Filter Pakan &amp; Radius</h3>
                        <p>Sesuaikan pencarian dengan kebutuhan ternak Anda</p>
                    </div>
                    <button type="button" class="fr-reset-btn" id="fr-reset-btn">Reset</button>
                </div>

                <!-- Kategori Pakan -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span>❖ Kategori Pakan</span>
                        <span class="fr-badge-count" id="fr-cat-badge" style="display:none;">0 Dipilih</span>
                    </div>
                    <div class="fr-pill-wrap" id="fr-cat-pills">
                        <button type="button" class="fr-pill" data-cat="Ampas">Ampas</button>
                        <button type="button" class="fr-pill" data-cat="Sayur &amp; Buah">Sayur &amp; Buah</button>
                        <button type="button" class="fr-pill" data-cat="Nasi &amp; Dapur">Nasi &amp; Dapur</button>
                        <button type="button" class="fr-pill" data-cat="Campuran">Campuran</button>
                        <button type="button" class="fr-pill" data-cat="Roti Kering">Roti Kering</button>
                    </div>
                </div>

                <!-- Radius Jarak -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span>◎ Radius Jarak Maksimal</span>
                    </div>
                    <p class="fr-helper">Pilih radius dari lokasi Anda (Bandar Lampung)</p>
                    <div class="fr-pill-wrap" id="fr-radius-pills">
                        <button type="button" class="fr-pill" data-radius="lt3">&lt; 3km</button>
                        <button type="button" class="fr-pill" data-radius="5">5km</button>
                        <button type="button" class="fr-pill" data-radius="10">10km</button>
                        <button type="button" class="fr-pill" data-radius="15">15km</button>
                        <button type="button" class="fr-pill" data-radius="gt20">&gt; 20km</button>
                    </div>
                </div>

                <!-- Tipe Biaya -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span>🏷 Tipe Biaya / Status Pakan</span>
                    </div>
                    <div class="fr-pill-wrap" id="fr-biaya-pills">
                        <button type="button" class="fr-pill is-active" data-biaya="Semua">Semua</button>
                        <button type="button" class="fr-pill" data-biaya="Murah">Murah</button>
                        <button type="button" class="fr-pill" data-biaya="Donasi Gratis">Donasi Gratis</button>
                    </div>
                </div>

                <!-- Waktu Siap Ambil -->
                <div class="fr-group">
                    <div class="fr-group-title">
                        <span>🕒 Waktu Siap Ambil</span>
                    </div>
                    <div class="fr-pill-wrap" id="fr-waktu-pills">
                        <button type="button" class="fr-pill is-active" data-waktu="Semua">Semua</button>
                        <button type="button" class="fr-pill" data-waktu="Pagi">Pagi</button>
                        <button type="button" class="fr-pill" data-waktu="Siang">Siang</button>
                        <button type="button" class="fr-pill" data-waktu="Sore">Sore</button>
                    </div>
                </div>

                <button type="button" class="fr-apply-btn" id="fr-apply-btn">
                    ☰ Terapkan Filter ({{ count($products) }} Hasil Ditemukan)
                </button>
            </aside>

            <!-- GRID KARTU PRODUK -->
            <div class="fr-main" id="fr-main-area">
                <div class="fr-grid" id="fr-product-grid">
                    @foreach ($products as $product)
                        <article class="fr-card" data-index="{{ $loop->index }}">
                            <div class="fr-thumb">
                                <img
                                    src="{{ $product['gambar'] }}"
                                    alt="{{ $product['nama'] }}"
                                    onerror="this.onerror=null;this.src='https://placehold.co/400x300/e2e8f0/475569?text={{ urlencode($product['nama']) }}';"
                                >
                                <span class="fr-time-badge">{{ $product['batas'] }}</span>
                            </div>

                            <div class="fr-body">
                                <div class="fr-meta">
                                    <span class="fr-cat">{{ $product['kategori'] }}</span>
                                    <span class="fr-stock">● {{ $product['sisa'] }}</span>
                                </div>

                                <h3 class="fr-card-title">{{ $product['nama'] }}</h3>
                                <p class="fr-vendor">{{ $product['lokasi'] }}</p>

                                <div class="fr-price-row">
                                    <span class="fr-price">{{ $product['harga'] }}</span>
                                    @if ($product['satuan'])
                                        <span class="fr-unit">{{ $product['satuan'] }}</span>
                                    @endif
                                    @if ($product['harga_coret'])
                                        <span class="fr-old-price">{{ $product['harga_coret'] }}</span>
                                    @endif
                                </div>

                                <a href="{{ $product['url'] }}" class="fr-detail-btn">Detail →</a>
                            </div>
                        </article>
                    @endforeach
                </div>

                <div class="fr-empty" id="fr-empty-state" style="display:none;">
                    Tidak ada produk yang cocok dengan filter atau pencarian Anda.
                </div>

                <div class="fr-pagination" id="fr-pagination">
                    <p id="fr-page-info" style="margin:0;">Menampilkan halaman <strong>1</strong> dari <strong>1</strong></p>
                    <div class="fr-page-btns" id="fr-page-btns">
                        <button type="button" class="fr-page-btn" id="fr-prev-page" disabled>‹</button>
                        <button type="button" class="fr-page-btn is-active" data-page="1">1</button>
                        <button type="button" class="fr-page-btn" id="fr-next-page" disabled>›</button>
                    </div>
                </div>
            </div>

        </div>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const products = @json($products);
    const perPage = 12;

    const catMatchers = {
        'Ampas': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('ampas') || p.nama.toLowerCase().includes('dedak'),
        'Sayur & Buah': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('sayur') || (p.kategori + ' ' + p.nama).toLowerCase().includes('buah') || p.nama.toLowerCase().includes('wortel') || p.nama.toLowerCase().includes('sawi') || p.nama.toLowerCase().includes('kangkung') || p.nama.toLowerCase().includes('pepaya'),
        'Nasi & Dapur': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('nasi') || (p.kategori + ' ' + p.nama).toLowerCase().includes('dapur'),
        'Campuran': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('campur'),
        'Roti Kering': p => (p.kategori + ' ' + p.nama).toLowerCase().includes('roti')
    };

    const radiusDefs = {
        lt3:  { label: 'Radius < 3km',  ok: d => d < 3 },
        '5':  { label: 'Radius 5km',    ok: d => d <= 5 },
        '10': { label: 'Radius 10km',   ok: d => d <= 10 },
        '15': { label: 'Radius 15km',   ok: d => d <= 15 },
        gt20: { label: 'Radius > 20km', ok: d => d > 20 }
    };

    const selectedCats = new Set();
    let selectedRadius = null;
    let selectedBiaya = 'Semua';
    let selectedWaktu = 'Semua';
    let searchQuery = '';
    let sortBy = 'newest';
    let currentPage = 1;

    const grid = document.getElementById('fr-product-grid');
    if (!grid) return;

    const cards = Array.from(grid.querySelectorAll('.fr-card'));
    const catPills = Array.from(document.querySelectorAll('#fr-cat-pills .fr-pill'));
    const radiusPills = Array.from(document.querySelectorAll('#fr-radius-pills .fr-pill'));
    const biayaPills = Array.from(document.querySelectorAll('#fr-biaya-pills .fr-pill'));
    const waktuPills = Array.from(document.querySelectorAll('#fr-waktu-pills .fr-pill'));
    const searchInput = document.querySelector('input[name="q"]');

    function getHarga(p) {
        if (typeof p.harga_angka === 'number') return p.harga_angka;
        return parseInt(String(p.harga || '0').replace(/\D/g, ''), 10) || 0;
    }

    function addChip(label, onRemove) {
        const chipsWrap = document.getElementById('fr-filter-chips');
        const chip = document.createElement('span');
        chip.className = 'fr-chip';
        chip.appendChild(document.createTextNode(label));

        const closeBtn = document.createElement('button');
        closeBtn.type = 'button';
        closeBtn.setAttribute('aria-label', 'Hapus filter ' + label);
        closeBtn.textContent = '×';
        closeBtn.addEventListener('click', function (e) {
            e.preventDefault();
            e.stopPropagation();
            onRemove();
            currentPage = 1;
            render();
        });

        chip.appendChild(closeBtn);
        chipsWrap.appendChild(chip);
    }

    function syncPillStates() {
        catPills.forEach(btn => {
            const catName = btn.dataset.cat;
            const active = selectedCats.has(catName);
            btn.classList.toggle('is-active', active);
            btn.textContent = (active ? '✓ ' : '') + catName;
        });

        const badge = document.getElementById('fr-cat-badge');
        if (selectedCats.size > 0) {
            badge.style.display = 'inline-block';
            badge.textContent = selectedCats.size + ' Dipilih';
        } else {
            badge.style.display = 'none';
        }

        radiusPills.forEach(btn => {
            const rKey = btn.dataset.radius;
            const active = selectedRadius === rKey;
            btn.classList.toggle('is-active', active);
            const rawLabel = btn.textContent.replace(/^✓\s*/, '').trim();
            btn.textContent = (active ? '✓ ' : '') + rawLabel;
        });

        biayaPills.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.biaya === selectedBiaya);
        });

        waktuPills.forEach(btn => {
            btn.classList.toggle('is-active', btn.dataset.waktu === selectedWaktu);
        });

        const chipsWrap = document.getElementById('fr-filter-chips');
        chipsWrap.innerHTML = '';

        selectedCats.forEach(cat => {
            addChip(cat, () => selectedCats.delete(cat));
        });
        if (selectedRadius && radiusDefs[selectedRadius]) {
            addChip(radiusDefs[selectedRadius].label, () => { selectedRadius = null; });
        }
        if (selectedBiaya !== 'Semua') {
            addChip('Biaya: ' + selectedBiaya, () => { selectedBiaya = 'Semua'; });
        }
        if (selectedWaktu !== 'Semua') {
            addChip('Waktu: ' + selectedWaktu, () => { selectedWaktu = 'Semua'; });
        }

        const hasAnyFilter = selectedCats.size > 0 || Boolean(selectedRadius) || selectedBiaya !== 'Semua' || selectedWaktu !== 'Semua';
        document.getElementById('fr-active-bar').style.display = hasAnyFilter ? 'flex' : 'none';
    }

    function renderPagination(totalPages) {
        const pageInfo = document.getElementById('fr-page-info');
        const btnsWrap = document.getElementById('fr-page-btns');
        pageInfo.innerHTML = 'Menampilkan halaman <strong>' + currentPage + '</strong> dari <strong>' + Math.max(1, totalPages) + '</strong>';

        btnsWrap.innerHTML = '';

        const prevBtn = document.createElement('button');
        prevBtn.type = 'button';
        prevBtn.className = 'fr-page-btn';
        prevBtn.textContent = '‹';
        prevBtn.disabled = currentPage <= 1;
        prevBtn.addEventListener('click', () => {
            if (currentPage > 1) {
                currentPage--;
                render();
            }
        });
        btnsWrap.appendChild(prevBtn);

        for (let p = 1; p <= Math.max(1, totalPages); p++) {
            const pBtn = document.createElement('button');
            pBtn.type = 'button';
            pBtn.className = 'fr-page-btn' + (p === currentPage ? ' is-active' : '');
            pBtn.textContent = String(p);
            pBtn.addEventListener('click', () => {
                currentPage = p;
                render();
            });
            btnsWrap.appendChild(pBtn);
        }

        const nextBtn = document.createElement('button');
        nextBtn.type = 'button';
        nextBtn.className = 'fr-page-btn';
        nextBtn.textContent = '›';
        nextBtn.disabled = currentPage >= totalPages;
        nextBtn.addEventListener('click', () => {
            if (currentPage < totalPages) {
                currentPage++;
                render();
            }
        });
        btnsWrap.appendChild(nextBtn);
    }

    function render() {
        let filtered = products
            .map((p, idx) => ({ p, idx }))
            .filter(({ p }) => {
                if (selectedCats.size > 0) {
                    const matched = Array.from(selectedCats).some(cat => {
                        const fn = catMatchers[cat];
                        return fn ? fn(p) : (p.kategori || '').toLowerCase().includes(cat.toLowerCase());
                    });
                    if (!matched) return false;
                }

                if (selectedRadius && radiusDefs[selectedRadius]) {
                    const dist = typeof p.jarak_km === 'number' ? p.jarak_km : 5.0;
                    if (!radiusDefs[selectedRadius].ok(dist)) return false;
                }

                const hargaVal = getHarga(p);
                if (selectedBiaya === 'Donasi Gratis' && hargaVal > 0) return false;
                if (selectedBiaya === 'Murah' && hargaVal <= 0) return false;

                if (selectedWaktu !== 'Semua' && (p.waktu_ambil || 'Sore') !== selectedWaktu) {
                    return false;
                }

                if (searchQuery) {
                    const hay = (p.nama + ' ' + p.kategori + ' ' + p.lokasi).toLowerCase();
                    if (!hay.includes(searchQuery)) return false;
                }

                return true;
            });

        if (sortBy === 'asc') {
            filtered.sort((a, b) => getHarga(a.p) - getHarga(b.p));
        } else if (sortBy === 'desc') {
            filtered.sort((a, b) => getHarga(b.p) - getHarga(a.p));
        } else {
            filtered.sort((a, b) => a.idx - b.idx);
        }

        const totalFiltered = filtered.length;
        const totalPages = Math.max(1, Math.ceil(totalFiltered / perPage));
        if (currentPage > totalPages) currentPage = totalPages;

        const start = (currentPage - 1) * perPage;
        const pageItems = filtered.slice(start, start + perPage);
        const pageIndexSet = new Set(pageItems.map(item => item.idx));

        cards.forEach(card => {
            const idx = Number(card.dataset.index);
            card.style.display = pageIndexSet.has(idx) ? '' : 'none';
        });

        pageItems.forEach(item => {
            if (cards[item.idx]) {
                grid.appendChild(cards[item.idx]);
            }
        });

        document.getElementById('fr-shown-count').textContent = String(totalFiltered);
        document.getElementById('fr-apply-btn').textContent = '☰ Terapkan Filter (' + totalFiltered + ' Hasil Ditemukan)';
        document.getElementById('fr-empty-state').style.display = totalFiltered === 0 ? 'block' : 'none';

        syncPillStates();
        renderPagination(totalPages);
    }

    function resetAll() {
        selectedCats.clear();
        selectedRadius = null;
        selectedBiaya = 'Semua';
        selectedWaktu = 'Semua';
        currentPage = 1;
        render();
    }

    catPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const cat = this.dataset.cat;
            if (selectedCats.has(cat)) {
                selectedCats.delete(cat);
            } else {
                selectedCats.add(cat);
            }
            currentPage = 1;
            render();
        });
    });

    radiusPills.forEach(btn => {
        btn.addEventListener('click', function () {
            const r = this.dataset.radius;
            selectedRadius = selectedRadius === r ? null : r;
            currentPage = 1;
            render();
        });
    });

    biayaPills.forEach(btn => {
        btn.addEventListener('click', function () {
            selectedBiaya = this.dataset.biaya;
            currentPage = 1;
            render();
        });
    });

    waktuPills.forEach(btn => {
        btn.addEventListener('click', function () {
            selectedWaktu = this.dataset.waktu;
            currentPage = 1;
            render();
        });
    });

    document.getElementById('fr-reset-btn').addEventListener('click', resetAll);
    document.getElementById('fr-clear-filter-btn').addEventListener('click', resetAll);
    document.getElementById('fr-apply-btn').addEventListener('click', function () {
        render();
        document.getElementById('fr-main-area').scrollIntoView({ behavior: 'smooth', block: 'start' });
    });

    document.getElementById('fr-sort-select').addEventListener('change', function (e) {
        sortBy = e.target.value;
        currentPage = 1;
        render();
    });

    if (searchInput) {
        searchQuery = searchInput.value.trim().toLowerCase();
        searchInput.addEventListener('input', function (e) {
            searchQuery = e.target.value.trim().toLowerCase();
            currentPage = 1;
            render();
        });
        const form = searchInput.closest('form');
        if (form && window.location.pathname.includes('/katalog')) {
            form.addEventListener('submit', function (e) {
                e.preventDefault();
                searchQuery = searchInput.value.trim().toLowerCase();
                currentPage = 1;
                render();
            });
        }
    }

    render();
});
</script>
@endsection