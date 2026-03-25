<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class Sprint1Seeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Roles
        $rolAdmin = \App\Models\Rol::updateOrCreate(['nom' => 'Administració']);
        $rolDirectiu = \App\Models\Rol::updateOrCreate(['nom' => 'Equip Directiu']);
        $rolTecnic = \App\Models\Rol::updateOrCreate(['nom' => 'Responsable Tècnic']);

        // 2. Centre per defecte (Can Serra)
        $centre = \App\Models\Centre::updateOrCreate(
            ['nom' => 'Can Serra'],
            [
                'adreca' => 'Carrer de Can Serra, s/n, 08227 Terrassa, Barcelona',
                'telefon' => '937 84 84 00',
                'correu' => 'canserra@vallparadis.cat',
                'actiu' => true
            ]
        );

        // 3. Usuari Administrador per defecte
        \App\Models\Usuari::updateOrCreate(
            ['email' => 'admin@vallparadis.cat'],
            [
                'centre_id' => $centre->id,
                'rol_id' => $rolAdmin->id,
                'nom' => 'Administrador',
                'cognom' => 'Sistema',
                'password' => \Hash::make('admin1234'),
                'estat_vinculacio' => 'actiu_estructura',
                'actiu' => true
            ]
        );

        // 4. Usuari Estàndard per defecte
        \App\Models\Usuari::updateOrCreate(
            ['email' => 'usuari@vallparadis.cat'],
            [
                'centre_id' => $centre->id,
                'rol_id' => $rolTecnic->id,
                'nom' => 'Usuari',
                'cognom' => 'Estandard',
                'password' => \Hash::make('user1234'),
                'estat_vinculacio' => 'actiu_estructura',
                'actiu' => true
            ]
        );
    }
}
