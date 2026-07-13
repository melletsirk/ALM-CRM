<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Lead;
use App\Models\User;
use Illuminate\Database\Seeder;

class LeadSeeder extends Seeder
{
    public function run(): void
    {
        $gerente = User::where('role', 'gerente')->first();

        $leads = [
            // Leads ganados → se convierten en clientes en ClientSeeder
            [
                'company_name' => 'Importaciones del Pacífico SAC',
                'contact_name' => 'Roberto Salinas',
                'email'        => 'rsalinas@importpacific.pe',
                'phone'        => '01-4521890',
                'status'       => 'ganado',
                'notes'        => 'Requiere importación de maquinaria desde China. Incoterm FOB Shanghái.',
            ],
            [
                'company_name' => 'Exportadora Andina EIRL',
                'contact_name' => 'Patricia Flores',
                'email'        => 'pflores@exportandina.pe',
                'phone'        => '01-3367421',
                'status'       => 'ganado',
                'notes'        => 'Exportación de espárragos al mercado europeo. Puerto Callao.',
            ],
            [
                'company_name' => 'Grupo Comercial Inka SA',
                'contact_name' => 'Miguel Vargas',
                'email'        => 'mvargas@grupoinka.pe',
                'phone'        => '054-283641',
                'status'       => 'ganado',
                'notes'        => 'Carga consolidada LCL desde Miami. Primer contacto exitoso.',
            ],
            // Leads en proceso
            [
                'company_name' => 'Minera Los Andes Corp',
                'contact_name' => 'Sofía Gutiérrez',
                'email'        => 'sgutierrez@mineraandes.pe',
                'phone'        => '076-445231',
                'status'       => 'cotizar',
                'notes'        => 'Solicita cotización para insumos mineros desde EEUU. Incoterm CIF.',
            ],
            [
                'company_name' => 'Distribuidora Nacional SRL',
                'contact_name' => 'Jorge Paredes',
                'email'        => 'jparedes@distnacional.pe',
                'phone'        => '01-5678234',
                'status'       => 'cotizar',
                'notes'        => 'Interesado en servicio de consolidación de carga desde Europa.',
            ],
            [
                'company_name' => 'Textiles del Sur SAC',
                'contact_name' => 'Carmen López',
                'email'        => 'clopez@textilsur.pe',
                'phone'        => '054-312756',
                'status'       => 'contactar',
                'notes'        => 'Primer contacto por referido. Importa telas desde la India.',
            ],
            [
                'company_name' => 'Agro Export Perú SA',
                'contact_name' => 'Raúl Castillo',
                'email'        => 'rcastillo@agroexportperu.pe',
                'phone'        => '074-556231',
                'status'       => 'contactar',
                'notes'        => 'Exporta mangos y uvas. Requiere servicio refrigerado.',
            ],
            [
                'company_name' => 'Construcciones del Norte EIRL',
                'contact_name' => 'Diana Ruiz',
                'email'        => 'druiz@construnorte.pe',
                'phone'        => '044-234156',
                'status'       => 'nuevo',
                'notes'        => 'Lead recibido por formulario web. Importa materiales de construcción.',
            ],
            [
                'company_name' => 'Farmacéutica Andina SAC',
                'contact_name' => 'Oscar Mendez',
                'email'        => 'omendez@farmaandina.pe',
                'phone'        => '01-4456789',
                'status'       => 'nuevo',
                'notes'        => 'Importa insumos farmacéuticos desde Alemania e Italia.',
            ],
            [
                'company_name' => 'Tech Import Solutions SAC',
                'contact_name' => 'Valeria Ríos',
                'email'        => 'vrios@techimport.pe',
                'phone'        => '01-6123478',
                'status'       => 'nuevo',
                'notes'        => 'Importa equipos tecnológicos desde Corea del Sur.',
            ],
        ];

        foreach ($leads as $leadData) {
            $leadData['user_id'] = $gerente?->id;
            Lead::firstOrCreate(
                ['email' => $leadData['email']],
                $leadData
            );
        }
    }
}
