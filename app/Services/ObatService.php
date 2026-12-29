<?php
namespace App\Services;

use App\Models\Obat;
use App\Repositories\ObatRepository;
use App\Models\ObatBatch;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ObatService {

    protected $obatRepository;

    public function __construct(ObatRepository $obatRepository = null){
        $this->obatRepository = $obatRepository ?? new ObatRepository();
    }

    public function getAllObat(){
        return $this->obatRepository->getAllWithBatches()->map(function ($item) {
            return [
                'id' => $item->id,
                'kode_obat' => $item->kode_obat,
                'nama_obat' => $item->nama_obat,
                'jenis_obat' => $item->jenis_obat,
                'satuan' => $item->satuan,
                'stok_minimal' => $item->stok_minimal,
                'total_stok' => $item->batches->sum('jumlah_stok'),
                'batches' => $item->batches->map(function($batch) {
                    return [
                        'id' => $batch->id,
                        'batch_number' => $batch->batch_number,
                        'jumlah_stok' => $batch->jumlah_stok,
                        'expired_date' => $batch->expired_date,
                    ];
                }),
            ];
        });
    }

    public function createObat(array $data){
        $data['jenis_obat'] = $data['jenis_obat'] ?? 'Tablet';
        $data['stok_minimal'] = $data['stok_minimal'] ?? 10;

        return Obat::create($data);
    }

    public function createBatch(array $data){
        return DB::transaction(function () use ($data) {
            $batch = ObatBatch::create([
                'obat_id' => $data['obat_id'],
                'batch_number' => $data['batch_number'],
                'jumlah_stok' => $data['jumlah_stok'],
                'expired_date' => $data['expired_date'],
            ]);

            DB::table('mutasi_obats')->insert([
                'obat_id' => $data['obat_id'],
                'obat_batch_id' => $batch->id,
                'user_id' => $data['user_id'], // 🚀 SEKARANG ADA USER ID
                'jenis_mutasi' => 'Masuk',
                'jumlah' => $data['jumlah_stok'],
                'keterangan' => $data['keterangan'] ?? 'Penerimaan Batch Baru',
                'created_at' => now(),
                'updated_at' => now(),
            ]);
            return $batch;
        });
    }

    public function kurangiStokObat(array $data){
        $obatId = $data['obat_id'];
        $jumlahKeluar = $data['jumlah_keluar'];
        $userId = $data['user_id']; // 🚀 TANGKAP USER ID
        $keterangan = $data['keterangan'] ?? 'Pengurangan stok';

        $totalStokTersedia = ObatBatch::where('obat_id', $obatId)
            ->where('jumlah_stok', '>', 0)
            ->sum('jumlah_stok');

        if ($jumlahKeluar > $totalStokTersedia) {
            throw ValidationException::withMessages([
                'jumlah_keluar' => "Stok tidak mencukupi! Stok saat ini hanya tersedia {$totalStokTersedia}.",
            ]);
        }

        DB::transaction(function () use ($obatId, $jumlahKeluar, $userId, $keterangan) {
            $batches = ObatBatch::where('obat_id', $obatId)
                ->where('jumlah_stok', '>', 0)
                ->orderBy('expired_date', 'asc')
                ->get();

            foreach ($batches as $batch) {
                if ($jumlahKeluar <= 0) break;

                $potongDariBatchIni = min($jumlahKeluar, $batch->jumlah_stok);
                
                DB::table('mutasi_obats')->insert([
                    'obat_id' => $obatId,
                    'obat_batch_id' => $batch->id,
                    'user_id' => $userId, // 🚀 SEKARANG ADA USER ID DI SINI JUGA
                    'jenis_mutasi' => 'Keluar',
                    'jumlah' => $potongDariBatchIni,
                    'keterangan' => $keterangan,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);

                $batch->jumlah_stok -= $potongDariBatchIni;
                $batch->save();

                $jumlahKeluar -= $potongDariBatchIni;
            }
        });
    }

    public function updateBatch($id, array $data){
        return DB::transaction(function () use ($id, $data) {
            $batch = ObatBatch::findOrFail($id);
            $batch->update([
                'batch_number' => $data['batch_number'],
                'jumlah_stok' => $data['jumlah_stok'],
                'expired_date' => $data['expired_date'],
            ]);
            
            DB::table('mutasi_obats')
                ->where('obat_batch_id', $id)
                ->update([
                    'jumlah' => $data['jumlah_stok'],
                    'keterangan' => 'Penerimaan Batch Baru (Telah diedit)',
                    'updated_at' => now(),
                ]);
            return $batch;  
        });
    }

    public function deleteBatch($id){
        return DB::transaction(function () use ($id) {
            $batch = ObatBatch::findOrFail($id);
            DB::table('mutasi_obats')->where('obat_batch_id', $id)->delete();
            $batch->delete();

            return redirect()->back()->with('success', 'Batch dan riwayat mutasi terkait berhasil dihapus.');
        });
    }
}