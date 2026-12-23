<?php

namespace App\Services\Citizen;

use App\Exceptions\DomainRuleException;
use App\Models\Identity;
use App\Models\Person;
use App\Services\Security\PiiProtector;
use Illuminate\Database\QueryException;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class CitizenService
{
    public function __construct(
        private readonly PiiProtector $protector,
        private readonly RelationshipService $relationships,
    ) {}

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array{identity_type?: string, identity_number: string, valid_from?: mixed, valid_until?: mixed}|null  $identity
     */
    public function create(array $attributes, ?array $identity = null): Person
    {
        if (blank($attributes['full_name'] ?? null)) {
            throw new DomainRuleException('Nama lengkap wajib diisi.');
        }

        return DB::transaction(function () use ($attributes, $identity): Person {
            $person = Person::create([
                ...$attributes,
                'person_reference' => $attributes['person_reference'] ?? (string) Str::uuid(),
            ]);

            if ($identity !== null) {
                $this->addIdentity(
                    $person,
                    $identity['identity_type'] ?? 'NIK',
                    $identity['identity_number'],
                    $identity['valid_from'] ?? null,
                    $identity['valid_until'] ?? null,
                );
            }

            return $person->refresh();
        });
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array{identity_type?: string, identity_number: string, valid_from?: mixed, valid_until?: mixed}|null  $identity
     */
    public function update(Person $person, array $attributes, ?array $identity = null): Person
    {
        if (blank($attributes['full_name'] ?? null)) {
            throw new DomainRuleException('Nama lengkap wajib diisi.');
        }

        return DB::transaction(function () use ($person, $attributes, $identity): Person {
            $person->update([
                'full_name' => $attributes['full_name'],
                'birth_date' => $attributes['birth_date'] ?? null,
                'gender_code' => $attributes['gender_code'] ?? null,
                'birth_region_id' => $attributes['birth_region_id'] ?? null,
            ]);

            if ($identity !== null) {
                $this->replaceIdentity($person, $identity);
            }

            return $person->refresh();
        });
    }

    /**
     * @param  array{identity_type?: string, identity_number: string, valid_from?: mixed, valid_until?: mixed}  $identity
     */
    public function replaceIdentity(Person $person, array $identity): Identity
    {
        $number = trim((string) ($identity['identity_number'] ?? ''));

        if ($number === '') {
            throw new DomainRuleException('Nomor identitas wajib diisi.');
        }

        $from = isset($identity['valid_from']) && $identity['valid_from'] !== null && $identity['valid_from'] !== ''
            ? Carbon::parse($identity['valid_from'])->toDateString()
            : null;
        $until = isset($identity['valid_until']) && $identity['valid_until'] !== null && $identity['valid_until'] !== ''
            ? Carbon::parse($identity['valid_until'])->toDateString()
            : null;

        if ($from !== null && $until !== null && $until < $from) {
            throw new DomainRuleException('Masa berlaku identitas tidak valid.');
        }

        $hash = $this->protector->fingerprint($number);
        $type = $identity['identity_type'] ?? 'NIK';

        $duplicate = Identity::where('identity_number_hash', $hash)
            ->where('person_id', '!=', $person->id)
            ->exists();

        if ($duplicate) {
            throw new DomainRuleException('Nomor identitas sudah terdaftar.');
        }

        $existing = $person->identities()->orderByDesc('id')->first();

        $payload = [
            'identity_type' => $type,
            'identity_number_encrypted' => $this->protector->encrypt($number),
            'identity_number_hash' => $hash,
            'valid_from' => $from,
            'valid_until' => $until,
        ];

        try {
            if ($existing !== null) {
                $existing->fill($payload)->save();

                return $existing->refresh();
            }

            return $person->identities()->create($payload);
        } catch (QueryException $exception) {
            if ($this->isUniqueViolation($exception)) {
                throw new DomainRuleException('Nomor identitas sudah terdaftar.', previous: $exception);
            }

            throw $exception;
        }
    }

    /**
     * @return array{blocked: bool, reasons: list<string>}
     */
    public function deleteBlockers(Person $person): array
    {
        $reasons = [];

        $identityCount = $person->identities()->count();
        if ($identityCount > 0) {
            $reasons[] = $identityCount.' identitas masih terhubung';
        }

        $familyCount = $person->familyMemberships()->count();
        if ($familyCount > 0) {
            $reasons[] = $familyCount.' relasi keanggotaan keluarga masih terhubung';
        }

        $relationCount = $person->relationships()->count() + $person->relatedToRelationships()->count();
        if ($relationCount > 0) {
            $reasons[] = $relationCount.' relasi antarpenduduk masih terhubung';
        }

        $documentCount = $person->documentSubjects()->count();
        if ($documentCount > 0) {
            $reasons[] = $documentCount.' subjek dokumen masih terhubung';
        }

        return ['blocked' => $reasons !== [], 'reasons' => $reasons];
    }

    public function addIdentity(
        Person $person,
        string $type,
        string $number,
        Carbon|string|null $validFrom = null,
        Carbon|string|null $validUntil = null,
    ): Identity {
        $number = trim($number);

        if ($number === '') {
            throw new DomainRuleException('Nomor identitas wajib diisi.');
        }

        $from = $validFrom === null ? null : Carbon::parse($validFrom)->toDateString();
        $until = $validUntil === null ? null : Carbon::parse($validUntil)->toDateString();

        if ($from !== null && $until !== null && $until < $from) {
            throw new DomainRuleException('Masa berlaku identitas tidak valid.');
        }

        $hash = $this->protector->fingerprint($number);

        if (Identity::where('identity_number_hash', $hash)->exists()) {
            throw new DomainRuleException('Nomor identitas sudah terdaftar.');
        }

        try {
            return $person->identities()->create([
                'identity_type' => $type,
                'identity_number_encrypted' => $this->protector->encrypt($number),
                'identity_number_hash' => $hash,
                'valid_from' => $from,
                'valid_until' => $until,
            ]);
        } catch (QueryException $exception) {
            if ($this->isUniqueViolation($exception)) {
                throw new DomainRuleException('Nomor identitas sudah terdaftar.', previous: $exception);
            }

            throw $exception;
        }
    }

    public function findByReference(string $reference): ?Person
    {
        if (! Str::isUuid($reference)) {
            return null;
        }

        return Person::where('person_reference', $reference)->first();
    }

    /**
     * @return array<string, mixed>
     */
    public function profile(Person $person): array
    {
        $person->loadMissing(['identities', 'birthRegion']);

        return [
            'reference' => $person->person_reference,
            'full_name' => $person->full_name,
            'birth_date' => $person->birth_date?->toDateString(),
            'gender_code' => $person->gender_code,
            'birth_region' => $person->birthRegion?->region_name,
            'identities' => $person->identities
                ->map(fn (Identity $identity): array => [
                    'type' => $identity->identity_type,
                    'masked_number' => $this->mask($identity->identity_number_encrypted),
                    'valid_from' => $identity->valid_from?->toDateString(),
                    'valid_until' => $identity->valid_until?->toDateString(),
                ])
                ->all(),
            'parents' => $this->relationships->parents($person)
                ->map(fn ($relationship): array => [
                    'type' => $relationship->relationship_type,
                    'name' => $relationship->relatedPerson?->full_name,
                ])
                ->all(),
        ];
    }

    public function mask(string $encryptedNumber): string
    {
        try {
            $number = $this->protector->decrypt($encryptedNumber);
        } catch (Throwable) {
            return '********';
        }

        $length = strlen($number);

        if ($length <= 4) {
            return str_repeat('*', $length);
        }

        return str_repeat('*', $length - 4).substr($number, -4);
    }

    private function isUniqueViolation(QueryException $exception): bool
    {
        return (string) $exception->getCode() === '23505';
    }
}
