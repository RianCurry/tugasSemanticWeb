<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('staff_registrations', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('full_name');
            $table->string('email');
            $table->string('phone', 30);
            $table->string('institution', 255);
            $table->string('organizational_unit', 255);
            $table->string('position', 255);
            $table->string('jurisdiction', 255)->nullable();
            $table->text('access_reason');
            $table->string('supporting_document_path')->nullable();
            $table->string('status', 20)->default('pending');
            $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('reviewed_at')->nullable();
            $table->text('rejection_reason')->nullable();
            $table->timestamps();

            $table->index('status');
            $table->index('email');
            $table->unique(['user_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('staff_registrations');
    }
};
