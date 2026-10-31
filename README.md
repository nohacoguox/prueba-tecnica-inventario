# Prueba Técnica — Inventario

Laravel 13 + React (Inertia) + PostgreSQL 18 en Docker.

## Correr la app

    docker compose up -d

La app migra y siembra sola al arrancar. → http://localhost:9200
Demo: demo@inventario.test / demo1234
(o registra tu propio usuario — entra sin verificación de email se desactivó)

## Desarrollo local

    docker compose up -d db
    php artisan migrate --seed
    php artisan serve  &  npm run dev

## Tests

    php artisan test   # entrada, salida sin stock, reversión, doble reversión

## Decisiones

- **Saldo guardado + ledger**: stock_actual solo se mueve por movimientos,
  en transacción con lockForUpdate (concurrencia segura).
- **Movimientos inmutables**: sin updated_at; no se editan ni borran.
- **Reversión = compensación**: movimiento tipo reversion vinculado por
  movimiento_revertido_id (UNIQUE → solo una vez).
- **Defensa en capas**: Form Request → reglas en service → CHECK en la BD
  (cantidad > 0, motivo obligatorio en reversiones).
- **Enum TipoMovimiento**: el tipo con su lógica de signo centralizada.
- **UI**: dialogs de confirmación con detalle y errores 422 inline
  (mi mejora implementada).