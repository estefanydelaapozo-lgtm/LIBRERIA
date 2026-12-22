<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class RegistroRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return ['libreria' => 'required|exists:tenants,slug', 'name' => 'required|string|max:80', 'email' => 'required|email|unique:users', 'password' => 'required|string|min:8'];
    }
}
