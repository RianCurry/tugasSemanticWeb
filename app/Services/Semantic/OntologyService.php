<?php

namespace App\Services\Semantic;

use RuntimeException;

class OntologyService
{
    public function namespace(): string
    {
        $namespace = (string) config('pao.ontology.namespace', 'http://example.org/pao#');

        return rtrim($namespace, '#/').'#';
    }

    public function version(): string
    {
        return (string) config('pao.ontology.version', '1.0.0');
    }

    public function path(): string
    {
        return (string) config('pao.ontology.path', base_path('ontology'));
    }

    /**
     * Build an IRI inside the ontology namespace.
     */
    public function iri(string $local): string
    {
        return $this->namespace().ltrim($local, '#/');
    }

    public function personUri(string $reference): string
    {
        return $this->iri('person/'.$reference);
    }

    public function familyUri(string $reference): string
    {
        return $this->iri('family/'.$reference);
    }

    public function documentUri(string $reference): string
    {
        return $this->iri('document/'.$reference);
    }

    /**
     * Read the Turtle serialisation of the ontology (TBox).
     */
    public function turtle(): string
    {
        $file = $this->path().'/population-administration.ttl';

        if (! is_file($file)) {
            throw new RuntimeException('Berkas ontologi tidak ditemukan.');
        }

        return (string) file_get_contents($file);
    }

    /**
     * @return array<string, mixed>
     */
    public function metadata(): array
    {
        $files = [
            'turtle' => $this->path().'/population-administration.ttl',
            'rdfxml' => $this->path().'/population-administration.owl',
            'shapes' => $this->path().'/population-shapes.ttl',
        ];

        return [
            'namespace' => $this->namespace(),
            'version' => $this->version(),
            'path' => $this->path(),
            'files' => array_map(
                static fn (string $file): array => [
                    'name' => basename($file),
                    'exists' => is_file($file),
                ],
                $files,
            ),
        ];
    }
}
