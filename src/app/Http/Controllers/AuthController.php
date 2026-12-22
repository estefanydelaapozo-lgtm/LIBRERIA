<?php
namespace App\Http\Controllers;
use App\Http\Requests\{LoginRequest, RegistroRequest};
use App\Models\{Tenant, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller {
    public function librerias() { return Tenant::orderBy('id')->get(['slug', 'nombre']); }
    public function login(LoginRequest $r) {
        $u = User::where('email', $r->validated('email'))->first();
        abort_unless($u && Hash::check($r->validated('password'), $u->password), 401, 'Credenciales incorrectas');
        return ['token' => $u->createToken('web', ['*'], now()->addHours(8))->plainTextToken, 'user' => $u,
            'libreria' => Tenant::find($u->tenant_id)->nombre];
    }
    public function registro(RegistroRequest $r) {
        $d = $r->validated();
        // el registro público solo crea clientes
        User::create(['name' => $d['name'], 'email' => $d['email'], 'password' => $d['password'], 'role' => 'cliente',
            'tenant_id' => Tenant::where('slug', $d['libreria'])->value('id')]);
        return response()->noContent(201);
    }
    public function logout(Request $r) {
        $r->user()->currentAccessToken()->delete();
        return response()->noContent();
    }
}
