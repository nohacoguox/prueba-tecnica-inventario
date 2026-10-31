<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioService;

class InventarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::factory()->create([
            'name' => 'Demo Inventario',
            'email' => 'demo@inventario.test',
            'password' => bcrypt('demo1234'),
            'email_verified_at' => now(),
        ]);

        $p1 = Producto::create(['codigo' => 'ESC-001', 'nombre' => 'Escritorio grande']);
        $p2 = Producto::create(['codigo' => 'ESC-002', 'nombre' => 'Escritorio mediano']);
        Producto::create(['codigo' => 'SILLA-01', 'nombre' => 'Silla ergonómica', 'activo' => false]);

        $service = app(InventarioService::class);
        auth()->login($user);
        $service->registrarEntrada($p1, 50, 'Compra inicial');  
        $service->registrarSalida($p1, 10, 'Venta cliente A');
        $service->registrarEntrada($p2, 30, 'Compra inicial');
    }
}
