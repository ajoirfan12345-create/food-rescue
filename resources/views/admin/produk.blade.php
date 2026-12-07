<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manajemen Produk - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .kpi-num-green { color: #15803d; }
        .kpi-num-amber { color: #d97706; }

        .alert-success-box { background: #dcfce7; border: 1px solid #86efac; color: #15803d; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 18px; display: flex; justify-content: space-between; align-items: center; }

        .tab-bar { display: flex; gap: 10px; margin: 16px 0; flex-wrap: wrap; }
        .tab-btn { background: transparent; border: none; padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; }
        .tab-btn.active { background: #dcfce7; color: #15803d; }
        .tab-pill { background: #0b4f2c; color: #fff; padding: 2px 8px; border-radius: 999px; font-size: 11px; }

        .prod-cell { display: flex; align-items: center; gap: 12px; }
        .prod-thumb { width: 42px; height: 42px; border-radius: 10px; object-fit: cover; background: #f1f5f9; border: 1px solid #e2e8f0; flex-shrink: 0; }

        .stok-warn { color: #d97706; font-weight: 700; }
        .status.off { background: #f1f5f9; color: #64748b; }

        .btn-edit-row { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; color: #475569; text-decoration: none; font-size: 15px; transition: 0.2s; }
        .btn-edit-row:hover { background: #f1f5f9; color: #0b4f2c; }

        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; }
        .pager-group { display: flex; gap: 6px; align-items: center; }
        .pager-btn { background: #fff; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; color: #334155; cursor: pointer; }
        .pager-btn.active { background: #0b4f2c; color: #fff; border-color: #0b4f2c; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Semua produk', 'value' => '102', 'cls' => ''],
        ['label' => 'Aktif ditayangkan', 'value' => '86', 'cls' => 'kpi-num-green'],
        ['label' => 'Stok menipis', 'value' => '12', 'cls' => 'kpi-num-amber'],
        ['label' => 'Tidak ditayangkan', 'value' => '16', 'cls' => ''],
    ];

    $produkList = [
        [
            'nama' => 'Sayuran Sayur Hijau',
            'toko' => 'Toko Sayur Ibu Ida',
            'kategori' => 'Sayur & Buah',
            'harga' => 'Rp 2.000',
            'stok' => '24 Kg',
            'stokCls' => '',
            'status' => 'Aktif',
            'filter' => 'Aktif',
            'cls' => 'selesai',
            'gambar' => 'potongan-sayur.jpg',
        ],
        [
            'nama' => 'Buah Terlalu matang',
            'toko' => 'Toko Buah Pak Somad',
            'kategori' => 'Sayur & Buah',
            'harga' => 'Rp 5.000',
            'stok' => '3 Kg',
            'stokCls' => 'stok-warn',
            'status' => 'Hampir Habis',
            'filter' => 'Stok menipis',
            'cls' => 'menunggu',
            'gambar' => 'pepaya-matang.jpg',
        ],
        [
            'nama' => 'Nasi Campur MBG',
            'toko' => 'Dapur MBG Rajabasa',
            'kategori' => 'Nasi & Sisa Dapur',
            'harga' => 'Rp 2.500',
            'stok' => '18 Kg',
            'stokCls' => '',
            'status' => 'Aktif',
            'filter' => 'Aktif',
            'cls' => 'selesai',
            'gambar' => 'nasi-sisa.jpg',
        ],
        [
            'nama' => 'Ampas Kelapa',
            'toko' => 'Penggilingan Sejahtera',
            'kategori' => 'Ampas Kelapa',
            'harga' => 'Rp 2.000',
            'stok' => '0 Kg',
            'stokCls' => '',
            'status' => 'Tidak tayang',
            'filter' => 'Tidak tayang',
            'cls' => 'off',
            'gambar' => 'ampas-tahu.jpg',
        ],
    ];

    if (session('produk_baru')) {
        array_unshift($produkList, session('produk_baru'));
    }
@endphp

<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ url('/') }}" class="admin-brand" style="text-decoration:none; color:inherit;">
            <div class="admin-logo">
                <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue" style="width:24px; height:24px; object-fit:contain;">
            </div>
            <div><strong>FoodRescue</strong><small>Admin dashboard</small></div>
        </a>

        <div class="admin-nav-label">MENU UTAMA</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/dashboard') }}">▦ Ringkasan</a>
            <a href="{{ url('/admin/produk') }}" class="active">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">$ Riwayat Transaksi <span class="nav-badge">8</span></a>
        </nav>

        <div class="admin-nav-label">PENGELOLAAN</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/laporan') }}">📊 Laporan &amp; Analitik</a>
            <a href="{{ url('/admin/pengguna') }}">👥 Kelola Pengguna</a>
        </nav>

        <div class="admin-user">
            <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}</div>
            <div><strong>{{ auth()->user()->name ?? 'Admin FoodRescue' }}</strong><small>Administrator</small></div>
            <span class="chev">⇅</span>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 10px;">
            @csrf
            <button type="submit" style="width: 100%; padding: 10px 12px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 10px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                🚪 Keluar
            </button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <div class="admin-crumb">FoodRescue / Katalog</div>
                <h1 class="admin-title">Manajemen produk</h1>
            </div>
            <div class="admin-top-actions">
                <label class="admin-search" style="width:240px;">
                    🔍 <input type="text" id="search-prod" placeholder="Cari nama produk atau toko...">
                </label>
                <a href="{{ url('/admin/produk/tambah') }}" class="btn-solid" style="padding:10px 16px; text-decoration:none;">+ Tambah produk</a>
            </div>
        </div>

        <div class="admin-sub">
            <span>Kelola katalog, stok, harga, dan visibilitas produk aplikasi.</span>
        </div>

        @if (session('success'))
            <div class="alert-success-box" id="alert-box">
                <span>✅ {{ session('success') }}</span>
                <button type="button" onclick="document.getElementById('alert-box').remove()" style="background:none; border:none; font-weight:700; color:#15803d; cursor:pointer;">✕</button>
            </div>
        @endif

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top"><span>{{ $k['label'] }}</span></div>
                    <div class="stat-body" style="margin-top:8px;">
                        <span class="stat-value {{ $k['cls'] }}">{{ $k['value'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head" style="margin-bottom:4px;">
                <div class="tab-bar" style="margin:0;">
                    <button type="button" class="tab-btn active" onclick="filterProduk('semua', this)">Semua produk <span class="tab-pill">102</span></button>
                    <button type="button" class="tab-btn" onclick="filterProduk('Aktif', this)">Aktif</button>
                    <button type="button" class="tab-btn" onclick="filterProduk('Stok menipis', this)">Stok menipis</button>
                    <button type="button" class="tab-btn" onclick="filterProduk('Tidak tayang', this)">Tidak tayang</button>
                </div>
                <button type="button" class="btn-outline" style="padding:8px 14px;">🎛 Filter</button>
            </div>

            <table class="trx-table" id="prod-table" style="margin-top:14px;">
                <thead>
                    <tr>
                        <th>PRODUK</th>
                        <th>KATEGORI</th>
                        <th>HARGA</th>
                        <th>STOK</th>
                        <th>STATUS</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($produkList as $p)
                        <tr data-filter="{{ $p['filter'] }}">
                            <td>
                                <div class="prod-cell">
                                    <img src="{{ asset('images/' . $p['gambar']) }}"
                                         onerror="this.src='https://placehold.co/100x100/e2e8f0/0b4f2c?text=FR'"
                                         alt="{{ $p['nama'] }}"
                                         class="prod-thumb">
                                    <div class="trx-name">
                                        <strong>{{ $p['nama'] }}</strong>
                                        <small>{{ $p['toko'] }}</small>
                                    </div>
                                </div>
                            </td>
                            <td style="color:#475569;">{{ $p['kategori'] }}</td>
                            <td><strong>{{ $p['harga'] }}</strong></td>
                            <td class="{{ $p['stokCls'] }}">{{ $p['stok'] }}</td>
                            <td><span class="status {{ $p['cls'] }}">{{ $p['status'] }}</span></td>
                            <td style="text-align:center;">
                              <a href="{{ url('/admin/produk/' . $loop->iteration . '/edit') }}" class="btn-edit-row" title="Edit produk">✎</a>
                            </td>   
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="table-pager">
                <span>Menampilkan 1–{{ count($produkList) }} dari 102 produk</span>
                <div class="pager-group">
                    <button type="button" class="pager-btn">Sebelumnya</button>
                    <button type="button" class="pager-btn active">1</button>
                    <button type="button" class="pager-btn">2</button>
                    <button type="button" class="pager-btn">3</button>
                    <button type="button" class="pager-btn">Berikutnya</button>
                </div>
            </div>
        </section>
    </main>
</div>

<script>
    function filterProduk(kategori, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#prod-table tbody tr').forEach(tr => {
            tr.style.display = (kategori === 'semua' || tr.dataset.filter === kategori) ? '' : 'none';
        });
    }

    document.getElementById('search-prod').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#prod-table tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>