<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('administrative_regions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('parent_region_id')
                ->nullable()
                ->constrained('administrative_regions')
                ->restrictOnDelete();
            $table->string('region_code', 50)->unique();
            $table->string('region_name', 150);
            $table->string('region_type', 50);
            $table->timestamps();

            $table->index('parent_region_id');
        });

        Schema::create('government_institutions', function (Blueprint $table) {
            $table->id();
            $table->string('institution_code', 50)->unique();
            $table->string('institution_name', 255);
            $table->foreignId('region_id')
                ->nullable()
                ->constrained('administrative_regions')
                ->restrictOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('government_institutions');
        Schema::dropIfExists('administrative_regions');
    }
};
