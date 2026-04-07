<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->unsignedInteger('no_show_threshold_minutes')->default(60)->after('google_place_id');
            $table->unsignedInteger('reconfirmation_hours_before')->default(4)->after('no_show_threshold_minutes');
            $table->unsignedInteger('auto_blacklist_after_no_shows')->nullable()->after('reconfirmation_hours_before');
            $table->string('deposit_type')->nullable()->after('auto_blacklist_after_no_shows');
            $table->unsignedInteger('deposit_amount')->nullable()->after('deposit_type');
        });
    }

    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['no_show_threshold_minutes', 'reconfirmation_hours_before', 'auto_blacklist_after_no_shows', 'deposit_type', 'deposit_amount']);
        });
    }
};
