<?php

namespace App\Services;

use App\Models\ObatBatch;
use App\Models\Resep;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Exception;

class ResepService
{
    /**
     * Memproses resep dokter dan memotong stok obat menggunakan prinsip FEFO (Expired terdekat).
     */
    public function prosesResep(array $data)
    {
        return DB::transaction(function () use ($data) {
            
            // 1. Buat record induk resep terlebih dahulu di tabel reseps
            $resep = Resep::create([
                'nama_pasien' => $data['nama_pasien'],
                'user_id' => Auth::id() ?: null, // Ambil ID Dokter/Admin yang sedang login, fallback null jika sistem
            ]);

            foreach ($data['items'] as $item) {
                $idObat = $item['obat_id'];
                $jumlahDibutuhkan = $item['jumlah'];

                // 2. Ambil semua batch obat tersebut yang masih ada stoknya, urutkan berdasarkan tgl expired terdekat (FEFO)
                $batches = ObatBatch::where('obat_id', $idObat)
                    ->where('jumlah_stok', '>', 0)
                    ->orderBy('expired_date', 'asc')
                    ->get();

                // 3. Cek apakah total stok dari seluruh batch mencukupi
                $totalStokTersedia = $batches->sum('jumlah_stok');
                if ($totalStokTersedia < $jumlahDibutuhkan) {
                    throw new Exception("Stok obat tidak mencukupi untuk kebutuhan resep ini.");
                }

                // Simpan detail item resep ke tabel pivot/detail (resep_items / resep_details sesuaikan nama model lu)
                $resep->items()->create([
                    'obat_id' => $idObat,
                    'jumlah' => $jumlahDibutuhkan,
                ]);

                // 4. Potong stok dari batch demi batch sampai kebutuhan terpenuhi
                foreach ($batches as $batch) {
                    if ($jumlahDibutuhkan <= 0) break;

                    if ($batch->jumlah_stok >= $jumlahDibutuhkan) {
                        // Jika stok di batch ini lebih besar/sama dengan kebutuhan
                        $stokDipotong = $jumlahDibutuhkan;
                        $batch->decrement('jumlah_stok', $stokDipotong);
                        $jumlahDibutuhkan = 0;
                    } else {
                        // Jika stok di batch ini kurang, habiskan stok batch ini lalu lanjut ke batch berikutnya
                        $stokDipotong = $batch->jumlah_stok;
                        $jumlahDibutuhkan -= $stokDipotong;
                        $batch->update(['jumlah_stok' => 0]);
                    }

                    // 5. Catat mutasi keluar untuk setiap potongan batch ke tabel mutasi_obats
                    DB::table('mutasi_obats')->insert([
                        'obat_id' => $idObat,
                        'obat_batch_id' => $batch->id,
                        'resep_id' => $resep->id,
                        'user_id' => Auth::id() ?: null, // Menggunakan operator fallback jika user_id melanggar constraint database
                        'jenis_mutasi' => 'Keluar',
                        'jumlah' => $stokDipotong,
                        'keterangan' => 'Pengeluaran Resep Pasien: ' . $data['nama_pasien'] . ' (Resep ID: ' . $resep->id . ')',
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }

            return $resep;
        });
    }

    public function getResepHistory()
    {
        return \App\Models\Resep::with(['items.obat', 'mutasis.batch', 'user'])
            ->orderBy('created_at', 'desc')
            ->orderBy('id', 'desc')
            ->get()
            ->map(function ($resep) {
                $itemLabels = $resep->items->map(function ($item) {
                    return ($item->obat->nama_obat ?? 'Obat Terhapus') . ' (' . $item->jumlah . ' pcs)';
                })->join(', ');

                $batchLabels = $resep->mutasis->map(function ($mutasi) {
                    return $mutasi->batch?->batch_number ? 'Batch ' . $mutasi->batch->batch_number : null;
                })->filter()->unique()->values()->join(', ');

                return [
                    'id' => $resep->id,
                    'nama_pasien' => $resep->nama_pasien,
                    'tanggal' => $resep->created_at->format('d M Y, H:i'),
                    'dokter' => $resep->user->name ?? 'Sistem',
                    'obat_dipakai' => $itemLabels,
                    'batch_digunakan' => $batchLabels ?: 'Tidak tersedia',
                ];
            });
    }
}