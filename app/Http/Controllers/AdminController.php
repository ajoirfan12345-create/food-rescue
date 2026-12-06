<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdminController extends Controller
{
    public function dashboard()
    {
        // Statistik Katalog Produk
        $totalProduk    = Produk::count();
        $produkAktif    = Produk::where('is_active', true)->count();$produkNonaktif = Produk::where('is_active', false)->count();
        $produkTersedia = Produk::where('is_active', true)->where('stok', '>', 0)->count();$stokMenipis    = Produk::where('is_active', true)->where('stok', '>', 0)->where('stok', '<', 5)->count();

        // Statistik Transaksi
        $transaksiHariIni  = Transaksi::whereDate('created_at', Carbon::today())->count();$transaksiMenunggu = Transaksi::where('status', 'menunggu')->count();
        $nilaiTransaksi    = Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga');$kgDiselamatkan    = Transaksi::whereDate('created_at', Carbon::today())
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
        $transaksiHariIni    = Transaksi::whereDate('created_at', Carbon::today())->count();
        $transaksiMenunggu   = Transaksi::where('status', 'menunggu')->count();$pembatalanHariIni   = Transaksi::whereDate('created_at', Carbon::today())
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
        $countMenunggu       =$transaksiMenunggu;
        $countSiapDiambil    = Transaksi::where('status', 'siap_diambil')->count();
        $countSelesai        = Transaksi::where('status', 'selesai')->count();$countDibatalkan     = Transaksi::where('status', 'dibatalkan')->count();

        // Daftar Transaksi (10 per halaman) & Data Mitra
        $transaksis = Transaksi::with(['user', 'produk'])
            ->latest()
            ->paginate(10);

        $mitras = DB::table('mitras')->get()->keyBy('id');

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
        $totalTransaksi = Transaksi::count();$totalPendapatan = Transaksi::where('status', '!=', 'dibatalkan')->sum('total_harga');
        if ($totalPendapatan >= 1000000) {
            $totalPendapatanFormatted = 'Rp' . number_format($totalPendapatan / 1000000, 2, ',', '.') . ' jt';
        } else {
            $totalPendapatanFormatted = 'Rp ' . number_format($totalPendapatan, 0, ',', '.');
        }

        $totalKgTerselamatkan = Transaksi::where('status', '!=', 'dibatalkan')->sum('jumlah_kg');$mitraAktif           = DB::table('mitras')->count();

        // Grafik Tren Transaksi 8 Hari Terakhir
        $rawChart = [];
        for ($i = 7; $i >= 0; $i--) {$tanggal = Carbon::today()->subDays($i);$jumlah  = Transaksi::whereDate('created_at', $tanggal)->count();$rawChart[] = [
                'tgl'    => $tanggal->format('d M'),
                'jumlah' => $jumlah,
                'is_today' => $i === 0,
            ];
        }

        $maxJumlah = max(array_column($rawChart, 'jumlah'));$bars = [];
        foreach ($rawChart as$item) {
            if ($maxJumlah > 0 &&$item['jumlah'] > 0) {
                $persenTinggi = max(15, round(($item['jumlah'] / $maxJumlah) * 100)); } else {$persenTinggi = 10;
            }

            $bg = '#a7f3d0';
            if ($item['is_today']) {$bg = '#0b4f2c';
            } elseif ($persenTinggi >= 70) {$bg = '#34d399';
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
        $menungguCount   = Transaksi::whereIn('status', ['menunggu', 'siap_diambil'])->count();$dibatalkanCount = Transaksi::where('status', 'dibatalkan')->count();

        $selesaiPersen    =$totalTransaksi > 0 ? round(($selesaiCount / $totalTransaksi) * 100) : 0;
        $menungguPersen   =$totalTransaksi > 0 ? round(($menungguCount / $totalTransaksi) * 100) : 0;
        $dibatalkanPersen =$totalTransaksi > 0 ? round(($dibatalkanCount / $totalTransaksi) * 100) : 0;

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

        $produks   = Produk::all()->keyBy('id_produk');$kategoris = DB::table('kategoris')->get()->keyBy('id_kategori');

        $produkTerlaris = [];
        foreach ($topPenjualan as $row) {$prod = $produks->get($row->produk_id);
            $kat  =$prod ? $kategoris->get($prod->id_kategori) : null;

            $produkTerlaris[] = [
                'nama'       => $prod->nama_produk ?? 'Produk dihapus',
                'kategori'   => $kat->nama_kategori ?? ($kat->nama ?? 'Umum'),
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
}