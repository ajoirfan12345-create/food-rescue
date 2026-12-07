<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Edit Detail Produk - FoodRescue</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
    <style>
        .brand-link { text-decoration: none; color: inherit; }
        .brand-logo-img { width: 24px; height: 24px; object-fit: contain; }
        .logout-form { margin-top: 10px; }
        .btn-logout-sidebar {
            width: 100%; padding: 10px 12px; background: #fee2e2; color: #b91c1c;
            border: 1px solid #fecaca; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 600; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 6px;
        }
        .btn-back-produk { padding: 10px 16px; text-decoration: none; }

        .edit-grid {
            display: grid;
            grid-template-columns: minmax(0, 1.85fr) minmax(300px, 1fr);
            gap: 20px;
            align-items: start;
        }
        .edit-col-left, .edit-col-right {
            display: flex;
            flex-direction: column;
            gap: 20px;
        }
        .edit-card {
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 16px;
            padding: 22px 24px;
        }
        .edit-card-head {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 4px;
        }
        .edit-card-title { margin: 0; font-size: 16px; font-weight: 700; color: #0f172a; }
        .edit-card-desc { margin: 4px 0 18px; font-size: 13px; color: #64748b; }
        .edit-badge-muted { font-size: 12px; font-weight: 500; color: #94a3b8; }

        .form-group { display: flex; flex-direction: column; gap: 6px; margin-bottom: 16px; }
        .form-group.no-mb, .form-row-2.no-mb { margin-bottom: 0; }
        .form-row-2 { display: grid; grid-template-columns: 1fr 1fr; gap: 14px; margin-bottom: 16px; }
        .form-row-3 { display: grid; grid-template-columns: 1fr 1fr 1fr; gap: 14px; margin-bottom: 10px; }

        .form-label { font-size: 13px; font-weight: 600; color: #1e293b; }
        .form-label .req { color: #ef4444; }
        .form-label .opt { font-weight: 400; color: #94a3b8; }

        .form-control {
            width: 100%; box-sizing: border-box; padding: 10px 14px;
            border: 1px solid #cbd5e1; border-radius: 10px;
            font-family: inherit; font-size: 13.5px; color: #0f172a;
            background: #ffffff; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .form-control:focus {
            outline: none;
            border-color: #0b4f2c;
            box-shadow: 0 0 0 3px rgba(11, 79, 44, 0.1);
        }
        textarea.form-control { min-height: 96px; resize: vertical; line-height: 1.5; }
        .form-hint { margin: 6px 0 0; font-size: 12px; color: #94a3b8; }

        .input-affix-wrap {
            display: flex; align-items: center; margin-top: 6px;
            border: 1px solid #cbd5e1; border-radius: 10px; background: #ffffff;
            overflow: hidden; transition: border-color 0.2s, box-shadow 0.2s;
        }
        .input-affix-wrap:focus-within {
            border-color: #0b4f2c;
            box-shadow: 0 0 0 3px rgba(11, 79, 44, 0.1);
        }
        .input-prefix, .input-suffix {
            padding: 10px 12px; font-size: 13px; font-weight: 600;
            color: #64748b; background: #f8fafc; user-select: none;
        }
        .input-affix-wrap input {
            border: none; outline: none; width: 100%; padding: 10px 12px;
            font-family: inherit; font-size: 13.5px; color: #0f172a; background: transparent;
        }

        .photo-preview-box {
            width: 100%; height: 185px; border-radius: 12px; overflow: hidden;
            border: 1px solid #e2e8f0; background: #f1f5f9; margin: 14px 0 12px;
        }
        .photo-preview-box img { width: 100%; height: 100%; object-fit: cover; display: block; }
        .hidden-file-input { display: none; }

        .btn-change-photo {
            width: 100%; padding: 10px 14px; background: #ffffff;
            border: 1px solid #cbd5e1; border-radius: 10px; font-family: inherit;
            font-size: 13px; font-weight: 600; color: #1e293b; cursor: pointer;
            display: inline-flex; align-items: center; justify-content: center; gap: 8px;
            transition: background 0.2s, border-color 0.2s;
        }
        .btn-change-photo:hover { background: #f8fafc; border-color: #94a3b8; }

        .catalog-preview-card {
            margin-top: 12px; border: 1px solid #e2e8f0; border-radius: 12px;
            overflow: hidden; background: #ffffff;
        }
        .catalog-preview-img { width: 100%; height: 125px; object-fit: cover; display: block; background: #f1f5f9; }
        .catalog-preview-body { padding: 12px 14px; }
        .catalog-preview-title { margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #0f172a; }
        .catalog-preview-store { margin: 0 0 8px; font-size: 12px; color: #64748b; }
        .catalog-preview-price { margin: 0; font-size: 14px; font-weight: 700; color: #0b4f2c; }

        .toggle-row { display: flex; justify-content: space-between; align-items: center; gap: 12px; }
        .toggle-title { margin: 0 0 2px; font-size: 14px; font-weight: 700; color: #0f172a; }
        .toggle-sub { margin: 0; font-size: 12px; color: #64748b; }

        .switch { position: relative; display: inline-block; width: 46px; height: 26px; flex-shrink: 0; }
        .switch input { opacity: 0; width: 0; height: 0; }
        .slider {
            position: absolute; cursor: pointer; inset: 0;
            background-color: #cbd5e1; border-radius: 999px; transition: 0.25s;
        }
        .slider::before {
            position: absolute; content: ""; height: 20px; width: 20px;
            left: 3px; bottom: 3px; background-color: #ffffff;
            border-radius: 50%; transition: 0.25s; box-shadow: 0 1px 3px rgba(0,0,0,0.2);
        }
        .switch input:checked + .slider { background-color: #0b4f2c; }
        .switch input:checked + .slider::before { transform: translateX(20px); }

        .status-banner {
            margin-top: 14px; padding: 10px 12px; border-radius: 10px;
            font-size: 12.5px; font-weight: 500; background: #dcfce7; color: #15803d;
            display: flex; align-items: center; gap: 8px;
        }
        .status-banner.inactive { background: #f1f5f9; color: #475569; }

        .edit-footer-actions { display: flex; justify-content: flex-end; gap: 12px; margin-top: 4px; }
        .btn-cancel-edit {
            padding: 11px 20px; background: #ffffff; border: 1px solid #cbd5e1;
            border-radius: 10px; font-family: inherit; font-size: 13.5px; font-weight: 600;
            color: #334155; text-decoration: none; display: inline-flex;
            align-items: center; justify-content: center; transition: background 0.2s;
        }
        .btn-cancel-edit:hover { background: #f8fafc; }
        .btn-save-edit {
            padding: 11px 22px; background: #0b4f2c; border: 1px solid #0b4f2c;
            border-radius: 10px; font-family: inherit; font-size: 13.5px; font-weight: 600;
            color: #ffffff; cursor: pointer; display: inline-flex;
            align-items: center; gap: 8px; transition: background 0.2s;
        }
        .btn-save-edit:hover { background: #083b21; }

        .alert-toast {
            display: none; padding: 12px 16px; border-radius: 10px; margin-bottom: 16px;
            font-size: 13.5px; font-weight: 600; background: #dcfce7; color: #15803d;
            border: 1px solid #bbf7d0;
        }

        @media (max-width: 1024px) {
            .edit-grid { grid-template-columns: 1fr; }
            .form-row-2, .form-row-3 { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body class="admin-body">
@php
    $id = (int) ($productId ?? 3);

    $sampleProducts = [
        1 => [
            'nama' => 'Sayuran Sayur Hijau',
            'kategori' => 'Sayur & Buah',
            'toko' => 'Toko Sayur Ibu Ida',
            'deskripsi' => 'Potongan sayuran hijau segar sisa sortir harian yang masih layak konsumsi dan diolah.',
            'harga_diskon' => '2.000',
            'harga_normal' => '5.000',
            'stok' => 24,
            'mulai' => '14:00',
            'batas' => '17:00',
            'gambar' => 'potongan-sayur.jpg',
            'aktif' => true,
        ],
        2 => [
            'nama' => 'Buah Terlalu matang',
            'kategori' => 'Sayur & Buah',
            'toko' => 'Toko Buah Pak Somad',
            'deskripsi' => 'Buah pepaya dan pisang matang sempurna, cocok untuk jus, selai, atau pakan ternak.',
            'harga_diskon' => '5.000',
            'harga_normal' => '12.000',
            'stok' => 3,
            'mulai' => '15:00',
            'batas' => '18:00',
            'gambar' => 'pepaya-matang.jpg',
            'aktif' => true,
        ],
        3 => [
            'nama' => 'Nasi Campur Sisa MBG',
            'kategori' => 'Nasi & Sisa Dapur',
            'toko' => 'Dapur MBG Rajabasa',
            'deskripsi' => 'Nasi dan campuran sayur campur yang dijadikan satu ke dalam plastik kiloan untuk pakan hewan ternak atau yang lainnya.',
            'harga_diskon' => '2.500',
            'harga_normal' => '',
            'stok' => 18,
            'mulai' => '15:00',
            'batas' => '17:00',
            'gambar' => 'nasi-sisa.jpg',
            'aktif' => true,
        ],
        4 => [
            'nama' => 'Ampas Kelapa',
            'kategori' => 'Ampas Kelapa',
            'toko' => 'Penggilingan Sejahtera',
            'deskripsi' => 'Ampas kelapa perasan pertama dari penggilingan santan pagi hari.',
            'harga_diskon' => '2.000',
            'harga_normal' => '',
            'stok' => 0,
            'mulai' => '13:00',
            'batas' => '16:00',
            'gambar' => 'ampas-tahu.jpg',
            'aktif' => false,
        ],
    ];

    $produk = $sampleProducts[$id] ?? $sampleProducts[3];
    $fotoUrl = asset('images/' . $produk['gambar']);
@endphp

<div class="admin-shell">
    <aside class="admin-sidebar">
        <a href="{{ url('/') }}" class="admin-brand brand-link">
            <div class="admin-logo">
                <img src="{{ asset('images/logo-foodrescue.png') }}" alt="Logo FoodRescue" class="brand-logo-img">
            </div>
            <div><strong>FoodRescue</strong><small>Admin dashboard</small></div>
        </a>

        <div class="admin-nav-label">MENU UTAMA</div>
        <nav class="admin-nav">
            <a href="{{ url('/admin/dashboard') }}">▦ Ringkasan</a>
            <a href="{{ url('/admin/produk') }}" class="active">▣ Manajemen Produk</a>
            <a href="{{ url('/admin/transaksi') }}">$ Riwayat Transaksi <span class="nav-badge">8</span></a>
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

        <form action="{{ route('logout') }}" method="POST" class="logout-form">
            @csrf
            <button type="submit" class="btn-logout-sidebar">🚪 Keluar</button>
        </form>
    </aside>

    <main class="admin-main">
        <div class="admin-topbar">
            <div>
                <div class="admin-crumb">FoodRescue / Katalog / Edit produk</div>
                <h1 class="admin-title">Edit detail produk</h1>
            </div>
            <div class="admin-top-actions">
                <a href="{{ url('/admin/produk') }}" class="btn-outline btn-back-produk">← Kembali ke Produk</a>
            </div>
        </div>

        <div id="save-toast" class="alert-toast">✓ Perubahan produk berhasil disimpan!</div>

        <form id="form-edit-produk" enctype="multipart/form-data">
            <input type="hidden" id="product-id" value="{{ $id }}">

            <div class="edit-grid">
                <div class="edit-col-left">
                    <section class="edit-card">
                        <h2 class="edit-card-title">Informasi produk</h2>
                        <p class="edit-card-desc">Detail ini akan tampil pada katalog aplikasi.</p>

                        <div class="form-group">
                            <label class="form-label" for="nama_produk">Nama produk</label>
                            <input type="text" id="nama_produk" name="nama_produk" class="form-control" value="{{ $produk['nama'] }}" required>
                        </div>

                        <div class="form-row-2">
                            <div class="form-group no-mb">
                                <label class="form-label" for="kategori">Kategori</label>
                                <select id="kategori" name="kategori" class="form-control">
                                    <option value="Nasi & Sisa Dapur" {{ $produk['kategori'] === 'Nasi & Sisa Dapur' ? 'selected' : '' }}>Nasi &amp; Sisa Dapur</option>
                                    <option value="Sayur & Buah" {{ $produk['kategori'] === 'Sayur & Buah' ? 'selected' : '' }}>Sayur &amp; Buah</option>
                                    <option value="Ampas Kelapa" {{ $produk['kategori'] === 'Ampas Kelapa' ? 'selected' : '' }}>Ampas Kelapa</option>
                                    <option value="Roti & Kue" {{ $produk['kategori'] === 'Roti & Kue' ? 'selected' : '' }}>Roti &amp; Kue</option>
                                </select>
                            </div>
                            <div class="form-group no-mb">
                                <label class="form-label" for="mitra_toko">Mitra toko</label>
                                <input type="text" id="mitra_toko" name="mitra_toko" class="form-control" value="{{ $produk['toko'] }}" required>
                            </div>
                        </div>

                        <div class="form-group">
                            <label class="form-label" for="deskripsi">Deskripsi produk</label>
                            <textarea id="deskripsi" name="deskripsi" class="form-control">{{ $produk['deskripsi'] }}</textarea>
                            <p class="form-hint">Deskripsi singkat dan jelas membantu pelanggan memilih produk.</p>
                        </div>
                    </section>

                    <section class="edit-card">
                        <h2 class="edit-card-title">Harga &amp; stok</h2>
                        <p class="edit-card-desc">Atur harga khusus dan jumlah porsi yang tersedia.</p>

                        <div class="form-row-3">
                            <div>
                                <label class="form-label" for="harga_diskon">Harga setelah diskon <span class="req">*</span></label>
                                <div class="input-affix-wrap">
                                    <span class="input-prefix">Rp</span>
                                    <input type="text" id="harga_diskon" name="harga_diskon" value="{{ $produk['harga_diskon'] }}" required>
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="harga_normal">Harga normal <span class="opt">(opsional)</span></label>
                                <div class="input-affix-wrap">
                                    <span class="input-prefix">Rp</span>
                                    <input type="text" id="harga_normal" name="harga_normal" value="{{ $produk['harga_normal'] }}" placeholder="-">
                                </div>
                            </div>
                            <div>
                                <label class="form-label" for="stok">Stok tersedia <span class="req">*</span></label>
                                <div class="input-affix-wrap">
                                    <input type="number" id="stok" name="stok" value="{{ $produk['stok'] }}" min="0" required>
                                    <span class="input-suffix">Kg</span>
                                </div>
                            </div>
                        </div>
                        <p class="form-hint">Atur harga surplus dan jumlah stok yang tersedia.</p>
                    </section>

                    <section class="edit-card">
                        <h2 class="edit-card-title">Jadwal pengambilan</h2>
                        <p class="edit-card-desc">Tentukan kapan pembeli dapat mengambil pesanannya.</p>

                        <div class="form-row-2 no-mb">
                            <div class="form-group no-mb">
                                <label class="form-label" for="mulai_pengambilan">Mulai pengambilan <span class="req">*</span></label>
                                <input type="time" id="mulai_pengambilan" name="mulai_pengambilan" class="form-control" value="{{ $produk['mulai'] }}" required>
                            </div>
                            <div class="form-group no-mb">
                                <label class="form-label" for="batas_pengambilan">Batas pengambilan <span class="req">*</span></label>
                                <input type="time" id="batas_pengambilan" name="batas_pengambilan" class="form-control" value="{{ $produk['batas'] }}" required>
                            </div>
                        </div>
                    </section>
                </div>

                <div class="edit-col-right">
                    <section class="edit-card">
                        <div class="edit-card-head">
                            <h2 class="edit-card-title">Foto produk</h2>
                            <span class="edit-badge-muted">1/5 foto</span>
                        </div>

                        <div class="photo-preview-box">
                            <img id="main-photo-preview"
                                 src="{{ $fotoUrl }}"
                                 onerror="this.src='https://placehold.co/400x260/e2e8f0/0b4f2c?text=Foto+Produk'"
                                 alt="{{ $produk['nama'] }}">
                        </div>

                        <input type="file" id="foto_input" name="foto" accept="image/*" class="hidden-file-input">
                        <button type="button" class="btn-change-photo" onclick="document.getElementById('foto_input').click()">
                            ↑ Ganti foto
                        </button>
                        <p class="form-hint">Gunakan foto yang jelas dan menunjukkan kondisi produk sebenarnya.</p>
                    </section>

                    <section class="edit-card">
                        <div class="edit-card-head">
                            <h2 class="edit-card-title">Pratinjau katalog</h2>
                            <span class="edit-badge-muted">📱</span>
                        </div>

                        <div class="catalog-preview-card">
                            <img id="catalog-photo-preview"
                                 class="catalog-preview-img"
                                 src="{{ $fotoUrl }}"
                                 onerror="this.src='https://placehold.co/400x200/e2e8f0/0b4f2c?text=FoodRescue'"
                                 alt="Pratinjau">
                            <div class="catalog-preview-body">
                                <p id="preview-nama" class="catalog-preview-title">{{ $produk['nama'] }}</p>
                                <p id="preview-toko" class="catalog-preview-store">{{ $produk['toko'] }}</p>
                                <p id="preview-harga" class="catalog-preview-price">Rp {{ $produk['harga_diskon'] }}</p>
                            </div>
                        </div>
                    </section>

                    <section class="edit-card">
                        <div class="toggle-row">
                            <div>
                                <p class="toggle-title">Tampilkan produk</p>
                                <p class="toggle-sub">Produk langsung terlihat di aplikasi</p>
                            </div>
                            <label class="switch">
                                <input type="checkbox" id="is_active" name="is_active" {{ $produk['aktif'] ? 'checked' : '' }}>
                                <span class="slider"></span>
                            </label>
                        </div>

                        <div id="status-banner" class="status-banner {{ $produk['aktif'] ? '' : 'inactive' }}">
                            <span id="status-banner-icon">{{ $produk['aktif'] ? '✓' : 'ⓘ' }}</span>
                            <span id="status-banner-text">
                                {{ $produk['aktif'] ? 'Produk akan aktif setelah disimpan.' : 'Produk disembunyikan dari katalog.' }}
                            </span>
                        </div>
                    </section>

                    <div class="edit-footer-actions">
                        <a href="{{ url('/admin/produk') }}" class="btn-cancel-edit">Batalkan</a>
                        <button type="submit" class="btn-save-edit">💾 Simpan perubahan</button>
                    </div>
                </div>
            </div>
        </form>
    </main>
</div>

<script>
    const productId = document.getElementById('product-id').value;
    const namaInput = document.getElementById('nama_produk');
    const tokoInput = document.getElementById('mitra_toko');
    const hargaInput = document.getElementById('harga_diskon');
    const activeToggle = document.getElementById('is_active');
    const fotoInput = document.getElementById('foto_input');

    namaInput.addEventListener('input', () => {
        document.getElementById('preview-nama').textContent = namaInput.value.trim() || 'Nama Produk';
    });

    tokoInput.addEventListener('input', () => {
        document.getElementById('preview-toko').textContent = tokoInput.value.trim() || 'Nama Mitra Toko';
    });

    hargaInput.addEventListener('input', () => {
        const val = hargaInput.value.trim() || '0';
        document.getElementById('preview-harga').textContent = 'Rp ' + val;
    });

    activeToggle.addEventListener('change', () => {
        const banner = document.getElementById('status-banner');
        const icon = document.getElementById('status-banner-icon');
        const text = document.getElementById('status-banner-text');

        if (activeToggle.checked) {
            banner.classList.remove('inactive');
            icon.textContent = '✓';
            text.textContent = 'Produk akan aktif setelah disimpan.';
        } else {
            banner.classList.add('inactive');
            icon.textContent = 'ⓘ';
            text.textContent = 'Produk disembunyikan dari katalog.';
        }
    });

    fotoInput.addEventListener('change', (e) => {
        const file = e.target.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = (ev) => {
            document.getElementById('main-photo-preview').src = ev.target.result;
            document.getElementById('catalog-photo-preview').src = ev.target.result;
        };
        reader.readAsDataURL(file);
    });

    fetch(`/api/produks/${productId}`)
        .then(res => res.ok ? res.json() : null)
        .then(json => {
            const data = json?.data ?? json;
            if (!data || !data.id) return;

            if (data.nama_produk || data.nama) {
                namaInput.value = data.nama_produk ?? data.nama;
                document.getElementById('preview-nama').textContent = namaInput.value;
            }
            if (data.deskripsi) {
                document.getElementById('deskripsi').value = data.deskripsi;
            }
            if (data.harga_diskon ?? data.harga) {
                const h = Number(data.harga_diskon ?? data.harga).toLocaleString('id-ID');
                hargaInput.value = h;
                document.getElementById('preview-harga').textContent = 'Rp ' + h;
            }
            if (data.stok !== undefined) {
                document.getElementById('stok').value = data.stok;
            }
        })
        .catch(() => {});

    document.getElementById('form-edit-produk').addEventListener('submit', async (e) => {
        e.preventDefault();

        const formData = new FormData(e.target);
        formData.append('_method', 'PUT');
        formData.set('is_active', activeToggle.checked ? 1 : 0);

        try {
            await fetch(`/api/produks/${productId}`, {
                method: 'POST',
                headers: {
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
        } catch (_) {}

        const toast = document.getElementById('save-toast');
        toast.style.display = 'block';
        window.scrollTo({ top: 0, behavior: 'smooth' });

        setTimeout(() => {
            window.location.href = "{{ url('/admin/produk') }}";
        }, 900);
    });
</script>
</body>
</html>