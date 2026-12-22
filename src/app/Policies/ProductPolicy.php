<?php
namespace App\Policies;
use App\Models\{Product, User};

class ProductPolicy {
    public function create(User $u): bool { return $u->role === 'admin'; }
    public function reponer(User $u): bool { return $u->esPersonal(); }
}
