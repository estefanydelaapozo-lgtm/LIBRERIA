<?php
namespace App\Jobs;
use App\Models\AuditLog;
use App\Support\TenantContext;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class NotificarPedido implements ShouldQueue {
    use Queueable;
    public int $tries = 3;
    public function __construct(public int $tenantId, public int $orderId, public string $estado) {}
    public function handle(): void {
        TenantContext::run($this->tenantId, function () {
            Log::info("Notificación: pedido #{$this->orderId} está {$this->estado}"); // simula el correo
            AuditLog::registrar(null, $this->orderId, 'notificacion_enviada', ['estado' => $this->estado]);
        });
    }
}
