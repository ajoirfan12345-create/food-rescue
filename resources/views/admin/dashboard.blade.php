<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Admin - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
</head>
<body class="admin-body">
@php
    $stats = [
        [
            'label' => 'Total produk aktif',
            'value' => $produkAktif,
            'trend' => 'Dari ' . $totalProduk . ' total menu',
            'icon'  => '📦',
            'cls'   => ''
        ],
        [
            'label' => 'Transaksi hari ini',
            'value' => $transaksiHariIni,
            'trend' => $transaksiMenunggu . ' menunggu pickup',
            'icon'  => '🛍️',
            'cls'   => 'blue'
        ],
        [
            'label' => 'Nilai transaksi',
            'value' => $nilaiTransaksiFormatted,
            'trend' => 'Total pesanan aktif',
            'icon'  => '👛',
            'cls'   => ''
        ],
    ];

    $statusMap = [
        'menunggu'     => ['label' => 'Menunggu',     'cls' => 'menunggu'],
        'siap_diambil' => ['label' => 'Siap diambil', 'cls' => 'siap'],
        'selesai'      => ['label' => 'Selesai',      'cls' => 'selesai'],
        'dibatalkan'   => ['label' => 'Dibatalkan',   'cls' => 'menunggu'],
    ];

    $persenAktif = $totalProduk > 0 ? round(($produkAktif / $totalProduk) * 100) : 0;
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
            <a href="{{ url('/admin/dashboard') }}" class="active">▦ Ringkasan</a>
            <a href="{{ url('/admin/produk/tambah') }}">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                $ Riwayat Transaksi
                @if ($transaksiMenunggu > 0)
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
                <div class="admin-crumb">FoodRescue / Dashboard</div>
                <h1 class="admin-title">Selamat pagi, {{ auth()->user()->name ?? 'Admin' }} 👋</h1>
            </div>
            <div class="admin-top-actions">
                <label class="admin-search">
                    🔍 <input type="text" id="admin-search" placeholder="Cari produk atau transaksi...">
                    <kbd>⌘ K</kbd>
                </label>
                <button type="button" class="admin-bell" aria-label="Notifikasi">🔔</button>
            </div>
        </div>

        <div class="admin-sub">
            <span>Pantau aktivitas katalog dan pesanan aplikasi hari ini.</span>
            <span class="admin-date">📅 {{ now()->format('d M Y') }} ⌄</span>
        </div>

        <div class="admin-stats">
            @foreach ($stats as $s)
                <div class="admin-card">
                    <div class="stat-top"><span>{{ $s['label'] }}</span><span class="stat-icon {{ $s['cls'] }}">{{ $s['icon'] }}</span></div>
                    <div class="stat-body">
                        <span class="stat-value">{{ $s['value'] }}</span>
                        <span class="stat-trend">{{ $s['trend'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-grid">
            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Transaksi terbaru</h2>
                        <p>Aktivitas pesanan dari aplikasi</p>
                    </div>
                    <a href="{{ url('/admin/transaksi') }}" class="btn-outline">Lihat semua →</a>
                </div>
                <table class="trx-table" id="trx-table">
                    <thead>
                        <tr><th>ID PESANAN</th><th>PELANGGAN</th><th>TOTAL</th><th>STATUS</th><th>WAKTU</th></tr>
                    </thead>
                    <tbody>
                        @forelse ($transaksiTerbaru as $t)
                            @php
                                $st = $statusMap[$t->status] ?? ['label' => ucfirst($t->status), 'cls' => 'menunggu'];
                            @endphp
                            <tr>
                                <td class="trx-id">{{ $t->kode_pesanan }}</td>
                                <td class="trx-name">
                                    <strong>{{ $t->user->name ?? 'Pelanggan' }}</strong>
                                    <small>{{ $t->produk->nama_produk ?? 'Produk dihapus' }} ({{ $t->jumlah_kg }} kg)</small>
                                </td>
                                <td>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</td>
                                <td><span class="status {{ $st['cls'] }}">{{ $st['label'] }}</span></td>
                                <td class="trx-time">{{ $t->created_at ? $t->created_at->format('H:i') : '-' }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" style="text-align: center; padding: 24px; color: #6b7280;">
                                    Belum ada transaksi masuk dari aplikasi mobile.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </section>

            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Katalog produk</h2>
                        <p>Kelola ketersediaan menu</p>
                    </div>
                    <span style="color:var(--a-muted)">•••</span>
                </div>

                <div class="cat-progress">
                    <div class="cat-progress-row"><span>Produk aktif</span><strong>{{ $produkAktif }} / {{ $totalProduk }}</strong></div>
                    <div class="progress-track"><div class="progress-fill" id="cat-progress-fill" data-width="{{ $persenAktif }}"></div></div>
                    <small>{{ $produkNonaktif }} produk sedang dinonaktifkan</small>
                </div>

                <div class="cat-item">
                    <span class="cat-ico">✅</span>
                    <div><strong>Tersedia</strong><small>Produk tayang di aplikasi</small></div>
                    <span class="cat-num">{{ $produkTersedia }}</span>
                </div>
                <div class="cat-item">
                    <span class="cat-ico warn">⚠️</span>
                    <div><strong>Stok menipis</strong><small>Sisa kurang dari 5 item</small></div>
                    <span class="cat-num">{{ $stokMenipis }}</span>
                </div>
                <div class="cat-item">
                    <span class="cat-ico off">🚫</span>
                    <div><strong>Tidak tayang</strong><small>Produk disembunyikan</small></div>
                    <span class="cat-num">{{ $produkNonaktif }}</span>
                </div>

                <div class="card-actions">
                    <a href="{{ url('/admin/produk/tambah') }}" class="btn-solid" style="text-align:center; text-decoration:none;">+ Tambah produk baru</a>
                    <a href="{{ url('/admin/produk/tambah') }}" class="btn-outline" style="padding:12px">✎ Kelola semua produk</a>
                </div>
            </section>
        </div>

        <div class="admin-bottom">
            <div class="impact">
                <span class="ico">🍃</span>
                <div>
                    <strong>Dampak penyelamatan terus bertumbuh</strong>
                    <small>Hari ini, {{ $kgDiselamatkan ?? 0 }} kg makanan berhasil diselamatkan dari potensi terbuang.</small>
                </div>
                <a href="{{ url('/admin/laporan') }}">Lihat laporan →</a>
            </div>
            <div class="sync">
                <span class="ico">🔄</span>
                <div><strong>Sinkronisasi katalog</strong><small>Terhubung langsung ke database</small></div>
            </div>
        </div>
    </main>
</div>

<script>
    const bar = document.getElementById('cat-progress-fill');
    if (bar) bar.style.width = bar.dataset.width + '%';

    document.getElementById('admin-search').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#trx-table tbody tr').forEach(function (tr) {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>