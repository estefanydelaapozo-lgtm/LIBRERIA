<?php
namespace App\Models;
use Laravel\Sanctum\HasApiTokens;

class User extends \Illuminate\Foundation\Auth\User {
    use HasApiTokens;
    protected $fillable = ['name', 'email', 'password', 'role', 'tenant_id'];
    protected $hidden = ['password', 'remember_token'];
    protected $casts = ['password' => 'hashed'];
    public function esPersonal(): bool { return in_array($this->role, ['bodega', 'admin']); }
}
