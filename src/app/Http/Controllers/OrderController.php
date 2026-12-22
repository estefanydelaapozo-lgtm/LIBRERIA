<?php
namespace App\Http\Controllers;
use App\Enums\OrderStatus;
use App\Http\Requests\{CambiarEstadoRequest, CrearPedidoRequest, PagarRequest};
use App\Models\Order;
use App\Services\{FacturaPdf, OrderService};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class OrderController extends Controller {
    public function __construct(private OrderService $service) {}

    public function index(Request $r) {
        return Order::with('items.product', 'user', 'payment')
            ->when(! $r->user()->esPersonal(), fn ($q) => $q->where('user_id', $r->user()->id))
            ->latest('id')->limit(100)->get();
    }
    public function store(CrearPedidoRequest $r) {
        return response()->json($this->service->crear($r->user(), $r->validated('items')), 201);
    }
    public function pagar(PagarRequest $r, int $id) {
        return $this->service->pagar($r->user(), $id, $r->validated('metodo'));
    }
    public function estado(CambiarEstadoRequest $r, int $id) {
        return $this->service->cambiarEstado($r->user(), $id, OrderStatus::from($r->validated('estado')));
    }
    public function factura(int $id, FacturaPdf $pdf) {
        $o = Order::with('items.product', 'user', 'payment')->findOrFail($id);
        Gate::authorize('view', $o);
        abort_unless($o->payment, 404, 'El pedido aún no tiene pago');
        return response($pdf->generar($o), 200, ['Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=comprobante-$o->id.pdf"]);
    }
}
