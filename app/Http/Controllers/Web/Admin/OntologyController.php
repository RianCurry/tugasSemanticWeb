<?php

namespace App\Http\Controllers\Web\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OntologyController extends Controller
{
    public function index(): View
    {
        Gate::authorize('view-ontology');

        $config = config('pao.ontology');
        $path = (string) ($config['path'] ?? base_path('ontology'));

        /** @var Collection<int, array{name: string, size: int, modified: string}> $files */
        $files = collect(File::exists($path) ? File::files($path) : [])
            ->map(fn ($file): array => [
                'name' => $file->getFilename(),
                'size' => $file->getSize(),
                'modified' => date('d/m/Y H:i', $file->getMTime()),
            ])
            ->sortBy('name')
            ->values();

        return view('admin.ontology', [
            'config' => $config,
            'files' => $files,
        ]);
    }
}
