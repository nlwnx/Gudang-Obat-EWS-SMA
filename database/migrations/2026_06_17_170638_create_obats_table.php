<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('obats', function (Blueprint $table) {
            $table->id();
            $table->string('kode_obat')->unique();
            $table->string('nama_obat');

            $table->enum('jenis_obat', ['Tablet', 'Kapsul', 'Sirup', 'Salep', 'Injeksi', ]);
            $table->enum('satuan', ['Strip', 'Botol', 'Pcs', 'Box', 'Ampul']);
            $table->integer('stok_minimal')->default(10);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('obats');
    }
};
