<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePersonRequest extends FormRequest
{
    public function authorize(): bool
    {
        $person = $this->route('person');

        return $person && $this->user()?->can('update', $person);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'full_name' => ['required', 'string', 'max:255'],
            'birth_date' => ['nullable', 'date'],
            'gender_code' => ['nullable', 'string', Rule::in(['MALE', 'FEMALE'])],
            'birth_region_id' => ['nullable', 'integer', 'exists:administrative_regions,id'],
            'identity_type' => ['nullable', 'string', 'max:50', 'required_with:identity_number'],
            'identity_number' => ['nullable', 'string', 'max:64'],
            'identity_valid_from' => ['nullable', 'date'],
            'identity_valid_until' => ['nullable', 'date', 'after_or_equal:identity_valid_from'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'full_name.required' => 'Nama lengkap wajib diisi.',
            'birth_date.date' => 'Format tanggal lahir tidak valid.',
            'gender_code.in' => 'Jenis kelamin tidak valid.',
            'birth_region_id.exists' => 'Wilayah lahir tidak valid.',
            'identity_type.required_with' => 'Tipe identitas wajib dipilih jika nomor identitas diisi.',
            'identity_valid_until.after_or_equal' => 'Tanggal berlaku sampai tidak boleh sebelum tanggal berlaku dari.',
        ];
    }
}
