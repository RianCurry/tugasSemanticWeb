<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Ontology
    |--------------------------------------------------------------------------
    |
    | Metadata for the Population Administration Ontology (PAO). The ontology
    | artifacts are stored under the `ontology/` directory and are versioned
    | independently from the application source code.
    |
    */

    'ontology' => [
        'namespace' => env('PAO_ONTOLOGY_NAMESPACE', 'http://example.org/pao#'),
        'version' => env('PAO_ONTOLOGY_VERSION', '1.0.0'),
        'path' => base_path('ontology'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Apache Jena Fuseki
    |--------------------------------------------------------------------------
    |
    | Fuseki is an internal-only service. It must never be exposed publicly;
    | all SPARQL access flows through the Laravel backend.
    |
    */

    'fuseki' => (function (): array {
        $endpoint = env('SPARQL_ENDPOINT');
        $baseUrl = env('FUSEKI_BASE_URL', 'http://127.0.0.1:3030');
        $dataset = env('FUSEKI_DATASET', 'pao');
        $queryPath = env('FUSEKI_QUERY_PATH', '/query');

        if (is_string($endpoint) && $endpoint !== '') {
            $parts = parse_url($endpoint);
            if (is_array($parts) && isset($parts['scheme'], $parts['host'])) {
                $baseUrl = $parts['scheme'].'://'.$parts['host'].(isset($parts['port']) ? ':'.$parts['port'] : '');
                $path = trim($parts['path'] ?? '', '/');
                $segments = $path === '' ? [] : explode('/', $path);
                $last = end($segments);
                if ($last !== false && in_array($last, ['query', 'sparql'], true)) {
                    array_pop($segments);
                    $queryPath = '/'.$last;
                }
                if ($segments !== []) {
                    $dataset = implode('/', $segments);
                }
            }
        }

        return [
            'base_url' => $baseUrl,
            'dataset' => $dataset,
            'query_path' => $queryPath,
            'update_path' => env('FUSEKI_UPDATE_PATH', '/update'),
            'username' => env('FUSEKI_USERNAME'),
            'password' => env('FUSEKI_PASSWORD'),
            'timeout' => (int) env('FUSEKI_TIMEOUT', 5),
        ];
    })(),

    /*
    |--------------------------------------------------------------------------
    | PII protection
    |--------------------------------------------------------------------------
    |
    | `hmac_key` is used to build keyed HMAC fingerprints for protected
    | identifiers (identity/document numbers) and for minimised search audit
    | records. It must be a dedicated secret, separate from APP_KEY.
    |
    */

    'pii' => [
        'hmac_key' => env('PII_HMAC_KEY'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Authentication & rate limiting
    |--------------------------------------------------------------------------
    |
    | Login attempts are limited per email+IP. Authenticated API requests are
    | limited per user (falling back to IP). Login tokens expire according to
    | `sanctum.expiration` (minutes).
    |
    */

    'auth' => [
        'login_max_attempts' => (int) env('AUTH_LOGIN_MAX_ATTEMPTS', 5),
        'login_decay_seconds' => (int) env('AUTH_LOGIN_DECAY_SECONDS', 60),
        'api_rate_per_minute' => (int) env('API_RATE_PER_MINUTE', 60),
    ],

    /*
    |--------------------------------------------------------------------------
    | Search
    |--------------------------------------------------------------------------
    |
    | Minimum number of identity attributes required before a search runs and
    | the maximum page size returned by the search endpoint.
    |
    */

    'search' => [
        'min_attributes' => (int) env('SEARCH_MIN_ATTRIBUTES', 2),
        'per_page' => (int) env('SEARCH_PER_PAGE', 15),
        'max_per_page' => (int) env('SEARCH_MAX_PER_PAGE', 50),
        'rate_per_minute' => (int) env('SEARCH_RATE_PER_MINUTE', 30),
    ],

];
