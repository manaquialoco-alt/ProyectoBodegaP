<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@bodega.com',
            'password' => 'admin123',
        ]);

        // codigo, nombre, categoria, unidad, stock, stock minimo
        $productos = [
            ['CEM-001', 'Cemento gris 42.5 kg', 'Cemento y agregados', 'bolsa', 380, 100],
            ['CEM-002', 'Arena de río', 'Cemento y agregados', 'm³', 32, 10],
            ['CEM-003', 'Bloque de concreto 15 cm', 'Cemento y agregados', 'unidad', 3000, 500],
            ['ACE-001', 'Varilla corrugada 3/8"', 'Acero', 'varilla', 650, 200],
            ['ACE-002', 'Alambre de amarre', 'Acero', 'libra', 35, 50],
            ['ELE-001', 'Cable THHN #12', 'Eléctrico', 'rollo', 15, 20],
            ['ELE-002', 'Tubo conduit 1/2"', 'Eléctrico', 'unidad', 250, 100],
            ['PLO-001', 'Tubo PVC 4"', 'Plomería', 'unidad', 120, 50],
            ['ACA-001', 'Pintura epóxica blanca', 'Acabados', 'galón', 25, 30],
            ['MAD-001', 'Plywood 3/4"', 'Madera', 'lámina', 90, 40],
        ];

        foreach ($productos as [$codigo, $nombre, $categoria, $unidad, $stock, $minimo]) {
            Producto::create([
                'codigo' => $codigo,
                'nombre' => $nombre,
                'categoria' => $categoria,
                'unidad_medida' => $unidad,
                'stock' => $stock,
                'stock_minimo' => $minimo,
            ]);
        }
    }
}