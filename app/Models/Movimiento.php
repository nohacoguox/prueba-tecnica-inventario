<?php

namespace App\Models;

use App\Enums\TipoMovimiento;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Movimiento extends Model
{
    const UPDATED_AT = null;

    protected $fillable = [
        'producto_id',
        'usuario_id',
        'tipo',
        'cantidad',
        'observacion',
        'motivo',
        'movimiento_revertido_id',
    ];

    protected function casts(): array
    {
        return [
            'tipo' => TipoMovimiento::class,
            'cantidad' => 'integer',
            'created_at' => 'datetime',
        ];
    }

    public function producto(): BelongsTo
    {
        return $this->belongsTo(Producto::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function movimientoRevertido(): BelongsTo
    {
        return $this->belongsTo(Movimiento::class, 'movimiento_revertido_id');
    }

    public function reversion(): HasOne
    {
        return $this->hasOne(Movimiento::class, 'movimiento_revertido_id');
    }

    public function fueRevertido(): bool
    {
        return $this->reversion()->exists();
    }

    public function factorStock(): int
    {
        return $this->tipo === TipoMovimiento::Reversion
        ? -$this->movimientoRevertido->tipo->factor()
        : $this->tipo->factor();
    }
}
