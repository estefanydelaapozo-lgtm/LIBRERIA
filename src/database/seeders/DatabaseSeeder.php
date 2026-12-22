<?php
namespace Database\Seeders;
use App\Models\{Product, StockMovement, Tenant, User};
use App\Support\TenantContext;

class DatabaseSeeder extends \Illuminate\Database\Seeder {
    public function run(): void {
        $librerias = [
            'marcapaginas' => ['Librería Marcapáginas', 'demo.com', [['Cumandá', 'Juan León Mera', 12.5, 10], ['Don Quijote de la Mancha', 'Miguel de Cervantes', 22, 8],
                ['María', 'Jorge Isaacs', 10, 12], ['A la Costa', 'Luis A. Martínez', 11, 6], ['La Emancipada', 'Miguel Riofrío', 9, 15], ['Orgullo y prejuicio', 'Jane Austen', 14, 3],
                ['Cien años de soledad', 'Gabriel García Márquez', 18, 9],
                ['El amor en los tiempos del cólera', 'Gabriel García Márquez', 17, 7],
                ['Pedro Páramo', 'Juan Rulfo', 11, 10],
                ['Rayuela', 'Julio Cortázar', 19, 5],
                ['La ciudad y los perros', 'Mario Vargas Llosa', 16, 6],
                ['La casa de los espíritus', 'Isabel Allende', 17.5, 8],
                ['Ficciones', 'Jorge Luis Borges', 13, 11],
                ['Como agua para chocolate', 'Laura Esquivel', 12, 9],
                ['El principito', 'Antoine de Saint-Exupéry', 8.5, 20],
                ['Crimen y castigo', 'Fiódor Dostoyevski', 15, 4],
                ['Frankenstein', 'Mary Shelley', 10.5, 7],
                ['Drácula', 'Bram Stoker', 12.5, 6],
                ['Jane Eyre', 'Charlotte Brontë', 13.5, 8],
                ['La metamorfosis', 'Franz Kafka', 9, 14],
                ['1984', 'George Orwell', 14.5, 10],
                ['Moby Dick', 'Herman Melville', 16.5, 3],
                ['La Odisea', 'Homero', 12, 12],
                ['Romeo y Julieta', 'William Shakespeare', 8, 15]]],
            'puerto' => ['Librería del Puerto', 'puerto.com', [['Los que se van', 'Gallegos Lara, Gil Gilbert y Aguilera Malta', 13, 7], ['Huasipungo', 'Jorge Icaza', 12, 9],
                ['El éxodo de Yangana', 'Ángel F. Rojas', 12.5, 6],
                ['Las cruces sobre el agua', 'Joaquín Gallegos Lara', 13.5, 8],
                ['Juyungo', 'Adalberto Ortiz', 12, 7],
                ['Baldomera', 'Alfredo Pareja Diezcanseco', 11.5, 5],
                ['Don Goyo', 'Demetrio Aguilera Malta', 10.5, 9],
                ['Un hombre muerto a puntapiés', 'Pablo Palacio', 9.5, 11],
                ['Polvo y ceniza', 'Eliécer Cárdenas', 13, 4],
                ['Entre Marx y una mujer desnuda', 'Jorge Enrique Adoum', 15, 6]]],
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
