<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $username = config('admin.username');
        $password = config('admin.password');

        if (
            !is_string($username) ||
            trim($username) === '' ||
            !is_string($password) ||
            strlen($password) < 12
        ) {
            throw new \RuntimeException(
                'Konfigurasi akun administrator belum valid.'
            );
        }

        User::firstOrCreate(
            ['username' => $username],
            ['password' => Hash::make($password)]
        );
    }
}