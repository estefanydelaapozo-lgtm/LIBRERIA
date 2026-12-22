<?php
namespace App\Http\Middleware;
use App\Support\TenantContext;
use Closure;
use Illuminate\Http\Request;

class SetTenant {
    public function handle(Request $request, Closure $next) {
        return TenantContext::run($request->user()->tenant_id, fn () => $next($request));
    }
}
