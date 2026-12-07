<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Mitra;
use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik Katalog Produk
        $totalProduk    = Produk::count();
        $produkAktif    = Produk::where('is_active', true)->count();
        $produkNonaktif = Produk::where('is_active', false)->count();
        $produkTersedia = Produk::where('is_active', true)->where('stok', '>', 0)->count();
        $stokMenipis    = Produk::where('is_active', true)->where('stok', '>', 0)->where('stok', '<', 5)->count();

        // Statistik Transaksi
        $transaksiHariIni  = Transaksi::whereDate('created_at', Carbon::today())->count();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();
        $nilaiTransaksi    = Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga');
        $kgDiselamatkan    = Transaksi::whereDate('created_at', Carbon::today())
            ->where('status', '!=', 'dibatalkan')
            ->sum('jumlah_kg');

        if ($nilaiTransaksi >= 1000000) {
            $nilaiTransaksiFormatted = 'Rp' . number_format($nilaiTransaksi / 1000000, 2, ',', '.') . ' jt';
        } else {
            $nilaiTransaksiFormatted = 'Rp ' . number_format($nilaiTransaksi, 0, ',', '.');
        }

        // 5 Transaksi Terbaru
        $transaksiTerbaru = Transaksi::with(['user', 'produk'])
            ->latest()
            ->take(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalProduk',
            'produkAktif',
            'produkNonaktif',
            'produkTersedia',
            'stokMenipis',
            'transaksiHariIni',
            'transaksiMenunggu',
            'nilaiTransaksiFormatted',
            'kgDiselamatkan',
            'transaksiTerbaru'
        ));
    }

    public function transaksi()
    {
        // KPI Transaksi
        $transaksiHariIni  = Transaksi::whereDate('created_at', Carbon::today())->count();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();
        $pembatalanHariIni = Transaksi::whereDate('created_at', Carbon::today())
            ->where('status', 'dibatalkan')
            ->count();

        $nilaiTransaksi = Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga');
        if ($nilaiTransaksi >= 1000000) {
            $nilaiTransaksiFormatted = 'Rp' . number_format($nilaiTransaksi / 1000000, 2, ',', '.') . ' jt';
        } else {
            $nilaiTransaksiFormatted = 'Rp ' . number_format($nilaiTransaksi, 0, ',', '.');
        }

        // Hitungan per Tab Status
        $totalSemuaTransaksi = Transaksi::count();
        $countMenunggu       = $transaksiMenunggu;
        $countSiapDiambil    = Transaksi::where('status', 'siap_diambil')->count();
        $countSelesai        = Transaksi::where('status', 'selesai')->count();
        $countDibatalkan     = Transaksi::where('status', 'dibatalkan')->count();

        // Daftar Transaksi (10 per halaman) & Data Mitra
        $transaksis = Transaksi::with(['user', 'produk'])
            ->latest()
            ->paginate(10);

        $mitras = Mitra::all()->keyBy('id');

        return view('admin.transaksi', compact(
            'transaksiHariIni',
            'nilaiTransaksiFormatted',
            'transaksiMenunggu',
            'pembatalanHariIni',
            'totalSemuaTransaksi',
            'countMenunggu',
            'countSiapDiambil',
            'countSelesai',
            'countDibatalkan',
            'transaksis',
            'mitras'
        ));
    }

    public function laporan()
    {
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        // KPI Utama Laporan
        $totalTransaksi = Transaksi::count();
        $totalPendapatan = Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga');
        if ($totalPendapatan >= 1000000) {
            $totalPendapatanFormatted = 'Rp' . number_format($totalPendapatan / 1000000, 2, ',', '.') . ' jt';
        } else {
            $totalPendapatanFormatted = 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
        }

        $totalKgTerselamatkan = Transaksi::where('status', '!=', 'dibatalkan')->sum('jumlah_kg');
        $mitraAktif           = Mitra::where('is_active', true)->count();

        // Grafik Tren Transaksi 8 Hari Terakhir
        $rawChart = [];
        for ($i = 7; $i >= 0; $i--) {
            $tanggal = Carbon::today()->subDays($i);
            $jumlah  = Transaksi::whereDate('created_at', $tanggal)->count();
            $rawChart[] = [
                'tgl'      => $tanggal->format('d M'),
                'jumlah'   => $jumlah,
                'is_today' => $i === 0,
            ];
        }

        $maxJumlah = max(array_column($rawChart, 'jumlah'));
        $bars = [];
        foreach ($rawChart as $item) {
            if ($maxJumlah > 0 && $item['jumlah'] > 0) {
                $persenTinggi = max(15, round(($item['jumlah'] / $maxJumlah) * 100));
            } else {
                $persenTinggi = 10;
            }

            $bg = '#a7f3d0';
            if ($item['is_today']) {
                $bg = '#0b4f2c';
            } elseif ($persenTinggi >= 70) {
                $bg = '#34d399';
            }

            $bars[] = [
                'tgl'    => $item['tgl'],
                'h'      => $persenTinggi . '%',
                'bg'     => $bg,
                'jumlah' => $item['jumlah'],
            ];
        }

        // Ringkasan Status Pesanan
        $selesaiCount    = Transaksi::where('status', 'selesai')->count();
        $menungguCount   = Transaksi::whereIn('status', ['menunggu', 'siap_diambil'])->count();
        $dibatalkanCount = Transaksi::where('status', 'dibatalkan')->count();

        $selesaiPersen    = $totalTransaksi > 0 ? round(($selesaiCount / $totalTransaksi) * 100) : 0;
        $menungguPersen   = $totalTransaksi > 0 ? round(($menungguCount / $totalTransaksi) * 100) : 0;
        $dibatalkanPersen = $totalTransaksi > 0 ? round(($dibatalkanCount / $totalTransaksi) * 100) : 0;

        // Produk Paling Diminati (Top 5)
        $topPenjualan = Transaksi::select(
                'produk_id',
                DB::raw('SUM(jumlah_kg) as total_kg'),
                DB::raw('SUM(total_harga) as total_pendapatan')
            )
            ->where('status', '!=', 'dibatalkan')
            ->groupBy('produk_id')
            ->orderByDesc('total_kg')
            ->take(5)
            ->get();

        $produks   = Produk::all()->keyBy('id_produk');
        $kategoris = Kategori::all()->keyBy('id_kategori');

        $produkTerlaris = [];
        foreach ($topPenjualan as $row) {
            $prod = $produks->get($row->produk_id);
            $kat  = $prod ? $kategoris->get($prod->id_kategori) : null;

            $produkTerlaris[] = [
                'nama'       => $prod->nama_produk ?? 'Produk dihapus',
                'kategori'   => $kat->nama_kategori ?? 'Umum',
                'terjual'    => $row->total_kg . ' Kg',
                'pendapatan' => 'Rp ' . number_format($row->total_pendapatan, 0, ',', '.'),
            ];
        }

        return view('admin.laporan', compact(
            'transaksiMenunggu',
            'totalTransaksi',
            'totalPendapatanFormatted',
            'totalKgTerselamatkan',
            'mitraAktif',
            'bars',
            'selesaiCount',
            'selesaiPersen',
            'menungguCount',
            'menungguPersen',
            'dibatalkanCount',
            'dibatalkanPersen',
            'produkTerlaris'
        ));
    }

    // =========================================================
    // MANAJEMEN PRODUK (LIST -> TAMBAH -> EDIT -> HAPUS)
    // =========================================================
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
            $query->where('id_kategori', $request->query('kategori'));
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

        $produks = $query->paginate(10)->withQueryString();
        $kategoris = Kategori::orderBy('nama_kategori')->get();

        $totalProduk     = Produk::count();
        $aktifDitayangkan = Produk::where('is_active', true)->count();
        $stokMenipis     = Produk::where('is_active', true)->where('stok', '>', 0)->where('stok', '<=', 5)->count();
        $tidakDitayangkan = Produk::where('is_active', false)->count();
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
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.tambah-produk', compact('kategoris', 'transaksiMenunggu'));
    }

    public function storeProduk(Request $request)
    {
        $validated = $request->validate([
            'nama_produk'       => 'required|string|max:150',
            'id_kategori'       => 'required|exists:kategoris,id_kategori',
            'nama_toko'         => 'required|string|max:150',
            'deskripsi'         => 'nullable|string',
            'harga'             => 'required|numeric|min:0',
            'harga_normal'      => 'nullable|numeric|min:0',
            'stok'              => 'required|numeric|min:0',
            'mulai_pengambilan' => 'nullable|string|max:20',
            'batas_pengambilan' => 'nullable|string|max:20',
            'gambar'            => 'nullable|image|max:2048',
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = $request->file('gambar')->store('produk', 'public');
        }

        $data = [
            'id_kategori'       => $validated['id_kategori'],
            'mitra_id'          => null, // Tidak membuat mitra palsu di tabel mitras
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

        if ($gambarPath) {
            $data['gambar'] = $gambarPath;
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
        $produk = Produk::with(['kategori', 'mitra'])->findOrFail($id);
        $kategoris = Kategori::orderBy('nama_kategori')->get();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.edit-produk', compact('produk', 'kategoris', 'transaksiMenunggu'));
    }

    public function updateProduk(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $validated = $request->validate([
            'nama_produk'       => 'required|string|max:150',
            'id_kategori'       => 'required|exists:kategoris,id_kategori',
            'nama_toko'         => 'required|string|max:150',
            'deskripsi'         => 'nullable|string',
            'harga'             => 'required|numeric|min:0',
            'harga_normal'      => 'nullable|numeric|min:0',
            'stok'              => 'required|numeric|min:0',
            'mulai_pengambilan' => 'nullable|string|max:20',
            'batas_pengambilan' => 'nullable|string|max:20',
            'gambar'            => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && str_starts_with($produk->gambar, 'produk/') && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }
            $produk->gambar = $request->file('gambar')->store('produk', 'public');
        }

        $produk->nama_produk       = $validated['nama_produk'];
        $produk->id_kategori       = $validated['id_kategori'];
        $produk->deskripsi         = $validated['deskripsi'] ?? null;
        $produk->harga             = $validated['harga'];
        $produk->harga_normal      = $validated['harga_normal'] ?? null;
        $produk->stok              = $validated['stok'];
        $produk->mulai_pengambilan = $validated['mulai_pengambilan'] ?? null;
        $produk->batas_pengambilan = $validated['batas_pengambilan'] ?? null;
        $produk->is_active         = $request->boolean('is_active');

        // Jika produk berasal dari web (mitra_id null), simpan nama toko di link_eksternal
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
        $nama = $produk->nama_produk;

        if ($produk->gambar && str_starts_with($produk->gambar, 'produk/') && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->delete();

        return redirect()->route('admin.produk.index')
            ->with('success', 'Produk "' . $nama . '" berhasil dihapus.');
    }

    private function hasProdukColumn(string $column): bool
    {
        return DB::getSchemaBuilder()->hasColumn('produks', $column);
    }

    // =========================================================
    // KELOLA PENGGUNA (USERS MOBILE & MITRA TERDAFTAR)
    // =========================================================
    public function pengguna(Request $request)
    {
        $roleFilter = $request->query('role', 'semua');
        $search = trim((string) $request->query('q', ''));

        $pembeliQuery = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        });

        $usersQuery = (clone $pembeliQuery)->withCount('transaksis')->latest();
        if ($search !== '') {
            $usersQuery->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }
        $users = ($roleFilter === 'mitra') ? collect() : $usersQuery->get();

        $mitrasQuery = Mitra::withCount('produks')->latest();
        if ($search !== '') {
            $mitrasQuery->where(function ($q) use ($search) {
                $q->where('nama_toko', 'like', "%{$search}%")
                    ->orWhere('alamat', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }
        $mitras = ($roleFilter === 'pembeli') ? collect() : $mitrasQuery->get();

        $totalPembeli      = (clone $pembeliQuery)->count();
        $totalMitra        = Mitra::count();
        $totalPengguna     = $totalPembeli + $totalMitra;
        $mitraAktif        = Mitra::where('is_active', true)->count();
        $transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();

        return view('admin.pengguna', compact(
            'users',
            'mitras',
            'roleFilter',
            'search',
            'totalPengguna',
            'totalPembeli',
            'totalMitra',
            'mitraAktif',
            'transaksiMenunggu'
        ));
    }

    public function destroyPengguna($id)
    {
        $user = User::where(function ($q) {
            $q->whereNull('role')->orWhere('role', '!=', 'admin');
        })->findOrFail($id);

        $nama = $user->name;
        $user->delete();

        return redirect()->route('admin.pengguna')
            ->with('success', 'Akun pengguna "' . $nama . '" berhasil dihapus.');
    }

    public function destroyMitra($id)
    {
        $mitra = Mitra::findOrFail($id);
        $nama = $mitra->nama_toko;

        // Lepas relasi produk agar produk tetap aman tidak ikut terhapus
        Produk::where('mitra_id', $mitra->id)->update(['mitra_id' => null]);
        $mitra->delete();

        return redirect()->route('admin.pengguna')
            ->with('success', 'Data mitra "' . $nama . '" berhasil dihapus.');
    }
}