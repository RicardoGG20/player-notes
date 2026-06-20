<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::factory()->create([
            'name' => 'Agente Soporte',
            'email' => 'agente@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::SupportAgent,
        ]);

        User::factory()->create([
            'name' => 'Jugador Demo',
            'email' => 'jugador@example.com',
            'password' => Hash::make('password'),
            'role' => UserRole::Player,
        ]);

        User::factory(3)->create();
    }
}
