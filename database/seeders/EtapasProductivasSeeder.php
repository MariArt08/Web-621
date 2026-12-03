<?php

namespace Database\Seeders;

use App\Models\EtapaProductiva;
use Illuminate\Database\Seeder;

class EtapasProductivasSeeder extends Seeder
{
    public function run(): void
    {
        $etapas = [
            1 => 'Preparación del terreno',
            2 => 'Siembra',
            3 => 'Desarrollo vegetativo',
            4 => 'Inducción floral',
            5 => 'Floración',
            6 => 'Desarrollo del fruto',
            7 => 'Maduración',
            8 => 'Cosecha',
            9 => 'Renovación',
        ];

        foreach ($etapas as $orden => $nombre) {
            EtapaProductiva::updateOrCreate(
                ['orden' => $orden],
                ['nombre' => $nombre, 'estado' => true]
            );
        }
    }
}
