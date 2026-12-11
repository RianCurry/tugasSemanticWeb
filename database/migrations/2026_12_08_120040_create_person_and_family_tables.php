<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('persons', function (Blueprint $table) {
            $table->id();
            $table->uuid('person_reference')->unique()->default(DB::raw('gen_random_uuid()'));
            $table->string('full_name', 255);
            $table->date('birth_date')->nullable();
            $table->string('gender_code', 20)->nullable();
            $table->foreignId('birth_region_id')
                ->nullable()
                ->constrained('administrative_regions')
                ->restrictOnDelete();
            $table->timestamps();

            $table->index('full_name');
            $table->index('birth_date');
        });

        DB::statement(
            'CREATE INDEX persons_lower_full_name_trgm
             ON persons USING gin (lower(full_name) gin_trgm_ops)'
        );

        Schema::create('identities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('persons')->restrictOnDelete();
            $table->string('identity_type', 50);
            $table->text('identity_number_encrypted');
            $table->string('identity_number_hash', 255)->unique();
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();

            $table->index('person_id');
        });

        DB::statement(
            'ALTER TABLE identities ADD CONSTRAINT identities_valid_range_check
             CHECK (valid_until IS NULL OR valid_from IS NULL OR valid_until >= valid_from)'
        );

        Schema::create('families', function (Blueprint $table) {
            $table->id();
            $table->uuid('family_reference')->unique()->default(DB::raw('gen_random_uuid()'));
            $table->timestamps();
        });

        Schema::create('family_memberships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained('families')->restrictOnDelete();
            $table->foreignId('person_id')->constrained('persons')->restrictOnDelete();
            $table->string('membership_role', 50);
            $table->date('valid_from');
            $table->date('valid_until')->nullable();
            $table->timestamps();

            $table->index(['family_id', 'person_id']);
            $table->unique(['family_id', 'person_id', 'valid_from']);
        });

        DB::statement(
            'ALTER TABLE family_memberships ADD CONSTRAINT family_memberships_valid_range_check
             CHECK (valid_until IS NULL OR valid_until >= valid_from)'
        );

        Schema::create('person_relationships', function (Blueprint $table) {
            $table->id();
            $table->foreignId('person_id')->constrained('persons')->restrictOnDelete();
            $table->foreignId('related_person_id')->constrained('persons')->restrictOnDelete();
            $table->string('relationship_type', 50);
            $table->date('valid_from')->nullable();
            $table->date('valid_until')->nullable();
            $table->timestamps();

            $table->index(['person_id', 'relationship_type']);
            $table->index('related_person_id');
        });

        DB::statement(
            'ALTER TABLE person_relationships ADD CONSTRAINT person_relationships_no_self_check
             CHECK (person_id <> related_person_id)'
        );

        DB::statement(
            'ALTER TABLE person_relationships ADD CONSTRAINT person_relationships_valid_range_check
             CHECK (valid_until IS NULL OR valid_from IS NULL OR valid_until >= valid_from)'
        );

        DB::statement(
            "CREATE UNIQUE INDEX person_relationships_one_open_mother
             ON person_relationships (person_id)
             WHERE relationship_type = 'MOTHER' AND valid_until IS NULL"
        );

        DB::statement(
            "CREATE UNIQUE INDEX person_relationships_one_open_father
             ON person_relationships (person_id)
             WHERE relationship_type = 'FATHER' AND valid_until IS NULL"
        );
    }

    public function down(): void
    {
        Schema::dropIfExists('person_relationships');
        Schema::dropIfExists('family_memberships');
        Schema::dropIfExists('families');
        Schema::dropIfExists('identities');
        Schema::dropIfExists('persons');
    }
};
