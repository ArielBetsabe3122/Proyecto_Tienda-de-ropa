<?php

namespace Database\Seeders;

use App\Models\Categoria;
use App\Models\Color;
use App\Models\Producto;
use App\Models\ProductoVariante;
use App\Models\Talla;
use Illuminate\Database\Seeder;

class ProductoSeeder extends Seeder
{
    public function run(): void
    {
        $camisas    = Categoria::where('nombre', 'Camisas')->first();
        $pantalones = Categoria::where('nombre', 'Pantalones')->first();

        $producto1 = Producto::firstOrCreate(
            ['nombre' => 'Camisa Casual Manga Larga'],
            [
                'descripcion'  => 'Camisa de algodon 100%, ideal para uso diario',
                'precio'       => 399.00,
                'categoria_id' => $camisas->id,
                'marca'        => 'GenericBrand',
                'activo'       => true,
                'destacado'    => true,
            ]
        );

        $producto2 = Producto::firstOrCreate(
            ['nombre' => 'Pantalon de Mezclilla Slim Fit'],
            [
                'descripcion'   => 'Pantalon de mezclilla azul corte slim',
                'precio'        => 599.00,
                'precio_oferta' => 499.00,
                'categoria_id'  => $pantalones->id,
                'marca'         => 'DenimCo',
                'activo'        => true,
                'destacado'     => true,
            ]
        );

        // Variantes de la camisa: tallas S, M, L en negro y blanco
        $tallasCamisa = Talla::whereIn('nombre', ['S', 'M', 'L'])->get();
        $coloresCamisa = Color::whereIn('nombre', ['Negro', 'Blanco'])->get();

        foreach ($tallasCamisa as $talla) {
            foreach ($coloresCamisa as $color) {
                ProductoVariante::firstOrCreate(
                    [
                        'producto_id' => $producto1->id,
                        'talla_id'    => $talla->id,
                        'color_id'    => $color->id,
                    ],
                    [
                        'sku'   => 'CAM-' . $talla->nombre . '-' . strtoupper(substr($color->nombre, 0, 3)),
                        'stock' => rand(5, 20),
                    ]
                );
            }
        }

        // Variantes del pantalon
        $tallasPant = Talla::whereIn('nombre', ['M', 'L', 'XL'])->get();
        $azul = Color::where('nombre', 'Azul')->first();

        foreach ($tallasPant as $talla) {
            ProductoVariante::firstOrCreate(
                [
                    'producto_id' => $producto2->id,
                    'talla_id'    => $talla->id,
                    'color_id'    => $azul->id,
                ],
                [
                    'sku'   => 'PAN-' . $talla->nombre . '-AZU',
                    'stock' => rand(5, 15),
                ]
            );
        }
    }
}
