<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('data_sources', function (Blueprint $table) {
            $table->id();
            $table->string('source_name', 255);
            $table->string('source_type', 50);
            $table->string('source_version', 100)->nullable();
            $table->timestamp('last_sync_at')->nullable();
            $table->timestamps();
        });

        Schema::create('data_sync_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('data_source_id')->constrained('data_sources')->restrictOnDelete();
            $table->string('sync_status', 50);
            $table->integer('records_processed')->default(0);
            $table->integer('records_failed')->default(0);
            $table->timestamp('started_at');
            $table->timestamp('finished_at')->nullable();
            $table->timestamps();

            $table->index(['data_source_id', 'started_at']);
        });

        DB::statement(
            "ALTER TABLE data_sources ADD CONSTRAINT data_sources_source_type_check
             CHECK (source_type IN ('SYNTHETIC', 'OFFICIAL'))"
        );

        DB::statement(
            'ALTER TABLE data_sync_logs ADD CONSTRAINT data_sync_logs_counters_check
             CHECK (records_processed >= 0 AND records_failed >= 0)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('data_sync_logs');
        Schema::dropIfExists('data_sources');
    }
};
