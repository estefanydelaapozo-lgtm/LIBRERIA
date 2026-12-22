<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PagarRequest extends FormRequest {
    public function authorize(): bool { return $this->user()->can("pagar", Order::findOrFail($this->route("id"))); }
    public function rules(): array {
        return ['metodo' => 'required|in:tarjeta,transferencia,efectivo'];
    }
}
