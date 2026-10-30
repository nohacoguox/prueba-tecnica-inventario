<?php

namespace App\Http\Controllers;
use App\Http\Requests\CrearProductoRequest;
use App\Models\Producto;
use Illuminate\Http\Request;
use Inertia\Inertia;

class ProductoController extends Controller
{
    //Lista de búsqueda por nombre/código
    public function index(Request $request)
    {
        $productos = Producto::query()
        ->when($request->busqueda, fn ($q, $b) =>
            $q->where('nombre', 'ilike', "%{$b}%")
            ->orWhere('codigo', 'ilike', "%{$b}%"))
        ->orderBy('nombre')
        ->paginate(15)
        ->withQueryString();
        
        return Inertia::render('Productos/Index', [
            'productos' => $productos,
            'filtros' => $request->only('busqueda')
        ]);
    }

    public function store(CrearProductoRequest $request)
    {
        Producto::create($request->validated());
        return back();
    }

    public function cambiarEstado(Producto $producto)
    {
        $producto->update(['activo' => ! $producto->activo]);
        return back();
    }

}