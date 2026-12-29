<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\ObatService;
use App\Models\ObatBatch;  
use Inertia\Inertia;
use Illuminate\Support\Facades\DB;

class ObatController extends Controller
{
    public function index(ObatService $obatService){
        $daftarObat = $obatService->getAllObat();

        return Inertia::render('Obat/Index', [
            'obats' => $daftarObat,
            'mutasis' => DB::table('mutasi_obats')
                ->join('obats', 'mutasi_obats.obat_id', '=', 'obats.id')
                ->join('obat_batches', 'mutasi_obats.obat_batch_id', '=', 'obat_batches.id')
                ->join('users', 'mutasi_obats.user_id', '=', 'users.id') // 🚀 Ambil nama petugas yang transaksi
                ->select(
                    'mutasi_obats.*', 
                    'obats.nama_obat', 
                    'obat_batches.batch_number',
                    'users.name as nama_petugas'
                )
                ->orderBy('mutasi_obats.created_at', 'desc')
                ->get()
        ]);
    }

    public function store(Request $request, ObatService $obatService)
    {
        $validatedData = $request->validate([
            'kode_obat' => 'required|unique:obats',
            'nama_obat' => 'required',
            'satuan' => 'required',
            'jenis_obat' => 'required',
            'stok_minimal' => 'required|integer',
        ]);

        $obatService->createObat($validatedData);
        return redirect()->route('obat.index')->with('success', 'Obat berhasil ditambahkan.');
    }

    public function storeBatch(Request $request, ObatService $obatService)
    {
        $validated = $request->validate([
            'obat_id'      => 'required|exists:obats,id',
            'batch_number' => 'required|string|max:255',
            'jumlah_stok'  => 'required|integer|min:1',
            'expired_date' => 'required|date',
        ]);

        // 🚀 SUNTIKAN USER ID SEBELUM DIKIRIM KE SERVICE
        $validated['user_id'] = auth()->id();

        $obatService->createBatch($validated);
        return redirect()->back()->with('success', 'Batch obat berhasil ditambahkan!');
    }

    public function storeKeluar(Request $request, ObatService $obatService)
    {
        $validatedData = $request->validate([
            'obat_id' => 'required|exists:obats,id',
            'jumlah_keluar' => 'required|integer|min:1',
            'keterangan' => 'nullable|string',
        ]);

        // 🚀 SUNTIKAN USER ID SEBELUM DIKIRIM KE SERVICE
        $validatedData['user_id'] = auth()->id();

        $obatService->kurangiStokObat($validatedData);
        return redirect()->back()->with('success', 'Stok obat berhasil dikurangi.');
    }

    public function updateBatch(Request $request, $id)
    {
        $request->validate([
            'batch_number' => 'required|string',
            'jumlah_stok'  => 'required|integer|min:0',
            'expired_date' => 'required|date',
        ]);

        $batch = ObatBatch::findOrFail($id);
        $batch->update([
            'batch_number' => $request->batch_number,
            'jumlah_stok'  => $request->jumlah_stok,
            'expired_date' => $request->expired_date,
        ]);

        return redirect()->back()->with('success', 'Batch berhasil diperbarui');
    }

    public function destroyBatch($id, ObatService $obatService){
        $obatService->deleteBatch($id);
        return redirect()->back()->with('success', 'Batch obat berhasil dihapus.');
    }
}