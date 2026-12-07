<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kelola Pengguna - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .tab-bar { display: flex; gap: 18px; border-bottom: 1px solid #e2e8f0; margin: 18px 0; }
        .tab-btn { background: transparent; border: none; border-bottom: 2.5px solid transparent; padding: 10px 4px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; text-decoration: none; }
        .tab-btn.active { color: #0b4f2c; border-bottom-color: #0b4f2c; }
        .tab-count { background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 999px; font-size: 11px; }
        .tab-btn.active .tab-count { background: #fef3c7; color: #b45309; }

        .alert-success-box { background: #dcfce7; border: 1px solid #86efac; color: #15803d; padding: 12px 16px; border-radius: 12px; font-size: 13px; font-weight: 600; margin-bottom: 18px; }

        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-badge-init { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; flex-shrink: 0; }
        .init-green { background: #dcfce7; color: #15803d; }
        .init-blue { background: #dbeafe; color: #1d4ed8; }

        .role-pill { padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; display: inline-block; }
        .role-penjual { background: #dcfce7; color: #15803d; }
        .role-pembeli { background: #dbeafe; color: #1d4ed8; }

        .btn-del-row { background: transparent; border: none; color: #dc2626; font-size: 16px; cursor: pointer; padding: 6px; border-radius: 8px; }
        .btn-del-row:hover { background: #fee2e2; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total pengguna', 'value' => $totalPengguna ?? 0, 'sub' => 'Akun mobile & mitra', 'icon' => '👥', 'icoBg' => '#dcfce7'],
        ['label' => 'Mitra / Penjual', 'value' => $totalMitra ?? 0, 'sub' => ($mitraAktif ?? 0) . ' mitra aktif', 'icon' => '🏪', 'icoBg' => '#dcfce7'],
        ['label' => 'Pembeli (User)', 'value' => $totalPembeli ?? 0, 'sub' => 'Pengguna aplikasi', 'icon' => '🛍️', 'icoBg' => '#dbeafe'],
        ['label' => 'Pesanan menunggu', 'value' => $transaksiMenunggu ?? 0, 'sub' => 'Perlu diproses', 'icon' => '📦', 'icoBg' => '#fef3c7'],
    ];
    $activeRole = $roleFilter ?? 'semua';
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
            <a href="{{ route('admin.produk.index') }}">▣ Manajemen Produk</a>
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
            <a href="{{ url('/admin/pengguna') }}" class="active">👥 Kelola Pengguna</a>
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
                <div class="admin-crumb">FoodRescue / Pengelolaan</div>
                <h1 class="admin-title">Kelola Pengguna</h1>
            </div>
            <div class="admin-top-actions">
                <form action="{{ url('/admin/pengguna') }}" method="GET" class="admin-search" style="width:250px;">
                    @if ($activeRole !== 'semua')
                        <input type="hidden" name="role" value="{{ $activeRole }}">
                    @endif
                    🔍 <input type="text" name="q" value="{{ $search ?? '' }}" placeholder="Cari nama, toko, atau email...">
                </form>
            </div>
        </div>

        <div class="admin-sub">
            <span>Data akun pembeli dan mitra penyedia langsung dari database aplikasi.</span>
            <span class="admin-date">📅 {{ now()->format('d M Y') }} ⌄</span>
        </div>

        @if (session('success'))
            <div class="alert-success-box">
                ✅ {{ session('success') }}
            </div>
        @endif

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top">
                        <span>{{ $k['label'] }}</span>
                        <span class="stat-icon" style="background:{{ $k['icoBg'] }};">{{ $k['icon'] }}</span>
                    </div>
                    <div class="stat-body">
                        <span class="stat-value">{{ $k['value'] }}</span>
                        <span style="font-size:12px; color:#64748b;">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Daftar pengguna &amp; mitra</h2>
                    <p>Sinkron dengan tabel pengguna dan mitra di database.</p>
                </div>
            </div>

            <div class="tab-bar">
                <a href="{{ url('/admin/pengguna?role=semua') }}" class="tab-btn {{ $activeRole === 'semua' ? 'active' : '' }}">
                    Semua <span class="tab-count">{{ $totalPengguna ?? 0 }}</span>
                </a>
                <a href="{{ url('/admin/pengguna?role=mitra') }}" class="tab-btn {{ $activeRole === 'mitra' ? 'active' : '' }}">
                    Mitra / Penjual <span class="tab-count">{{ $totalMitra ?? 0 }}</span>
                </a>
                <a href="{{ url('/admin/pengguna?role=pembeli') }}" class="tab-btn {{ $activeRole === 'pembeli' ? 'active' : '' }}">
                    Pembeli <span class="tab-count">{{ $totalPembeli ?? 0 }}</span>
                </a>
            </div>

            <table class="trx-table">
                <thead>
                    <tr>
                        <th>PENGGUNA / MITRA</th>
                        <th>TIPE AKUN</th>
                        <th>KONTAK / EMAIL</th>
                        <th>AKTIVITAS</th>
                        <th>STATUS</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($mitras as $m)
                        @php
                            $init = strtoupper(substr($m->nama_toko ?? 'MT', 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="user-badge-init init-green">{{ $init }}</span>
                                    <div class="trx-name">
                                        <strong>{{ $m->nama_toko }}</strong>
                                        <small>{{ $m->alamat ?? 'Bandar Lampung' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-pill role-penjual">Mitra</span></td>
                            <td style="color:#475569;">{{ $m->no_hp ?? '-' }}</td>
                            <td style="color:#64748b;">{{ $m->produks_count ?? 0 }} produk</td>
                            <td>
                                <span class="status {{ ($m->is_active ?? true) ? 'selesai' : 'menunggu' }}">
                                    {{ ($m->is_active ?? true) ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td style="text-align:center;">
                                <form action="{{ route('admin.mitra.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus mitra {{ $m->nama_toko }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del-row" title="Hapus mitra">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @foreach ($users as $u)
                        @php
                            $init = strtoupper(substr($u->name ?? 'US', 0, 2));
                        @endphp
                        <tr>
                            <td>
                                <div class="user-cell">
                                    <span class="user-badge-init init-blue">{{ $init }}</span>
                                    <div class="trx-name">
                                        <strong>{{ $u->name }}</strong>
                                        <small>Bergabung {{ $u->created_at ? $u->created_at->format('d M Y') : '-' }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-pill role-pembeli">Pembeli</span></td>
                            <td style="color:#475569;">{{ $u->email }}</td>
                            <td style="color:#64748b;">{{ $u->transaksis_count ?? 0 }} transaksi</td>
                            <td><span class="status selesai">Aktif</span></td>
                            <td style="text-align:center;">
                                <form action="{{ route('admin.pengguna.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus akun {{ $u->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn-del-row" title="Hapus pengguna">🗑️</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach

                    @if ($mitras->isEmpty() && $users->isEmpty())
                        <tr>
                            <td colspan="6" style="text-align:center; padding:28px; color:#64748b;">
                                Belum ada data pengguna atau mitra di database.
                            </td>
                        </tr>
                    @endif
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>