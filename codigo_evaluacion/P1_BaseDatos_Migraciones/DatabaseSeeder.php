<?php

namespace Database\Seeders;

use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Administrador',
            'email'    => 'admin@techstore.com',
            'password' => Hash::make('admin12345'),
        ]);

        $productos = [
            ['P001', 'Laptop Lenovo IdeaPad 3', 'Laptops', 2199.90, 12, 'activo'],
            ['P002', 'Mouse Logitech M170', 'Accesorios', 39.90, 50, 'activo'],
            ['P003', 'Teclado Redragon Kumara', 'Accesorios', 149.00, 25, 'activo'],
            ['P004', 'Monitor Samsung 24"', 'Monitores', 599.00, 8, 'activo'],
            ['P005', 'Audífonos HyperX Cloud', 'Audio', 249.90, 0, 'inactivo'],
        ];

        foreach ($productos as [$codigo, $nombre, $categoria, $precio, $stock, $estado]) {
            Producto::create(compact('codigo', 'nombre', 'categoria', 'precio', 'stock', 'estado'));
        }
    }
}
