<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Invoice;
use App\Models\Lead;
use App\Models\Operation;
use App\Models\Quotation;
use Illuminate\Http\JsonResponse;

class DashboardController extends Controller
{
    /**
     * Métricas del dashboard (PROJECT_SPEC.md — Módulo Dashboard).
     */
    public function index(): JsonResponse
    {
        return response()->json([
            'leads' => [
                'total'     => Lead::count(),
                'nuevo'     => Lead::where('status', 'nuevo')->count(),
                'contactar' => Lead::where('status', 'contactar')->count(),
                'cotizar'   => Lead::where('status', 'cotizar')->count(),
                'ganado'    => Lead::where('status', 'ganado')->count(),
            ],
            'clients' => [
                'total' => Client::count(),
            ],
            'quotations' => [
                'total'    => Quotation::count(),
                'nueva'    => Quotation::where('status', 'nueva')->count(),
                'pendiente'=> Quotation::where('status', 'pendiente')->count(),
                'aprobada' => Quotation::where('status', 'aprobada')->count(),
            ],
            'operations' => [
                'total'       => Operation::count(),
                'active'      => Operation::whereNotIn('status', ['finalizado'])->count(),
                'preparacion' => Operation::where('status', 'preparacion')->count(),
                'en_transito' => Operation::where('status', 'en_transito')->count(),
                'aduanas'     => Operation::where('status', 'aduanas')->count(),
                'entregado'   => Operation::where('status', 'entregado')->count(),
                'finalizado'  => Operation::where('status', 'finalizado')->count(),
            ],
            'invoices' => [
                'total'     => Invoice::count(),
                'pendiente' => Invoice::where('status', 'pendiente')->count(),
                'facturado' => Invoice::where('status', 'facturado')->count(),
                'cobrado'   => Invoice::where('status', 'cobrado')->count(),
                'total_amount'    => (float) Invoice::sum('amount'),
                'collected_amount'=> (float) Invoice::where('status', 'cobrado')->sum('amount'),
            ],
        ]);
    }
}
