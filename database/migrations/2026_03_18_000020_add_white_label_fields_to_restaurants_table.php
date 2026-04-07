<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->string('primary_color')->default('#4f46e5')->after('is_active');
            $table->string('accent_color')->default('#4338ca')->after('primary_color');
            $table->string('widget_heading')->nullable()->after('accent_color');
            $table->boolean('hide_platform_branding')->default(false)->after('widget_heading');
            $table->string('custom_branding_text')->nullable()->after('hide_platform_branding');
        });
    }

    public function down(): void
    {
        Schema::table('restaurants', function (Blueprint $table) {
            $table->dropColumn(['primary_color', 'accent_color', 'widget_heading', 'hide_platform_branding', 'custom_branding_text']);
        });
    }
};
