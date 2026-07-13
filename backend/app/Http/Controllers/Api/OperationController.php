<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Operation\UpdateOperationRequest;
use App\Http\Resources\OperationResource;
use App\Models\Operation;
use App\Models\TimelineEvent;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class OperationController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $operations = Operation::with('client', 'quotation', 'invoice')
            ->orderBy('created_at', 'desc')
            ->get();

        return OperationResource::collection($operations);
    }

    public function show(Operation $operation): OperationResource
    {
        return new OperationResource(
            $operation->load(
                'client',
                'quotation',
                'documents.user',
                'invoice',
                'timelineEvents.user'
            )
        );
    }

    /**
     * Actualiza información logística y/o estado de la operación.
     * AUTOMATISMO: registra un evento en timeline en cada cambio de estado.
     */
    public function update(UpdateOperationRequest $request, Operation $operation): OperationResource
    {
        $data           = $request->validated();
        $previousStatus = $operation->status;

        $operation->update($data);

        // Timeline: registrar cambio de estado (AGENT.md §2)
        if (isset($data['status']) && $data['status'] !== $previousStatus) {
            $labels = [
                'preparacion' => 'Preparación',
                'en_transito' => 'En tránsito',
                'aduanas'     => 'En aduanas',
                'entregado'   => 'Entregado',
                'finalizado'  => 'Finalizado',
            ];

            TimelineEvent::create([
                'operation_id' => $operation->id,
                'user_id'      => auth()->id(),
                'title'        => 'Estado actualizado: ' . ($labels[$data['status']] ?? $data['status']),
                'description'  => "Estado cambiado de {$labels[$previousStatus]} a {$labels[$data['status']]}.",
            ]);
        }

        return new OperationResource(
            $operation->fresh()->load('client', 'quotation', 'invoice', 'timelineEvents.user')
        );
    }
}
