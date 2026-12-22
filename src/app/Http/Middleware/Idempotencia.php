<?php
namespace App\Http\Middleware;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/** Repetir un POST con la misma Idempotency-Key devuelve la primera respuesta sin ejecutar de nuevo. */
class Idempotencia {
    public function handle(Request $request, Closure $next) {
        $clave = (string) $request->header('Idempotency-Key');
        abort_if($clave === '' || strlen($clave) > 100, 400, 'Falta la cabecera Idempotency-Key');
        $huella = hash('sha256', $request->method().' '.$request->path().' '.$request->getContent());
        $donde = ['user_id' => $request->user()->id, 'clave' => $clave];

        DB::beginTransaction();
        try {
            // Un duplicado simultáneo espera aquí hasta que la primera transacción termine
            DB::table('idempotency_keys')->insertOrIgnore($donde + ['tenant_id' => TenantContext::id(), 'huella' => $huella]);
            $previa = DB::table('idempotency_keys')->where($donde)->lockForUpdate()->first();
            if ($previa->huella !== $huella) {
                DB::rollBack();
                return response()->json(['message' => 'La clave ya se usó con otros datos'], 422);
            }
            if ($previa->status) {
                DB::commit();
                return response($previa->respuesta, $previa->status, ['Content-Type' => 'application/json', 'Idempotent-Replayed' => 'true']);
            }
            $respuesta = $next($request);
            if ($respuesta->isSuccessful()) {
                DB::table('idempotency_keys')->where($donde)->update(['status' => $respuesta->getStatusCode(), 'respuesta' => $respuesta->getContent()]);
                DB::commit();
            } else {
                DB::rollBack();
            }
            return $respuesta;
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }
    }
}
