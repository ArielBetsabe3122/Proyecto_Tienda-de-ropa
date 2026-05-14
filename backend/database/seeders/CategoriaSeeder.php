<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    public function run(): void
    {
        $categorias = [
            ['nombre' => 'Camisas',     'descripcion' => 'Camisas para hombre y mujer'],
            ['nombre' => 'Pantalones',  'descripcion' => 'Pantalones de todo tipo'],
            ['nombre' => 'Vestidos',    'descripcion' => 'Vestidos casuales y de fiesta'],
            ['nombre' => 'Chamarras',   'descripcion' => 'Chamarras y abrigos'],
            ['nombre' => 'Calzado',     'descripcion' => 'Zapatos, tenis y sandalias'],
            ['nombre' => 'Accesorios',  'descripcion' => 'Cinturones, gorras, bolsos'],
        ];

        foreach ($categorias as $cat) {
            Categoria::firstOrCreate(
                ['nombre' => $cat['nombre']],
                array_merge($cat, ['activo' => true])
            );
        }
    }
}
