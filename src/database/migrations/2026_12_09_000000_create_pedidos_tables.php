<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    private array $aisladas = ['users', 'products', 'orders', 'order_items', 'payments', 'stock_movements', 'audit_logs', 'idempotency_keys'];

    public function up(): void {
        Schema::create('tenants', function (Blueprint $t) {
            $t->id(); $t->string('slug')->unique(); $t->string('nombre'); $t->timestamps();
        });
        Schema::table('users', function (Blueprint $t) {
            $t->foreignId('tenant_id')->constrained();
            $t->string('role')->default('cliente');
        });
        Schema::create('personal_access_tokens', function (Blueprint $t) {
            $t->id(); $t->morphs('tokenable'); $t->text('name'); $t->string('token', 64)->unique();
            $t->text('abilities')->nullable(); $t->timestamp('last_used_at')->nullable(); $t->timestamp('expires_at')->nullable()->index(); $t->timestamps();
        });
        $propia = function (string $nombre, Closure $columnas) {
            Schema::create($nombre, function (Blueprint $t) use ($columnas) {
                $t->id(); $t->foreignId('tenant_id')->constrained()->index(); $columnas($t); $t->timestamps();
            });
        };
        $propia('products', function ($t) {
            $t->string('nombre'); $t->string('autor'); $t->decimal('precio', 10, 2); $t->unsignedInteger('stock'); $t->unsignedInteger('stock_minimo')->default(5);
            $t->unique(['tenant_id', 'nombre']);
        });
        $propia('orders', function ($t) {
            $t->foreignId('user_id')->constrained(); $t->string('status'); $t->decimal('total', 10, 2);
        });
        $propia('order_items', function ($t) {
            $t->foreignId('order_id')->constrained()->cascadeOnDelete(); $t->foreignId('product_id')->constrained();
            $t->unsignedInteger('cantidad'); $t->decimal('precio', 10, 2);
        });
        $propia('payments', function ($t) {
            $t->foreignId('order_id')->unique()->constrained(); $t->string('metodo'); $t->decimal('monto', 10, 2); $t->string('estado');
            $t->unsignedInteger('numero_factura'); $t->unique(['tenant_id', 'numero_factura']);
        });
        $propia('stock_movements', function ($t) {
            $t->foreignId('product_id')->constrained(); $t->foreignId('user_id')->nullable(); $t->foreignId('order_id')->nullable();
            $t->string('tipo'); $t->integer('cantidad'); $t->unsignedInteger('stock_resultante');
        });
        $propia('audit_logs', function ($t) {
            $t->foreignId('user_id')->nullable(); $t->foreignId('order_id')->nullable(); $t->string('accion'); $t->json('detalle');
        });
        $propia('idempotency_keys', function ($t) {
            $t->foreignId('user_id'); $t->string('clave', 100); $t->string('huella', 64);
            $t->unsignedSmallInteger('status')->nullable(); $t->text('respuesta')->nullable();
            $t->unique(['user_id', 'clave']);
        });

        if (DB::getDriverName() !== 'pgsql') return;
        // La app atiende peticiones con un rol sin superusuario: así las políticas RLS sí se aplican.
        DB::unprepared("do \$\$ begin if not exists (select 1 from pg_roles where rolname = 'pedidos_app') then create role pedidos_app nologin; end if; end \$\$;
            grant usage on schema public to pedidos_app;
            grant select, insert, update, delete on all tables in schema public to pedidos_app;
            grant usage, select on all sequences in schema public to pedidos_app;
            revoke update, delete on audit_logs, stock_movements from pedidos_app;");
        foreach ($this->aisladas as $tabla) {
            $filtro = "tenant_id = nullif(current_setting('app.tenant_id', true), '')::bigint";
            DB::unprepared("alter table $tabla enable row level security;
                create policy aislamiento on $tabla to pedidos_app using ($filtro) with check ($filtro);");
        }
    }
};
