<?php

namespace Database\Seeders;

use App\Models\AdminProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Membuat (atau mereset) akun admin.
     * Aman dijalankan berulang kali: tidak error "Duplicate entry".
     */
    public function run(): void
    {
        $admin = User::firstOrNew(['email' => 'superadmin@gmail.com']);
        $admin->forceFill([
            'name'              => 'Admin',
            'password'          => Hash::make('password123'),
            'role'              => 'admin',
            'email_verified_at' => now(),
        ])->save();

        // Profil lengkap untuk halaman About (tidak menimpa jika sudah pernah diedit)
        AdminProfile::firstOrCreate(['user_id' => $admin->id], AdminProfile::DEFAULTS);
    }
}
