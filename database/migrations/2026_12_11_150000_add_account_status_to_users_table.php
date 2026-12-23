<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->string('account_status', 20)->default('active')->after('password');
            $table->string('phone', 30)->nullable()->after('account_status');
            $table->string('institution', 255)->nullable()->after('phone');
            $table->string('organizational_unit', 255)->nullable()->after('institution');
            $table->string('position', 255)->nullable()->after('organizational_unit');
            $table->string('jurisdiction', 255)->nullable()->after('position');
            $table->timestamp('suspended_at')->nullable()->after('remember_token');
            $table->index('account_status');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropIndex(['account_status']);
            $table->dropColumn([
                'account_status',
                'phone',
                'institution',
                'organizational_unit',
                'position',
                'jurisdiction',
                'suspended_at',
            ]);
        });
    }
};
