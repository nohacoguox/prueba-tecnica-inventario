<?php

namespace Tests\Feature;

use App\Models\Producto;
use App\Models\User;
use App\Services\InventarioService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class InventarioTest extends TestCase
{
    use RefreshDatabase;

    private InventarioService $service;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = app(InventarioService::class);
        $this->actingAs(User::factory()->create()); // auth()->id() que el service necesita
    }

    public function test_entrada_suma_stock(): void
    {
        $p = Producto::create(['codigo' => 'T1', 'nombre' => 'Test']);
        $this->service->registrarEntrada($p, 10, 'compra');
        $this->assertEquals(10, $p->refresh()->stock_actual);
        $this->assertEquals(1, $p->movimientos()->count());
    }

    public function test_salida_sin_stock_es_rechazada(): void
    {
        $p = Producto::create(['codigo' => 'T1', 'nombre' => 'Test']);
        $this->expectException(ValidationException::class);
        $this->service->registrarSalida($p, 5, null);
    }

    public function test_reversion_valida_compensa_stock(): void
    {
        $p = Producto::create(['codigo' => 'T1', 'nombre' => 'Test']);
        $e = $this->service->registrarEntrada($p, 10, null);
        $r = $this->service->revertir($e, 'error de captura');
        $this->assertEquals(0, $p->refresh()->stock_actual); // +10 -10
        $this->assertTrue($e->refresh()->fueRevertido());
        $this->assertEquals($e->id, $r->movimiento_revertido_id);
    }

    public function test_no_se_puede_revertir_dos_veces(): void
    {
        $p = Producto::create(['codigo' => 'T1', 'nombre' => 'Test']);
        $e = $this->service->registrarEntrada($p, 10, null);
        $this->service->revertir($e, 'primera');
        $this->expectException(ValidationException::class);
        $this->service->revertir($e, 'segunda');
    }

    public function test_reversion_no_se_puede_revertir(): void
    {
        $p = Producto::create(['codigo' => 'T1', 'nombre' => 'Test']);
        $e = $this->service->registrarEntrada($p, 10, null);
        $r = $this->service->revertir($e, 'primera');
        $this->expectException(ValidationException::class);
        $this->service->revertir($r, 'meta');
    }
}