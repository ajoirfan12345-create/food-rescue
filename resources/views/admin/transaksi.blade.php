<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Riwayat Transaksi - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .stats-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 20px; }
        .tab-bar { display: flex; gap: 8px; margin: 16px 0; flex-wrap: wrap; }
        .tab-btn { background: transparent; border: none; padding: 7px 14px; border-radius: 8px; font-size: 13px; font-weight: 600; color: #64748b; cursor: pointer; }
        .tab-btn.active { background: #dcfce7; color: #15803d; }
        .status.batal { background: #fee2e2; color: #dc2626; }
        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; }
        .pager-group { display: flex; gap: 6px; }
        .pager-btn { background: #fff; border: 1px solid #e2e8f0; padding: 6px 12px; border-radius: 8px; font-size: 12px; font-weight: 600; cursor: pointer; text-decoration: none; color: inherit; }
        .pager-btn.active { background: #0b4f2c; color: #fff; border-color: #0b4f2c; }
        .pager-btn.disabled { opacity: 0.45; pointer-events: none; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total transaksi hari ini', 'value' => $transaksiHariIni, 'sub' => 'Pesanan masuk hari ini', 'color' => ''],
        ['label' => 'Nilai transaksi', 'value' => $nilaiTransaksiFormatted, 'sub' => 'Total pesanan aktif', 'color' => ''],
        ['label' => 'Menunggu diproses', 'value' => $transaksiMenunggu, 'sub' => 'Perlu tindak lanjut', 'color' => 'color:#d97706'],
        ['label' => 'Pembatalan hari ini', 'value' => $pembatalanHariIni, 'sub' => 'Pesanan dibatalkan', 'color' => ''],
    ];

    $statusMap = [
        'menunggu'     => ['label' => 'Menunggu',     'cls' => 'menunggu'],
        'siap_diambil' => ['label' => 'Siap diambil', 'cls' => 'siap'],
        'selesai'      => ['label' => 'Selesai',      'cls' => 'selesai'],
        'dibatalkan'   => ['label' => 'Dibatalkan',   'cls' => 'batal'],
    ];
@endphp

<div class="admin-shell">
    <!-- SIDEBAR -->
    <aside class="admin-sidebar">
        <a href="{{ url('/') }}" class="admin-brand" style="text-decoration:none; color:inherit;">
            <div class="admin-logo">🍃</div>
            <div><strong>FoodRescue</strong><small>Admin dashboard</small></div>
        </a>

        <div class="admin-nav-label">MENU UTAMA</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/dashboard') }}">▦ Ringkasan</a>
            <a href="#">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}" class="active">
                $ Riwayat Transaksi
                @if ($transaksiMenunggu > 0)
                    <span class="nav-badge">{{ $transaksiMenunggu }}</span>
                @endif
            </a>
        </nav>

        <div class="admin-nav-label">PENGELOLAAN</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/laporan') }}">📊 Laporan &amp; Analitik</a>
        </nav>

        <div class="admin-user">
            <div class="admin-avatar">{{ strtoupper(substr(auth()->user()->name ?? 'AD', 0, 2)) }}</div>
            <div><strong>{{ auth()->user()->name ?? 'Admin FoodRescue' }}</strong><small>Administrator</small></div>
            <span class="chev">⇅</span>
        </div>

        <form action="{{ route('logout') }}" method="POST" style="margin-top: 10px;">
            @csrf
            <button type="submit" style="width: 100%; padding: 10px 12px; background: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; border-radius: 10px; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 6px;">
                🚪 Keluar (Logout)
            </button>
        </form>
    </aside>

    <!-- MAIN -->
    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <div class="admin-crumb">FoodRescue / Aktivitas</div>
                <h1 class="admin-title">Riwayat transaksi</h1>
            </div>
            <div class="admin-top-actions">
                <span class="admin-date">📅 {{ now()->format('d M Y') }} ⌄</span>
                <button type="button" onclick="window.print()" class="btn-solid" style="padding:10px 16px;">⬇ Ekspor laporan</button>
            </div>
        </div>

        <div class="stats-4">
            @foreach ($kpi as $k)
                <div class="admin-card">
                    <div class="stat-top"><span>{{ $k['label'] }}</span></div>
                    <div class="stat-body" style="flex-direction:column; align-items:flex-start; gap:6px; margin-top:8px;">
                        <span class="stat-value" style="{{ $k['color'] }}">{{ $k['value'] }}</span>
                        <span class="stat-trend">{{ $k['sub'] }}</span>
                    </div>
                </div>
            @endforeach
        </div>

        <section class="admin-card">
            <div class="card-head">
                <div>
                    <h2>Semua transaksi</h2>
                    <p>Pantau status pembayaran dan pesanan dari aplikasi.</p>
                </div>
                <div style="display:flex; gap:10px;">
                    <label class="admin-search" style="width:230px;">
                        🔍 <input type="text" id="search-trx" placeholder="Cari ID atau pelanggan">
                    </label>
                    <button type="button" class="btn-outline" style="padding:8px 14px;">🎛 Filter</button>
                </div>
            </div>

            <div class="tab-bar">
                <button type="button" class="tab-btn active" onclick="filterTrx('semua', this)">Semua pesanan {{ $totalSemuaTransaksi }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Menunggu', this)">Menunggu {{ $countMenunggu }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Siap diambil', this)">Siap diambil {{ $countSiapDiambil }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Selesai', this)">Selesai {{ $countSelesai }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Dibatalkan', this)">Dibatalkan {{ $countDibatalkan }}</button>
            </div>

            <table class="trx-table" id="all-trx-table">
                <thead>
                    <tr>
                        <th>ID PESANAN</th>
                        <th>PELANGGAN &amp; PRODUK</th>
                        <th>MITRA TOKO</th>
                        <th>TOTAL</th>
                        <th>STATUS</th>
                        <th>WAKTU</th>
                        <th></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksis as $t)
                        @php
                            $st = $statusMap[$t->status] ?? ['label' => ucfirst($t->status), 'cls' => 'menunggu'];
                            $mitraObj = ($t->produk && $t->produk->mitra_id) ? $mitras->get($t->produk->mitra_id) : null;
                            $namaMitra = $mitraObj->nama_mitra ?? ($mitraObj->nama ?? ($mitraObj->nama_toko ?? 'Mitra FoodRescue'));
                        @endphp
                        <tr data-status="{{ $st['label'] }}">
                            <td class="trx-id">{{ $t->kode_pesanan }}</td>
                            <td class="trx-name">
                                <strong>{{ $t->user->name ?? 'Pelanggan' }}</strong>
                                <small>{{ $t->produk->nama_produk ?? 'Produk dihapus' }} ({{ $t->jumlah_kg }} kg)</small>
                            </td>
                            <td style="color:#475569;">{{ $namaMitra }}</td>
                            <td><strong>Rp {{ number_format($t->total_harga, 0, ',', '.') }}</strong></td>
                            <td><span class="status {{ $st['cls'] }}">{{ $st['label'] }}</span></td>
                            <td class="trx-time">{{ $t->created_at ? $t->created_at->format('d M, H:i') : '-' }}</td>
                            <td style="color:#94a3b8; font-weight:700;">•••</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center; padding: 28px; color: #6b7280;">
                                Belum ada riwayat transaksi dari aplikasi mobile.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="table-pager">
                <span>Menampilkan {{ $transaksis->firstItem() ?? 0 }}–{{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi</span>
                <div class="pager-group">
                    @if ($transaksis->onFirstPage())
                        <span class="pager-btn disabled">Sebelumnya</span>
                    @else
                        <a href="{{ $transaksis->previousPageUrl() }}" class="pager-btn">Sebelumnya</a>
                    @endif

                    @for ($page = 1; $page <= max(1, $transaksis->lastPage()); $page++)
                        <a href="{{ $transaksis->url($page) }}" class="pager-btn {{ $transaksis->currentPage() == $page ? 'active' : '' }}">{{ $page }}</a>
                    @endfor

                    @if ($transaksis->hasMorePages())
                        <a href="{{ $transaksis->nextPageUrl() }}" class="pager-btn">Berikutnya</a>
                    @else
                        <span class="pager-btn disabled">Berikutnya</span>
                    @endif
                </div>
            </div>
        </section>
    </main>
</div>

<script>
    function filterTrx(status, btn) {
        document.querySelectorAll('.tab-btn').forEach(b => b.classList.remove('active'));
        btn.classList.add('active');
        document.querySelectorAll('#all-trx-table tbody tr').forEach(tr => {
            if (!tr.dataset.status) return;
            tr.style.display = (status === 'semua' || tr.dataset.status === status) ? '' : 'none';
        });
    }
    document.getElementById('search-trx').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#all-trx-table tbody tr').forEach(tr => {
            tr.style.display = tr.textContent.toLowerCase().includes(q) ? '' : 'none';
        });
    });
</script>
</body>
</html>