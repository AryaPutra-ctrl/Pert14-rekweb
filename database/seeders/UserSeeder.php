<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Membuat (atau mereset) akun user biasa (role: user).
     * Aman dijalankan berulang kali: tidak error "Duplicate entry".
     * Untuk akun admin lihat AdminSeeder.
     */
    public function run(): void
    {
        $users = [
            ['name' => 'MZ',        'email' => 'mzreturn779@gmail.com', 'password' => 'philia779'],
            ['name' => 'User Demo', 'email' => 'user@gmail.com',        'password' => 'password123'],
        ];

        foreach ($users as $data) {
            $user = User::firstOrNew(['email' => $data['email']]);
            $user->forceFill([
                'name'              => $data['name'],
                'password'          => Hash::make($data['password']),
                'role'              => 'user',
                'email_verified_at' => now(),
            ])->save();
        }
    }
}
