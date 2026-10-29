<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('movimientos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('producto_id')->constrained('productos');
            $table->foreignId('usuario_id')->constrained('users');
            $table->enum('tipo', ['entrada', 'salida', 'reversion']);
            $table->unsignedInteger('cantidad');
            $table->text('observacion')->nullable();
            $table->text('motivo')->nullable();
            $table->foreignId('movimiento_revertido_id')
                ->nullable()
                ->unique()
                ->constrained('movimientos');
            $table->timestamp('created_at')->useCurrent();
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE movimientos ADD CONSTRAINT movimientos_cantidad_positiva CHECK (cantidad > 0)');
            DB::statement("ALTER TABLE movimientos ADD CONSTRAINT movimientos_motivo_reversion CHECK (tipo <> 'reversion' OR motivo IS NOT NULL)");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimientos');
    }
};