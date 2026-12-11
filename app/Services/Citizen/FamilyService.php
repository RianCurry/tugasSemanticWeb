<?php

namespace App\Services\Citizen;

use App\Enums\MembershipRole;
use App\Exceptions\DomainRuleException;
use App\Models\Family;
use App\Models\FamilyMembership;
use App\Models\Person;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class FamilyService
{
    /**
     * @param  array<string, mixed>  $attributes
     */
    public function create(array $attributes = []): Family
    {
        return Family::create([
            ...$attributes,
            'family_reference' => $attributes['family_reference'] ?? (string) Str::uuid(),
        ]);
    }

    public function addMember(
        Family $family,
        Person $person,
        MembershipRole $role,
        Carbon|string|null $validFrom = null,
        bool $closePrevious = true,
    ): FamilyMembership {
        $from = $validFrom === null ? now() : Carbon::parse($validFrom);

        return DB::transaction(function () use ($family, $person, $role, $from, $closePrevious): FamilyMembership {
            $duplicate = $family->memberships()
                ->where('person_id', $person->id)
                ->whereDate('valid_from', $from->toDateString())
                ->exists();

            if ($duplicate) {
                throw new DomainRuleException('Anggota sudah terdaftar pada keluarga ini di tanggal tersebut.');
            }

            if ($closePrevious) {
                $this->closeActiveMemberships($person, $from);
            }

            return $family->memberships()->create([
                'person_id' => $person->id,
                'membership_role' => $role->value,
                'valid_from' => $from->toDateString(),
                'valid_until' => null,
            ]);
        });
    }

    public function end(FamilyMembership $membership, Carbon|string|null $until = null): FamilyMembership
    {
        $end = $until === null ? now() : Carbon::parse($until);
        $start = $membership->valid_from;

        if ($start !== null && $end->lt($start)) {
            $end = $start->copy();
        }

        $membership->update(['valid_until' => $end->toDateString()]);

        return $membership->refresh();
    }

    /**
     * @return Collection<int, FamilyMembership>
     */
    public function membershipsAsOf(Family $family, Carbon|string|null $asOf = null): Collection
    {
        return $family->memberships()
            ->with('person')
            ->active($asOf)
            ->orderBy('membership_role')
            ->get();
    }

    /**
     * @return Collection<int, FamilyMembership>
     */
    public function currentMembers(Family $family): Collection
    {
        return $this->membershipsAsOf($family);
    }

    public function headOfFamily(Family $family, Carbon|string|null $asOf = null): ?FamilyMembership
    {
        return $family->memberships()
            ->with('person')
            ->where('membership_role', MembershipRole::Head->value)
            ->active($asOf)
            ->first();
    }

    public function activeMembershipOf(Person $person, Carbon|string|null $asOf = null): ?FamilyMembership
    {
        return $person->familyMemberships()
            ->with('family')
            ->active($asOf)
            ->latest('valid_from')
            ->first();
    }

    private function closeActiveMemberships(Person $person, Carbon $asOf): void
    {
        $active = $person->familyMemberships()->active($asOf)->get();
        $end = $asOf->copy()->subDay();

        foreach ($active as $membership) {
            $start = $membership->valid_from;

            $until = ($start !== null && $end->lt($start)) ? $start->copy() : $end;

            $membership->update(['valid_until' => $until->toDateString()]);
        }
    }
}
