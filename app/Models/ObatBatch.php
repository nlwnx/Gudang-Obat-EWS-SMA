<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ObatBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'obat_id',
        'batch_number',
        'jumlah_stok',
        'expired_date',
    ];

    public function obat() {
        return $this->belongsTo(Obat::class);
    }
}
