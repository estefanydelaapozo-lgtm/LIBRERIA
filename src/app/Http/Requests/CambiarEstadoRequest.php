<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CambiarEstadoRequest extends FormRequest {
    public function authorize(): bool { return ($nuevo = OrderStatus::tryFrom((string) $this->input("estado"))) === null || $this->user()->can("cambiarEstado", [Order::findOrFail($this->route("id")), $nuevo]); }
    public function rules(): array {
        return ['estado' => ['required', Rule::enum(OrderStatus::class)->except([OrderStatus::Pendiente, OrderStatus::Pagado])]];
    }
}
