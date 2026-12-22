<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class AuditLog extends Model {
    use BelongsToTenant;
    protected $guarded = [];
    protected $casts = ["detalle" => "array"];
    public static function registrar(?int $userId, ?int $orderId, string $accion, array $detalle = []): void {
        static::create(["user_id" => $userId, "order_id" => $orderId, "accion" => $accion, "detalle" => $detalle]);
    }
}
