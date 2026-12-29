<?php

namespace Database\Factories;

use App\Models\ObatBatch;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<ObatBatch>
 */
class ObatBatchFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'batch_number' => $this->faker->unique()->bothify('BATCH-####'),
            'expired_date' => $this->faker->dateTimeBetween('now', '+2 years'),
            'jumlah_stok' => $this->faker->numberBetween(10, 100),
        ];
    }
}
