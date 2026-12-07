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
        .tab-btn { background: transparent; border: none; padding: 8px 14px; border-radius: 10px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; display: inline-flex; align-items: center; gap: 8px; text-decoration: none; }
        .tab-btn.active { background: #dcfce7; color: #15803d; }
        .tab-pill { background: #0b4f2c; color: #fff; padding: 2px 8px; border-radius: 999px; font-size: 11px; }

        .prod-cell { display: flex; align-items: center; gap: 12px; }
        .prod-thumb { width: 42px; height: 42px; border-radius: 10px; object-fit: cover; background: #f1f5f9; border: 1px solid #e2e8f0; flex-shrink: 0; }

        .stok-warn { color: #d97706; font-weight: 700; }
        .status.off { background: #f1f5f9; color: #64748b; }

        .aksi-group { display: inline-flex; align-items: center; justify-content: center; gap: 6px; }
        .btn-edit-row { display: inline-flex; align-items: center; justify-content: center; width: 32px; height: 32px; border-radius: 8px; color: #475569; text-decoration: none; font-size: 15px; transition: 0.2s; }
        .btn-edit-row:hover { background: #f1f5f9; color: #0b4f2c; }
        .btn-del-row { background: transparent; border: none; color: #dc2626; width: 32px; height: 32px; border-radius: 8px; cursor: pointer; display: inline-flex; align-items: center; justify-content: center; font-size: 14px; }
        .btn-del-row:hover { background: #fee2e2; }

        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; flex-wrap: wrap; gap: 12px; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Semua produk', 'value' => $totalProduk ?? 0, 'cls' => ''],
        ['label' => 'Aktif ditayangkan', 'value' => $aktifDitayangkan ?? 0, 'cls' => 'kpi-num-green'],
        ['label' => 'Stok menipis', 'value' => $stokMenipis ?? 0, 'cls' => 'kpi-num-amber'],
        ['label' => 'Tidak ditayangkan', 'value' => $tidakDitayangkan ?? 0, 'cls' => ''],
    ];
    $activeTab = $statusFilter ?? 'semua';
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
            <a href="{{ route('admin.produk.index') }}" class="active">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                $ Riwayat Transaksi
                @if (($transaksiMenunggu ?? 0) > 0)
                    <span class="nav-badge">{{ $transaksiMenunggu }}</span>
                @endif
            </a>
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
                <form action="{{ route('admin.produk.index') }}" method="GET" class="admin-search" style="width:240px;">
                    @if ($activeTab !== 'semua')
                        <input type="hidden" name="status" value="{{ $activeTab }}">
                    @endif
                    🔍 <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk atau toko...">
                </form>
                <a href="{{ route('admin.produk.create') }}" class="btn-solid" style="padding:10px 16px; text-decoration:none;">+ Tambah produk</a>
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
                    <a href="{{ route('admin.produk.index', ['status' => 'semua', 'q' => request('q')]) }}" class="tab-btn {{ $activeTab === 'semua' ? 'active' : '' }}">
                        Semua produk <span class="tab-pill">{{ $totalProduk ?? 0 }}</span>
                    </a>
                    <a href="{{ route('admin.produk.index', ['status' => 'aktif', 'q' => request('q')]) }}" class="tab-btn {{ $activeTab === 'aktif' ? 'active' : '' }}">
                        Aktif
                    </a>
                    <a href="{{ route('admin.produk.index', ['status' => 'menipis', 'q' => request('q')]) }}" class="tab-btn {{ $activeTab === 'menipis' ? 'active' : '' }}">
                        Stok menipis
                    </a>
                    <a href="{{ route('admin.produk.index', ['status' => 'tidak_tayang', 'q' => request('q')]) }}" class="tab-btn {{ $activeTab === 'tidak_tayang' ? 'active' : '' }}">
                        Tidak tayang
                    </a>
                </div>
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
                    @forelse ($produks as $p)
                        @php
                            $stokVal = (float) ($p->stok ?? 0);
                            $isAktif = (bool) ($p->is_active ?? false);
                            $stokCls = ($isAktif && $stokVal > 0 && $stokVal <= 5) ? 'stok-warn' : '';

                            if (!$isAktif) {
                                $statusLabel = 'Tidak tayang';
                                $statusCls = 'off';
                            } elseif ($stokVal <= 5) {
                                $statusLabel = 'Hampir Habis';
                                $statusCls = 'menunggu';
                            } else {
                                $statusLabel = 'Aktif';
                                $statusCls = 'selesai';
                            }

                            $namaToko = $p->mitra->nama_toko ?? ($p->link_eksternal ?? 'Mitra FoodRescue');
                            $imgSrc = ($p->gambar && str_starts_with($p->gambar, 'produk/'))
                                ? asset('storage/' . $p->gambar)
                                : asset('images/' . ($p->gambar ?? 'potongan-sayur.jpg'));
                        @endphp
                        <tr>
                            <td>
                                <div class="prod-cell">
                                    <img src="{{ $imgSrc }}"
                                         onerror="this.src='https://placehold.co/100x100/e2e8f0/0b4f2c?text=FR'"
                                         alt="{{ $p->nama_produk }}"
                                         class="prod-thumb">
                                    <div class="trx-name">
                                        <strong>{{ $p->nama_produk }}</strong>
                                        <small>{{ $namaToko }}</small>
                                    </div>
                                </div>
                            </td>
                            <td style="color:#475569;">{{ $p->kategori->nama_kategori ?? 'Umum' }}</td>
                            <td><strong>Rp {{ number_format($p->harga ?? 0, 0, ',', '.') }}</strong></td>
                            <td class="{{ $stokCls }}">{{ rtrim(rtrim(number_format($stokVal, 2, '.', ''), '0'), '.') ?: 0 }} Kg</td>
                            <td><span class="status {{ $statusCls }}">{{ $statusLabel }}</span></td>
                            <td style="text-align:center;">
                                <div class="aksi-group">
                                    <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="btn-edit-row" title="Edit detail produk">✎</a>
                                    <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->nama_produk }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn-del-row" title="Hapus produk">🗑️</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" style="text-align:center; padding:28px; color:#64748b;">
                                Belum ada data produk di database. Klik <strong>+ Tambah produk</strong> untuk menambahkan produk baru.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="table-pager">
                <span>
                    Menampilkan {{ $produks->firstItem() ?? 0 }}–{{ $produks->lastItem() ?? 0 }} dari {{ $produks->total() }} produk
                </span>
                <div>
                    {{ $produks->links() }}
                </div>
            </div>
        </section>
    </main>
</div>
</body>
</html>