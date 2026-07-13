<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Document\StoreDocumentRequest;
use App\Http\Resources\DocumentResource;
use App\Models\Document;
use App\Models\Operation;
use App\Models\TimelineEvent;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class DocumentController extends Controller
{
    /**
     * Sube un PDF a storage/app/public/documents/{operation_id}/
     * y registra el evento en el timeline.
     */
    public function store(StoreDocumentRequest $request, Operation $operation): JsonResponse
    {
        $file = $request->file('file');
        $path = $file->store("documents/{$operation->id}", 'public');

        $document = Document::create([
            'operation_id'  => $operation->id,
            'user_id'       => auth()->id(),
            'original_name' => $file->getClientOriginalName(),
            'file_path'     => $path,
            'file_size'     => $file->getSize(),
        ]);

        // Timeline: documento adjuntado
        TimelineEvent::create([
            'operation_id' => $operation->id,
            'user_id'      => auth()->id(),
            'title'        => 'Documento adjuntado',
            'description'  => "Archivo '{$file->getClientOriginalName()}' adjuntado a la operación.",
        ]);

        return (new DocumentResource($document->load('user')))->response()->setStatusCode(201);
    }


    /**
     * Elimina el documento del storage y de la BD.
     */
    public function destroy(Operation $operation, Document $document): JsonResponse
    {
        // Verificar que el documento pertenece a la operación
        abort_if($document->operation_id !== $operation->id, 404);

        Storage::disk('public')->delete($document->file_path);
        $document->delete();

        return response()->json(['message' => 'Documento eliminado correctamente.']);
    }
}
