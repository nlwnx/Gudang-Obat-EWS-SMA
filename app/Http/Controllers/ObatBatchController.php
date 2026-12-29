<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ObatBatch;

class ObatBatchController extends Controller
{
    public function store(Request $request)
    {
        // Validasi disesuaikan dengan skema migration kamu
        $validated = $request->validate([
            'obat_id'      => 'required|exists:obats,id',
            'batch_number' => 'required|string|unique:obat_batches,batch_number',
            'expired_date' => 'required|date|after:today',
            'jumlah_stok'  => 'required|integer|min:1',
        ]); 

        ObatBatch::create($validated);

       return redirect()->back()->with('success', 'Batch obat berhasil ditambahkan!');
    }
}
