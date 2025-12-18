<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create([
            // Nama admin
            'email' => 'SudiGH@gmail.com', // Email admin
            'password' => Hash::make('SudiJaya123'), // Password di-hash menggunakan bcrypt
        ]);
    }
}
