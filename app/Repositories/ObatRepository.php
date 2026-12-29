<?php
namespace App\Repositories;

use App\Models\Obat;
use Illuminate\Database\Eloquent\Collection;

class ObatRepository
{
	/**
	 * Get all Obat with their batches.
	 *
	 * @return Collection
	 */
	public function getAllWithBatches(): Collection
	{
		return Obat::with('batches')->get();
	}

	/**
	 * Find a single Obat by id with its batches.
	 */
	public function findWithBatches(int $id): ?Obat
	{
		return Obat::with('batches')->find($id);
	}
}

