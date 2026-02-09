<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('notifications_settings', function (Blueprint $table) {
            $table->string('wa_device_id')->after('wa_token')->nullable()->comment('Device ID dari KirimWA API');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notifications_settings', function (Blueprint $table) {
            $table->dropColumn('wa_device_id');
        });
    }
};
