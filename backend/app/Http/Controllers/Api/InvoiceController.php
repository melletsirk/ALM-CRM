<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Invoice\UpdateInvoiceRequest;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use App\Models\TimelineEvent;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class InvoiceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $invoices = Invoice::with('client', 'operation')
            ->orderBy('created_at', 'desc')
            ->get();

        return InvoiceResource::collection($invoices);
    }

    public function show(Invoice $invoice): InvoiceResource
    {
        return new InvoiceResource($invoice->load('client', 'operation'));
    }

    /**
     * Actualiza la factura (registrar número, cambiar estado de cobranza).
     * AUTOMATISMO: registra evento en timeline al cambiar estado.
     */
    public function update(UpdateInvoiceRequest $request, Invoice $invoice): InvoiceResource
    {
        $data           = $request->validated();
        $previousStatus = $invoice->status;

        $invoice->update($data);

        // Timeline: cambio de estado de facturación
        if (isset($data['status']) && $data['status'] !== $previousStatus) {
            $labels = [
                'pendiente'  => 'Pendiente',
                'facturado'  => 'Facturado',
                'cobrado'    => 'Cobrado',
            ];

            TimelineEvent::create([
                'operation_id' => $invoice->operation_id,
                'user_id'      => auth()->id(),
                'title'        => 'Factura: ' . ($labels[$data['status']] ?? $data['status']),
                'description'  => "Estado de factura cambiado a {$labels[$data['status']]}." .
                    (isset($data['invoice_number']) ? " N° {$data['invoice_number']}." : ''),
            ]);
        }

        return new InvoiceResource($invoice->fresh()->load('client', 'operation'));
    }
}
