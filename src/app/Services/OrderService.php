<?php
namespace App\Services;
use App\Enums\OrderStatus;
use App\Jobs\NotificarPedido;
use App\Models\{AuditLog, Order, Payment, Product, Tenant, User};
use App\Support\TenantContext;
use Illuminate\Support\Facades\DB;

class OrderService {
    public function __construct(private InventarioService $inventario) {}

    public function crear(User $user, array $items): Order {
        return DB::transaction(function () use ($user, $items) {
            $order = Order::create(['user_id' => $user->id, 'status' => OrderStatus::Pendiente, 'total' => 0]);
            $total = 0;
            // Orden fijo de bloqueo para evitar deadlocks
            foreach (collect($items)->sortBy('product_id') as $item) {
                $p = Product::lockForUpdate()->findOrFail($item['product_id']);
                abort_if($p->stock < $item['cantidad'], 409, "Stock insuficiente: {$p->nombre}");
                $this->inventario->mover($p, -$item['cantidad'], 'venta', $user->id, $order->id);
                $order->items()->create(['product_id' => $p->id, 'cantidad' => $item['cantidad'], 'precio' => $p->precio]);
                $total += $p->precio * $item['cantidad'];
            }
            $order->update(['total' => $total]);
            AuditLog::registrar($user->id, $order->id, 'creado', ['total' => $total]);
            $this->avisar($order->id, 'pendiente');
            return $order->load('items.product');
        }, 3);
    }

    /** Pago simulado: no hay pasarela real. Emite el número de comprobante correlativo por librería. */
    public function pagar(User $user, int $id, string $metodo): Order {
        return DB::transaction(function () use ($user, $id, $metodo) {
            $order = Order::lockForUpdate()->findOrFail($id);
            abort_unless($order->status === OrderStatus::Pendiente, 422, 'El pedido no está pendiente de pago');
            Tenant::whereKey(TenantContext::id())->lock('for no key update')->first(); // serializa la numeración
            Payment::create(['order_id' => $order->id, 'metodo' => $metodo, 'monto' => $order->total, 'estado' => 'aprobado',
                'numero_factura' => Payment::max('numero_factura') + 1]);
            $order->update(['status' => OrderStatus::Pagado]);
            AuditLog::registrar($user->id, $order->id, 'pago_registrado', ['metodo' => $metodo, 'monto' => $order->total]);
            $this->avisar($order->id, 'pagado');
            return $order->load('items.product', 'payment');
        }, 3);
    }

    public function cambiarEstado(User $user, int $id, OrderStatus $nuevo): Order {
        return DB::transaction(function () use ($user, $id, $nuevo) {
            $order = Order::lockForUpdate()->findOrFail($id);
            $anterior = $order->status;
            abort_unless(in_array($nuevo, $anterior->siguientes()), 422, "No se puede pasar de {$anterior->value} a {$nuevo->value}");
            if ($nuevo === OrderStatus::Cancelado) {
                foreach ($order->items->sortBy('product_id') as $i) {
                    $this->inventario->mover(Product::lockForUpdate()->findOrFail($i->product_id), $i->cantidad, 'devolucion', $user->id, $order->id);
                }
                $order->payment?->update(['estado' => 'reembolsado']);
            }
            $order->update(['status' => $nuevo]);
            AuditLog::registrar($user->id, $order->id, 'cambio_estado', ['de' => $anterior->value, 'a' => $nuevo->value]);
            $this->avisar($order->id, $nuevo->value);
            return $order->load('items.product', 'payment');
        }, 3);
    }

    private function avisar(int $orderId, string $estado): void {
        NotificarPedido::dispatch(TenantContext::id(), $orderId, $estado)->afterCommit();
    }
}
