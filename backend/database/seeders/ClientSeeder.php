<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Lead;
use Illuminate\Database\Seeder;

class ClientSeeder extends Seeder
{
    public function run(): void
    {
        // 3 clientes derivados de leads ganados
        $wonLeads = Lead::where('status', 'ganado')->get();

        $leadClientMap = [
            'rsalinas@importpacific.pe' => [
                'ruc'          => '20601234567',
                'contact_name' => 'Roberto Salinas',
                'email'        => 'rsalinas@importpacific.pe',
                'phone'        => '01-4521890',
                'address'      => 'Av. Argentina 1245, Callao',
            ],
            'pflores@exportandina.pe' => [
                'ruc'          => '20512345678',
                'contact_name' => 'Patricia Flores',
                'email'        => 'pflores@exportandina.pe',
                'phone'        => '01-3367421',
                'address'      => 'Calle Los Alamos 320, Miraflores, Lima',
            ],
            'mvargas@grupoinka.pe' => [
                'ruc'          => '20456789012',
                'contact_name' => 'Miguel Vargas',
                'email'        => 'mvargas@grupoinka.pe',
                'phone'        => '054-283641',
                'address'      => 'Av. Ejército 460, Arequipa',
            ],
        ];

        foreach ($wonLeads as $lead) {
            $extra = $leadClientMap[$lead->email] ?? [];
            $client = Client::firstOrCreate(
                ['email' => $lead->email],
                array_merge([
                    'company_name' => $lead->company_name,
                    'lead_id'      => $lead->id,
                ], $extra)
            );

            // Mantener la relación en el lead
            $lead->update(['client_id' => $client->id]);
        }

        // 7 clientes directos (sin lead previo)
        $directClients = [
            [
                'company_name' => 'Pesquera del Pacífico SA',
                'ruc'          => '20345678901',
                'contact_name' => 'Fernando Castro',
                'email'        => 'fcastro@pesquerapacifico.pe',
                'phone'        => '01-4289310',
                'address'      => 'Av. Faucett 2100, Callao',
            ],
            [
                'company_name' => 'Industrias Metálicas Lima SAC',
                'ruc'          => '20678901234',
                'contact_name' => 'Gloria Ramos',
                'email'        => 'gramos@indmetalica.pe',
                'phone'        => '01-5512087',
                'address'      => 'Jr. Industrial 890, Ate, Lima',
            ],
            [
                'company_name' => 'Corporación Alimentaria Perú SA',
                'ruc'          => '20789012345',
                'contact_name' => 'Héctor Nieto',
                'email'        => 'hnieto@coraliperu.pe',
                'phone'        => '01-6234509',
                'address'      => 'Av. Separadora Industrial 1540, Lima',
            ],
            [
                'company_name' => 'Muebles y Maderas del Norte EIRL',
                'ruc'          => '20890123456',
                'contact_name' => 'Isabel Cano',
                'email'        => 'icano@mueblesnorte.pe',
                'phone'        => '044-456782',
                'address'      => 'Av. Metropolitana 234, Trujillo',
            ],
            [
                'company_name' => 'Perú Chemicals SA',
                'ruc'          => '20901234567',
                'contact_name' => 'Alberto Solis',
                'email'        => 'asolis@peruchemicals.pe',
                'phone'        => '01-7123456',
                'address'      => 'Parque Industrial Villa El Salvador, Lima',
            ],
            [
                'company_name' => 'Inversiones Marítimas del Sur SAC',
                'ruc'          => '20012345678',
                'contact_name' => 'Claudia Vera',
                'email'        => 'cvera@invmarsur.pe',
                'phone'        => '054-789012',
                'address'      => 'Av. Cayma 560, Arequipa',
            ],
            [
                'company_name' => 'Global Trade Partners Peru SAC',
                'ruc'          => '20123456780',
                'contact_name' => 'Andrés Palomino',
                'email'        => 'apalomino@globaltrperu.pe',
                'phone'        => '01-8234561',
                'address'      => 'Av. La Encalada 1388, Santiago de Surco, Lima',
            ],
        ];

        foreach ($directClients as $clientData) {
            Client::firstOrCreate(['email' => $clientData['email']], $clientData);
        }
    }
}
