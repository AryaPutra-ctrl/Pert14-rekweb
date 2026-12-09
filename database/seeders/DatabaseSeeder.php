<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([
            CategorySeeder::class,     // harus sebelum ProductSeeder (foreign key)
            ProductSeeder::class,
            // AdminProfileSeeder::class, // membuat akun admin (Ozan & Admin Kedua)
            AdminSeeder::class,
        ]);

        // Akun user biasa (non-admin)
        $user = User::firstOrNew(['email' => 'mzreturn779@gmail.com']);
        $user->forceFill([
            'name'              => 'MZ',
            'password'          => Hash::make('philia779'),
            'role'              => 'user',
            'email_verified_at' => now(),
        ])->save();
    }
}
