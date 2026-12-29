<?php

use App\Models\Obat;
use App\Models\ObatBatch;
use App\Models\Resep;
use App\Models\User;
use App\Services\ResepService;

it('includes batch usage in resep history', function () {
    $user = User::factory()->create(['role' => 'dokter']);
    $obat = Obat::factory()->create(['nama_obat' => 'Ceramide']);
    $batch = ObatBatch::factory()->create([
        'obat_id' => $obat->id,
        'jumlah_stok' => 20,
    ]);

    $this->actingAs($user);

    $service = new ResepService();
    $service->prosesResep([
        'nama_pasien' => 'Fajar',
        'items' => [
            ['obat_id' => $obat->id, 'jumlah' => 3],
        ],
    ]);

    $history = $service->getResepHistory();

    expect($history[0]['batch_digunakan'])->toContain('Batch');
    expect($history[0]['batch_digunakan'])->toContain($batch->batch_number);
});

test('resep service dapat membuat resep dan menampilkannya di history', function () {
    $user = User::factory()->create(['role' => 'dokter']);
    $obat = Obat::factory()->create(['nama_obat' => 'Obat Test']);

    $batch = ObatBatch::factory()->create([
        'obat_id' => $obat->id,
        'jumlah_stok' => 100,
    ]);

    $this->actingAs($user);

    $data = [
        'nama_pasien' => 'Budi Setiawan',
        'items' => [
            [
                'obat_id' => $obat->id,
                'jumlah' => 10,
            ],
        ],
    ];

    $service = new ResepService();
    $resep = $service->prosesResep($data);

    expect($resep)->not()->toBeNull();
    expect($resep->id)->toBeGreaterThan(0);
    expect($resep->nama_pasien)->toBe('Budi Setiawan');
    expect($resep->user_id)->toBe($user->id);

    expect($resep->items)->toHaveCount(1);
    expect($resep->items[0]->obat_id)->toBe($obat->id);
    expect($resep->items[0]->jumlah)->toBe(10);

    $batchAfter = ObatBatch::find($batch->id);
    expect($batchAfter->jumlah_stok)->toBe(90);

    $history = $service->getResepHistory();
    expect($history)->toHaveCount(1);
    expect($history[0]['nama_pasien'])->toBe('Budi Setiawan');
    expect($history[0]['id'])->toBe($resep->id);
});

test('resep endpoint menyimpan data dan redirect dengan success', function () {
    $user = User::factory()->create(['role' => 'dokter']);
    $obat = Obat::factory()->create(['nama_obat' => 'Aspirin']);

    ObatBatch::factory()->create([
        'obat_id' => $obat->id,
        'jumlah_stok' => 50,
    ]);

    $payload = [
        'nama_pasien' => 'Siti Nurhaliza',
        'items' => [
            [
                'obat_id' => $obat->id,
                'jumlah' => 5,
            ],
        ],
    ];

    $response = $this->actingAs($user)
        ->post('/resep', $payload);

    $response->assertRedirect(route('resep.create'));
    $response->assertSessionHas('success', 'Resep berhasil diproses, stok obat otomatis terpotong!');

    expect(Resep::count())->toBe(1);
    $savedResep = Resep::first();
    expect($savedResep->nama_pasien)->toBe('Siti Nurhaliza');
    expect($savedResep->items)->toHaveCount(1);
});

test('riwayat resep menampilkan semua resep yang telah dibuat', function () {
    $user = User::factory()->create(['role' => 'dokter']);
    $obat1 = Obat::factory()->create(['nama_obat' => 'Paracetamol']);
    $obat2 = Obat::factory()->create(['nama_obat' => 'Ibuprofen']);

    ObatBatch::factory(2)->create(['obat_id' => $obat1->id, 'jumlah_stok' => 100]);
    ObatBatch::factory(2)->create(['obat_id' => $obat2->id, 'jumlah_stok' => 100]);

    $this->actingAs($user);

    $service = new ResepService();

    $service->prosesResep([
        'nama_pasien' => 'Pasien 1',
        'items' => [
            ['obat_id' => $obat1->id, 'jumlah' => 5],
        ],
    ]);

    $service->prosesResep([
        'nama_pasien' => 'Pasien 2',
        'items' => [
            ['obat_id' => $obat2->id, 'jumlah' => 3],
            ['obat_id' => $obat1->id, 'jumlah' => 2],
        ],
    ]);

    $history = $service->getResepHistory();

    expect($history)->toHaveCount(2);
    expect($history[0]['nama_pasien'])->toBe('Pasien 2');
    expect($history[1]['nama_pasien'])->toBe('Pasien 1');
});
