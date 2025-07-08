<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Alice Admin',
            'email' => 'admin@educhain.test',
            'password' => Hash::make('password'),
            'role' => 'publisher_admin',
        ]);

        User::create([
            'name' => 'Bob Student',
            'email' => 'student@educhain.test',
            'password' => Hash::make('password'),
            'role' => 'student',
        ]);
    }
}
