<?php

namespace Database\Seeders;

use App\Models\Usuari; // Referència al nou model d'usuaris en català
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Executem el seeder principal del projecte per crear els rols, centres i usuaris de prova
        $this->call([
            Sprint1Seeder::class,
        ]);
    }
}
