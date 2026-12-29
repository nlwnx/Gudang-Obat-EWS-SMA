<?php

namespace Database\Factories;

use App\Models\Obat;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Obat>
 */
class ObatFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'kode_obat' => $this->faker->unique()->bothify('OBT-####'),
            'nama_obat' => $this->faker->word(),
            'jenis_obat' => $this->faker->randomElement(['Tablet', 'Kapsul', 'Sirup', 'Salep', 'Injeksi']),
            'satuan' => $this->faker->randomElement(['Strip', 'Botol', 'Pcs', 'Box', 'Ampul']),
            'stok_minimal' => $this->faker->numberBetween(10, 50),
        ];
    }
}
