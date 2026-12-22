<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LibroRequest extends FormRequest {
    public function authorize(): bool { return $this->user()->can("create", Product::class); }
    public function rules(): array {
        return [
            'nombre' => ['required', 'string', 'max:120', Rule::unique('products')->where('tenant_id', TenantContext::id())],
            'autor' => 'required|string|max:120', 'precio' => 'required|numeric|min:0.01', 'stock' => 'required|integer|min:0',
        ];
    }
}
