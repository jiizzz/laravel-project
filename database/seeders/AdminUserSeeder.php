<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada
        $admin = User::where('email', 'admin@example.com')->first();

        if (!$admin) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // ubah sesuai kebutuhan
                'is_admin' => true, // pakai kolom is_admin
            ]);
        } else {
            // update jika sudah ada
            $admin->update([
                'name' => 'Administrator',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]);
        }
    }
}
