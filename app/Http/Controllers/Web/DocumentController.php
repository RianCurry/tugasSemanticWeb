<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Document;
use App\Services\Document\DocumentService;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function show(string $document, DocumentService $service): View
    {
        $model = $this->resolve($document, $service);

        return view('documents.show', [
            'reference' => $model->document_reference,
            'document' => $service->show($model),
        ]);
    }

    public function history(string $document, DocumentService $service): View
    {
        $model = $this->resolve($document, $service);

        return view('documents.history', [
            'reference' => $model->document_reference,
            'document' => $service->history($model),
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
