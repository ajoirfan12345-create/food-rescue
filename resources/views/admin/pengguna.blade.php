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
        .tab-btn { background: transparent; border: none; border-bottom: 2.5px solid transparent; padding: 10px 4px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; }
        .tab-btn.active { color: #0b4f2c; border-bottom-color: #0b4f2c; }
        .tab-count { background: #f1f5f9; color: #475569; padding: 2px 8px; border-radius: 999px; font-size: 11px; }
        .tab-btn.active .tab-count { background: #fef3c7; color: #b45309; }

        .user-cell { display: flex; align-items: center; gap: 12px; }
        .user-badge-init { width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; flex-shrink: 0; }
        .init-green { background: #dcfce7; color: #15803d; }
        .init-blue { background: #dbeafe; color: #1d4ed8; }
        .init-amber { background: #fef3c7; color: #b45309; }
        .init-slate { background: #f1f5f9; color: #475569; }

        .role-pill { padding: 4px 10px; border-radius: 999px; font-size: 11px; font-weight: 600; display: inline-block; }
        .role-penjual { background: #dcfce7; color: #15803d; }
        .role-pembeli { background: #dbeafe; color: #1d4ed8; }

        .btn-del-row { background: transparent; border: none; color: #dc2626; font-size: 16px; cursor: pointer; padding: 6px; border-radius: 8px; }
        .btn-del-row:hover { background: #fee2e2; }

        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; }
        .pager-group { display: flex; gap: 6px; }
        .pager-btn { background: #fff; border: 1px solid #e2e8f0; width: 32px; height: 32px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; }
        .pager-btn.active { background: #0b4f2c; color: #fff; border-color: #0b4f2c; }

        .danger-banner { margin-top: 20px; background: #fffbeb; border: 1px solid #fde68a; border-radius: 14px; padding: 16px 20px; display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .danger-info { display: flex; align-items: center; gap: 12px; }
        .danger-ico { width: 38px; height: 38px; border-radius: 10px; background: #fef3c7; color: #b45309; display: flex; align-items: center; justify-content: center; font-size: 18px; flex-shrink: 0; }
        .danger-info strong { display: block; font-size: 13px; color: #92400e; }
        .danger-info small { font-size: 12px; color: #b45309; }
        .btn-danger-solid { background: #dc2626; color: #fff; border: none; padding: 10px 16px; border-radius: 10px; font-size: 13px; font-weight: 600; cursor: pointer; display: inline-flex; align-items: center; gap: 6px; white-space: nowrap; }
        .btn-danger-solid:hover { background: #b91c1c; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } .danger-banner { flex-direction: column; align-items: flex-start; } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total pengguna', 'value' => '1.284', 'sub' => '↑ 6,2% bulan ini', 'subCls' => 'stat-trend', 'icon' => '👥', 'icoBg' => '#dcfce7'],
        ['label' => 'Penjual aktif', 'value' => '186', 'sub' => '14 tidak aktif', 'subCls' => '', 'icon' => '🏪', 'icoBg' => '#dcfce7'],
        ['label' => 'Pembeli aktif', 'value' => '1.098', 'sub' => '32 tidak aktif', 'subCls' => '', 'icon' => '🛍️', 'icoBg' => '#dbeafe'],
        ['label' => 'Akun tidak aktif', 'value' => '46', 'sub' => '30+ hari tidak aktif', 'subCls' => '', 'subStyle' => 'color:#d97706; font-weight:600;', 'icon' => '👤', 'icoBg' => '#fef3c7'],
    ];

    $pengguna = [
        ['init' => 'SM', 'initCls' => 'init-green', 'nama' => 'Toko Sayur Ibu Ida', 'gabung' => 'Bergabung 12 Mei 2025', 'tipe' => 'Penjual', 'roleCls' => 'role-penjual', 'email' => 'idapertiwi@email.com', 'aktif' => '8 bulan lalu', 'status' => 'Tidak aktif'],
        ['init' => 'AP', 'initCls' => 'init-blue', 'nama' => 'Agus Prasetyo', 'gabung' => 'Bergabung 3 Agu 2025', 'tipe' => 'Pembeli', 'roleCls' => 'role-pembeli', 'email' => 'agus.prasetyo@email.com', 'aktif' => '6 bulan lalu', 'status' => 'Tidak aktif'],
        ['init' => 'RN', 'initCls' => 'init-amber', 'nama' => 'RM Rina Nurhayati', 'gabung' => 'Bergabung 20 Jan 2025', 'tipe' => 'Penjual', 'roleCls' => 'role-penjual', 'email' => 'rina.nurhayati@email.com', 'aktif' => '5 bulan lalu', 'status' => 'Tidak aktif'],
        ['init' => 'FW', 'initCls' => 'init-slate', 'nama' => 'Fajar Wicaksono', 'gabung' => 'Bergabung 4 Jun 2025', 'tipe' => 'Pembeli', 'roleCls' => 'role-pembeli', 'email' => 'fajar.wicaksono@email.com', 'aktif' => '4 bulan lalu', 'status' => 'Tidak aktif'],
    ];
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
            <a href="{{ url('/admin/produk/tambah') }}">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">$ Riwayat Transaksi <span class="nav-badge">8</span></a>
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
                <label class="admin-search" style="width:250px;">
                    🔍 <input type="text" id="search-user" placeholder="Cari nama atau email...">
                </label>
                <button type="button" class="admin-bell" aria-label="Notifikasi">🔔</button>
            </div>
        </div>

        <div class="admin-sub">
            <span>Pantau akun penjual dan pembeli, lalu tindak lanjuti akun yang sudah tidak aktif.</span>
            <span class="admin-date">📅 {{ now()->format('d M Y') }} ⌄</span>
        </div>

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top">
                        <span>{{ $k['label'] }}</span>
                        <span class="stat-icon" style="background:{{ $k['icoBg'] }};">{{ $k['icon'] }}</span>
                    </div>
                    <div class="stat-body">
                        <span class="stat-value">{{ $k['value'] }}</span>
                        <span class="{{ $k['subCls'] }}" style="{{ $k['subStyle'] ?? 'font-size:12px; color:#64748b;' }}">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Daftar pengguna</h2>
                    <p>Tinjau aktivitas akun sebelum menghapus pengguna.</p>
                </div>
                <button type="button" onclick="window.print()" class="btn-outline" style="padding:8px 14px;">⬇ Ekspor data</button>
            </div>

            <div class="tab-bar">
                <button type="button" class="tab-btn" onclick="filterUser('semua', this)">Semua pengguna <span class="tab-count">1.284</span></button>
                <button type="button" class="tab-btn" onclick="filterUser('Penjual', this)">Penjual <span class="tab-count">186</span></button>
                <button type="button" class="tab-btn" onclick="filterUser('Pembeli', this)">Pembeli <span class="tab-count">1.098</span></button>
                <button type="button" class="tab-btn active" onclick="filterUser('Tidak aktif', this)">Tidak aktif <span class="tab-count">46</span></button>
            </div>

            <table class="trx-table" id="user-table">
                <thead>
                    <tr>
                        <th>PENGGUNA</th>
                        <th>TIPE AKUN</th>
                        <th>EMAIL</th>
                        <th>AKTIVITAS TERAKHIR</th>
                        <th>STATUS</th>
                        <th style="text-align:center;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($pengguna as $u)
                        <tr data-tipe="{{ $u['tipe'] }}" data-status="{{ $u['status'] }}">
                            <td>
                                <div class="user-cell">
                                    <span class="user-badge-init {{ $u['initCls'] }}">{{ $u['init'] }}</span>
                                    <div class="trx-name">
                                        <strong>{{ $u['nama'] }}</strong>
                                        <small>{{ $u['gabung'] }}</small>
                                    </div>
                                </div>
                            </td>
                            <td><span class="role-pill {{ $u['roleCls'] }}">{{ $u['tipe'] }}</span></td>
                            <td style="color:#475569;">{{ $u['email'] }}</td>
                            <td style="color:#64748b;">{{ $u['aktif'] }}</td>
                            <td><span class="status menunggu">{{ $u['status'] }}</span></td>
                            <td style="text-align:center;">
                                <button type="button" class="btn-del-row" title="Hapus akun" onclick="if(confirm('Hapus akun {{ $u['nama'] }}?')) this.closest('tr').remove();">🗑️</button>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>

            <div class="table-pager">
                <span>Menampilkan 4 dari 46 akun tidak aktif</span>
                <div class="pager-group">
                    <button type="button" class="pager-btn">‹</button>
                    <button type="button" class="pager-btn active">1</button>
                    <button type="button" class="pager-btn">2</button>
                    <button type="button" class="pager-btn">›</button>
                </div>
            </div>
        </section>

        <div class="danger-banner">
            <div class="danger-info">
                <div class="danger-ico">🛡️</div>
                <div>
                    <strong>Pastikan sebelum menghapus akun</strong>
                    <small>Penghapusan akun bersifat permanen. Periksa aktivitas dan riwayat transaksi pengguna sebelum melanjutkan.</small>
                </div>
            </div>
            <button type="button" class="btn-danger-solid" onclick="alert('Pilih atau centang akun terlebih dahulu untuk penghapusan massal.')">
                🗑️ Hapus akun terpilih
            </button>
        </div>
    </main>
</div>

<script>
    function filterUser(kategori, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#user-table tbody tr').forEach(tr => {
            if (kategori === 'semua' || kategori === 'Tidak aktif') {
                tr.style.display = '';
            } else {
                tr.style.display = (tr.dataset.tipe === kategori) ? '' : 'none';
            }
        });
    }

    document.getElementById('search-user').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#user-table tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>