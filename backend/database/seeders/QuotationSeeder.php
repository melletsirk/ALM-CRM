<?php

namespace Database\Seeders;

use App\Models\Client;
use App\Models\Quotation;
use App\Models\User;
use Illuminate\Database\Seeder;

class QuotationSeeder extends Seeder
{
    public function run(): void
    {
        $gerente  = User::where('role', 'gerente')->first();
        $clients  = Client::all();

        $quotations = [
            [
                'client_email'     => 'rsalinas@importpacific.pe',
                'incoterm'         => 'FOB',
                'port_origin'      => 'Shanghai, China',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'FCL',
                'weight'           => 18500.00,
                'volume'           => 67.50,
                'price_supplier'   => 4200.00,
                'price_client'     => 5100.00,
                'status'           => 'aprobada',
                'notes'            => 'Contenedor 40HC. Maquinaria industrial. ETA 35 días.',
            ],
            [
                'client_email'     => 'pflores@exportandina.pe',
                'incoterm'         => 'CIF',
                'port_origin'      => 'Callao, Perú',
                'port_destination' => 'Rotterdam, Países Bajos',
                'cargo_type'       => 'FCL',
                'weight'           => 22000.00,
                'volume'           => 75.00,
                'price_supplier'   => 3800.00,
                'price_client'     => 4900.00,
                'status'           => 'aprobada',
                'notes'            => 'Espárragos en contenedor refrigerado 40RF. Temporada alta.',
            ],
            [
                'client_email'     => 'mvargas@grupoinka.pe',
                'incoterm'         => 'DAP',
                'port_origin'      => 'Miami, EEUU',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'LCL',
                'weight'           => 3200.00,
                'volume'           => 14.80,
                'price_supplier'   => 1650.00,
                'price_client'     => 2100.00,
                'status'           => 'aprobada',
                'notes'            => 'Carga consolidada. Artículos varios. Tiempo estimado 28 días.',
            ],
            [
                'client_email'     => 'fcastro@pesquerapacifico.pe',
                'incoterm'         => 'CIF',
                'port_origin'      => 'Busan, Corea del Sur',
                'port_destination' => 'Iquique, Chile',
                'cargo_type'       => 'FCL',
                'weight'           => 21000.00,
                'volume'           => 68.20,
                'price_supplier'   => 5100.00,
                'price_client'     => 6200.00,
                'status'           => 'pendiente',
                'notes'            => 'Equipos de procesamiento pesquero. Requiere seguro adicional.',
            ],
            [
                'client_email'     => 'gramos@indmetalica.pe',
                'incoterm'         => 'FOB',
                'port_origin'      => 'Hamburgo, Alemania',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'FCL',
                'weight'           => 19800.00,
                'volume'           => 58.50,
                'price_supplier'   => 4750.00,
                'price_client'     => 5800.00,
                'status'           => 'pendiente',
                'notes'            => 'Maquinaria de precisión. Embalaje especial requerido.',
            ],
            [
                'client_email'     => 'hnieto@coraliperu.pe',
                'incoterm'         => 'EXW',
                'port_origin'      => 'Valparaíso, Chile',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'LCL',
                'weight'           => 4500.00,
                'volume'           => 22.30,
                'price_supplier'   => 980.00,
                'price_client'     => 1350.00,
                'status'           => 'nueva',
                'notes'            => 'Insumos alimentarios. Certificado sanitario SENASA requerido.',
            ],
            [
                'client_email'     => 'icano@mueblesnorte.pe',
                'incoterm'         => 'FOB',
                'port_origin'      => 'Guangzhou, China',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'FCL',
                'weight'           => 15600.00,
                'volume'           => 80.00,
                'price_supplier'   => 3200.00,
                'price_client'     => 4100.00,
                'status'           => 'nueva',
                'notes'            => 'Muebles de madera. Contenedor 40ST. Revisión de termitas obligatoria.',
            ],
            [
                'client_email'     => 'asolis@peruchemicals.pe',
                'incoterm'         => 'CIF',
                'port_origin'      => 'Arica, Chile',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'LCL',
                'weight'           => 6800.00,
                'volume'           => 18.90,
                'price_supplier'   => 1200.00,
                'price_client'     => 1600.00,
                'status'           => 'nueva',
                'notes'            => 'Productos químicos industriales. Clasificación IMO 3.',
            ],
            [
                'client_email'     => 'cvera@invmarsur.pe',
                'incoterm'         => 'DAP',
                'port_origin'      => 'Santos, Brasil',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'LCL',
                'weight'           => 5200.00,
                'volume'           => 25.60,
                'price_supplier'   => 1450.00,
                'price_client'     => 1900.00,
                'status'           => 'nueva',
                'notes'            => 'Equipos náuticos. Coordinación con Capitanía de Puerto.',
            ],
            [
                'client_email'     => 'apalomino@globaltrperu.pe',
                'incoterm'         => 'FOB',
                'port_origin'      => 'Los Ángeles, EEUU',
                'port_destination' => 'Callao, Perú',
                'cargo_type'       => 'FCL',
                'weight'           => 11200.00,
                'volume'           => 45.80,
                'price_supplier'   => 3600.00,
                'price_client'     => 4500.00,
                'status'           => 'nueva',
                'notes'            => 'Electrónica de consumo. Seguro de carga incluido.',
            ],
        ];

        foreach ($quotations as $data) {
            $client = $clients->firstWhere('email', $data['client_email']);
            if (! $client) {
                continue;
            }

            unset($data['client_email']);

            Quotation::firstOrCreate(
                [
                    'client_id'        => $client->id,
                    'port_origin'      => $data['port_origin'],
                    'port_destination' => $data['port_destination'],
                ],
                array_merge($data, ['user_id' => $gerente?->id, 'client_id' => $client->id])
            );
        }
    }
}
