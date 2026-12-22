<?php
namespace App\Support;
use Closure;
use Illuminate\Support\Facades\DB;

/** Librería (tenant) activa. En PostgreSQL además cambia al rol sin privilegios para que RLS se aplique. */
class TenantContext {
    private static ?int $id = null;
    public static function id(): ?int { return self::$id; }

    public static function run(int $id, Closure $fn): mixed {
        $anterior = self::$id;
        self::aplicar($id);
        try { return $fn(); } finally { self::aplicar($anterior); }
    }
    private static function aplicar(?int $id): void {
        self::$id = $id;
        if (DB::getDriverName() !== 'pgsql') return;
        DB::select("select set_config('app.tenant_id', ?, false)", [(string) $id]);
        DB::statement($id ? 'set role pedidos_app' : 'reset role');
    }
}
