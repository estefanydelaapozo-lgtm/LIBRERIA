<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model {
    use BelongsToTenant;
    protected $guarded = [];
    protected $casts = ["status" => \App\Enums\OrderStatus::class];
    public function user() { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(OrderItem::class); }
    public function payment() { return $this->hasOne(Payment::class); }
}
