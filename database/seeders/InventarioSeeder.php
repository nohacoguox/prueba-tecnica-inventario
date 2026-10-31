<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioService;
use Illuminate\Support\Facades\Auth;

class InventarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = User::firstOrCreate(
            ['email' => 'demo@inventario.test'],
            ['name' => 'Demo Inventario', 'password' => ('demo1234'), 'email_verified_at' => now()]
        );

        $p1 = Producto::firstOrCreate(['codigo' => 'ESC-001'], ['nombre' => 'Escritorio grande']);
        $p2 = Producto::firstOrCreate(['codigo' => 'ESC-002'], ['nombre' => 'Escritorio mediano']);
        Producto::firstOrCreate(['codigo' => 'SILLA-01'], ['nombre' => 'Silla ergonómica', 'activo' => false]);

        if (Movimiento::count() === 0) {
            $service = app(InventarioService::class);
            Auth::login($user);
            $service->registrarEntrada($p1, 50, 'Compra inicial');
            $service->registrarSalida($p1, 10, 'Venta cliente A');
            $service->registrarEntrada($p2, 30, 'Compra inicial');
        }
    }
}