<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Detail Produk - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .form-layout { display: grid; grid-template-columns: 2fr 1fr; gap: 20px; align-items: start; }
        .form-section-title { font-size: 16px; font-weight: 700; color: #0f172a; margin-bottom: 4px; }
        .form-section-desc { font-size: 12px; color: #64748b; margin-bottom: 18px; }
        .form-divider { border: 0; border-top: 1px solid #f1f5f9; margin: 24px 0; }
        .form-grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 16px; }
        .field-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .field-label { font-size: 13px; font-weight: 600; color: #1e293b; }
        .field-label .req { color: #dc2626; }
        .field-label .opt { color: #94a3b8; font-weight: 400; }

        .input-box { width: 100%; padding: 11px 14px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: inherit; font-size: 13px; color: #0f172a; background: #fff; outline: none; transition: 0.2s; }
        .input-box:focus { border-color: #0b4f2c; box-shadow: 0 0 0 3px rgba(11, 79, 44, 0.08); }
        textarea.input-box { min-height: 96px; resize: vertical; }

        .input-affix { display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px; background: #fff; padding: 0 12px; }
        .input-affix:focus-within { border-color: #0b4f2c; box-shadow: 0 0 0 3px rgba(11, 79, 44, 0.08); }
        .input-affix span { font-size: 13px; font-weight: 600; color: #64748b; }
        .input-affix input { border: none; outline: none; padding: 11px 8px; width: 100%; font-family: inherit; font-size: 13px; color: #0f172a; background: transparent; }

        .foto-current-box { border: 1px solid #e2e8f0; border-radius: 12px; padding: 12px; background: #f8fafc; margin-bottom: 12px; text-align: center; }
        .foto-current-box img { width: 100%; max-height: 170px; object-fit: cover; border-radius: 8px; }

        .preview-card-box { border: 1px solid #e2e8f0; border-radius: 12px; overflow: hidden; background: #fff; }
        .preview-card-box img { width: 100%; height: 135px; object-fit: cover; display: block; }
        .preview-card-body { padding: 12px; }

        .switch-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; inset: 0; background-color: #cbd5e1; border-radius: 999px; transition: 0.2s; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; border-radius: 50%; transition: 0.2s; }
        input:checked + .slider { background-color: #0b4f2c; }
        input:checked + .slider:before { transform: translateX(20px); }

        .status-pill-info { margin-top: 14px; background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d; padding: 10px 12px; border-radius: 10px; font-size: 12px; font-weight: 500; display: flex; align-items: center; gap: 8px; }
        .error-box { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 18px; }
        .form-footer-bar { margin-top: 24px; padding-top: 18px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: flex-end; gap: 10px; }
        @media (max-width: 960px) { .form-layout, .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="admin-body">
@php
    $imgSrc = ($produk->gambar && str_starts_with($produk->gambar, 'produk/'))
        ? asset('storage/' . $produk->gambar)
        : asset('images/' . ($produk->gambar ?? 'potongan-sayur.jpg'));
    $namaTokoVal = old('nama_toko', $produk->mitra->nama_toko ?? ($produk->link_eksternal ?? ''));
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
                <div class="admin-crumb">FoodRescue / Katalog / Edit produk</div>
                <h1 class="admin-title">Edit detail produk</h1>
            </div>
            <div class="admin-top-actions">
                <a href="{{ route('admin.produk.index') }}" class="btn-outline" style="padding:10px 16px;">← Kembali ke Produk</a>
            </div>
        </div>

        @if ($errors->any())
            <div class="error-box">
                <strong>Periksa kembali isian form:</strong>
                <ul style="margin:6px 0 0 18px;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-layout">
                <section class="admin-card">
                    <div class="form-section-title">Informasi produk</div>
                    <div class="form-section-desc">Detail ini akan tampil pada katalog aplikasi.</div>

                    <div class="field-group">
                        <label class="field-label">Nama produk <span class="req">*</span></label>
                        <input type="text" id="inp-nama" name="nama_produk" value="{{ old('nama_produk', $produk->nama_produk) }}" class="input-box" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Kategori <span class="req">*</span></label>
                            <select name="id_kategori" class="input-box" required>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ old('id_kategori', $produk->id_kategori) == $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Mitra toko / lokasi <span class="req">*</span></label>
                            <input type="text" id="inp-toko" name="nama_toko" value="{{ $namaTokoVal }}" class="input-box" {{ !is_null($produk->mitra_id) ? 'readonly' : '' }} required>
                        </div>
                    </div>

                    <div class="field-group" style="margin-bottom:0;">
                        <label class="field-label">Deskripsi produk</label>
                        <textarea name="deskripsi" class="input-box" placeholder="Deskripsi singkat dan jelas membantu pelanggan memilih produk.">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                    </div>

                    <hr class="form-divider">

                    <div class="form-section-title">Harga &amp; stok</div>
                    <div class="form-section-desc">Atur harga khusus dan jumlah porsi yang tersedia.</div>

                    <div class="form-grid-3">
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Harga setelah diskon <span class="req">*</span></label>
                            <div class="input-affix">
                                <span>Rp</span>
                                <input type="number" id="inp-harga" name="harga" value="{{ old('harga', (int) $produk->harga) }}" min="0" required>
                            </div>
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Harga normal <span class="opt">(opsional)</span></label>
                            <div class="input-affix">
                                <span>Rp</span>
                                <input type="number" name="harga_normal" value="{{ old('harga_normal', $produk->harga_normal ? (int) $produk->harga_normal : '') }}" min="0">
                            </div>
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Stok tersedia <span class="req">*</span></label>
                            <div class="input-affix">
                                <input type="number" step="0.1" name="stok" value="{{ old('stok', $produk->stok) }}" min="0" required>
                                <span>Kg</span>
                            </div>
                        </div>
                    </div>

                    <hr class="form-divider">

                    <div class="form-section-title">Jadwal pengambilan</div>
                    <div class="form-section-desc">Tentukan kapan pembeli dapat mengambil pesanannya.</div>

                    <div class="form-grid-2">
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Mulai pengambilan</label>
                            <input type="time" name="mulai_pengambilan" value="{{ old('mulai_pengambilan', $produk->mulai_pengambilan ? substr($produk->mulai_pengambilan, 0, 5) : '') }}" class="input-box">
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Batas pengambilan</label>
                            <input type="time" name="batas_pengambilan" value="{{ old('batas_pengambilan', $produk->batas_pengambilan ? substr($produk->batas_pengambilan, 0, 5) : '') }}" class="input-box">
                        </div>
                    </div>
                </section>

                <div style="display:flex; flex-direction:column; gap:20px;">
                    <section class="admin-card">
                        <div class="form-section-title">Foto produk</div>
                        <div class="form-section-desc">Gunakan foto yang jelas dan menunjukkan kondisi produk sebenarnya.</div>

                        <div class="foto-current-box">
                            <img id="preview-foto-edit" src="{{ $imgSrc }}" onerror="this.src='https://placehold.co/300x170/e2e8f0/0b4f2c?text=FoodRescue'" alt="{{ $produk->nama_produk }}">
                        </div>

                        <label class="btn-outline" for="foto-edit-input" style="width:100%; justify-content:center; cursor:pointer; padding:9px 14px;">
                            ⬆ Ganti foto
                        </label>
                        <input type="file" id="foto-edit-input" name="gambar" accept="image/png, image/jpeg, image/webp" style="display:none;" onchange="previewEditFoto(this)">
                    </section>

                    <section class="admin-card">
                        <div class="form-section-title">Pratinjau katalog</div>
                        <div class="preview-card-box" style="margin-top:10px;">
                            <img id="preview-card-img" src="{{ $imgSrc }}" onerror="this.src='https://placehold.co/300x140/e2e8f0/0b4f2c?text=FoodRescue'" alt="Pratinjau">
                            <div class="preview-card-body">
                                <div id="prev-nama" style="font-weight:700; font-size:14px; color:#0f172a;">{{ $produk->nama_produk }}</div>
                                <div id="prev-toko" style="font-size:12px; color:#64748b; margin-top:2px;">{{ $namaTokoVal ?: 'Mitra FoodRescue' }}</div>
                                <div id="prev-harga" style="font-weight:700; font-size:14px; color:#0b4f2c; margin-top:6px;">Rp {{ number_format($produk->harga ?? 0, 0, ',', '.') }}</div>
                            </div>
                        </div>
                    </section>

                    <section class="admin-card">
                        <div class="switch-row">
                            <div>
                                <div class="form-section-title" style="margin-bottom:2px;">Tampilkan produk</div>
                                <div style="font-size:12px; color:#64748b;">Produk langsung terlihat di aplikasi</div>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="is_active" value="1" id="toggle-tampil" {{ old('is_active', $produk->is_active) ? 'checked' : '' }} onchange="updateStatusTampil(this)">
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div class="status-pill-info" id="status-pill-box">
                            <span>✅</span>
                            <span id="status-pill-text">Produk akan aktif setelah disimpan.</span>
                        </div>
                    </section>
                </div>
            </div>

            <div class="form-footer-bar">
                <a href="{{ route('admin.produk.index') }}" class="btn-outline" style="padding:11px 20px;">Batalkan</a>
                <button type="submit" class="btn-solid" style="padding:11px 22px;">💾 Simpan perubahan</button>
            </div>
        </form>
    </main>
</div>

<script>
    function previewEditFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                document.getElementById('preview-foto-edit').src = e.target.result;
                document.getElementById('preview-card-img').src = e.target.result;
            };
            reader.readAsDataURL(input.files[0]);
        }
    }

    function updateStatusTampil(checkbox) {
        const box = document.getElementById('status-pill-box');
        const text = document.getElementById('status-pill-text');
        if (checkbox.checked) {
            box.style.background = '#ecfdf5';
            box.style.borderColor = '#bbf7d0';
            box.style.color = '#15803d';
            text.textContent = 'Produk akan aktif setelah disimpan.';
        } else {
            box.style.background = '#fef3c7';
            box.style.borderColor = '#fde68a';
            box.style.color = '#b45309';
            text.textContent = 'Produk akan disembunyikan dari katalog.';
        }
    }

    document.getElementById('inp-nama').addEventListener('input', (e) => {
        document.getElementById('prev-nama').textContent = e.target.value || 'Nama produk';
    });
    document.getElementById('inp-toko').addEventListener('input', (e) => {
        document.getElementById('prev-toko').textContent = e.target.value || 'Mitra FoodRescue';
    });
    document.getElementById('inp-harga').addEventListener('input', (e) => {
        const num = Number(e.target.value || 0);
        document.getElementById('prev-harga').textContent = 'Rp ' + num.toLocaleString('id-ID');
    });

    updateStatusTampil(document.getElementById('toggle-tampil'));
</script>
</body>
</html>