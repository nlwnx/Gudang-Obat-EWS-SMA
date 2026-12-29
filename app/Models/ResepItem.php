<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ResepItem extends Model
{
    use HasFactory;

    protected $fillable = ['resep_id', 'obat_id', 'jumlah'];

    // Relasi balik ke resep utama
    public function resep()
    {
        return $this->belongsTo(Resep::class, 'resep_id');
    }

    // Relasi ke data obat untuk mengambil nama_obat
    public function obat()
    {
        return $this->belongsTo(Obat::class, 'obat_id');
    }
}