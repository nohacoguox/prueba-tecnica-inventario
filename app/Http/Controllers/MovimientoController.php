<?php

namespace App\Http\Controllers;

use App\Http\Requests\MovimientoRequest;
use App\Http\Requests\RevertirMovimientoRequest;
use App\Models\Movimiento;
use App\Models\Producto;
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class MovimientoController extends Controller
{
    //Historial con filtros por prodcuto y tipo
    public function index(Request $request)
    {
        $movimientos = Movimiento::with(['producto', 'usuario', 'movimientoRevertido','reversion'])
            ->when($request->producto_id, fn ($q, $id) => $q->where('producto_id', $id))
            ->when($request->tipo, fn ($q, $t) => $q->where('tipo', $t))
            ->latest()
            ->paginate(15)
            ->withQueryString();
 
        return Inertia::render('Movimientos/Index', [
            'movimientos' => $movimientos,
            'productos' => Producto::select('id', 'codigo', 'nombre')->orderBy('nombre')->get(),
            'filtros' => $request->only(['producto_id', 'tipo']),
        ]);
    }

     public function entrada(Producto $producto, MovimientoRequest $request, InventarioService $inventario)
    {
        $inventario->registrarEntrada($producto, (int) $request->validated('cantidad'), $request->validated('observacion'));
        return back();
    }
 
    public function salida(Producto $producto, MovimientoRequest $request, InventarioService $inventario)
    {
        $inventario->registrarSalida($producto, (int) $request->validated('cantidad'), $request->validated('observacion'));
        return back();
    }
 
    public function revertir(Movimiento $movimiento, RevertirMovimientoRequest $request, InventarioService $inventario)
    {
        $inventario->revertir($movimiento, $request->validated('motivo'));
        return back();
    }

}
