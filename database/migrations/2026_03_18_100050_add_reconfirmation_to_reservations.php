<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dateTime('reconfirmation_sent_at')->nullable()->after('reminder_sent_at');
            $table->dateTime('reconfirmed_at')->nullable()->after('reconfirmation_sent_at');
            $table->uuid('reconfirmation_token')->nullable()->unique()->after('reconfirmed_at');
        });
    }

    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['reconfirmation_sent_at', 'reconfirmed_at', 'reconfirmation_token']);
        });
    }
};
