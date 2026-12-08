<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Mitra;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $totalProduk              = Produk::count();
        $aktifDitayangkan         = Produk::where('is_active', true)->count();
        $produkAktif              = $aktifDitayangkan;
        $produkNonaktif           = Produk::where('is_active', false)->count();
        $tidakDitayangkan         = $produkNonaktif;
        $produkTersedia           = Produk::where('is_active', true)->where('stok', '>', 0)->count();
        $stokMenipis              = Produk::where('is_active', true)->where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $persenAktif              = $totalProduk > 0 ? round(($produkAktif / $totalProduk) * 100) : 0;

        $totalTransaksi           = Transaksi::count();
        $transaksiHariIni         = Transaksi::whereDate('created_at', today())->count();
        $transaksiMenunggu        = Transaksi::where('status', 'menunggu')->count();
        $transaksiDiproses        = Transaksi::where('status', 'diproses')->count();
        $transaksiSelesai         = Transaksi::where('status', 'selesai')->count();
        $transaksiDibatalkan      = Transaksi::where('status', 'dibatalkan')->count();
        $totalKgDiselamatkan      = Transaksi::where('status', '!=', 'dibatalkan')->sum('jumlah_kg');
        $totalKgTerselamatkan     = $totalKgDiselamatkan;
        $totalPendapatan          = Schema::hasColumn('transaksis', 'total_harga')
            ? Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga')
            : 0;
        $totalPendapatanFormatted = 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
        $nilaiTransaksiFormatted  = $totalPendapatanFormatted;

        $totalPengguna            = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        })->count();
        $totalMitra               = Mitra::count();
        $mitraAktif               = $totalMitra;

        $relations = [];
        if (method_exists(Transaksi::class, 'user')) {
            $relations[] = 'user';
        }
        if (method_exists(Transaksi::class, 'produk')) {
            $relations[] = 'produk';
        }

        $transaksiTerbaru = Transaksi::with($relations)->latest()->take(5)->get();
        $produkTerbaru    = Produk::with(['kategori', 'mitra'])->latest('id_produk')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'aktifDitayangkan',
            'produkAktif',
            'produkNonaktif',
            'tidakDitayangkan',
            'produkTersedia',
            'stokMenipis',
            'persenAktif',
            'totalTransaksi',
            'transaksiHariIni',
            'transaksiMenunggu',
            'transaksiDiproses',
            'transaksiSelesai',
            'transaksiDibatalkan',
            'totalKgDiselamatkan',
            'totalKgTerselamatkan',
            'totalPendapatan',
            'totalPendapatanFormatted',
            'nilaiTransaksiFormatted',
            'totalPengguna',
            'totalMitra',
            'mitraAktif',
            'transaksiTerbaru',
            'produkTerbaru'
        ));
    }

    public function transaksi(Request $request)
    {
        $relations = [];
        if (method_exists(Transaksi::class, 'user')) {
            $relations[] = 'user';
        }
        if (method_exists(Transaksi::class, 'produk')) {
            $relations[] = 'produk';
        }

        $query = Transaksi::with($relations)->latest();

        $statusFilter = $request->query('status', 'semua');
        if ($statusFilter !== 'semua') {
            $query->where('status', $statusFilter);
        }

        if ($request->filled('q')) {
            $q = trim($request->query('q'));
            $query->where(function ($sub) use ($q) {
                if (Schema::hasColumn('transaksis', 'kode_transaksi')) {
                    $sub->where('kode_transaksi', 'like', "%{$q}%");
                }
                if (method_exists(Transaksi::class, 'user')) {
                    $sub->orWhereHas('user', function ($u) use ($q) {
                        $u->where('name', 'like', "%{$q}%");
                    });
                }
                if (method_exists(Transaksi::class, 'produk')) {
                    $sub->orWhereHas('produk', function ($p) use ($q) {
                        $p->where('nama_produk', 'like', "%{$q}%");
                    });
                }
            });
        }

        $transaksis               = $query->paginate(10)->withQueryString();
        $totalTransaksi           = Transaksi::count();
        $transaksiMenunggu        = Transaksi::where('status', 'menunggu')->count();
        $transaksiDiproses        = Transaksi::where('status', 'diproses')->count();
        $transaksiSelesai         = Transaksi::where('status', 'selesai')->count();
        $transaksiDibatalkan      = Transaksi::where('status', 'dibatalkan')->count();
        $totalPendapatan          = Schema::hasColumn('transaksis', 'total_harga')
            ? Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga')
            : 0;
        $totalPendapatanFormatted = 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
        $nilaiTransaksiFormatted  = $totalPendapatanFormatted;

        return view('admin.transaksi', compact(
            'transaksis',
            'statusFilter',
            'totalTransaksi',
            'transaksiMenunggu',
            'transaksiDiproses',
            'transaksiSelesai',
            'transaksiDibatalkan',
            'totalPendapatan',
            'totalPendapatanFormatted',
            'nilaiTransaksiFormatted'
        ));
    }

    public function laporan()
    {
        $totalProduk              = Produk::count();
        $aktifDitayangkan         = Produk::where('is_active', true)->count();
        $produkAktif              = $aktifDitayangkan;
        $produkNonaktif           = Produk::where('is_active', false)->count();
        $totalTransaksi           = Transaksi::count();
        $transaksiHariIni         = Transaksi::whereDate('created_at', today())->count();
        $transaksiMenunggu        = Transaksi::where('status', 'menunggu')->count();
        $transaksiDiproses        = Transaksi::where('status', 'diproses')->count();
        $transaksiSelesai         = Transaksi::where('status', 'selesai')->count();
        $transaksiDibatalkan      = Transaksi::where('status', 'dibatalkan')->count();

        $selesaiCount             = $transaksiSelesai;
        $menungguCount            = $transaksiMenunggu + $transaksiDiproses;
        $dibatalkanCount          = $transaksiDibatalkan;
        $diprosesCount            = $transaksiDiproses;

        $selesaiPersen            = $totalTransaksi > 0 ? round(($selesaiCount / $totalTransaksi) * 100) : 0;
        $menungguPersen           = $totalTransaksi > 0 ? round(($menungguCount / $totalTransaksi) * 100) : 0;
        $dibatalkanPersen         = $totalTransaksi > 0 ? round(($dibatalkanCount / $totalTransaksi) * 100) : 0;
        $diprosesPersen           = $totalTransaksi > 0 ? round(($diprosesCount / $totalTransaksi) * 100) : 0;

        $totalKgDiselamatkan      = Transaksi::where('status', '!=', 'dibatalkan')->sum('jumlah_kg');
        $totalKgTerselamatkan     = $totalKgDiselamatkan;
        $totalPendapatan          = Schema::hasColumn('transaksis', 'total_harga')
            ? Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga')
            : 0;
        $totalPendapatanFormatted = 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
        $nilaiTransaksiFormatted  = $totalPendapatanFormatted;
        $totalPengguna            = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        })->count();
        $totalMitra               = Mitra::count();
        $mitraAktif               = $totalMitra;
        $kategoris                = $this->syncKategoris();

        $harian = [];
        for ($i = 7; $i >= 0; $i--) {
            $tanggal = now()->subDays($i);
            $jumlah  = Transaksi::whereDate('created_at', $tanggal->toDateString())->count();
            $harian[] = [
                'tgl'    => $tanggal->format('d M'),
                'jumlah' => $jumlah,
            ];
        }
        $maxJumlah = max(array_column($harian, 'jumlah') ?: [0]);
        $bars = array_map(function ($item) use ($maxJumlah) {
            $persen = ($maxJumlah > 0 && $item['jumlah'] > 0)
                ? max(14, round(($item['jumlah'] / $maxJumlah) * 100))
                : 8;
            return [
                'tgl'    => $item['tgl'],
                'jumlah' => $item['jumlah'],
                'h'      => $persen . '%',
                'bg'     => $item['jumlah'] > 0 ? '#0b4f2c' : '#e2e8f0',
            ];
        }, $harian);

        $relations = [];
        if (method_exists(Transaksi::class, 'user')) {
            $relations[] = 'user';
        }
        if (method_exists(Transaksi::class, 'produk')) {
            $relations[] = 'produk';
        }
        $transaksis     = Transaksi::with($relations)->latest()->take(10)->get();
        $produkTerlaris = Produk::with(['kategori', 'mitra'])->latest('id_produk')->take(5)->get();
        $topProduk      = $produkTerlaris;
        $topMitra       = Mitra::take(5)->get();

        return view('admin.laporan', compact(
            'totalProduk',
            'aktifDitayangkan',
            'produkAktif',
            'produkNonaktif',
            'totalTransaksi',
            'transaksiHariIni',
            'transaksiMenunggu',
            'transaksiDiproses',
            'transaksiSelesai',
            'transaksiDibatalkan',
            'selesaiCount',
            'menungguCount',
            'dibatalkanCount',
            'diprosesCount',
            'selesaiPersen',
            'menungguPersen',
            'dibatalkanPersen',
            'diprosesPersen',
            'totalKgDiselamatkan',
            'totalKgTerselamatkan',
            'totalPendapatan',
            'totalPendapatanFormatted',
            'nilaiTransaksiFormatted',
            'totalPengguna',
            'totalMitra',
            'mitraAktif',
            'kategoris',
            'bars',
            'transaksis',
            'produkTerlaris',
            'topProduk',
            'topMitra'
        ));
    }

    public function pengguna(Request $request)
    {
        $search     = trim((string) $request->query('q', ''));
        $roleFilter = $request->query('role', 'semua');

        $mitraQuery = Mitra::latest();
        $userQuery  = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        })->latest();

        if ($search !== '') {
            $mitraQuery->where(function ($q) use ($search) {
                $q->where('nama_toko', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });

            $userQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $mitras = $roleFilter === 'pembeli' ? collect() : $mitraQuery->get();
        $users  = $roleFilter === 'mitra' ? collect() : $userQuery->get();

        $totalMitra    = Mitra::count();
        $mitraAktif    = $totalMitra;
        $totalPembeli  = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        })->count();
        $totalPengguna = $totalMitra + $totalPembeli;

        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.pengguna', compact(
            'users',
            'mitras',
            'search',
            'roleFilter',
            'totalPengguna',
            'totalMitra',
            'mitraAktif',
            'totalPembeli',
            'transaksiMenunggu'
        ));
    }

    public function destroyPengguna($id)
    {
        $user = User::findOrFail($id);

        if (auth()->id() === $user->id) {
            return back()->with('error', 'Akun admin yang sedang login tidak dapat dihapus.');
        }

        $user->delete();

        return back()->with('success', 'Pengguna berhasil dihapus.');
    }

    public function destroyMitra($id)
    {
        $mitra = Mitra::findOrFail($id);
        $mitra->delete();

        return back()->with('success', 'Mitra berhasil dihapus.');
    }

    public function produk(Request $request)
    {
        $query = Produk::with(['kategori', 'mitra'])->latest('id_produk');

        $statusFilter = $request->query('status', 'semua');
        if ($statusFilter === 'aktif') {
            $query->where('is_active', true);
        } elseif ($statusFilter === 'menipis') {
            $query->where('is_active', true)->where('stok', '>', 0)->where('stok', '<=', 5);
        } elseif ($statusFilter === 'tidak_tayang') {
            $query->where('is_active', false);
        }

        if ($request->filled('kategori')) {
            $katId = (string) $request->query('kategori');
            $query->where(function ($sub) use ($katId) {
                $sub->where('id_kategori', $katId);
                if ($this->hasProdukColumn('kategori_ids')) {
                    $sub->orWhere('kategori_ids', 'like', '%"' . $katId . '"%');
                }
            });
        }

        if ($request->filled('q')) {
            $q = trim($request->query('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('nama_produk', 'like', "%{$q}%")
                    ->orWhere('link_eksternal', 'like', "%{$q}%")
                    ->orWhereHas('mitra', function ($m) use ($q) {
                        $m->where('nama_toko', 'like', "%{$q}%");
                    });
            });
        }

        $produks   = $query->paginate(10)->withQueryString();
        $kategoris = $this->syncKategoris();

        $totalProduk       = Produk::count();
        $aktifDitayangkan  = Produk::where('is_active', true)->count();
        $stokMenipis       = Produk::where('is_active', true)->where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $tidakDitayangkan  = Produk::where('is_active', false)->count();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.produk', compact(
            'produks',
            'kategoris',
            'statusFilter',
            'totalProduk',
            'aktifDitayangkan',
            'stokMenipis',
            'tidakDitayangkan',
            'transaksiMenunggu'
        ));
    }

    public function createProduk()
    {
        $kategoris         = $this->syncKategoris();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.tambah-produk', compact('kategoris', 'transaksiMenunggu'));
    }

    public function storeProduk(Request $request)
    {
        $validated = $request->validate([
            'nama_produk'       => 'required|string|max:150',
            'id_kategori'       => 'required|array|min:1',
            'id_kategori.*'     => 'exists:kategoris,id_kategori',
            'nama_toko'         => 'required|string|max:150',
            'deskripsi'         => 'nullable|string',
            'harga'             => 'required|numeric|min:0',
            'harga_normal'      => 'nullable|numeric|min:0',
            'stok'              => 'required|numeric|min:0',
            'mulai_pengambilan' => 'nullable|string|max:20',
            'batas_pengambilan' => 'nullable|string|max:20',
            'gambar'            => 'nullable|array|max:5',
            'gambar.*'          => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $this->ensureKategoriIdsColumn();

        $kategoriIds = array_values(array_unique(array_map('strval', $validated['id_kategori'])));

        $gambarPaths = [];
        if ($request->hasFile('gambar')) {
            foreach ($request->file('gambar') as $file) {
                $gambarPaths[] = $file->store('produk', 'public');
            }
        }

        $data = [
            'id_kategori'       => (int) $kategoriIds[0],
            'mitra_id'          => null,
            'link_eksternal'    => $validated['nama_toko'],
            'nama_produk'       => $validated['nama_produk'],
            'deskripsi'         => $validated['deskripsi'] ?? null,
            'harga'             => $validated['harga'],
            'harga_normal'      => $validated['harga_normal'] ?? null,
            'stok'              => $validated['stok'],
            'mulai_pengambilan' => $validated['mulai_pengambilan'] ?? null,
            'batas_pengambilan' => $validated['batas_pengambilan'] ?? null,
            'is_active'         => $request->boolean('is_active', true),
        ];

        if ($this->hasProdukColumn('kategori_ids')) {
            $data['kategori_ids'] = $kategoriIds;
        }

        if (count($gambarPaths) > 1) {
            $data['gambar'] = json_encode($gambarPaths);
        } elseif (count($gambarPaths) === 1) {
            $data['gambar'] = $gambarPaths[0];
        }

        if (auth()->check() && $this->hasProdukColumn('id_admin')) {
            $data['id_admin'] = auth()->id();
        }

        Produk::create($data);

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $validated['nama_produk'] . '" berhasil ditambahkan ke katalog.');
    }

    public function editProduk($id)
    {
        $produk            = Produk::findOrFail($id);
        $kategoris         = $this->syncKategoris();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.edit-produk', compact('produk', 'kategoris', 'transaksiMenunggu'));
    }

    public function updateProduk(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk'       => 'required|string|max:150',
            'id_kategori'       => 'required|array|min:1',
            'id_kategori.*'     => 'exists:kategoris,id_kategori',
            'nama_toko'         => 'required|string|max:150',
            'deskripsi'         => 'nullable|string',
            'harga'             => 'required|numeric|min:0',
            'harga_normal'      => 'nullable|numeric|min:0',
            'stok'              => 'required|numeric|min:0',
            'mulai_pengambilan' => 'nullable|string|max:20',
            'batas_pengambilan' => 'nullable|string|max:20',
            'gambar'            => 'nullable|array|max:5',
            'gambar.*'          => 'image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $this->ensureKategoriIdsColumn();

        $kategoriIds = array_values(array_unique(array_map('strval', $validated['id_kategori'])));

        if ($request->hasFile('gambar')) {
            $this->deleteProdukImages($produk->gambar);

            $gambarPaths = [];
            foreach ($request->file('gambar') as $file) {
                $gambarPaths[] = $file->store('produk', 'public');
            }

            $produk->gambar = count($gambarPaths) > 1
                ? json_encode($gambarPaths)
                : ($gambarPaths[0] ?? null);
        }

        $produk->nama_produk       = $validated['nama_produk'];
        $produk->id_kategori       = (int) $kategoriIds[0];
        if ($this->hasProdukColumn('kategori_ids')) {
            $produk->kategori_ids  = $kategoriIds;
        }
        $produk->deskripsi         = $validated['deskripsi'] ?? null;
        $produk->harga             = $validated['harga'];
        $produk->harga_normal      = $validated['harga_normal'] ?? null;
        $produk->stok              = $validated['stok'];
        $produk->mulai_pengambilan = $validated['mulai_pengambilan'] ?? null;
        $produk->batas_pengambilan = $validated['batas_pengambilan'] ?? null;
        $produk->is_active         = $request->boolean('is_active');

        if (is_null($produk->mitra_id)) {
            $produk->link_eksternal = $validated['nama_toko'];
        }

        $produk->save();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Perubahan produk "' . $produk->nama_produk . '" berhasil disimpan.');
    }

    public function destroyProduk($id)
    {
        $produk = Produk::findOrFail($id);
        $this->deleteProdukImages($produk->gambar);
        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus.');
    }

    private function syncKategoris()
    {
        $defaults = [
            'Ampas Tahu',
            'Sayur & Buah',
            'Roti Kering',
            'Nasi & Dapur',
            'Ampas Kelapa',
        ];

        foreach ($defaults as $nama) {
            Kategori::firstOrCreate(['nama_kategori' => $nama]);
        }

        return Kategori::orderBy('id_kategori')->get();
    }

    private function hasProdukColumn(string $column): bool
    {
        return Schema::hasColumn('produks', $column);
    }

    private function ensureKategoriIdsColumn(): void
    {
        if (!$this->hasProdukColumn('kategori_ids')) {
            try {
                DB::statement('ALTER TABLE produks ADD COLUMN kategori_ids TEXT NULL AFTER id_kategori');
            } catch (\Throwable $e) {
                // Abaikan jika hak akses DDL dibatasi
            }
        }
    }

    private function deleteProdukImages(?string $gambar): void
    {
        if (empty($gambar)) {
            return;
        }

        $paths = str_starts_with(trim($gambar), '[')
            ? (json_decode($gambar, true) ?? [])
            : [$gambar];

        foreach ($paths as $path) {
            if ($path && str_starts_with($path, 'produk/')) {
                Storage::disk('public')->delete($path);
            }
        }
    }
}