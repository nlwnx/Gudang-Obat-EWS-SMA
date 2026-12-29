<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Exception;

class UserService
{
    /**
     * Mengambil semua staff selain user yang sedang login.
     */
    public function getAllStaffExceptCurrent(int $currentUserId)
    {
        return User::where('id', '!=', $currentUserId)
            ->orderBy('created_at', 'desc')
            ->get();
        return \App\Models\User::where('id', '!=', Auth::id())->get();
    }

    /**
     * Bisnis Logik untuk mendaftarkan staff baru.
     */
    public function registerNewStaff(array $data): User
    {
        return DB::transaction(function () use ($data) {
            return User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => Hash::make($data['password']),
                'role' => $data['role'],
            ]);
        });
    }

    /**
     * Bisnis Logik untuk menghapus staff dengan proteksi mandiri.
     */
    public function deleteStaff(int $id, int $currentUserId): void
    {
        if ($id === $currentUserId) {
            throw new Exception("Anda tidak diperbolehkan menghapus akun Anda sendiri!");
        }

        $user = User::findOrFail($id);
        $user->delete();
    }
}