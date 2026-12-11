<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('search_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('search_type', 50);
            $table->string('search_result', 50);
            $table->integer('criteria_count');
            $table->string('criteria_fingerprint', 255)->nullable();
            $table->timestamp('searched_at');
            $table->timestamps();

            $table->index(['user_id', 'searched_at']);
        });

        DB::statement(
            'ALTER TABLE search_audit_logs ADD CONSTRAINT search_audit_logs_criteria_count_check
             CHECK (criteria_count >= 2)'
        );

        Schema::create('semantic_resource_mappings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->nullable()->constrained('persons')->cascadeOnDelete();
            $table->foreignId('document_id')->nullable()->constrained('documents')->cascadeOnDelete();
            $table->foreignId('family_id')->nullable()->constrained('families')->cascadeOnDelete();
            $table->string('resource_uri', 500)->unique();
            $table->string('resource_type', 50);
            $table->timestamps();
        });

        DB::statement(
            'ALTER TABLE semantic_resource_mappings
             ADD CONSTRAINT semantic_resource_mappings_one_owner_check
             CHECK (num_nonnulls(person_id, document_id, family_id) = 1)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('semantic_resource_mappings');
        Schema::dropIfExists('search_audit_logs');
    }
};
