<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MutasiObat extends Model
{
    protected $fillable =[
        'obat_id',
        'obat_batch_id',
        'user_id',
        'resep_id',
        'jumlah',
        'keterangan',
    ];

    public function obat() {
        return $this->belongsTo(Obat::class);
    }

    public function batch() {
        return $this->belongsTo(ObatBatch::class, 'obat_batch_id');
    }

    public function user() {
        return $this->belongsTo(User::class);
    }
}
