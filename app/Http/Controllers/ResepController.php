<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Services\ResepService;
use Illuminate\Http\Request;
use Inertia\Inertia;
use Exception;

class ResepController extends Controller
{
    protected $resepService;

    public function __construct(ResepService $resepService)
    {
        $this->resepService = $resepService;
    }

    /**
     * Menampilkan halaman form input resep (Hanya bisa diakses Dokter / Admin)
     */
    public function create()
    {
        // Ambil obat yang punya batch aktif dan stok > 0 untuk dipilih dokter di frontend
        $obats = Obat::whereHas('batches', function ($query) {
            $query->where('jumlah_stok', '>', 0);
        })->get();

        return Inertia::render('Resep/Create', [
            'obats' => $obats
        ]);
    }

    /**
     * Menyimpan dan memproses resep
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pasien' => 'required|string|max:255',
            'items' => 'required|array|min:1',
            'items.*.obat_id' => 'required|exists:obats,id',
            'items.*.jumlah' => 'required|integer|min:1',
        ]);

        try {
            $this->resepService->prosesResep($validated);
            return redirect()->route('resep.create')->with('success', 'Resep berhasil diproses, stok obat otomatis terpotong!');
        } catch (Exception $e) {
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

public function history()
{
    return Inertia::render('Resep/History', [
        'riwayat' => $this->resepService->getResepHistory()
    ]);
}
}