<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laporan &amp; Analitik - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .chart-wrap { display: flex; align-items: flex-end; justify-content: space-between; height: 210px; gap: 12px; padding-top: 20px; }
        .chart-col { flex: 1; height: 100%; display: flex; flex-direction: column; align-items: center; justify-content: flex-end; }
        .chart-bar { width: 100%; max-width: 28px; border-radius: 8px 8px 4px 4px; transition: height 0.3s ease; }
        .chart-lbl { font-size: 11px; color: #64748b; margin-top: 8px; }
        .status-row { margin-bottom: 16px; }
        .status-row-head { display: flex; justify-content: space-between; font-size: 13px; font-weight: 600; margin-bottom: 6px; }
        .insight-box { background: #ecfdf5; color: #15803d; padding: 12px 14px; border-radius: 10px; font-size: 12px; font-weight: 600; margin-top: 18px; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total transaksi', 'value' => $totalTransaksi, 'sub' => 'Seluruh pesanan masuk'],
        ['label' => 'Total pendapatan', 'value' => $totalPendapatanFormatted, 'sub' => 'Transaksi non-batal'],
        ['label' => 'Produk terselamatkan', 'value' => $totalKgTerselamatkan . ' Kg', 'sub' => 'Total pangan diselamatkan'],
        ['label' => 'Mitra aktif', 'value' => $mitraAktif, 'sub' => 'Mitra penyedia terdaftar'],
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
            <a href="{{ url('/admin/produk') }}">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">
                $ Riwayat Transaksi
                @if ($transaksiMenunggu > 0)
                    <span class="nav-badge">{{ $transaksiMenunggu }}</span>
                @endif
            </a>
        </nav>

        <div class="admin-nav-label">PENGELOLAAN</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/laporan') }}" class="active">📊 Laporan &amp; Analitik</a>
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
                <div class="admin-crumb">FoodRescue / Pengelolaan</div>
                <h1 class="admin-title">Laporan &amp; Analitik</h1>
            </div>
            <div class="admin-top-actions">
                <span class="admin-date">📅 {{ now()->subDays(7)->format('d M') }}–{{ now()->format('d M Y') }} ⌄</span>
                <button type="button" onclick="window.print()" class="btn-solid" style="padding:10px 16px;">⬇ Unduh laporan</button>
            </div>
        </div>

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top"><span>{{ $k['label'] }}</span></div>
                    <div class="stat-body" style="flex-direction:column; align-items:flex-start; gap:6px; margin-top:8px;">
                        <span class="stat-value">{{ $k['value'] }}</span>
                        <span class="stat-trend">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="admin-grid" style="margin-bottom:20px;">
            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Tren transaksi</h2>
                        <p>Aktivitas pesanan 8 hari terakhir</p>
                    </div>
                    <span class="admin-date">8 hari terakhir ⌄</span>
                </div>
                <div class="chart-wrap">
                    @foreach ($bars as $b)
                        <div class="chart-col" title="{{ $b['tgl'] }}: {{ $b['jumlah'] }} transaksi">
                            <div class="chart-bar" style="height:{{ $b['h'] }}; background:{{ $b['bg'] }};"></div>
                            <span class="chart-lbl">{{ $b['tgl'] }}</span>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="admin-card">
                <div class="card-head">
                    <div>
                        <h2>Status pesanan</h2>
                        <p>Ringkasan semua transaksi</p>
                    </div>
                </div>

                <div class="status-row">
                    <div class="status-row-head"><span>Selesai</span><span>{{ $selesaiCount }} · {{ $selesaiPersen }}%</span></div>
                    <div class="progress-track"><div class="progress-fill" style="width:{{ $selesaiPersen }}%; background:#15803d;"></div></div>
                </div>
                <div class="status-row">
                    <div class="status-row-head"><span>Menunggu &amp; Siap Diambil</span><span>{{ $menungguCount }} · {{ $menungguPersen }}%</span></div>
                    <div class="progress-track"><div class="progress-fill" style="width:{{ $menungguPersen }}%; background:#eab308;"></div></div>
                </div>
                <div class="status-row">
                    <div class="status-row-head"><span>Dibatalkan</span><span>{{ $dibatalkanCount }} · {{ $dibatalkanPersen }}%</span></div>
                    <div class="progress-track"><div class="progress-fill" style="width:{{ $dibatalkanPersen }}%; background:#ef4444;"></div></div>
                </div>

                <div class="insight-box">📈 Data terhubung langsung ke database aplikasi mobile</div>
            </section>
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Produk paling diminati</h2>
                    <p>Berdasarkan jumlah terjual dari database</p>
                </div>
                <a href="{{ url('/katalog') }}" class="btn-outline">Lihat semua →</a>
            </div>
            <table class="trx-table">
                <thead>
                    <tr><th>PRODUK</th><th>KATEGORI</th><th>TERJUAL</th><th>PENDAPATAN</th></tr>
                </thead>
                <tbody>
                    @forelse ($produkTerlaris as $item)
                        @php
                            $namaProduk = is_array($item)
                                ? ($item['nama'] ?? $item['nama_produk'] ?? '-')
                                : ($item->nama_produk ?? $item->nama ?? '-');

                            $kategoriNama = is_array($item)
                                ? (is_array($item['kategori'] ?? null)
                                    ? ($item['kategori']['nama_kategori'] ?? '-')
                                    : ($item['kategori'] ?? '-'))
                                : (is_object($item->kategori ?? null)
                                    ? ($item->kategori->nama_kategori ?? '-')
                                    : ($item->kategori ?? '-'));

                            $terjualVal = is_array($item)
                                ? ($item['terjual'] ?? $item['total_terjual'] ?? 0)
                                : ($item->terjual ?? $item->total_terjual ?? 0);

                            $pendapatanRaw = is_array($item)
                                ? ($item['pendapatan'] ?? $item['total_pendapatan'] ?? 0)
                                : ($item->pendapatan ?? $item->total_pendapatan ?? 0);

                            $pendapatanFormatted = is_numeric($pendapatanRaw)
                                ? 'Rp ' . number_format((float) $pendapatanRaw, 0, ',', '.')
                                : $pendapatanRaw;
                        @endphp
                        <tr>
                            <td><strong>{{ $namaProduk }}</strong></td>
                            <td>{{ $kategoriNama }}</td>
                            <td>{{ $terjualVal }}</td>
                            <td><strong>{{ $pendapatanFormatted }}</strong></td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" style="text-align: center; padding: 24px; color: #6b7280;">
                                Belum ada data penjualan produk.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </section>
    </main>
</div>
</body>
</html>