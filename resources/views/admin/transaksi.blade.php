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
        .table-pager { display: flex; justify-content: space-between; align-items: center; margin-top: 18px; font-size: 13px; color: #64748b; flex-wrap: wrap; gap: 12px; }
        @media (max-width: 960px) { .stats-4 { grid-template-columns: repeat(2, 1fr); } }
    </style>
</head>
<body class="admin-body">
@php
    $kpi = [
        ['label' => 'Total transaksi hari ini', 'value' => $transaksiHariIni ?? 0, 'sub' => 'Pesanan masuk hari ini', 'color' => ''],
        ['label' => 'Nilai transaksi', 'value' => $nilaiTransaksiFormatted ?? 'Rp 0', 'sub' => 'Akumulasi non-batal', 'color' => ''],
        ['label' => 'Menunggu diproses', 'value' => $transaksiMenunggu ?? 0, 'sub' => 'Perlu tindak lanjut', 'color' => 'color:#d97706'],
        ['label' => 'Pembatalan hari ini', 'value' => $pembatalanHariIni ?? 0, 'sub' => 'Pesanan dibatalkan', 'color' => ''],
    ];

    $statusMap = [
        'menunggu'     => ['label' => 'Menunggu', 'cls' => 'menunggu'],
        'siap_diambil' => ['label' => 'Siap diambil', 'cls' => 'siap'],
        'selesai'      => ['label' => 'Selesai', 'cls' => 'selesai'],
        'dibatalkan'   => ['label' => 'Dibatalkan', 'cls' => 'batal'],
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
            <a href="{{ url('/admin/transaksi') }}" class="active">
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
                </div>
            </div>

            <div class="tab-bar">
                <button type="button" class="tab-btn active" onclick="filterTrx('semua', this)">Semua pesanan {{ $totalSemuaTransaksi ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Menunggu', this)">Menunggu {{ $countMenunggu ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Siap diambil', this)">Siap diambil {{ $countSiapDiambil ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Selesai', this)">Selesai {{ $countSelesai ?? 0 }}</button>
                <button type="button" class="tab-btn" onclick="filterTrx('Dibatalkan', this)">Dibatalkan {{ $countDibatalkan ?? 0 }}</button>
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
                            $rawStatus = strtolower((string) ($t->status ?? 'menunggu'));
                            $st = $statusMap[$rawStatus] ?? ['label' => ucfirst($rawStatus), 'cls' => 'menunggu'];
                            $namaPelanggan = $t->user->name ?? ($t->nama_pelanggan ?? 'Pengguna Mobile');
                            $namaProduk = $t->produk->nama_produk ?? ($t->nama_produk ?? 'Produk');
                            $mitraObj = isset($mitras) && $t->produk && isset($t->produk->mitra_id) ? $mitras->get($t->produk->mitra_id) : null;
                            $namaMitra = $mitraObj->nama_toko ?? ($t->produk->link_eksternal ?? 'Mitra FoodRescue');
                            $kodePesanan = $t->kode_transaksi ?? ('FR-' . str_pad($t->id, 5, '0', STR_PAD_LEFT));
                            $waktuTrx = $t->created_at ? $t->created_at->format('H:i') : '-';
                        @endphp
                        <tr data-status="{{ $st['label'] }}">
                            <td class="trx-id">{{ $kodePesanan }}</td>
                            <td class="trx-name"><strong>{{ $namaPelanggan }}</strong><small>{{ $namaProduk }}</small></td>
                            <td style="color:#475569;">{{ $namaMitra }}</td>
                            <td><strong>Rp {{ number_format($t->total_harga ?? 0, 0, ',', '.') }}</strong></td>
                            <td><span class="status {{ $st['cls'] }}">{{ $st['label'] }}</span></td>
                            <td class="trx-time">{{ $waktuTrx }}</td>
                            <td style="color:#94a3b8; font-weight:700;">•••</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align:center; padding:28px; color:#64748b;">
                                Belum ada data transaksi di database.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>

            <div class="table-pager">
                <span>
                    Menampilkan {{ $transaksis->firstItem() ?? 0 }}–{{ $transaksis->lastItem() ?? 0 }} dari {{ $transaksis->total() }} transaksi
                </span>
                <div>
                    {{ $transaksis->links() }}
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