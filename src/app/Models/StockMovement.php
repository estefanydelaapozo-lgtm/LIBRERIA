<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model {
    use BelongsToTenant;
    protected $guarded = [];
    public function product() { return $this->belongsTo(Product::class); }
}
