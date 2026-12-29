<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Obat;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // 🚀 GANTI NAMA METHOD-NYA JADI DASHBOARD SESUAI SEAT BELT ROUTING LU
    public function dashboard()
    {
        // 1. Hitung total jenis obat
        $totalObat = Obat::count();

        // 2. Hitung berapa obat yang stoknya di bawah stok_minimal
        $obatKritis = Obat::with('batches')
            ->get()
            ->filter(function ($obat) {
                $totalStok = $obat->batches->sum('jumlah_stok');
                return $totalStok <= $obat->stok_minimal;
            })
            ->count();

        // 3. Ambil 5 riwayat aktivitas mutasi terbaru
        $aktivitasTerbaru = DB::table('mutasi_obats')
            ->join('obats', 'mutasi_obats.obat_id', '=', 'obats.id')
            ->join('users', 'mutasi_obats.user_id', '=', 'users.id')
            ->select(
                'mutasi_obats.created_at',
                'mutasi_obats.jenis_mutasi',
                'mutasi_obats.jumlah',
                'obats.nama_obat',
                'users.name as nama_petugas'
            )
            ->orderBy('mutasi_obats.created_at', 'desc')
            ->limit(5)
            ->get();

        // 4. Hitung total mutasi masuk & keluar untuk grafik chart
        $totalMasuk = DB::table('mutasi_obats')->where('jenis_mutasi', 'Masuk')->sum('jumlah') ?? 0;
        $totalKeluar = DB::table('mutasi_obats')->where('jenis_mutasi', 'Keluar')->sum('jumlah') ?? 0;

        return Inertia::render('Dashboard', [
            'stats' => [
                'total_obat' => $totalObat,
                'stok_kritis' => $obatKritis,
            ],
            'chartData' => [
                'masuk' => (int)$totalMasuk,
                'keluar' => (int)$totalKeluar,
            ],
            'aktivitas' => $aktivitasTerbaru
        ]);
    }
}