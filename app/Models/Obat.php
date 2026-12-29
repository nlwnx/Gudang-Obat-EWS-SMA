<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_obat',
        'nama_obat',
        'jenis_obat',
        'satuan',
        'stok_minimal',
    ];

    public function batches() {
        return $this->hasMany(ObatBatch::class);
    }

    public function mutasis() {
        return $this->hasMany(MutasiObat::class);
    }
}
