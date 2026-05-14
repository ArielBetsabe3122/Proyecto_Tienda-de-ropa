<?php

namespace Database\Seeders;

use App\Models\Color;
use Illuminate\Database\Seeder;

class ColorSeeder extends Seeder
{
    public function run(): void
    {
        $colores = [
            ['nombre' => 'Negro',  'codigo_hex' => '#000000'],
            ['nombre' => 'Blanco', 'codigo_hex' => '#FFFFFF'],
            ['nombre' => 'Rojo',   'codigo_hex' => '#FF0000'],
            ['nombre' => 'Azul',   'codigo_hex' => '#0000FF'],
            ['nombre' => 'Verde',  'codigo_hex' => '#00FF00'],
            ['nombre' => 'Gris',   'codigo_hex' => '#808080'],
            ['nombre' => 'Beige',  'codigo_hex' => '#F5F5DC'],
            ['nombre' => 'Rosa',   'codigo_hex' => '#FFC0CB'],
        ];

        foreach ($colores as $color) {
            Color::firstOrCreate(['nombre' => $color['nombre']], $color);
        }
    }
}
