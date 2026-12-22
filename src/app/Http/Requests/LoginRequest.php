<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LoginRequest extends FormRequest {
    public function authorize(): bool { return true; }
    public function rules(): array {
        return ['email' => 'required|email', 'password' => 'required|string'];
    }
}
