<?php
namespace App\Models;
use App\Support\TenantContext;

/** Primera barrera de aislamiento (la segunda es RLS). Sin librería activa no devuelve filas. */
trait BelongsToTenant {
    protected static function bootBelongsToTenant(): void {
        static::addGlobalScope('tenant', fn ($q) => TenantContext::id()
            ? $q->where($q->getModel()->getTable().'.tenant_id', TenantContext::id())
            : $q->whereRaw('1 = 0'));
        static::creating(fn ($m) => $m->tenant_id ??= TenantContext::id());
    }
}
