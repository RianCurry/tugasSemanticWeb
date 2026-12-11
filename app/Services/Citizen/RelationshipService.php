<?php

namespace App\Services\Citizen;

use App\Enums\RelationshipType;
use App\Exceptions\DomainRuleException;
use App\Models\Person;
use App\Models\PersonRelationship;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class RelationshipService
{
    public function relate(
        Person $person,
        Person $relatedPerson,
        RelationshipType $type,
        Carbon|string|null $validFrom = null,
        Carbon|string|null $validUntil = null,
    ): PersonRelationship {
        $this->assertNotSelf($person, $relatedPerson);

        $from = $validFrom === null ? null : Carbon::parse($validFrom)->toDateString();
        $until = $validUntil === null ? null : Carbon::parse($validUntil)->toDateString();

        $this->assertValidRange($from, $until);

        if ($type->isParent() && $until === null) {
            $existing = $this->activeRelationship($person, $type, $from);

            if ($existing !== null) {
                throw new DomainRuleException(
                    "Relasi {$type->value} aktif sudah ada untuk orang ini."
                );
            }
        }

        return $person->relationships()->create([
            'related_person_id' => $relatedPerson->id,
            'relationship_type' => $type->value,
            'valid_from' => $from,
            'valid_until' => $until,
        ]);
    }

    public function assignParent(
        Person $child,
        Person $parent,
        RelationshipType $type,
        Carbon|string|null $validFrom = null,
    ): PersonRelationship {
        if (! $type->isParent()) {
            throw new DomainRuleException('Tipe relasi harus MOTHER atau FATHER.');
        }

        $this->assertNotSelf($child, $parent);

        $from = $validFrom === null ? now() : Carbon::parse($validFrom);

        return DB::transaction(function () use ($child, $parent, $type, $from): PersonRelationship {
            $existing = $this->activeRelationship($child, $type);

            if ($existing !== null) {
                if ($existing->related_person_id === $parent->id) {
                    return $existing;
                }

                $this->end($existing, $from->copy()->subDay());
            }

            return $this->relate($child, $parent, $type, $from);
        });
    }

    public function end(PersonRelationship $relationship, Carbon|string|null $until = null): PersonRelationship
    {
        $end = $until === null ? now() : Carbon::parse($until);
        $start = $relationship->valid_from;

        if ($start !== null && $end->lt($start)) {
            $end = $start->copy();
        }

        $relationship->update(['valid_until' => $end->toDateString()]);

        return $relationship->refresh();
    }

    public function activeRelationship(
        Person $person,
        RelationshipType $type,
        Carbon|string|null $asOf = null,
    ): ?PersonRelationship {
        return $person->relationships()
            ->ofType($type)
            ->active($asOf)
            ->latest('valid_from')
            ->first();
    }

    /**
     * @return Collection<int, PersonRelationship>
     */
    public function parents(Person $person, Carbon|string|null $asOf = null): Collection
    {
        return $person->relationships()
            ->with('relatedPerson')
            ->whereIn('relationship_type', array_map(
                static fn (RelationshipType $type): string => $type->value,
                RelationshipType::parents(),
            ))
            ->active($asOf)
            ->get();
    }

    private function assertNotSelf(Person $person, Person $relatedPerson): void
    {
        if ($person->is($relatedPerson)) {
            throw new DomainRuleException('Seseorang tidak dapat berelasi dengan dirinya sendiri.');
        }
    }

    private function assertValidRange(?string $from, ?string $until): void
    {
        if ($from !== null && $until !== null && $until < $from) {
            throw new DomainRuleException('Tanggal akhir relasi tidak boleh sebelum tanggal mulai.');
        }
    }
}
