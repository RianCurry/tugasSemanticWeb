<?php

namespace App\Http\Requests;

use App\Exceptions\DomainRuleException;
use App\Services\Search\SearchNormalizer;
use Closure;
use Illuminate\Foundation\Http\FormRequest;

class SearchCitizenRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, list<mixed>>
     */
    public function rules(): array
    {
        $user = $this->user();
        $isAdmin = $user !== null && $user->isAdmin();

        return [
            'full_name' => ['nullable', 'string', 'max:255'],
            'birth_date' => ['nullable', 'string', 'max:10', $this->dateRule()],
            'mother_name' => ['nullable', 'string', 'max:255'],
            'identity_number' => $isAdmin
                ? ['nullable', 'string', 'max:64']
                : ['prohibited'],
            'page' => ['nullable', 'integer', 'min:1'],
            'per_page' => ['nullable', 'integer', 'min:1', 'max:'.(int) config('pao.search.max_per_page', 50)],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.max' => 'Nama lengkap terlalu panjang.',
            'birth_date.max' => 'Tanggal lahir terlalu panjang.',
            'mother_name.max' => 'Nama ibu terlalu panjang.',
            'identity_number.max' => 'Nomor identitas terlalu panjang.',
            'identity_number.prohibited' => 'Nomor identitas hanya dapat digunakan oleh admin.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator): void {
            $supplied = collect(SearchNormalizer::ATTRIBUTES)
                ->filter(fn (string $attribute): bool => $this->filled($attribute))
                ->count();

            $minimum = (int) config('pao.search.min_attributes', 2);

            if ($supplied < $minimum) {
                $validator->errors()->add(
                    'criteria',
                    "Pencarian membutuhkan minimal {$minimum} atribut identitas.",
                );
            }
        });
    }

    private function dateRule(): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail): void {
            try {
                app(SearchNormalizer::class)->normalizeDate((string) $value);
            } catch (DomainRuleException) {
                $fail('Format tanggal lahir tidak valid.');
            }
        };
    }
}
