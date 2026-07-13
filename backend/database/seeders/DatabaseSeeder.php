<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     * Orden obligatorio por dependencias de FK.
     */
    public function run(): void
    {
        $this->call([
            UserSeeder::class,      // 1. Usuarios base (gerente, operaciones, administracion)
            LeadSeeder::class,      // 2. 10 leads (3 ganados, 7 en proceso)
            ClientSeeder::class,    // 3. 10 clientes (3 de leads, 7 directos)
            QuotationSeeder::class, // 4. 10 cotizaciones (3 aprobadas, 3 pendientes, 4 nuevas)
            OperationSeeder::class, // 5. 3 operaciones + facturas + timeline events
        ]);
    }
}
