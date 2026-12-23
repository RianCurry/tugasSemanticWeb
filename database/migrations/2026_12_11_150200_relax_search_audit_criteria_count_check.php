<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::statement('ALTER TABLE search_audit_logs DROP CONSTRAINT IF EXISTS search_audit_logs_criteria_count_check');
        DB::statement('ALTER TABLE search_audit_logs ADD CONSTRAINT search_audit_logs_criteria_count_check CHECK (criteria_count >= 0)');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE search_audit_logs DROP CONSTRAINT IF EXISTS search_audit_logs_criteria_count_check');
        DB::statement('ALTER TABLE search_audit_logs ADD CONSTRAINT search_audit_logs_criteria_count_check CHECK (criteria_count >= 2)');
    }
};
