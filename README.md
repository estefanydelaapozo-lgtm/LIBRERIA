# Librerías en línea: pedidos multi-tenant (Laravel 13, PostgreSQL 16, Redis 7)

## Ejecutar
    docker compose down -v        # solo si ya corriste la versión anterior
    docker compose up --build     # abrir http://localhost:8000

## Usuarios (clave `password`)
| Librería | Cliente | Bodega | Admin |
|---|---|---|---|
| Marcapáginas | cliente@demo.com | bodega@demo.com | admin@demo.com |
| Del Puerto | cliente@puerto.com | bodega@puerto.com | admin@puerto.com |

## Pruebas
    docker compose exec app php artisan test                         # SQLite (omite la de RLS)
    docker compose exec app php artisan test -c phpunit.pgsql.xml    # PostgreSQL, incluye RLS

## Documentación
Informe técnico: `docs/informe-tecnico.pdf`. Comprobante de ejemplo: `docs/factura-ejemplo.pdf`.

| Tema | Dónde (src/) |
|---|---|
| Multi-tenant y RLS | app/Support/TenantContext.php, app/Models/BelongsToTenant.php, database/migrations |
| Concurrencia e idempotencia | app/Services/OrderService.php, app/Http/Middleware/Idempotencia.php |
| Caché y cola (Redis) | app/Services/InventarioService.php, app/Jobs |
| Latencia | app/Http/Middleware/TiempoRespuesta.php, GET /api/metricas |
| Seguridad | Sanctum, app/Http/Requests, app/Policies |
| Pagos (simulados) y PDF | OrderService::pagar, app/Services/FacturaPdf.php |

Los POST de pedidos y pagos exigen la cabecera `Idempotency-Key`.
