<?php
namespace Tests\Feature;
use App\Models\Product;
use App\Support\TenantContext;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class PedidoTest extends TestCase {
    use RefreshDatabase;
    protected $seed = true;

    private function como(string $correo): static {
        $this->app['auth']->forgetGuards();
        $t = $this->postJson('/api/login', ['email' => $correo, 'password' => 'password'])->assertOk()->json('token');
        $this->app['auth']->forgetGuards();
        return $this->withToken($t);
    }
    private function libro(): Product { return Product::withoutGlobalScopes()->orderBy('id')->first(); }
    private function pedir(int $cantidad, string $clave) {
        return $this->postJson('/api/pedidos', ['items' => [['product_id' => $this->libro()->id, 'cantidad' => $cantidad]]], ['Idempotency-Key' => $clave]);
    }

    public function test_exige_autenticacion(): void {
        $this->getJson('/api/pedidos')->assertUnauthorized();
    }
    public function test_stock_insuficiente_revierte_todo(): void {
        $this->como('cliente@demo.com')->pedir(99, 'a')->assertStatus(409);
        $this->assertDatabaseCount('orders', 0);
        $this->assertSame(10, $this->libro()->stock);
    }
    public function test_idempotencia(): void {
        $this->como('cliente@demo.com');
        $id = $this->pedir(2, 'k1')->assertCreated()->json('id');
        $this->pedir(2, 'k1')->assertCreated()->assertHeader('Idempotent-Replayed', 'true')->assertJson(['id' => $id]);
        $this->pedir(3, 'k1')->assertStatus(422);
        $this->postJson('/api/pedidos', ['items' => []])->assertStatus(400);
        $this->assertDatabaseCount('orders', 1);
        $this->assertSame(8, $this->libro()->stock);
    }
    public function test_pago_factura_cancelacion_y_roles(): void {
        $id = $this->como('cliente@demo.com')->pedir(2, 'k')->json('id');
        $this->getJson("/api/pedidos/$id/factura")->assertNotFound();
        $this->postJson("/api/pedidos/$id/pago", ['metodo' => 'tarjeta'], ['Idempotency-Key' => 'p'])->assertOk()->assertJsonPath('payment.numero_factura', 1);
        $this->assertStringStartsWith('%PDF', $this->get("/api/pedidos/$id/factura")->assertOk()->getContent());
        $this->patchJson("/api/pedidos/$id/estado", ['estado' => 'preparando'])->assertForbidden();
        $this->como('bodega@demo.com')->patchJson("/api/pedidos/$id/estado", ['estado' => 'enviado'])->assertStatus(422);
        $this->patchJson("/api/pedidos/$id/estado", ['estado' => 'cancelado'])->assertOk()->assertJsonPath('payment.estado', 'reembolsado');
        $this->assertSame(10, $this->libro()->stock);
        $this->assertDatabaseHas('stock_movements', ['tipo' => 'devolucion', 'cantidad' => 2]);
        $this->assertDatabaseHas('audit_logs', ['accion' => 'notificacion_enviada']);
        $this->getJson('/api/auditoria')->assertForbidden();
    }
    public function test_aislamiento_entre_librerias(): void {
        $libro = $this->libro();
        $id = $this->como('cliente@demo.com')->pedir(1, 'x')->json('id');
        $this->como('cliente@puerto.com')->pedir(1, 'y')->assertStatus(422); // libro de otra librería
        $this->como('admin@puerto.com')->getJson('/api/pedidos')->assertExactJson([]);
        $this->patchJson("/api/pedidos/$id/estado", ['estado' => 'cancelado'])->assertNotFound();
        $this->getJson("/api/pedidos/$id/factura")->assertNotFound();
        $this->patchJson("/api/productos/$libro->id/stock", ['cantidad' => 1])->assertNotFound();
        $this->assertCount(10, $this->getJson('/api/productos')->json());
    }
    public function test_tiempo_de_respuesta_y_metricas(): void {
        $this->como('admin@demo.com')->getJson('/api/productos')->assertOk()->assertHeader('X-Response-Time-ms');
        $this->getJson('/api/metricas')->assertOk()->assertJsonFragment(['ruta' => 'GET /api/productos']);
    }
    public function test_rls_de_postgresql_bloquea_sql_directo(): void {
        if (DB::getDriverName() !== 'pgsql') $this->markTestSkipped('RLS solo existe en PostgreSQL');
        $otra = DB::table('tenants')->where('slug', 'puerto')->value('id');
        TenantContext::run($otra, function () use ($otra) {
            // Consulta sin Eloquent ni scopes: solo RLS protege
            $this->assertSame([$otra], DB::table('products')->distinct()->pluck('tenant_id')->all());
            $this->assertSame(0, DB::table('products')->where('tenant_id', '!=', $otra)->update(['precio' => 0]));
        });
    }
}
