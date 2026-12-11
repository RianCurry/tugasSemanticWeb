<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('document_types', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 150);
            $table->string('category', 100);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('document_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('code', 50)->unique();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->uuid('document_reference')->unique()->default(DB::raw('gen_random_uuid()'));
            $table->foreignId('document_type_id')->constrained('document_types')->restrictOnDelete();
            $table->foreignId('family_id')->nullable()->constrained('families')->restrictOnDelete();
            $table->foreignId('issued_by_id')
                ->nullable()
                ->constrained('government_institutions')
                ->restrictOnDelete();
            $table->foreignId('issued_region_id')
                ->nullable()
                ->constrained('administrative_regions')
                ->restrictOnDelete();
            $table->foreignId('data_source_id')->constrained('data_sources')->restrictOnDelete();
            $table->text('document_number_encrypted')->nullable();
            $table->string('document_number_hash', 255)->nullable()->unique();
            $table->date('issue_date')->nullable();
            $table->date('expiry_date')->nullable();
            $table->timestamp('last_updated')->nullable();
            $table->timestamps();

            $table->index('document_type_id');
        });

        DB::statement(
            'ALTER TABLE documents ADD CONSTRAINT documents_expiry_after_issue_check
             CHECK (expiry_date IS NULL OR issue_date IS NULL OR expiry_date >= issue_date)'
        );

        Schema::create('document_subjects', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->restrictOnDelete();
            $table->foreignId('person_id')->constrained('persons')->restrictOnDelete();
            $table->string('subject_role', 50);
            $table->timestamps();

            $table->unique(['document_id', 'person_id', 'subject_role']);
            $table->index(['document_id', 'person_id']);
        });

        Schema::create('document_status_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('document_id')->constrained('documents')->restrictOnDelete();
            $table->foreignId('status_id')->constrained('document_statuses')->restrictOnDelete();
            $table->foreignId('data_source_id')->constrained('data_sources')->restrictOnDelete();
            $table->timestamp('valid_from')->nullable();
            $table->timestamp('valid_until')->nullable();
            $table->timestamp('recorded_at');
            $table->text('status_note')->nullable();
            $table->timestamps();

            $table->index(['document_id', 'recorded_at']);
        });

        DB::statement(
            'ALTER TABLE document_status_history ADD CONSTRAINT document_status_history_valid_range_check
             CHECK (valid_until IS NULL OR valid_from IS NULL OR valid_until >= valid_from)'
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('document_status_history');
        Schema::dropIfExists('document_subjects');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('document_statuses');
        Schema::dropIfExists('document_types');
    }
};
