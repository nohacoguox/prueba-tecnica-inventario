<?php

namespace App\Services;

use App\Enums\TipoMovimiento;
use App\Models\Producto;
use App\Models\Movimiento;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class InventarioService
{
    
    public function registrarEntrada(Producto $producto, int $cantidad, ?string $observacion): Movimiento
    {
        return $this->registrar($producto, TipoMovimiento::Entrada, $cantidad, $observacion);
    }
    
    public function registrarSalida(Producto $producto, int $cantidad, ?string $observacion): Movimiento
    {
        return $this->registrar($producto, TipoMovimiento::Salida, $cantidad, $observacion);
    }
    
    //Entrada/Salida de Productos
    private function registrar(Producto $producto, TipoMovimiento $tipo, int $cantidad, ?string $observacion): Movimiento
    {
       
        return DB::transaction(function () use ($producto, $tipo, $cantidad, $observacion) {
            //lógica de negocio
            $producto = Producto::whereKey($producto->id)->lockForUpdate()->firstOrFail();

            if (!$producto->activo) {
                throw ValidationException::withMessages([
                    'producto' => 'El producto no está activo'
                ]);
        }
    
          
        $delta = $cantidad  * $tipo->factor();

        if ($producto->stock_actual + $delta < 0) {
            throw ValidationException::withMessages([
                'cantidad' => 'No hay suficiente stock para realizar la salida'
            ]);
        }

        $movimiento = $producto->movimientos()->create([
            'usuario_id' => auth()->id(),
            'tipo' => $tipo,
            'cantidad' => $cantidad,
            'observacion' => $observacion,
        ]);

        $producto->increment('stock_actual', $delta);
        
        return $movimiento;
        });

    }

    //Revertir Movimientos
    public function revertir(Movimiento $original, string $motivo): Movimiento
    {
        return DB::transaction(function () use ($original, $motivo) {
            
            $producto = Producto::whereKey($original->producto_id)->lockForUpdate()->firstOrFail();
            $original = Movimiento::whereKey($original->id)->lockForUpdate()->firstOrFail();
            
            if ($original->tipo === TipoMovimiento::Reversion){
                throw ValidationException::withMessages([
                    'movimiento' => 'No se puede revertir una reversión'
                ]);
            }


            // Creaación de condición para reversión
            if ($original->fueRevertido()) {
                throw ValidationException::withMessages([
                    'movimiento' => 'El movimiento ya fue revertido'
                ]);
            }
            
            $delta = $original->cantidad * -$original->tipo->factor();

            if ($producto->stock_actual + $delta < 0) {
                throw ValidationException::withMessages([
                    'movimiento' => 'La  reversión dejaría el stock en negativo'           
                ]);
            }

            $reversion = Movimiento::create([
                'producto_id' => $original->producto_id,
                'usuario_id' => auth()->id(),
                'tipo' => TipoMovimiento::Reversion,
                'cantidad' => $original->cantidad,
                'motivo' => $motivo,
                'movimiento_revertido_id' => $original->id,
            ]);
            
            $producto->increment('stock_actual', $delta);
            
            return $reversion;

        });
    }
}
