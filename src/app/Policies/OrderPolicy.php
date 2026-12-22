<?php
namespace App\Policies;
use App\Enums\OrderStatus;
use App\Models\{Order, User};

class OrderPolicy {
    public function view(User $u, Order $o): bool {
        return $u->tenant_id === $o->tenant_id && ($u->esPersonal() || $o->user_id === $u->id);
    }
    public function pagar(User $u, Order $o): bool { return $this->view($u, $o); }
    public function cambiarEstado(User $u, Order $o, OrderStatus $nuevo): bool {
        return $this->view($u, $o) && ($u->esPersonal() || $nuevo === OrderStatus::Cancelado);
    }
}
