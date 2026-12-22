<?php
namespace App\Http\Requests;
use App\Enums\OrderStatus;
use App\Models\{Order, Product};
use App\Support\TenantContext;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReponerRequest extends FormRequest {
    public function authorize(): bool { return $this->user()->can("reponer", Product::class); }
    public function rules(): array {
        return ['cantidad' => 'required|integer|min:1|max:1000'];
    }
}
