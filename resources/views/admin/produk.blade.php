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
        .admin-topbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: nowrap;
        }
        .topbar-right {
            display: flex;
            flex-direction: row;
            align-items: center;
            justify-content: flex-end;
            gap: 12px;
            flex-wrap: nowrap;
            width: auto;
            flex-shrink: 0;
        }
        .top-search {
            position: relative;
            display: flex;
            align-items: center;
            margin: 0;
            width: auto;
        }
        .top-search svg {
            position: absolute;
            left: 13px;
            width: 15px;
            height: 15px;
            color: #94a3b8;
            pointer-events: none;
        }
        .top-search input {
            width: 240px;
            height: 38px;
            padding: 0 14px 0 36px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            font-family: inherit;
            font-size: 13px;
            color: #0f172a;
            outline: none;
            box-sizing: border-box;
        }
        .top-search input:focus { border-color: #0b4f2c; }

        .btn-tambah-produk {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
            height: 38px;
            padding: 0 16px;
            background: #0b4f2c;
            color: #ffffff !important;
            border: none;
            border-radius: 10px;
            font-family: inherit;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none !important;
            white-space: nowrap;
            width: auto;
            flex-shrink: 0;
            cursor: pointer;
            transition: background 0.15s ease;
        }
        .btn-tambah-produk:hover {
            background: #083b20;
            text-decoration: none !important;
        }

        .kpi-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .kpi-card {
            background: #ffffff;
            border: 1px solid #edf2f7;
            border-radius: 14px;
            padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .kpi-label { font-size: 12.5px; color: #64748b; font-weight: 500; margin-bottom: 10px; }
        .kpi-value { font-size: 26px; font-weight: 700; line-height: 1.1; color: #0f172a; }
        .kpi-value.green { color: #15803d; }
        .kpi-value.amber { color: #d97706; }

        .card-toolbar {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 12px;
            flex-wrap: wrap;
            margin-bottom: 18px;
        }
        .tab-group { display: flex; align-items: center; gap: 8px; flex-wrap: wrap; }
        .tab-item {
            padding: 7px 14px;
            border-radius: 10px;
            font-size: 13px;
            font-weight: 500;
            color: #64748b;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.15s ease;
        }
        .tab-item:hover { color: #0f172a; background: #f8fafc; }
        .tab-item.active {
            background: #dcfce7;
            color: #14532d;
            font-weight: 600;
        }
        .tab-badge {
            background: #0b4f2c;
            color: #ffffff;
            font-size: 11px;
            font-weight: 700;
            padding: 2px 8px;
            border-radius: 999px;
        }

        .filter-box { position: relative; display: inline-flex; align-items: center; }
        .filter-box svg { position: absolute; left: 12px; width: 14px; height: 14px; color: #475569; pointer-events: none; }
        .filter-select {
            padding: 8px 14px 8px 34px;
            border: 1px solid #e2e8f0;
            border-radius: 10px;
            background: #ffffff;
            font-family: inherit;
            font-size: 13px;
            font-weight: 500;
            color: #334155;
            cursor: pointer;
            outline: none;
        }
        .filter-select:hover { border-color: #cbd5e1; }

        .figma-table { width: 100%; border-collapse: collapse; font-size: 13px; }
        .figma-table th {
            text-align: left;
            padding: 12px 16px;
            font-size: 11px;
            font-weight: 700;
            letter-spacing: 0.04em;
            color: #64748b;
            text-transform: uppercase;
            background: #f8fafc;
            border-top: 1px solid #f1f5f9;
            border-bottom: 1px solid #f1f5f9;
        }
        .figma-table td {
            padding: 14px 16px;
            border-bottom: 1px solid #f1f5f9;
            vertical-align: middle;
            color: #334155;
        }
        .figma-table tr:hover td { background: #fafcfb; }

        .prod-info { display: flex; align-items: center; gap: 12px; }
        .prod-img {
            width: 44px;
            height: 44px;
            border-radius: 10px;
            object-fit: cover;
            border: 1px solid #e2e8f0;
            flex-shrink: 0;
        }
        .prod-name { font-weight: 600; color: #0f172a; font-size: 13.5px; line-height: 1.3; }
        .prod-shop { font-size: 12px; color: #64748b; margin-top: 2px; }

        .stok-normal { font-weight: 500; color: #334155; }
        .stok-low { font-weight: 600; color: #d97706; }

        .pill-aktif {
            display: inline-block;
            background: #dcfce7;
            color: #15803d;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }
        .pill-hampir {
            display: inline-block;
            background: #fef3c7;
            color: #b45309;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }
        .pill-nonaktif {
            display: inline-block;
            background: #f1f5f9;
            color: #64748b;
            font-size: 11.5px;
            font-weight: 600;
            padding: 4px 12px;
            border-radius: 999px;
        }

        .aksi-group { display: inline-flex; align-items: center; gap: 8px; }
        .icon-btn {
            width: 30px;
            height: 30px;
            border-radius: 8px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border: 1px solid transparent;
            background: transparent;
            cursor: pointer;
            text-decoration: none;
            transition: background 0.15s ease;
        }
        .icon-btn.edit { color: #15803d; }
        .icon-btn.edit:hover { background: #dcfce7; }
        .icon-btn.del { color: #dc2626; }
        .icon-btn.del:hover { background: #fee2e2; }

        .table-footer {
            display: flex;
            align-items: center;
            justify-content: space-between;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 18px;
            font-size: 12.5px;
            color: #64748b;
        }
        .pager { display: flex; align-items: center; gap: 6px; }
        .page-btn {
            padding: 6px 12px;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            background: #ffffff;
            color: #334155;
            font-size: 12.5px;
            font-weight: 500;
            text-decoration: none;
        }
        .page-btn:hover { background: #f8fafc; }
        .page-btn.active { background: #0b4f2c; border-color: #0b4f2c; color: #ffffff; font-weight: 600; }
        .page-btn.disabled { opacity: 0.45; pointer-events: none; }

        .alert-ok {
            background: #dcfce7;
            border: 1px solid #bbf7d0;
            color: #15803d;
            padding: 12px 16px;
            border-radius: 12px;
            font-size: 13px;
            font-weight: 500;
            margin-bottom: 16px;
        }

        @media (max-width: 960px) {
            .admin-topbar { flex-wrap: wrap; }
            .topbar-right { width: 100%; flex-wrap: wrap; justify-content: flex-start; }
            .kpi-grid { grid-template-columns: repeat(2, 1fr); }
            .top-search input { width: 200px; }
        }
    </style>
</head>
<body class="admin-body">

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
            <div class="topbar-right">
                <form method="GET" action="{{ route('admin.produk.index') }}" class="top-search">
                    <input type="hidden" name="status" value="{{ $statusFilter ?? 'semua' }}">
                    @if (request()->filled('kategori'))
                        <input type="hidden" name="kategori" value="{{ request('kategori') }}">
                    @endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="11" cy="11" r="8"></circle>
                        <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                    </svg>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari nama produk atau toko...">
                </form>
                <a href="{{ route('admin.produk.create') }}" class="btn-tambah-produk">+ Tambah produk</a>
            </div>
        </div>

        <div class="admin-sub">
            <span>Kelola katalog, stok, harga, dan visibilitas produk aplikasi.</span>
        </div>

        @if (session('success'))
            <div class="alert-ok">✅ {{ session('success') }}</div>
        @endif

        <div class="kpi-grid">
            <div class="kpi-card">
                <div class="kpi-label">Semua produk</div>
                <div class="kpi-value">{{ $totalProduk ?? 0 }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Aktif ditayangkan</div>
                <div class="kpi-value green">{{ $aktifDitayangkan ?? 0 }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Stok menipis</div>
                <div class="kpi-value amber">{{ $stokMenipis ?? 0 }}</div>
            </div>
            <div class="kpi-card">
                <div class="kpi-label">Tidak ditayangkan</div>
                <div class="kpi-value">{{ $tidakDitayangkan ?? 0 }}</div>
            </div>
        </div>

        <section class="admin-card">
            <div class="card-toolbar">
                <div class="tab-group">
                    <a href="{{ route('admin.produk.index', array_filter(['status' => 'semua', 'kategori' => request('kategori'), 'q' => request('q')])) }}"
                       class="tab-item {{ ($statusFilter ?? 'semua') === 'semua' ? 'active' : '' }}">
                        Semua produk
                        @if (($statusFilter ?? 'semua') === 'semua')
                            <span class="tab-badge">{{ $totalProduk ?? 0 }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.produk.index', array_filter(['status' => 'aktif', 'kategori' => request('kategori'), 'q' => request('q')])) }}"
                       class="tab-item {{ ($statusFilter ?? '') === 'aktif' ? 'active' : '' }}">
                        Aktif
                        @if (($statusFilter ?? '') === 'aktif')
                            <span class="tab-badge">{{ $aktifDitayangkan ?? 0 }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.produk.index', array_filter(['status' => 'menipis', 'kategori' => request('kategori'), 'q' => request('q')])) }}"
                       class="tab-item {{ ($statusFilter ?? '') === 'menipis' ? 'active' : '' }}">
                        Stok menipis
                        @if (($statusFilter ?? '') === 'menipis')
                            <span class="tab-badge">{{ $stokMenipis ?? 0 }}</span>
                        @endif
                    </a>
                    <a href="{{ route('admin.produk.index', array_filter(['status' => 'tidak_tayang', 'kategori' => request('kategori'), 'q' => request('q')])) }}"
                       class="tab-item {{ ($statusFilter ?? '') === 'tidak_tayang' ? 'active' : '' }}">
                        Tidak tayang
                        @if (($statusFilter ?? '') === 'tidak_tayang')
                            <span class="tab-badge">{{ $tidakDitayangkan ?? 0 }}</span>
                        @endif
                    </a>
                </div>

                <form method="GET" action="{{ route('admin.produk.index') }}" class="filter-box">
                    <input type="hidden" name="status" value="{{ $statusFilter ?? 'semua' }}">
                    @if (request()->filled('q'))
                        <input type="hidden" name="q" value="{{ request('q') }}">
                    @endif
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <line x1="4" y1="6" x2="20" y2="6"></line>
                        <line x1="7" y1="12" x2="17" y2="12"></line>
                        <line x1="10" y1="18" x2="14" y2="18"></line>
                    </svg>
                    <select name="kategori" class="filter-select" onchange="this.form.submit()">
                        <option value="">Filter</option>
                        @forelse ($kategoris as $kat)
                            <option value="{{ $kat->id_kategori }}" {{ (string) request('kategori') === (string) $kat->id_kategori ? 'selected' : '' }}>
                                {{ $kat->nama_kategori }}
                            </option>
                        @empty
                        @endforelse
                    </select>
                </form>
            </div>

            <div style="overflow-x:auto;">
                <table class="figma-table">
                    <thead>
                        <tr>
                            <th>PRODUK</th>
                            <th>KATEGORI</th>
                            <th>HARGA</th>
                            <th>STOK</th>
                            <th>STATUS</th>
                            <th>AKSI</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($produks as $p)
                            @php
                                $toko = $p->mitra->nama_toko ?? ($p->link_eksternal ?? 'Mitra FoodRescue');
                                $stokVal = (float) ($p->stok ?? 0);
                                $stokText = rtrim(rtrim(number_format($stokVal, 1, ',', '.'), '0'), ',') ?: '0';

                                $namaKategori = $p->kategori->nama_kategori ?? null;
                                if (!empty($p->kategori_ids)) {
                                    $ids = is_array($p->kategori_ids) ? $p->kategori_ids : json_decode($p->kategori_ids, true);
                                    if (is_array($ids) && count($ids) > 0) {
                                        $matched = $kategoris->whereIn('id_kategori', $ids)->pluck('nama_kategori')->toArray();
                                        if (count($matched) > 0) {
                                            $namaKategori = implode(', ', $matched);
                                        }
                                    }
                                }
                            @endphp
                            <tr>
                                <td>
                                    <div class="prod-info">
                                        <img src="{{ $p->foto_utama_url }}" alt="{{ $p->nama_produk }}" class="prod-img" onerror="this.src='{{ asset('images/potongan-sayur.jpg') }}'">
                                        <div>
                                            <div class="prod-name">{{ $p->nama_produk }}</div>
                                            <div class="prod-shop">{{ $toko }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $namaKategori ?? '-' }}</td>
                                <td>
                                    <strong style="color:#0f172a;">Rp {{ number_format($p->harga ?? 0, 0, ',', '.') }}</strong>
                                </td>
                                <td>
                                    @if ($stokVal > 0 && $stokVal <= 5)
                                        <span class="stok-low">{{ $stokText }} Kg</span>
                                    @else
                                        <span class="stok-normal">{{ $stokText }} Kg</span>
                                    @endif
                                </td>
                                <td>
                                    @if (!$p->is_active || $stokVal <= 0)
                                        <span class="pill-nonaktif">Tidak tayang</span>
                                    @elseif ($stokVal <= 5)
                                        <span class="pill-hampir">Hampir Habis</span>
                                    @else
                                        <span class="pill-aktif">Aktif</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="aksi-group">
                                        <a href="{{ route('admin.produk.edit', $p->id_produk) }}" class="icon-btn edit" title="Edit produk">
                                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                <path d="M12 20h9"></path>
                                                <path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"></path>
                                            </svg>
                                        </a>
                                        <form action="{{ route('admin.produk.destroy', $p->id_produk) }}" method="POST" onsubmit="return confirm('Hapus produk {{ $p->nama_produk }}?')" style="display:inline;">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="icon-btn del" title="Hapus produk">
                                                <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                                                    <polyline points="3 6 5 6 21 6"></polyline>
                                                    <path d="M19 6l-1 14a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2L5 6"></path>
                                                    <path d="M10 11v6"></path>
                                                    <path d="M14 11v6"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" style="text-align:center; padding:32px; color:#64748b;">
                                    Belum ada produk yang sesuai filter.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="table-footer">
                <div>Menampilkan {{ $produks->count() }} dari {{ $produks->total() }} produk.</div>

                @if ($produks->lastPage() > 1)
                    <div class="pager">
                        <a href="{{ $produks->previousPageUrl() ?: '#' }}" class="page-btn {{ $produks->onFirstPage() ? 'disabled' : '' }}">Sebelumnya</a>
                        @for ($page = 1; $page <= $produks->lastPage(); $page++)
                            <a href="{{ $produks->url($page) }}" class="page-btn {{ $produks->currentPage() === $page ? 'active' : '' }}">{{ $page }}</a>
                        @endfor
                        <a href="{{ $produks->nextPageUrl() ?: '#' }}" class="page-btn {{ !$produks->hasMorePages() ? 'disabled' : '' }}">Berikutnya</a>
                    </div>
                @endif
            </div>
        </section>
    </main>
</div>

</body>
</html>