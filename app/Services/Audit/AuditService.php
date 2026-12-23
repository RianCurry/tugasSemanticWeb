<?php

namespace App\Services\Audit;

use App\Enums\MatchStatus;
use App\Enums\SearchType;
use App\Models\SearchAuditLog;
use App\Models\User;
use App\Services\Security\PiiProtector;
use Illuminate\Http\Request;

class AuditService
{
    public function __construct(private readonly PiiProtector $protector) {}

    /**
     * Record a search without persisting any raw identity values (ADR-012).
     *
     * @param  array<string, string>  $normalizedCriteria
     */
    public function recordSearch(
        ?User $user,
        SearchType $type,
        MatchStatus $result,
        int $criteriaCount,
        array $normalizedCriteria,
    ): SearchAuditLog {
        return SearchAuditLog::create([
            'user_id' => $user?->getKey(),
            'search_type' => $type->value,
            'search_result' => $result->value,
            'criteria_count' => $criteriaCount,
            'criteria_fingerprint' => $this->fingerprint($normalizedCriteria),
            'searched_at' => now(),
        ]);
    }

    /**
     * @param  array<string, string>  $normalizedCriteria
     */
    public function fingerprint(array $normalizedCriteria): string
    {
        ksort($normalizedCriteria);

        $canonical = json_encode($normalizedCriteria, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return $this->protector->fingerprint($canonical === false ? '' : $canonical);
    }

    public function recordPersonManagement(User $admin, string $action, string $personReference): SearchAuditLog
    {
        return SearchAuditLog::create([
            'user_id' => $admin->id,
            'search_type' => 'PERSON_MANAGEMENT',
            'search_result' => strtoupper($action),
            'criteria_count' => 0,
            'criteria_fingerprint' => $this->protector->fingerprint('person-management:'.$action.':'.$personReference.':'.$admin->id),
            'searched_at' => now(),
        ]);
    }
}
