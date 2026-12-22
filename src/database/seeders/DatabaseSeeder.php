<?php
namespace Database\Seeders;
use App\Models\{Product, StockMovement, Tenant, User};
use App\Support\TenantContext;

class DatabaseSeeder extends \Illuminate\Database\Seeder {
    public function run(): void {
        $librerias = [
            'marcapaginas' => ['Librería Marcapáginas', 'demo.com', [['Cumandá', 'Juan León Mera', 12.5, 10], ['Don Quijote de la Mancha', 'Miguel de Cervantes', 22, 8],
                ['María', 'Jorge Isaacs', 10, 12], ['A la Costa', 'Luis A. Martínez', 11, 6], ['La Emancipada', 'Miguel Riofrío', 9, 15], ['Orgullo y prejuicio', 'Jane Austen', 14, 3]]],
            'puerto' => ['Librería del Puerto', 'puerto.com', [['Los que se van', 'Gallegos Lara, Gil Gilbert y Aguilera Malta', 13, 7], ['Huasipungo', 'Jorge Icaza', 12, 9]]],
        ];
        foreach ($librerias as $slug => [$nombre, $dominio, $libros]) {
            $t = Tenant::firstOrCreate(['slug' => $slug], ['nombre' => $nombre]);
            foreach (['cliente', 'bodega', 'admin'] as $rol) {
                User::firstOrCreate(['email' => "$rol@$dominio"], ['name' => ucfirst($rol), 'password' => 'password', 'role' => $rol, 'tenant_id' => $t->id]);
            }
            TenantContext::run($t->id, function () use ($libros) {
                foreach ($libros as [$n, $a, $p, $s]) {
                    $l = Product::firstOrCreate(['nombre' => $n], ['autor' => $a, 'precio' => $p, 'stock' => $s]);
                    if ($l->wasRecentlyCreated) StockMovement::create(['product_id' => $l->id, 'tipo' => 'inicial', 'cantidad' => $s, 'stock_resultante' => $s]);
                }
            });
        }
    }
}
