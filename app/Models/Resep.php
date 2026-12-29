<?php

namespace App\Models;

use App\Models\MutasiObat;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Resep extends Model
{
    use HasFactory;

    protected $fillable = ['nama_pasien', 'user_id'];

    // Relasi ke tabel item obat (Satu resep punya banyak obat)
    public function items()
    {
        return $this->hasMany(ResepItem::class, 'resep_id');
    }

    // Relasi ke user/dokter yang membuat resep
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function mutasis()
    {
        return $this->hasMany(MutasiObat::class, 'resep_id');
    }
}