<?php

namespace Database\Seeders;

use App\Models\Talla;
use Illuminate\Database\Seeder;

class TallaSeeder extends Seeder
{
    public function run(): void
    {
        $tallas = [
            ['nombre' => 'XS',  'orden' => 1],
            ['nombre' => 'S',   'orden' => 2],
            ['nombre' => 'M',   'orden' => 3],
            ['nombre' => 'L',   'orden' => 4],
            ['nombre' => 'XL',  'orden' => 5],
            ['nombre' => 'XXL', 'orden' => 6],
        ];

        foreach ($tallas as $talla) {
            Talla::firstOrCreate(['nombre' => $talla['nombre']], $talla);
        }
    }
}
