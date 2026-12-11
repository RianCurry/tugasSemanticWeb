<?php

namespace App\Http\Controllers;

use App\Models\Document;
use App\Services\Document\DocumentService;
use Illuminate\Http\JsonResponse;

class DocumentController extends Controller
{
    public function show(string $document, DocumentService $service): JsonResponse
    {
        $model = $this->resolve($document, $service);

        return response()->json([
            'success' => true,
            'message' => 'Document retrieved',
            'data' => $service->show($model),
        ]);
    }

    public function history(string $document, DocumentService $service): JsonResponse
    {
        $model = $this->resolve($document, $service);

        return response()->json([
            'success' => true,
            'message' => 'Document history retrieved',
            'data' => $service->history($model),
        ]);
    }

    private function resolve(string $document, DocumentService $service): Document
    {
        $this->authorize('viewAny', Document::class);

        $model = $service->find($document);

        $this->authorize('view', $model);

        return $model;
    }
}
