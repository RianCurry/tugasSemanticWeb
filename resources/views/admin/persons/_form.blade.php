@php($isEdit = $person->exists)
@csrf
@if($isEdit)
    @method('PUT')
@endif

<div class="grid grid-2">
    <div class="field">
        <label for="full_name">Nama lengkap <span style="color:#b91c1c">*</span></label>
        <input id="full_name" name="full_name" type="text" value="{{ old('full_name', $person->full_name) }}" required maxlength="255">
        @error('full_name')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="birth_date">Tanggal lahir</label>
        <input id="birth_date" name="birth_date" type="date" value="{{ old('birth_date', optional($person->birth_date)->format('Y-m-d')) }}">
        @error('birth_date')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="gender_code">Jenis kelamin</label>
        <select id="gender_code" name="gender_code">
            <option value="">Pilih</option>
            <option value="MALE" @selected(old('gender_code', $person->gender_code) === 'MALE')>Laki-laki</option>
            <option value="FEMALE" @selected(old('gender_code', $person->gender_code) === 'FEMALE')>Perempuan</option>
        </select>
        @error('gender_code')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="birth_region_id">Wilayah lahir</label>
        <select id="birth_region_id" name="birth_region_id">
            <option value="">Pilih wilayah</option>
            @foreach($regions as $region)
                <option value="{{ $region->id }}" @selected((string) old('birth_region_id', $person->birth_region_id) === (string) $region->id)>
                    {{ $region->region_name }} ({{ $region->region_type }})
                </option>
            @endforeach
        </select>
        @error('birth_region_id')<p class="error">{{ $message }}</p>@enderror
    </div>
</div>

<hr style="border:0;border-top:1px solid #e2e8f0;margin:1rem 0;">

<h3 class="card-title" style="margin-bottom:.75rem;">Identitas (opsional)</h3>
<p class="muted small" style="margin-top:0;">Nomor identitas disimpan terenkripsi dan diverifikasi dengan hash; tidak ditampilkan mentah. Isi nomor hanya jika ingin menambah/mengganti identitas.</p>
<div class="grid grid-2">
    <div class="field">
        <label for="identity_type">Tipe identitas</label>
        <select id="identity_type" name="identity_type">
            @php($selectedType = old('identity_type', optional($identity ?? null)->identity_type ?? 'NIK'))
            @foreach(['NIK' => 'NIK', 'KK' => 'KK', 'PASSPORT' => 'Passport'] as $value => $label)
                <option value="{{ $value }}" @selected($selectedType === $value)>{{ $label }}</option>
            @endforeach
        </select>
        @error('identity_type')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="identity_number">Nomor identitas {{ $isEdit ? '(isi untuk mengganti)' : '' }}</label>
        <input id="identity_number" name="identity_number" type="text" value="{{ old('identity_number') }}" maxlength="64" autocomplete="off">
        <p class="help">Nilai tidak akan ditampilkan kembali setelah disimpan.</p>
        @error('identity_number')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="identity_valid_from">Berlaku dari</label>
        <input id="identity_valid_from" name="identity_valid_from" type="date" value="{{ old('identity_valid_from', optional(optional($identity ?? null)->valid_from)->format('Y-m-d')) }}">
        @error('identity_valid_from')<p class="error">{{ $message }}</p>@enderror
    </div>
    <div class="field">
        <label for="identity_valid_until">Berlaku sampai</label>
        <input id="identity_valid_until" name="identity_valid_until" type="date" value="{{ old('identity_valid_until', optional(optional($identity ?? null)->valid_until)->format('Y-m-d')) }}">
        @error('identity_valid_until')<p class="error">{{ $message }}</p>@enderror
    </div>
</div>

<div class="form-actions" style="margin-top:1rem;">
    <button class="btn btn-primary" type="submit">{{ $isEdit ? 'Simpan perubahan' : 'Simpan data penduduk' }}</button>
    <a class="btn" href="{{ $isEdit ? route('admin.persons.show', $person) : route('admin.persons.index') }}">Batal</a>
</div>
