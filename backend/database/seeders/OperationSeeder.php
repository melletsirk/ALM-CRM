<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Operation;
use App\Models\Quotation;
use App\Models\TimelineEvent;
use App\Models\User;
use Illuminate\Database\Seeder;

class OperationSeeder extends Seeder
{
    public function run(): void
    {
        $operaciones = User::where('role', 'operaciones')->first();
        $gerente     = User::where('role', 'gerente')->first();

        // Las 3 cotizaciones aprobadas generan operaciones
        $approvedQuotations = Quotation::where('status', 'aprobada')
            ->with('client')
            ->get();

        $operationData = [
            0 => [
                'operation_code'      => 'ALM-2026-0001',
                'shipping_company'    => 'COSCO Shipping Lines',
                'international_agent' => 'Sinomax Freight Co. Ltd.',
                'bl_number'           => 'COSU8854321450',
                'dam_number'          => null,
                'status'              => 'en_transito',
                'notes'               => 'Zarpe confirmado desde Shanghái. ETA Callao: 35 días.',
            ],
            1 => [
                'operation_code'      => 'ALM-2026-0002',
                'shipping_company'    => 'Maersk Line',
                'international_agent' => 'EuroFreight Logistics BV',
                'bl_number'           => 'MAEU234567890',
                'dam_number'          => null,
                'status'              => 'aduanas',
                'notes'               => 'BL recibido. Pendiente de inspección fitosanitaria SENASA.',
            ],
            2 => [
                'operation_code'      => 'ALM-2026-0003',
                'shipping_company'    => 'Hapag-Lloyd',
                'international_agent' => 'Ameritrans Cargo Inc.',
                'bl_number'           => 'HLCU4521873650',
                'dam_number'          => 'DAM-2026-045231',
                'status'              => 'entregado',
                'notes'               => 'Mercadería entregada en almacén del cliente. Pendiente liquidación.',
            ],
        ];

        foreach ($approvedQuotations as $index => $quotation) {
            $data = $operationData[$index] ?? null;
            if (! $data) {
                continue;
            }

            // Verificar que no exista ya la operación
            $operation = Operation::firstOrCreate(
                ['operation_code' => $data['operation_code']],
                array_merge($data, [
                    'quotation_id' => $quotation->id,
                    'client_id'    => $quotation->client_id,
                    'user_id'      => $operaciones?->id,
                ])
            );

            // Crear factura inicial en estado pendiente
            Invoice::firstOrCreate(
                ['operation_id' => $operation->id],
                [
                    'client_id'      => $quotation->client_id,
                    'invoice_number' => null,
                    'amount'         => $quotation->price_client,
                    'status'         => $operation->status === 'entregado' ? 'facturado' : 'pendiente',
                    'issued_at'      => $operation->status === 'entregado' ? now()->subDays(5) : null,
                    'paid_at'        => null,
                    'notes'          => 'Generada automáticamente al aprobar cotización.',
                ]
            );

            // Registrar eventos en el timeline
            $events = [
                [
                    'title'       => 'Operación creada',
                    'description' => "Operación {$data['operation_code']} creada a partir de cotización aprobada.",
                    'user_id'     => $gerente?->id,
                ],
                [
                    'title'       => 'Estado actualizado: ' . $data['status'],
                    'description' => "Estado de la operación cambiado a {$data['status']}.",
                    'user_id'     => $operaciones?->id,
                ],
            ];

            foreach ($events as $event) {
                TimelineEvent::firstOrCreate(
                    [
                        'operation_id' => $operation->id,
                        'title'        => $event['title'],
                    ],
                    [
                        'user_id'     => $event['user_id'],
                        'description' => $event['description'],
                    ]
                );
            }
        }

        // Actualizar la factura de la operación ALM-2026-0003 a cobrado
        $op3 = Operation::where('operation_code', 'ALM-2026-0003')->first();
        if ($op3 && $op3->invoice) {
            $op3->invoice->update([
                'status'  => 'cobrado',
                'paid_at' => now()->subDays(2),
            ]);
        }
    }
}
