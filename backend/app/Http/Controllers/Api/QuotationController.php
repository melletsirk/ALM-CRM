<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Quotation\StoreQuotationRequest;
use App\Http\Requests\Quotation\UpdateQuotationRequest;
use App\Http\Resources\QuotationResource;
use App\Models\Invoice;
use App\Models\Operation;
use App\Models\Quotation;
use App\Models\TimelineEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class QuotationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $quotations = Quotation::with('client', 'user')
            ->orderBy('created_at', 'desc')
            ->get();

        return QuotationResource::collection($quotations);
    }

    public function store(StoreQuotationRequest $request): JsonResponse
    {
        $quotation = Quotation::create(array_merge(
            $request->validated(),
            ['user_id' => $request->user()->id, 'status' => 'nueva']
        ));

        return (new QuotationResource($quotation->load('client', 'user')))
            ->response()->setStatusCode(201);
    }

    public function show(Quotation $quotation): QuotationResource
    {
        return new QuotationResource(
            $quotation->load('client', 'user', 'operation')
        );
    }

    /**
     * Actualiza la cotización.
     * AUTOMATISMO: si status cambia a 'aprobada', crea la Operación
     * y la Factura inicial (AGENT.md §2).
     */
    public function update(UpdateQuotationRequest $request, Quotation $quotation): QuotationResource
    {
        $data           = $request->validated();
        $previousStatus = $quotation->status;

        $quotation->update($data);

        // Automatismo Cotización → Operación
        if (
            isset($data['status']) &&
            $data['status'] === 'aprobada' &&
            $previousStatus !== 'aprobada' &&
            $quotation->operation === null
        ) {
            $this->createOperationFromQuotation($quotation);
        }

        return new QuotationResource($quotation->fresh()->load('client', 'user', 'operation'));
    }

    public function destroy(Quotation $quotation): JsonResponse
    {
        $quotation->delete();

        return response()->json(['message' => 'Cotización eliminada correctamente.']);
    }

    /**
     * Crea la Operación y la Factura inicial al aprobar una cotización.
     * Registra el evento en el timeline.
     */
    private function createOperationFromQuotation(Quotation $quotation): void
    {
        // Generar código único de operación
        $year  = now()->year;
        $count = Operation::whereYear('created_at', $year)->count() + 1;
        $code  = 'ALM-' . $year . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

        $operation = Operation::create([
            'quotation_id' => $quotation->id,
            'client_id'    => $quotation->client_id,
            'user_id'      => auth()->id(),
            'operation_code' => $code,
            'status'         => 'preparacion',
        ]);

        // Factura inicial en estado pendiente
        Invoice::create([
            'operation_id' => $operation->id,
            'client_id'    => $quotation->client_id,
            'amount'       => $quotation->price_client,
            'status'       => 'pendiente',
        ]);

        // Timeline: cotización aprobada
        TimelineEvent::create([
            'operation_id' => $operation->id,
            'user_id'      => auth()->id(),
            'title'        => 'Cotización aprobada',
            'description'  => "Cotización aprobada. Operación {$code} creada automáticamente.",
        ]);

        // Timeline: operación creada
        TimelineEvent::create([
            'operation_id' => $operation->id,
            'user_id'      => auth()->id(),
            'title'        => 'Operación creada',
            'description'  => "Operación {$code} iniciada en estado Preparación.",
        ]);
    }
}
