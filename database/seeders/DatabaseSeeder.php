<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        // 1. Akun Admin
        User::create([
            'name' => 'Dimas Ainur Pangestu',
            'email' => 'rakesh.arifianto@ruparupama.ac.id',
            'password' => Hash::make('admin'),
            'role' => 'admin',
            'nim_nip' => '0012-1000-2000',
            'no_hp' => '081210002000',
        ]);

        // 2. Akun Petugas
        User::create([
            'name' => 'Gunawan',
            'email' => 'woro.lanjar@ruparupama.ac.id',
            'password' => Hash::make('petugas'),
            'role' => 'petugas',
            'nim_nip' => '19922220',
            'no_hp' => '081344001168',
        ]);

        // 3. Akun Peminjam (Mahasiswa / Dosen)
        User::create([
            'name' => 'Ragil',
            'email' => 'ragil@gmail.com',
            'password' => Hash::make('220981'),
            'role' => 'peminjam',
            'nim_nip' => '220981',
            'no_hp' => '089533007732',
        ]);
    }
}
