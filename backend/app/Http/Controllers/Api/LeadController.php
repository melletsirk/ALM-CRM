<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Lead\StoreLeadRequest;
use App\Http\Requests\Lead\UpdateLeadRequest;
use App\Http\Resources\LeadResource;
use App\Models\Client;
use App\Models\Lead;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class LeadController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $leads = Lead::with('client', 'assignedUser')
            ->orderBy('created_at', 'desc')
            ->get();

        return LeadResource::collection($leads);
    }

    public function store(StoreLeadRequest $request): JsonResponse
    {
        $lead = Lead::create(array_merge(
            $request->validated(),
            ['user_id' => $request->user()->id]
        ));

        return (new LeadResource($lead->load('assignedUser')))->response()->setStatusCode(201);
    }

    public function show(Lead $lead): LeadResource
    {
        return new LeadResource($lead->load('client', 'assignedUser'));
    }

    /**
     * Actualiza el lead.
     * AUTOMATISMO: si status cambia a 'ganado' y no tiene cliente,
     * crea el cliente automáticamente y asigna client_id al lead.
     */
    public function update(UpdateLeadRequest $request, Lead $lead): LeadResource
    {
        $data           = $request->validated();
        $previousStatus = $lead->status;

        $lead->update($data);

        // Automatismo Lead → Cliente (AGENT.md §2)
        if (
            isset($data['status']) &&
            $data['status'] === 'ganado' &&
            $previousStatus !== 'ganado' &&
            $lead->client_id === null
        ) {
            $client = Client::create([
                'company_name' => $lead->company_name,
                'contact_name' => $lead->contact_name,
                'email'        => $lead->email,
                'phone'        => $lead->phone,
                'lead_id'      => $lead->id,
            ]);

            $lead->update(['client_id' => $client->id]);
        }

        return new LeadResource($lead->fresh()->load('client', 'assignedUser'));
    }

    public function destroy(Lead $lead): JsonResponse
    {
        $lead->delete();

        return response()->json(['message' => 'Lead eliminado correctamente.']);
    }
}
