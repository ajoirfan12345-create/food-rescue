@extends('layout')

@section('title', ($produk?->nama_produk ?? 'Detail Produk') . ' - FoodRescue')

@section('content')
@php
    $namaProduk = $produk?->nama_produk ?? 'Produk Pakan';
    $kategoriNama = $produk?->kategori?->nama_kategori ?? 'Pakan Surplus';
    $namaToko = $produk?->mitra?->nama_toko ?? ($produk?->link_eksternal ?? 'Mitra FoodRescue');
    $alamatToko = $produk?->mitra?->alamat ?? 'Bandar Lampung';
    $stokVal = !is_null($produk) ? (float) ($produk->stok ?? 0) : 0;
    $stokLabel = 'Sisa ' . (rtrim(rtrim(number_format($stokVal, 1, ',', '.'), '0'), ',') ?: 0) . ' kg';
    $hargaLabel = !is_null($produk) ? ('Rp' . number_format($produk->harga ?? 0, 0, ',', '.') . '/kg') : 'Rp0/kg';

    $jamMulai = (!empty($produk?->mulai_pengambilan)) ? substr($produk->mulai_pengambilan, 0, 5) : null;
    $jamBatas = (!empty($produk?->batas_pengambilan)) ? substr($produk->batas_pengambilan, 0, 5) : null;
    if ($jamMulai && $jamBatas) {
        $jadwalLabel = $jamMulai . ' - ' . $jamBatas . ' WIB Hari ini';
    } elseif ($jamBatas) {
        $jadwalLabel = 'Ambil s/d ' . $jamBatas . ' WIB Hari ini';
    } else {
        $jadwalLabel = 'Sesuai jadwal toko hari ini';
    }

    $imgUtama = (!empty($produk?->gambar) && str_starts_with($produk->gambar, 'produk/'))
        ? asset('storage/' . $produk->gambar)
        : asset('images/' . ($produk?->gambar ?? 'potongan-sayur.jpg'));

    $deskripsiBahan = $produk?->deskripsi ?: (
        $namaProduk . ' dari ' . $namaToko . ' yang tersedia untuk diambil langsung sesuai jadwal. Pastikan memeriksa kondisi bahan saat pengambilan dan sesuaikan dengan kebutuhan ternak.'
    );

    $kodeProduk = !is_null($produk?->id_produk) ? ('ID: FR-' . str_pad($produk->id_produk, 4, '0', STR_PAD_LEFT)) : 'ID: FR-0000';

    $serupaItems = \App\Models\Produk::with(['kategori', 'mitra'])
        ->where('is_active', true)
        ->when(!is_null($produk?->id_produk), function ($q) use ($produk) {
            $q->where('id_produk', '!=', $produk->id_produk);
        })
        ->latest('id_produk')
        ->take(5)
        ->get();
@endphp

<style>
    .detail-wrap {
        max-width: 1180px;
        margin: 0 auto;
        padding: 22px 24px 56px;
        background: #ffffff;
    }
    .detail-crumb {
        display: flex;
        align-items: center;
        gap: 6px;
        font-size: 11.5px;
        color: #6b7280;
        margin-bottom: 18px;
        flex-wrap: wrap;
    }
    .detail-crumb a {
        color: #374151;
        text-decoration: none;
    }
    .detail-crumb a:hover {
        color: #134E2B;
    }
    .detail-top-grid {
        display: grid;
        grid-template-columns: 1.02fr 0.98fr;
        gap: 28px;
        align-items: start;
    }

    /* Kolom Kiri */
    .main-photo-box {
        position: relative;
        border-radius: 14px;
        overflow: hidden;
        background: #f3f4f6;
        border: 1px solid #e5e7eb;
        aspect-ratio: 1 / 1;
        max-height: 450px;
        width: 100%;
    }
    .main-photo-box img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .surplus-badge {
        position: absolute;
        top: 12px;
        left: 12px;
        background: rgba(255, 255, 255, 0.95);
        color: #134E2B;
        font-size: 11px;
        font-weight: 700;
        padding: 4px 10px;
        border-radius: 999px;
        box-shadow: 0 2px 6px rgba(0, 0, 0, 0.08);
    }
    .thumb-row {
        display: grid;
        grid-template-columns: repeat(4, 1fr);
        gap: 10px;
        margin-top: 10px;
    }
    .thumb-btn {
        border: 1.5px solid #e5e7eb;
        border-radius: 8px;
        overflow: hidden;
        padding: 0;
        background: #fff;
        height: 74px;
        cursor: pointer;
    }
    .thumb-btn.active {
        border-color: #134E2B;
    }
    .thumb-btn img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        display: block;
    }
    .quick-perks {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 10px;
        margin-top: 12px;
    }
    .perk-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        padding: 10px 12px;
        font-size: 11.5px;
        display: flex;
        align-items: center;
        gap: 10px;
    }
    .perk-box strong {
        display: block;
        color: #111827;
        font-size: 12px;
    }
    .perk-box span {
        color: #6b7280;
        font-size: 11px;
    }

    /* Kolom Kanan */
    .meta-head-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 10px;
        margin-bottom: 6px;
    }
    .cat-pill-green {
        background: #dcfce7;
        color: #15803d;
        font-size: 11px;
        font-weight: 700;
        padding: 3px 10px;
        border-radius: 999px;
    }
    .code-id {
        font-size: 11px;
        color: #9ca3af;
        font-weight: 600;
    }
    .product-h1 {
        font-size: 30px;
        font-weight: 800;
        color: #111827;
        margin: 0 0 8px;
        line-height: 1.2;
    }
    .ternak-tags {
        display: flex;
        align-items: center;
        gap: 6px;
        flex-wrap: wrap;
        margin-bottom: 14px;
        font-size: 10.5px;
        color: #6b7280;
    }
    .ternak-tag {
        background: #f0fdf4;
        color: #15803d;
        border: 1px solid #bbf7d0;
        padding: 2px 8px;
        border-radius: 999px;
        font-weight: 600;
    }

    .panel-box {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }
    .price-label-sm {
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.4px;
        color: #6b7280;
        text-transform: uppercase;
        margin-bottom: 2px;
    }
    .price-big {
        font-size: 26px;
        font-weight: 800;
        color: #134E2B;
    }
    .stok-badge-amber {
        background: #fef3c7;
        color: #b45309;
        font-size: 11px;
        font-weight: 700;
        padding: 2px 9px;
        border-radius: 999px;
    }
    .schedule-line {
        display: flex;
        gap: 10px;
        align-items: flex-start;
        font-size: 12px;
        margin-top: 10px;
    }
    .schedule-line strong {
        display: block;
        color: #111827;
        font-size: 12px;
    }
    .schedule-line span {
        color: #6b7280;
        font-size: 11px;
    }
    .mitra-box {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 10px;
    }
    .mitra-avatar {
        width: 38px;
        height: 38px;
        border-radius: 9px;
        background: #134E2B;
        color: #ffffff;
        font-weight: 800;
        font-size: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
    .mitra-footer-meta {
        margin-top: 10px;
        padding-top: 8px;
        border-top: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        font-size: 11px;
        color: #6b7280;
    }
    .btn-pesan-app {
        width: 100%;
        background: #134E2B;
        color: #ffffff;
        border: none;
        border-radius: 10px;
        padding: 13px 18px;
        font-size: 13.5px;
        font-weight: 700;
        cursor: pointer;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        text-decoration: none;
    }
    .btn-pesan-app:hover {
        background: #0e3b20;
    }
    .app-sub-note {
        text-align: center;
        font-size: 11px;
        color: #6b7280;
        margin-top: 7px;
        line-height: 1.45;
    }
    .app-sub-note a {
        color: #134E2B;
        font-weight: 700;
        text-decoration: underline;
    }

    /* Deskripsi & Rincian Pengambilan */
    .desc-section {
        margin-top: 38px;
        border-top: 1px solid #e5e7eb;
        padding-top: 16px;
    }
    .desc-tab-active {
        display: inline-block;
        font-size: 13px;
        font-weight: 700;
        color: #134E2B;
        border-bottom: 2px solid #134E2B;
        padding-bottom: 8px;
        margin-bottom: 18px;
    }
    .desc-grid {
        display: grid;
        grid-template-columns: 1.25fr 0.75fr;
        gap: 24px;
        align-items: start;
    }
    .rincian-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        padding: 16px 18px;
    }
    .rincian-row {
        display: flex;
        justify-content: space-between;
        gap: 12px;
        padding: 8px 0;
        border-bottom: 1px solid #f1f5f9;
        font-size: 11.5px;
    }
    .rincian-row:last-child {
        border-bottom: none;
    }
    .rincian-row span {
        color: #64748b;
    }
    .rincian-row strong {
        color: #0f172a;
        text-align: right;
    }

    /* Pakan Serupa */
    .similar-section {
        margin-top: 44px;
    }
    .similar-head {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        margin-bottom: 16px;
    }
    .similar-grid {
        display: grid;
        grid-template-columns: repeat(5, 1fr);
        gap: 14px;
    }
    .sim-card {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        border-radius: 12px;
        overflow: hidden;
        display: flex;
        flex-direction: column;
    }
    .sim-img-wrap {
        position: relative;
        height: 120px;
        background: #f3f4f6;
    }
    .sim-img-wrap img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }
    .sim-time {
        position: absolute;
        top: 8px;
        right: 8px;
        background: rgba(255, 255, 255, 0.94);
        color: #111827;
        font-size: 9.5px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
    }
    .sim-body {
        padding: 10px 12px 12px;
        display: flex;
        flex-direction: column;
        flex-grow: 1;
    }
    .sim-btn {
        margin-top: auto;
        display: block;
        text-align: center;
        background: #134E2B;
        color: #ffffff;
        font-size: 11.5px;
        font-weight: 600;
        padding: 6px 0;
        border-radius: 999px;
        text-decoration: none;
    }

    @media (max-width: 960px) {
        .detail-top-grid, .desc-grid {
            grid-template-columns: 1fr;
        }
        .similar-grid {
            grid-template-columns: repeat(2, 1fr);
        }
    }
</style>

<div class="detail-wrap">
    <div class="detail-crumb">
        <a href="{{ url('/') }}">🏠 Beranda</a>
        <span>›</span>
        <a href="{{ url('/katalog') }}">Katalog Pakan</a>
        <span>›</span>
        <span>{{ $kategoriNama }}</span>
        <span>›</span>
        <strong style="color:#111827;">{{ $namaProduk }}</strong>
    </div>

    <div class="detail-top-grid">
        <div>
            <div class="main-photo-box">
                <img id="main-detail-img"
                     src="{{ $imgUtama }}"
                     alt="{{ $namaProduk }}"
                     onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                <span class="surplus-badge">🌿 Surplus Hari Ini</span>
            </div>

            <div class="thumb-row">
                <button type="button" class="thumb-btn active" onclick="gantiFoto('{{ $imgUtama }}', this)">
                    <img src="{{ $imgUtama }}" alt="{{ $namaProduk }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                </button>
                <button type="button" class="thumb-btn" onclick="gantiFoto('{{ $imgUtama }}', this)">
                    <img src="{{ $imgUtama }}" alt="{{ $namaProduk }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                </button>
                <button type="button" class="thumb-btn" onclick="gantiFoto('{{ $imgUtama }}', this)">
                    <img src="{{ $imgUtama }}" alt="{{ $namaProduk }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                </button>
                <button type="button" class="thumb-btn" onclick="gantiFoto('{{ $imgUtama }}', this)">
                    <img src="{{ $imgUtama }}" alt="{{ $namaProduk }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                </button>
            </div>

            <div class="quick-perks">
                <div class="perk-box">
                    <span>🕒</span>
                    <div>
                        <strong>Ambil Hari Ini</strong>
                        <span>Langsung di Lokasi</span>
                    </div>
                </div>
                <div class="perk-box">
                    <span>🛍️</span>
                    <div>
                        <strong>Bawa Wadah</strong>
                        <span>Sendiri</span>
                    </div>
                </div>
            </div>
        </div>

        <div>
            <div class="meta-head-row">
                <span class="cat-pill-green">🌿 {{ $kategoriNama }}</span>
                <span class="code-id">{{ $kodeProduk }}</span>
            </div>

            <h1 class="product-h1">{{ $namaProduk }}</h1>

            <div class="ternak-tags">
                <span>COCOK UNTUK:</span>
                <span class="ternak-tag">Kambing</span>
                <span class="ternak-tag">Sapi</span>
                <span class="ternak-tag">Kelinci</span>
            </div>

            <div class="panel-box">
                <div class="price-label-sm">HARGA PAKAN SURPLUS</div>
                <div class="price-big">{{ $hargaLabel }}</div>
            </div>

            <div class="panel-box">
                <div style="display:flex; justify-content:space-between; align-items:center;">
                    <strong style="font-size:12.5px; color:#111827;">Ketersediaan Stok</strong>
                    <span class="stok-badge-amber">● {{ $stokLabel }}</span>
                </div>

                <div class="schedule-line">
                    <span>🕒</span>
                    <div>
                        <strong>Jadwal Ambil Langsung</strong>
                        <span>{{ $jadwalLabel }}</span>
                    </div>
                </div>

                <div class="schedule-line">
                    <span>⏳</span>
                    <div>
                        <strong>Batas Kualitas Terbaik</strong>
                        <span>Olah dalam 1–2 hari setelah pengambilan</span>
                    </div>
                </div>
            </div>

            <div class="panel-box">
                <div class="mitra-box">
                    <div style="display:flex; align-items:center; gap:10px;">
                        <div class="mitra-avatar">{{ strtoupper(substr($namaToko, 0, 2)) }}</div>
                        <div>
                            <div style="font-size:10px; font-weight:700; color:#15803d; text-transform:uppercase;">{{ $kategoriNama }}</div>
                            <strong style="font-size:13.5px; color:#111827;">{{ $namaToko }}</strong>
                            <div style="font-size:11px; color:#6b7280;">📍 {{ $alamatToko }}</div>
                        </div>
                    </div>
                </div>
                <div class="mitra-footer-meta">
                    <span style="color:#15803d; font-weight:600;">✓ Mitra FoodRescue</span>
                    <span>Lokasi pengambilan sesuai toko</span>
                </div>
            </div>

            <a href="{{ url('/#unduh-app') }}" class="btn-pesan-app">
                ⬇ Pesan di Aplikasi
            </a>
            <div class="app-sub-note">
                Pemesanan dilakukan di aplikasi FoodRescue.<br>
                Belum punya aplikasi? <a href="{{ url('/#unduh-app') }}">Unduh APK</a>
            </div>
        </div>
    </div>

    <section class="desc-section">
        <div class="desc-tab-active">Deskripsi Pakan</div>

        <div class="desc-grid">
            <div>
                <h3 style="font-size:15px; font-weight:800; color:#111827; margin-bottom:8px;">Tentang Bahan Ini</h3>
                <p style="font-size:13px; line-height:1.65; color:#374151; margin:0;">
                    {{ $deskripsiBahan }}
                </p>
            </div>

            <div class="rincian-card">
                <h4 style="font-size:13px; font-weight:800; color:#111827; margin:0 0 10px;">Rincian Pengambilan</h4>
                <div class="rincian-row">
                    <span>Jenis Bahan</span>
                    <strong>{{ $namaProduk }}</strong>
                </div>
                <div class="rincian-row">
                    <span>Stok Tersedia</span>
                    <strong>{{ $stokLabel }}</strong>
                </div>
                <div class="rincian-row">
                    <span>Cocok Untuk</span>
                    <strong>Kambing • Sapi • Kelinci</strong>
                </div>
                <div class="rincian-row">
                    <span>Perlu Diolah</span>
                    <strong>Dicuci dan dipotong</strong>
                </div>
                <div class="rincian-row">
                    <span>Waktu Ambil</span>
                    <strong>{{ $jadwalLabel }}</strong>
                </div>
                <div class="rincian-row">
                    <span>Metode Ambil</span>
                    <strong>Ambil sendiri &amp; bayar tunai</strong>
                </div>
            </div>
        </div>
    </section>

    <section class="similar-section">
        <div class="similar-head">
            <div>
                <h3 style="font-size:18px; font-weight:800; color:#111827; margin:0 0 3px;">Pakan Serupa untuk Diselamatkan</h3>
                <p style="font-size:11.5px; color:#6b7280; margin:0;">Pakan surplus aktif lainnya dari database FoodRescue.</p>
            </div>
            <a href="{{ url('/katalog') }}" style="font-size:11.5px; font-weight:700; color:#134E2B; text-decoration:none;">Lihat Semua Pakan →</a>
        </div>

        @if ($serupaItems->count() > 0)
            <div class="similar-grid">
                @foreach ($serupaItems as $sim)
                    @php
                        $simImg = (!empty($sim->gambar) && str_starts_with($sim->gambar, 'produk/'))
                            ? asset('storage/' . $sim->gambar)
                            : asset('images/' . ($sim->gambar ?? 'potongan-sayur.jpg'));
                        $simStok = (float) ($sim->stok ?? 0);
                        $simToko = $sim->mitra->nama_toko ?? ($sim->link_eksternal ?? 'Mitra FoodRescue');
                        $simBatas = $sim->batas_pengambilan ? ('Ambil s/d ' . substr($sim->batas_pengambilan, 0, 5)) : 'Ambil hari ini';
                    @endphp
                    <article class="sim-card">
                        <div class="sim-img-wrap">
                            <img src="{{ $simImg }}" alt="{{ $sim->nama_produk }}" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                            <span class="sim-time">{{ $simBatas }}</span>
                        </div>
                        <div class="sim-body">
                            <div style="display:flex; justify-content:space-between; font-size:9.5px; font-weight:700; margin-bottom:4px;">
                                <span style="color:#15803d;">{{ strtoupper($sim->kategori->nama_kategori ?? 'PAKAN SURPLUS') }}</span>
                                <span style="color:#d97706;">Sisa {{ rtrim(rtrim(number_format($simStok, 1, ',', '.'), '0'), ',') ?: 0 }} kg</span>
                            </div>
                            <strong style="font-size:12.5px; color:#111827; margin-bottom:2px;">{{ $sim->nama_produk }}</strong>
                            <div style="font-size:10.5px; color:#6b7280; margin-bottom:8px;">📍 {{ $simToko }}</div>
                            <div style="font-size:13px; font-weight:800; color:#111827; margin-bottom:8px;">Rp{{ number_format($sim->harga ?? 0, 0, ',', '.') }}/kg</div>
                            <a href="{{ url('/produk/' . $sim->id_produk) }}" class="sim-btn">Detail →</a>
                        </div>
                    </article>
                @endforeach
            </div>
        @else
            <div style="padding:20px; background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px; font-size:12.5px; color:#64748b;">
                Belum ada produk lain di database saat ini.
            </div>
        @endif
    </section>
</div>

<script>
    function gantiFoto(src, btn) {
        const mainImg = document.getElementById('main-detail-img');
        if (mainImg) {
            mainImg.src = src;
        }
        document.querySelectorAll('.thumb-btn').forEach(b => b.classList.remove('active'));
        if (btn) {
            btn.classList.add('active');
        }
    }
</script>
@endsection