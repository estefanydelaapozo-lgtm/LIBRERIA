<?php
namespace App\Services;
use App\Models\{Product, StockMovement};
use App\Support\TenantContext;
use Illuminate\Support\Facades\{Cache, DB};

class InventarioService {
    public static function clave(): string { return 'tenant:'.TenantContext::id().':productos'; }

    /** Catálogo cache-aside en Redis (TTL 60 s). El stock real siempre se valida en la base con bloqueo. */
    public function catalogo(): array {
        return Cache::remember(self::clave(), 60, fn () => Product::orderBy('id')->get()->toArray());
    }
    public function invalidar(): void {
        $clave = self::clave();
        DB::afterCommit(fn () => Cache::forget($clave));
    }
    /** $p debe venir bloqueado (lockForUpdate) dentro de una transacción. */
    public function mover(Product $p, int $cantidad, string $tipo, ?int $userId, ?int $orderId = null): void {
        $p->update(['stock' => $p->stock + $cantidad]);
        StockMovement::create(['product_id' => $p->id, 'user_id' => $userId, 'order_id' => $orderId, 'tipo' => $tipo, 'cantidad' => $cantidad, 'stock_resultante' => $p->stock]);
        $this->invalidar();
    }
}
