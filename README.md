# Librerías en línea: backend multitenant (Laravel, PostgreSQL, Redis)

## Arquitectura de red y puertos
    Host ── :8000 ──► app (API, FrankenPHP, appuser)
                      │        red bridge privada "backend"
                      ├──► db      5432  (solo interno, volumen pgdata)
                      ├──► redis   6379  (solo interno, con clave, volumen redisdata)
                      └─── worker  (colas, appuser) ──► db, redis

## Despliegue en una máquina limpia (Docker Desktop abierto)
    git clone https://github.com/estefanydelaapozo-lgtm/LIBRERIA.git
    cd LIBRERIA
    cp .env.example .env
    docker compose up -d --build
    docker compose ps          # todos "healthy"
Abrir http://localhost:8000. Usuarios (clave `password`): cliente@demo.com, bodega@demo.com, admin@demo.com (y @puerto.com).

## Verificación y evidencias
    powershell -ExecutionPolicy Bypass -File .\evidencias.ps1
Guarda en `evidencias/` las salidas de non-root, puertos, flujo E2E, persistencia y reinicio.

## Pruebas
    docker build --target test -t pedidos-test .
    docker run --rm -e APP_KEY=base64:AAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAAA= --entrypoint php pedidos-test artisan test

## API principal
`POST /api/login`, `POST /api/pedidos` (cabecera `Idempotency-Key`), `POST /api/pedidos/{id}/pago`, `PUT /api/pedidos/{id}/estado`.
