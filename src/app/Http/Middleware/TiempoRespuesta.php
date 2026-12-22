<?php
namespace App\Http\Middleware;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, Log};

/** Mide cada petición: cabecera, log y acumulado por ruta y librería (GET /api/metricas). */
class TiempoRespuesta {
    public function handle(Request $request, Closure $next) {
        $inicio = hrtime(true);
        $respuesta = $next($request);
        $ms = round((hrtime(true) - $inicio) / 1e6, 2);
        $respuesta->headers->set('X-Response-Time-ms', (string) $ms);
        $respuesta->headers->set('Server-Timing', "app;dur=$ms");
        $ruta = $request->method().' /'.($request->route()?->uri() ?? '?');
        Log::info('tiempo', ['ruta' => $ruta, 'ms' => $ms, 'status' => $respuesta->getStatusCode()]);
        if ($tenant = $request->user()?->tenant_id) {
            Cache::lock("metricas:$tenant:lock", 2)->get(function () use ($tenant, $ruta, $ms) {
                $todo = Cache::get("metricas:$tenant", []);
                $r = $todo[$ruta] ?? ['peticiones' => 0, 'total_ms' => 0, 'max_ms' => 0];
                $todo[$ruta] = ['peticiones' => $r['peticiones'] + 1, 'total_ms' => $r['total_ms'] + $ms, 'max_ms' => max($r['max_ms'], $ms)];
                Cache::put("metricas:$tenant", $todo, 86400);
            });
        }
        return $respuesta;
    }
}
