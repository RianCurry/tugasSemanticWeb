<?php

namespace Database\Seeders;

use App\Models\AdministrativeRegion;
use App\Models\DataSource;
use App\Models\DocumentStatus;
use App\Models\DocumentType;
use App\Models\GovernmentInstitution;
use Illuminate\Database\Seeder;

class ReferenceDataSeeder extends Seeder
{
    public function run(): void
    {
        $province = AdministrativeRegion::updateOrCreate(
            ['region_code' => '32'],
            ['region_name' => 'Jawa Barat', 'region_type' => 'PROVINCE', 'parent_region_id' => null],
        );

        $city = AdministrativeRegion::updateOrCreate(
            ['region_code' => '3273'],
            ['region_name' => 'Kota Bandung', 'region_type' => 'CITY', 'parent_region_id' => $province->id],
        );

        $district = AdministrativeRegion::updateOrCreate(
            ['region_code' => '3273010'],
            ['region_name' => 'Kecamatan Sukajadi', 'region_type' => 'DISTRICT', 'parent_region_id' => $city->id],
        );

        AdministrativeRegion::updateOrCreate(
            ['region_code' => '3273010001'],
            ['region_name' => 'Kelurahan Sukawarna', 'region_type' => 'VILLAGE', 'parent_region_id' => $district->id],
        );

        GovernmentInstitution::updateOrCreate(
            ['institution_code' => 'DISDUKCAPIL-3273'],
            ['institution_name' => 'Disdukcapil Kota Bandung', 'region_id' => $city->id],
        );

        $documentTypes = [
            ['code' => 'AKTA_KELAHIRAN', 'name' => 'Akta Kelahiran', 'category' => 'CIVIL_REGISTRATION'],
            ['code' => 'KARTU_KELUARGA', 'name' => 'Kartu Keluarga', 'category' => 'FAMILY'],
            ['code' => 'KTP_EL', 'name' => 'KTP Elektronik', 'category' => 'IDENTITY'],
            ['code' => 'AKTA_PERKAWINAN', 'name' => 'Akta Perkawinan', 'category' => 'CIVIL_REGISTRATION'],
        ];

        foreach ($documentTypes as $type) {
            DocumentType::updateOrCreate(['code' => $type['code']], $type);
        }

        $statuses = [
            ['code' => 'VALID', 'name' => 'Valid'],
            ['code' => 'EXPIRED', 'name' => 'Kedaluwarsa'],
            ['code' => 'PENDING', 'name' => 'Menunggu Verifikasi'],
            ['code' => 'REVOKED', 'name' => 'Dicabut'],
        ];

        foreach ($statuses as $status) {
            DocumentStatus::updateOrCreate(['code' => $status['code']], $status);
        }

        DataSource::updateOrCreate(
            ['source_name' => 'DUKCAPIL_SIMULASI'],
            ['source_type' => 'SYNTHETIC', 'source_version' => '1.0.0', 'last_sync_at' => now()],
        );
    }
}
