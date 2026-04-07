<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->boolean('guest_crm_enabled')->default(false)->after('white_label_enabled');
            $table->boolean('reconfirmation_enabled')->default(false)->after('guest_crm_enabled');
            $table->boolean('google_integration_enabled')->default(false)->after('reconfirmation_enabled');
            $table->unsignedInteger('max_staff_members')->nullable()->after('google_integration_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('plans', function (Blueprint $table) {
            $table->dropColumn(['guest_crm_enabled', 'reconfirmation_enabled', 'google_integration_enabled', 'max_staff_members']);
        });
    }
};
