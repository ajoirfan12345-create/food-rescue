<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Produk - FoodRescue</title>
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

        .upload-dropzone { border: 1.5px dashed #cbd5e1; border-radius: 12px; background: #f8fafc; padding: 36px 20px; text-align: center; cursor: pointer; transition: 0.2s; display: flex; flex-direction: column; align-items: center; justify-content: center; gap: 8px; position: relative; overflow: hidden; }
        .upload-dropzone:hover { border-color: #0b4f2c; background: #f0fdf4; }
        .upload-ico { width: 42px; height: 42px; border-radius: 10px; background: #dcfce7; color: #15803d; display: flex; align-items: center; justify-content: center; font-size: 20px; }
        .upload-dropzone strong { font-size: 13px; color: #0f172a; }
        .upload-dropzone small { font-size: 11px; color: #64748b; }
        .upload-note { display: flex; align-items: flex-start; gap: 8px; margin-top: 12px; font-size: 11px; color: #64748b; line-height: 1.5; }
        #preview-img { max-width: 100%; max-height: 170px; border-radius: 8px; display: none; object-fit: cover; }

        .switch-row { display: flex; align-items: center; justify-content: space-between; gap: 12px; }
        .switch { position: relative; display: inline-block; width: 44px; height: 24px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider { position: absolute; cursor: pointer; inset: 0; background-color: #cbd5e1; border-radius: 999px; transition: 0.2s; }
        .slider:before { position: absolute; content: ""; height: 18px; width: 18px; left: 3px; bottom: 3px; background-color: white; border-radius: 50%; transition: 0.2s; }
        input:checked + .slider { background-color: #0b4f2c; }
        input:checked + .slider:before { transform: translateX(20px); }

        .status-pill-info { margin-top: 14px; background: #ecfdf5; border: 1px solid #bbf7d0; color: #15803d; padding: 10px 12px; border-radius: 10px; font-size: 12px; font-weight: 500; display: flex; align-items: center; gap: 8px; }

        .error-box { background: #fee2e2; border: 1px solid #fecaca; color: #b91c1c; padding: 12px 16px; border-radius: 12px; font-size: 13px; margin-bottom: 18px; }
        .form-footer-bar { margin-top: 24px; padding-top: 18px; border-top: 1px solid #e2e8f0; display: flex; align-items: center; justify-content: space-between; }
        @media (max-width: 960px) { .form-layout, .form-grid-2, .form-grid-3 { grid-template-columns: 1fr; } }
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
                <div class="admin-crumb">FoodRescue / Katalog / Tambah produk</div>
                <h1 class="admin-title">Tambah produk</h1>
            </div>
            <div class="admin-top-actions">
                <a href="{{ route('admin.produk.index') }}" class="btn-outline" style="padding:10px 16px;">← Kembali ke Produk</a>
            </div>
        </div>

        <div class="admin-sub">
            <span>Lengkapi informasi produk surplus agar pembeli dapat menemukannya dengan mudah.</span>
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

        <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="form-layout">
                <section class="admin-card">
                    <div class="form-section-title">Informasi produk</div>
                    <div class="form-section-desc">Tambahkan detail produk yang akan ditampilkan di aplikasi.</div>

                    <div class="field-group">
                        <label class="field-label">Nama produk <span class="req">*</span></label>
                        <input type="text" name="nama_produk" value="{{ old('nama_produk') }}" class="input-box" placeholder="Contoh: Roti sourdough hari ini" required>
                    </div>

                    <div class="form-grid-2">
                        <div class="field-group">
                            <label class="field-label">Kategori <span class="req">*</span></label>
                            <select name="id_kategori" class="input-box" required>
                                <option value="" disabled {{ old('id_kategori') ? '' : 'selected' }}>Pilih kategori</option>
                                @foreach ($kategoris as $kat)
                                    <option value="{{ $kat->id_kategori }}" {{ old('id_kategori') == $kat->id_kategori ? 'selected' : '' }}>
                                        {{ $kat->nama_kategori }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field-group">
                            <label class="field-label">Nama Toko / Lokasi <span class="req">*</span></label>
                            <input type="text" name="nama_toko" value="{{ old('nama_toko') }}" class="input-box" placeholder="Masukan Nama Toko" required>
                        </div>
                    </div>

                    <div class="field-group" style="margin-bottom:0;">
                        <label class="field-label">Deskripsi produk</label>
                        <textarea name="deskripsi" class="input-box" placeholder="Ceritakan kondisi, isi, atau informasi penting produk...">{{ old('deskripsi') }}</textarea>
                    </div>

                    <hr class="form-divider">

                    <div class="form-section-title">Harga &amp; stok</div>
                    <div class="form-section-desc">Atur harga khusus dan jumlah porsi yang tersedia.</div>

                    <div class="form-grid-3">
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Harga setelah diskon <span class="req">*</span></label>
                            <div class="input-affix">
                                <span>Rp</span>
                                <input type="number" name="harga" value="{{ old('harga') }}" placeholder="0" min="0" required>
                            </div>
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Harga normal <span class="opt">(opsional)</span></label>
                            <div class="input-affix">
                                <span>Rp</span>
                                <input type="number" name="harga_normal" value="{{ old('harga_normal') }}" placeholder="0" min="0">
                            </div>
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Stok tersedia <span class="req">*</span></label>
                            <div class="input-affix">
                                <input type="number" step="0.1" name="stok" value="{{ old('stok') }}" placeholder="Jumlah Tersedia" min="0" required>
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
                            <input type="time" name="mulai_pengambilan" value="{{ old('mulai_pengambilan') }}" class="input-box">
                        </div>
                        <div class="field-group" style="margin-bottom:0;">
                            <label class="field-label">Batas pengambilan</label>
                            <input type="time" name="batas_pengambilan" value="{{ old('batas_pengambilan') }}" class="input-box">
                        </div>
                    </div>
                </section>

                <div style="display:flex; flex-direction:column; gap:20px;">
                    <section class="admin-card">
                        <div class="form-section-title">Foto produk</div>
                        <div class="form-section-desc">Gunakan foto yang jelas dan menarik.</div>

                        <label class="upload-dropzone" for="foto-produk">
                            <input type="file" id="foto-produk" name="gambar" accept="image/png, image/jpeg, image/webp" style="display:none;" onchange="previewFoto(this)">
                            <img id="preview-img" alt="Preview Foto Produk">
                            <div id="upload-placeholder">
                                <div class="upload-ico" style="margin:0 auto 8px;">🖼️</div>
                                <strong>Unggah foto</strong><br>
                                <small>JPG atau PNG, maks. 2 MB</small>
                            </div>
                        </label>

                        <div class="upload-note">
                            <span>ⓘ</span>
                            <span>Foto utama akan ditampilkan di katalog web dan aplikasi mobile.</span>
                        </div>
                    </section>

                    <section class="admin-card">
                        <div class="switch-row">
                            <div>
                                <div class="form-section-title" style="margin-bottom:2px;">Tampilkan produk</div>
                                <div style="font-size:12px; color:#64748b;">Produk langsung terlihat di aplikasi</div>
                            </div>
                            <label class="switch">
                                <input type="checkbox" name="is_active" value="1" id="toggle-tampil" {{ old('is_active', '1') ? 'checked' : '' }} onchange="updateStatusTampil(this)">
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
                <span style="font-size:12px; color:#64748b;"><span style="color:#dc2626;">*</span> Wajib diisi</span>
                <div style="display:flex; gap:10px;">
                    <a href="{{ route('admin.produk.index') }}" class="btn-outline" style="padding:11px 20px;">Batal</a>
                    <button type="submit" class="btn-solid" style="padding:11px 22px;">+ Simpan produk</button>
                </div>
            </div>
        </form>
    </main>
</div>

<script>
    function previewFoto(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function (e) {
                const img = document.getElementById('preview-img');
                img.src = e.target.result;
                img.style.display = 'block';
                document.getElementById('upload-placeholder').style.display = 'none';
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
            text.textContent = 'Produk akan disembunyikan (draft).';
        }
    }
    updateStatusTampil(document.getElementById('toggle-tampil'));
</script>
</body>
</html>