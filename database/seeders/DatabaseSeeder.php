<?php

namespace Database\Seeders;

use App\Models\Cliente;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call([CanchaSeeder::class, UserSeeder::class]);
        Cliente::factory()->count(30)->create();
        $this->call(AlquilerSeeder::class);
    }
}
