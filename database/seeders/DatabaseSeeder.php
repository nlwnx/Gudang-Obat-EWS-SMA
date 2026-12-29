<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Obat;
use App\Models\ObatBatch;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun khusus untuk Admin Gudang Obat
        User::factory()->create([
            'name' => 'Admin Gudang',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // 2. Akun khusus untuk Dokter / Apoteker
        User::factory()->create([
            'name' => 'Dokter Umum',
            'email' => 'dokter@example.com',
            'password' => bcrypt('password'),
            'role' => 'dokter',
        ]);

        // --- 💊 DATA 5 OBAT DENGAN MASING-MASING 3 BATCH ---

        // 1. Paracetamol (Balikin kesayangan lu, bro!)
        $pct = Obat::create([
            'kode_obat' => 'OBT-001',
            'nama_obat' => 'Paracetamol 500mg',
            'jenis_obat' => 'Tablet',
            'satuan' => 'Strip',
            'stok_minimal' => 20,
        ]);
        ObatBatch::create(['obat_id' => $pct->id, 'batch_number' => 'PCT-A1', 'expired_date' => '2027-05-12', 'jumlah_stok' => 50]);
        ObatBatch::create(['obat_id' => $pct->id, 'batch_number' => 'PCT-A2', 'expired_date' => '2027-11-20', 'jumlah_stok' => 40]);
        ObatBatch::create(['obat_id' => $pct->id, 'batch_number' => 'PCT-A3', 'expired_date' => '2028-02-15', 'jumlah_stok' => 60]);

        // 2. Amoxicillin
        $amox = Obat::create([
            'kode_obat' => 'OBT-002',
            'nama_obat' => 'Amoxicillin 500mg',
            'jenis_obat' => 'Tablet',
            'satuan' => 'Strip',
            'stok_minimal' => 15,
        ]);
        ObatBatch::create(['obat_id' => $amox->id, 'batch_number' => 'AMX-B1', 'expired_date' => '2026-12-01', 'jumlah_stok' => 30]);
        ObatBatch::create(['obat_id' => $amox->id, 'batch_number' => 'AMX-B2', 'expired_date' => '2027-04-10', 'jumlah_stok' => 25]);
        ObatBatch::create(['obat_id' => $amox->id, 'batch_number' => 'AMX-B3', 'expired_date' => '2027-09-18', 'jumlah_stok' => 45]);

        // 3. OBH Tropica (Sirup)
        $obh = Obat::create([
            'kode_obat' => 'OBT-003',
            'nama_obat' => 'OBH Tropica Plus 100ml',
            'jenis_obat' => 'Sirup',
            'satuan' => 'Botol',
            'stok_minimal' => 10,
        ]);
        ObatBatch::create(['obat_id' => $obh->id, 'batch_number' => 'OBH-C1', 'expired_date' => '2027-02-28', 'jumlah_stok' => 12]);
        ObatBatch::create(['obat_id' => $obh->id, 'batch_number' => 'OBH-C2', 'expired_date' => '2027-07-14', 'jumlah_stok' => 15]);
        ObatBatch::create(['obat_id' => $obh->id, 'batch_number' => 'OBH-C3', 'expired_date' => '2028-01-05', 'jumlah_stok' => 20]);

        // 4. Cetirizine (Kapsul)
        $ctz = Obat::create([
            'kode_obat' => 'OBT-004',
            'nama_obat' => 'Cetirizine Dihydrochloride 10mg',
            'jenis_obat' => 'Kapsul',
            'satuan' => 'Strip',
            'stok_minimal' => 25,
        ]);
        ObatBatch::create(['obat_id' => $ctz->id, 'batch_number' => 'CTZ-D1', 'expired_date' => '2027-03-09', 'jumlah_stok' => 80]);
        ObatBatch::create(['obat_id' => $ctz->id, 'batch_number' => 'CTZ-D2', 'expired_date' => '2027-08-22', 'jumlah_stok' => 70]);
        ObatBatch::create(['obat_id' => $ctz->id, 'batch_number' => 'CTZ-D3', 'expired_date' => '2028-06-11', 'jumlah_stok' => 90]);

        // 5. Betadine Ointment (Salep)
        $salep = Obat::create([
            'kode_obat' => 'OBT-005',
            'nama_obat' => 'Betadine Antiseptic Ointment 20g',
            'jenis_obat' => 'Salep',
            'satuan' => 'Pcs',
            'stok_minimal' => 8,
        ]);
        ObatBatch::create(['obat_id' => $salep->id, 'batch_number' => 'SLP-E1', 'expired_date' => '2026-10-30', 'jumlah_stok' => 5]);
        ObatBatch::create(['obat_id' => $salep->id, 'batch_number' => 'SLP-E2', 'expired_date' => '2027-01-15', 'jumlah_stok' => 4]);
        ObatBatch::create(['obat_id' => $salep->id, 'batch_number' => 'SLP-E3', 'expired_date' => '2027-06-20', 'jumlah_stok' => 10]);
    }
}