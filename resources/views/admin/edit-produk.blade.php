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
        .admin-topbar { display: flex; align-items: center; justify-content: space-between; gap: 16px; }
        .btn-back-produk {
            display: inline-flex; align-items: center; gap: 8px; padding: 9px 16px;
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 10px;
            color: #334155 !important; font-size: 13px; font-weight: 500; text-decoration: none !important;
        }
        .btn-back-produk:hover { background: #f8fafc; }

        .form-layout-grid { display: grid; grid-template-columns: 1.55fr 0.85fr; gap: 20px; align-items: start; }
        .left-form-card {
            background: #ffffff; border: 1px solid #edf2f7; border-radius: 16px; padding: 24px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .form-sec-title { font-size: 15.5px; font-weight: 700; color: #0f172a; margin: 0 0 3px; }
        .form-sec-sub { font-size: 12px; color: #64748b; margin: 0 0 18px; }
        .sec-divider { border: none; border-top: 1px solid #f1f5f9; margin: 24px 0; }

        .f-group { margin-bottom: 16px; }
        .f-label { display: block; font-size: 12.5px; font-weight: 600; color: #1e293b; margin-bottom: 6px; }
        .f-label .req { color: #ef4444; }
        .f-label .opt { color: #94a3b8; font-weight: 400; }

        .f-input, .f-textarea {
            width: 100%; padding: 10px 14px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; font-family: inherit; font-size: 13px; color: #0f172a; outline: none; box-sizing: border-box;
        }
        .f-input:focus, .f-textarea:focus { border-color: #0b4f2c; }
        .f-textarea { min-height: 105px; resize: vertical; line-height: 1.5; }
        .f-help { font-size: 11.5px; color: #94a3b8; margin-top: 6px; }

        .grid-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; }
        .grid-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; }

        .multi-kat-wrap { position: relative; }
        .multi-kat-trigger {
            width: 100%; min-height: 40px; padding: 7px 34px 7px 12px;
            border: 1px solid #e2e8f0; border-radius: 10px; background: #ffffff;
            display: flex; align-items: center; flex-wrap: wrap; gap: 6px;
            cursor: pointer; font-size: 13px; color: #0f172a; box-sizing: border-box; position: relative;
        }
        .multi-kat-trigger:hover { border-color: #cbd5e1; }
        .multi-kat-trigger.open { border-color: #0b4f2c; }
        .multi-kat-arrow {
            position: absolute; right: 12px; top: 50%; transform: translateY(-50%);
            color: #64748b; pointer-events: none; font-size: 12px;
        }
        .kat-placeholder { color: #94a3b8; font-size: 13px; }
        .kat-chip {
            background: #dcfce7; color: #14532d; font-size: 11.5px; font-weight: 600;
            padding: 2px 8px; border-radius: 999px; display: inline-flex; align-items: center; gap: 4px;
        }
        .multi-kat-menu {
            position: absolute; left: 0; right: 0; top: calc(100% + 6px);
            background: #ffffff; border: 1px solid #e2e8f0; border-radius: 12px;
            box-shadow: 0 10px 25px rgba(15, 23, 42, 0.08); padding: 6px;
            z-index: 40; display: none; max-height: 220px; overflow-y: auto;
        }
        .multi-kat-menu.show { display: block; }
        .multi-kat-option {
            display: flex; align-items: center; gap: 9px; padding: 8px 10px;
            border-radius: 8px; cursor: pointer; font-size: 13px; color: #1e293b; user-select: none;
        }
        .multi-kat-option:hover { background: #f8fafc; }
        .multi-kat-option input[type="checkbox"] { accent-color: #0b4f2c; width: 15px; height: 15px; cursor: pointer; }

        .affix-box {
            display: flex; align-items: center; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; padding: 0 12px; height: 40px;
        }
        .affix-box:focus-within { border-color: #0b4f2c; }
        .affix-prefix { font-size: 12.5px; font-weight: 500; color: #64748b; margin-right: 8px; }
        .affix-suffix { font-size: 12.5px; font-weight: 500; color: #64748b; margin-left: 8px; }
        .affix-box input { width: 100%; border: none; outline: none; background: transparent; font-family: inherit; font-size: 13px; color: #0f172a; padding: 0; }

        .right-col-stack { display: flex; flex-direction: column; gap: 16px; }
        .side-card {
            background: #ffffff; border: 1px solid #edf2f7; border-radius: 16px; padding: 18px 20px;
            box-shadow: 0 1px 2px rgba(15, 23, 42, 0.03);
        }
        .side-card-head { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
        .side-card-head h3 { font-size: 14.5px; font-weight: 700; color: #0f172a; margin: 0; }
        .side-card-head span { font-size: 12px; color: #94a3b8; font-weight: 500; }

        .photo-preview-box {
            width: 100%; height: 155px; border-radius: 12px; overflow: hidden;
            background: #f8fafc; border: 1.5px dashed #cbd5e1; margin-bottom: 10px;
            display: flex; align-items: center; justify-content: center;
        }
        .photo-preview-box.has-img { border-style: solid; border-color: #e2e8f0; }
        .photo-preview-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .photo-empty-state {
            text-align: center; color: #94a3b8; font-size: 12px; padding: 16px;
            display: flex; flex-direction: column; align-items: center; gap: 6px;
        }
        .thumb-grid {
            display: grid; grid-template-columns: repeat(5, 1fr); gap: 8px; margin-bottom: 12px;
        }
        .thumb-item {
            position: relative; aspect-ratio: 1 / 1; border-radius: 8px; overflow: hidden;
            border: 2px solid #e2e8f0; cursor: pointer; background: #f8fafc;
        }
        .thumb-item.active { border-color: #0b4f2c; }
        .thumb-item img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .thumb-remove {
            position: absolute; top: 2px; right: 2px; width: 18px; height: 18px;
            border-radius: 999px; border: none; background: rgba(15, 23, 42, 0.72);
            color: #ffffff; font-size: 11px; line-height: 1; cursor: pointer;
            display: flex; align-items: center; justify-content: center; padding: 0;
        }
        .thumb-remove:hover { background: #dc2626; }

        .btn-upload-outline {
            width: 100%; height: 38px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; color: #1e293b; font-family: inherit; font-size: 12.5px; font-weight: 600;
            cursor: pointer; display: inline-flex; align-items: center; justify-content: center; gap: 7px;
        }
        .btn-upload-outline:hover { background: #f8fafc; }

        .catalog-preview-inner { border: 1px solid #e2e8f0; border-radius: 12px; padding: 10px; background: #ffffff; }
        .catalog-preview-media {
            width: 100%; height: 112px; border-radius: 8px; background: #f1f5f9;
            margin-bottom: 10px; overflow: hidden; display: flex; align-items: center; justify-content: center;
            color: #94a3b8; font-size: 11.5px;
        }
        .catalog-preview-media img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .catalog-preview-title { font-size: 13.5px; font-weight: 700; color: #0f172a; margin-bottom: 2px; }
        .catalog-preview-shop { font-size: 11.5px; color: #64748b; margin-bottom: 8px; }
        .catalog-preview-price { font-size: 13.5px; font-weight: 700; color: #15803d; }

        .toggle-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; margin-bottom: 12px; }
        .toggle-switch { position: relative; width: 42px; height: 24px; flex-shrink: 0; }
        .toggle-switch input { opacity: 0; width: 0; height: 0; }
        .toggle-slider { position: absolute; inset: 0; background-color: #cbd5e1; border-radius: 999px; cursor: pointer; transition: 0.2s; }
        .toggle-slider::before { content: ""; position: absolute; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: #ffffff; border-radius: 50%; transition: 0.2s; }
        .toggle-switch input:checked + .toggle-slider { background-color: #0b4f2c; }
        .toggle-switch input:checked + .toggle-slider::before { transform: translateX(18px); }

        .status-note-active {
            background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d;
            font-size: 11.5px; font-weight: 500; padding: 9px 12px; border-radius: 10px;
            display: flex; align-items: center; gap: 7px;
        }
        .status-note-inactive {
            background: #f8fafc; border: 1px solid #e2e8f0; color: #64748b;
            font-size: 11.5px; font-weight: 500; padding: 9px 12px; border-radius: 10px;
            display: flex; align-items: center; gap: 7px;
        }

        .form-bottom-actions { display: flex; align-items: center; justify-content: flex-end; gap: 10px; margin-top: 4px; }
        .btn-cancel-form {
            padding: 10px 18px; border: 1px solid #e2e8f0; border-radius: 10px;
            background: #ffffff; color: #334155 !important; font-size: 13px; font-weight: 600; text-decoration: none !important;
        }
        .btn-save-form {
            padding: 10px 18px; border: none; border-radius: 10px; background: #0b4f2c;
            color: #ffffff; font-family: inherit; font-size: 13px; font-weight: 600; cursor: pointer;
            display: inline-flex; align-items: center; gap: 7px;
        }
        .alert-err { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 16px; }

        @media (max-width: 960px) { .form-layout-grid, .grid-2, .grid-3 { grid-template-columns: 1fr; } }
    </style>
</head>
<body class="admin-body">

@php
    $namaTokoVal = old('nama_toko', $produk->mitra->nama_toko ?? ($produk->link_eksternal ?? ''));
    $hasExistingFoto = !empty($produk->gambar);
    $fotoUrls = $hasExistingFoto ? ($produk->daftar_gambar_urls ?? [$produk->foto_utama_url]) : [];
    $fotoUtama = $fotoUrls[0] ?? '';
    $jumlahFoto = count($fotoUrls);

    $existingKats = [];
    if (!empty($produk->kategori_ids)) {
        $decoded = is_array($produk->kategori_ids) ? $produk->kategori_ids : json_decode($produk->kategori_ids, true);
        if (is_array($decoded)) {
            $existingKats = array_map('strval', $decoded);
        }
    }
    if (empty($existingKats) && !empty($produk->id_kategori)) {
        $existingKats = [(string) $produk->id_kategori];
    }
    $selectedKats = array_map('strval', (array) old('id_kategori', $existingKats));

    $mulaiVal = old('mulai_pengambilan', $produk->mulai_pengambilan ? substr($produk->mulai_pengambilan, 0, 5) : '15:00');
    $batasVal = old('batas_pengambilan', $produk->batas_pengambilan ? substr($produk->batas_pengambilan, 0, 5) : '17:00');
    $stokAwal = old('stok', rtrim(rtrim(number_format((float) ($produk->stok ?? 0), 1, '.', ''), '0'), '.') ?: '0');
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
            <a href="{{ route('admin.produk.index') }}" class="btn-back-produk">← Kembali ke Produk</a>
        </div>

        @if ($errors->any())
            <div class="alert-err">
                <strong>Periksa kembali isian berikut:</strong>
                <ul style="margin:6px 0 0 18px; padding:0;">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.produk.update', $produk->id_produk) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="form-layout-grid">
                <div class="left-form-card">
                    <h2 class="form-sec-title">Informasi produk</h2>
                    <p class="form-sec-sub">Detail ini akan tampil pada katalog aplikasi.</p>

                    <div class="f-group">
                        <label class="f-label" for="nama_produk">Nama produk</label>
                        <input type="text" id="nama_produk" name="nama_produk" class="f-input"
                               value="{{ old('nama_produk', $produk->nama_produk) }}"
                               placeholder="Contoh: Nasi Campur Sisa MBG" required>
                    </div>

                    <div class="grid-2">
                        <div class="f-group">
                            <label class="f-label">Kategori <span class="opt">(bisa pilih lebih dari 1)</span></label>
                            <div class="multi-kat-wrap" id="kat-dropdown">
                                <div class="multi-kat-trigger" id="kat-trigger">
                                    <span class="kat-placeholder" id="kat-placeholder">Pilih kategori</span>
                                    <span class="multi-kat-arrow">▾</span>
                                </div>
                                <div class="multi-kat-menu" id="kat-menu">
                                    @foreach ($kategoris as $kat)
                                        <label class="multi-kat-option">
                                            <input type="checkbox" name="id_kategori[]"
                                                   value="{{ $kat->id_kategori }}"
                                                   data-label="{{ $kat->nama_kategori }}"
                                                   class="kat-checkbox"
                                                   {{ in_array((string) $kat->id_kategori, $selectedKats, true) ? 'checked' : '' }}>
                                            <span>{{ $kat->nama_kategori }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        </div>

                        <div class="f-group">
                            <label class="f-label" for="nama_toko">Mitra toko</label>
                            <input type="text" id="nama_toko" name="nama_toko" class="f-input"
                                   value="{{ $namaTokoVal }}"
                                   placeholder="Contoh: Dapur MBG Rajabasa" required>
                        </div>
                    </div>

                    <div class="f-group" style="margin-bottom:0;">
                        <label class="f-label" for="deskripsi">Deskripsi produk</label>
                        <textarea id="deskripsi" name="deskripsi" class="f-textarea"
                                  placeholder="Jelaskan kondisi dan detail produk pakan surplus...">{{ old('deskripsi', $produk->deskripsi) }}</textarea>
                        <div class="f-help">Deskripsi singkat dan jelas membantu pelanggan memilih produk.</div>
                    </div>

                    <hr class="sec-divider">

                    <h2 class="form-sec-title">Harga &amp; stok</h2>
                    <p class="form-sec-sub">Atur harga khusus dan jumlah porsi yang tersedia.</p>

                    <div class="grid-3">
                        <div class="f-group" style="margin-bottom:0;">
                            <label class="f-label" for="harga">Harga setelah diskon <span class="req">*</span></label>
                            <div class="affix-box">
                                <span class="affix-prefix">Rp</span>
                                <input type="number" id="harga" name="harga" min="0" step="1"
                                       value="{{ old('harga', (int) ($produk->harga ?? 0)) }}" required>
                            </div>
                        </div>

                        <div class="f-group" style="margin-bottom:0;">
                            <label class="f-label" for="harga_normal">Harga normal <span class="opt">(opsional)</span></label>
                            <div class="affix-box">
                                <span class="affix-prefix">Rp</span>
                                <input type="number" id="harga_normal" name="harga_normal" min="0" step="1"
                                       value="{{ old('harga_normal', $produk->harga_normal ? (int) $produk->harga_normal : '') }}"
                                       placeholder="-">
                            </div>
                        </div>

                        <div class="f-group" style="margin-bottom:0;">
                            <label class="f-label" for="stok">Stok tersedia <span class="req">*</span></label>
                            <div class="affix-box">
                                <input type="number" id="stok" name="stok" min="0" step="0.1"
                                       value="{{ $stokAwal }}" required>
                                <span class="affix-suffix">Kg</span>
                            </div>
                        </div>
                    </div>
                    <div class="f-help">Atur harga surplus dan jumlah stok yang tersedia.</div>

                    <hr class="sec-divider">

                    <h2 class="form-sec-title">Jadwal pengambilan</h2>
                    <p class="form-sec-sub">Tentukan kapan pembeli dapat mengambil pesanannya.</p>

                    <div class="grid-2">
                        <div class="f-group" style="margin-bottom:0;">
                            <label class="f-label" for="mulai_pengambilan">Mulai pengambilan <span class="req">*</span></label>
                            <input type="time" id="mulai_pengambilan" name="mulai_pengambilan" class="f-input"
                                   value="{{ $mulaiVal }}" required>
                        </div>

                        <div class="f-group" style="margin-bottom:0;">
                            <label class="f-label" for="batas_pengambilan">Batas pengambilan <span class="req">*</span></label>
                            <input type="time" id="batas_pengambilan" name="batas_pengambilan" class="f-input"
                                   value="{{ $batasVal }}" required>
                        </div>
                    </div>
                </div>

                <div class="right-col-stack">
                    <div class="side-card">
                        <div class="side-card-head">
                            <h3>Foto produk</h3>
                            <span id="foto-counter">{{ $jumlahFoto }}/5 foto</span>
                        </div>

                        <div class="photo-preview-box {{ $hasExistingFoto ? 'has-img' : '' }}" id="photo-preview-box">
                            <div class="photo-empty-state" id="photo-empty-state" style="{{ $hasExistingFoto ? 'display:none;' : '' }}">
                                <span style="font-size:24px;">🖼️</span>
                                <span>Belum ada foto dipilih</span>
                            </div>
                            <img id="main-foto-preview" src="{{ $fotoUtama }}" alt="{{ $produk->nama_produk }}"
                                 style="{{ $hasExistingFoto ? 'display:block;' : 'display:none;' }}">
                        </div>

                        <div class="thumb-grid" id="thumb-grid" style="{{ $hasExistingFoto ? 'display:grid;' : 'display:none;' }}">
                            @foreach ($fotoUrls as $idx => $url)
                                <div class="thumb-item existing-thumb {{ $idx === 0 ? 'active' : '' }}" data-url="{{ $url }}">
                                    <img src="{{ $url }}" alt="Foto {{ $idx + 1 }}">
                                </div>
                            @endforeach
                        </div>

                        <input type="file" id="gambar-input" name="gambar[]" accept="image/jpeg,image/png,image/jpg,image/webp" multiple style="display:none;">
                        <button type="button" class="btn-upload-outline" id="btn-upload-foto" onclick="document.getElementById('gambar-input').click()">
                            ↑ Ganti foto (maks. 5)
                        </button>
                        <div class="f-help" style="margin-top:8px;">
                            Pilih hingga 5 foto baru untuk mengganti foto lama. Klik thumbnail untuk pratinjau.
                        </div>
                    </div>

                    <div class="side-card">
                        <div class="side-card-head">
                            <h3>Pratinjau katalog</h3>
                            <span>🔖</span>
                        </div>

                        <div class="catalog-preview-inner">
                            <div class="catalog-preview-media">
                                <span id="catalog-empty-text" style="{{ $hasExistingFoto ? 'display:none;' : '' }}">Foto produk tampil di sini</span>
                                <img id="catalog-foto-preview" src="{{ $fotoUtama }}" alt="Pratinjau"
                                     style="{{ $hasExistingFoto ? 'display:block;' : 'display:none;' }}">
                            </div>
                            <div id="preview-nama" class="catalog-preview-title">{{ old('nama_produk', $produk->nama_produk) }}</div>
                            <div id="preview-toko" class="catalog-preview-shop">{{ $namaTokoVal ?: 'Mitra FoodRescue' }}</div>
                            <div id="preview-harga" class="catalog-preview-price">Rp {{ number_format((int) old('harga', $produk->harga ?? 0), 0, ',', '.') }}</div>
                        </div>
                    </div>

                    <div class="side-card">
                        <div class="toggle-row">
                            <div>
                                <div style="font-size:13.5px; font-weight:700; color:#0f172a;">Tampilkan produk</div>
                                <div style="font-size:11.5px; color:#64748b; margin-top:2px;">Produk langsung terlihat di aplikasi</div>
                            </div>
                            <label class="toggle-switch">
                                <input type="checkbox" id="is_active_toggle" name="is_active" value="1"
                                       {{ old('is_active', $produk->is_active) ? 'checked' : '' }}>
                                <span class="toggle-slider"></span>
                            </label>
                        </div>

                        <div id="status-note-box" class="{{ old('is_active', $produk->is_active) ? 'status-note-active' : 'status-note-inactive' }}">
                            <span id="status-note-icon">{{ old('is_active', $produk->is_active) ? '✓' : '•' }}</span>
                            <span id="status-note-text">
                                {{ old('is_active', $produk->is_active) ? 'Produk akan aktif setelah disimpan.' : 'Produk tidak ditayangkan setelah disimpan.' }}
                            </span>
                        </div>
                    </div>

                    <div class="form-bottom-actions">
                        <a href="{{ route('admin.produk.index') }}" class="btn-cancel-form">Batalkan</a>
                        <button type="submit" class="btn-save-form">💾 Simpan perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<script>
(function () {
    const katTrigger = document.getElementById('kat-trigger');
    const katMenu = document.getElementById('kat-menu');
    const katCheckboxes = document.querySelectorAll('.kat-checkbox');

    function renderSelectedKats() {
        katTrigger.querySelectorAll('.kat-chip').forEach(el => el.remove());
        const placeholder = document.getElementById('kat-placeholder');
        const arrow = katTrigger.querySelector('.multi-kat-arrow');
        const checked = Array.from(katCheckboxes).filter(cb => cb.checked);

        if (checked.length === 0) {
            placeholder.style.display = 'inline';
        } else {
            placeholder.style.display = 'none';
            checked.forEach(cb => {
                const chip = document.createElement('span');
                chip.className = 'kat-chip';
                chip.textContent = cb.dataset.label;
                katTrigger.insertBefore(chip, arrow);
            });
        }
    }

    if (katTrigger && katMenu) {
        katTrigger.addEventListener('click', (e) => {
            e.stopPropagation();
            katMenu.classList.toggle('show');
            katTrigger.classList.toggle('open');
        });
        katMenu.addEventListener('click', (e) => e.stopPropagation());
        document.addEventListener('click', () => {
            katMenu.classList.remove('show');
            katTrigger.classList.remove('open');
        });
        katCheckboxes.forEach(cb => cb.addEventListener('change', renderSelectedKats));
        renderSelectedKats();
    }

    const namaInput = document.getElementById('nama_produk');
    const tokoInput = document.getElementById('nama_toko');
    const hargaInput = document.getElementById('harga');
    const activeToggle = document.getElementById('is_active_toggle');

    function formatRupiah(val) {
        const num = parseInt(val, 10) || 0;
        return 'Rp ' + num.toLocaleString('id-ID');
    }

    if (namaInput) {
        namaInput.addEventListener('input', () => {
            document.getElementById('preview-nama').textContent = namaInput.value.trim() || 'Nama Produk';
        });
    }

    if (tokoInput) {
        tokoInput.addEventListener('input', () => {
            document.getElementById('preview-toko').textContent = tokoInput.value.trim() || 'Mitra FoodRescue';
        });
    }

    if (hargaInput) {
        hargaInput.addEventListener('input', () => {
            document.getElementById('preview-harga').textContent = formatRupiah(hargaInput.value);
        });
    }

    const mainImg = document.getElementById('main-foto-preview');
    const catImg = document.getElementById('catalog-foto-preview');
    const thumbGrid = document.getElementById('thumb-grid');

    document.querySelectorAll('.existing-thumb').forEach(item => {
        item.addEventListener('click', () => {
            document.querySelectorAll('.existing-thumb').forEach(t => t.classList.remove('active'));
            item.classList.add('active');
            mainImg.src = item.dataset.url;
            catImg.src = item.dataset.url;
        });
    });

    const gambarInput = document.getElementById('gambar-input');
    const emptyState = document.getElementById('photo-empty-state');
    const catEmptyText = document.getElementById('catalog-empty-text');
    const previewBox = document.getElementById('photo-preview-box');
    const counterLabel = document.getElementById('foto-counter');
    const uploadBtn = document.getElementById('btn-upload-foto');

    let selectedFiles = [];
    let fileUrls = [];
    let activeIndex = 0;

    function syncFileInput() {
        const dt = new DataTransfer();
        selectedFiles.forEach(f => dt.items.add(f));
        gambarInput.files = dt.files;
    }

    function renderNewGallery() {
        counterLabel.textContent = selectedFiles.length + '/5 foto';
        uploadBtn.textContent = selectedFiles.length > 0 ? '+ Tambah foto baru lagi' : '↑ Ganti foto (maks. 5)';

        if (selectedFiles.length === 0) {
            emptyState.style.display = 'flex';
            catEmptyText.style.display = 'inline';
            previewBox.classList.remove('has-img');
            mainImg.style.display = 'none';
            catImg.style.display = 'none';
            thumbGrid.style.display = 'none';
            thumbGrid.innerHTML = '';
            return;
        }

        if (activeIndex >= selectedFiles.length) {
            activeIndex = 0;
        }

        emptyState.style.display = 'none';
        catEmptyText.style.display = 'none';
        previewBox.classList.add('has-img');

        mainImg.src = fileUrls[activeIndex];
        mainImg.style.display = 'block';
        catImg.src = fileUrls[activeIndex];
        catImg.style.display = 'block';

        thumbGrid.style.display = 'grid';
        thumbGrid.innerHTML = '';

        fileUrls.forEach((url, idx) => {
            const item = document.createElement('div');
            item.className = 'thumb-item' + (idx === activeIndex ? ' active' : '');
            item.onclick = () => {
                activeIndex = idx;
                renderNewGallery();
            };

            const img = document.createElement('img');
            img.src = url;
            img.alt = 'Foto ' + (idx + 1);

            const delBtn = document.createElement('button');
            delBtn.type = 'button';
            delBtn.className = 'thumb-remove';
            delBtn.innerHTML = '×';
            delBtn.title = 'Hapus foto ini';
            delBtn.onclick = (e) => {
                e.stopPropagation();
                URL.revokeObjectURL(fileUrls[idx]);
                selectedFiles.splice(idx, 1);
                fileUrls.splice(idx, 1);
                syncFileInput();
                renderNewGallery();
            };

            item.appendChild(img);
            item.appendChild(delBtn);
            thumbGrid.appendChild(item);
        });
    }

    if (gambarInput) {
        gambarInput.addEventListener('change', (e) => {
            const incoming = Array.from(e.target.files || []);
            if (!incoming.length) return;

            const remainingSlots = 5 - selectedFiles.length;
            if (remainingSlots <= 0) {
                alert('Maksimal 5 foto per produk.');
                syncFileInput();
                return;
            }

            const toAdd = incoming.slice(0, remainingSlots);
            toAdd.forEach(file => {
                selectedFiles.push(file);
                fileUrls.push(URL.createObjectURL(file));
            });

            if (incoming.length > remainingSlots) {
                alert('Hanya 5 foto pertama yang disimpan (batas maksimal 5 foto).');
            }

            activeIndex = selectedFiles.length - toAdd.length;
            syncFileInput();
            renderNewGallery();
        });
    }

    if (activeToggle) {
        activeToggle.addEventListener('change', () => {
            const box = document.getElementById('status-note-box');
            const icon = document.getElementById('status-note-icon');
            const text = document.getElementById('status-note-text');
            if (activeToggle.checked) {
                box.className = 'status-note-active';
                icon.textContent = '✓';
                text.textContent = 'Produk akan aktif setelah disimpan.';
            } else {
                box.className = 'status-note-inactive';
                icon.textContent = '•';
                text.textContent = 'Produk tidak ditayangkan setelah disimpan.';
            }
        });
    }
})();
</script>

</body>
</html>