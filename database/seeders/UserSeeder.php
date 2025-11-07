<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 🧍‍♂️ Usuario principal
        $benjamin = User::updateOrCreate(
            ['email' => 'benuserxxx@gmail.com'],
            [
                'name' => 'Benjamin Quispe',
                'password' => Hash::make('12345678'),
            ]
        );

        // 🧍‍♀️ Usuario adicional
        $flor = User::updateOrCreate(
            ['email' => 'floruserxxx@gmail.com'],
            [
                'name' => 'Flor de María Narrea',
                'password' => Hash::make('12345678'),
            ]
        );
    }
}
