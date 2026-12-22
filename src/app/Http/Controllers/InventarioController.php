<?php
namespace App\Http\Controllers;
use App\Http\Requests\{LibroRequest, ReponerRequest};
use App\Models\{AuditLog, Product, StockMovement};
use App\Services\InventarioService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\{Cache, DB};

class InventarioController extends Controller {
    public function __construct(private InventarioService $inventario) {}

    public function productos() { return $this->inventario->catalogo(); }
    public function crearLibro(LibroRequest $r) {
        return DB::transaction(function () use ($r) {
            $p = Product::create(['stock' => 0] + $r->safe()->except('stock'));
            $this->inventario->mover($p, (int) $r->validated('stock'), 'inicial', $r->user()->id);
            AuditLog::registrar($r->user()->id, null, 'libro_creado', ['libro' => $p->nombre]);
            return response()->json($p, 201);
        });
    }
    public function reponer(ReponerRequest $r, int $id) {
        return DB::transaction(function () use ($r, $id) {
            $p = Product::lockForUpdate()->findOrFail($id);
            $this->inventario->mover($p, (int) $r->validated('cantidad'), 'reposicion', $r->user()->id);
            AuditLog::registrar($r->user()->id, null, 'stock_repuesto', ['libro' => $p->nombre, 'cantidad' => $r->validated('cantidad')]);
            return $p;
        });
    }
    public function movimientos() { return StockMovement::with('product')->latest('id')->limit(50)->get(); }
    public function alertas() { return Product::whereColumn('stock', '<=', 'stock_minimo')->orderBy('stock')->get(); }
    public function auditoria() { return AuditLog::latest('id')->limit(50)->get(); }
    public function metricas(Request $r) {
        return collect(Cache::get('metricas:'.$r->user()->tenant_id, []))->map(fn ($m, $ruta) => [
            'ruta' => $ruta, 'peticiones' => $m['peticiones'], 'promedio_ms' => round($m['total_ms'] / $m['peticiones'], 2), 'max_ms' => $m['max_ms'],
        ])->values();
    }
}
