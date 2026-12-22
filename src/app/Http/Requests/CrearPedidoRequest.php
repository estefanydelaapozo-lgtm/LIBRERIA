<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CrearPedidoRequest extends FormRequest {
    public function authorize(): bool { return $this->user()->role === "cliente"; }
    public function rules(): array {
        return [
            'items' => 'required|array|min:1|max:20',
            'items.*.product_id' => ['required', 'integer', 'distinct', Rule::exists('products', 'id')->where('tenant_id', TenantContext::id())],
            'items.*.cantidad' => 'required|integer|min:1|max:100',
        ];
    }
}
