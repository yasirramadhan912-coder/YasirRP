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
        Schema::table('teachers', function (Blueprint $table) {
            $table->string('phone')->nullable()->after('password'); // Untuk WhatsApp
        $table->string('schedule_info')->nullable()->after('phone'); // Cth: "Senin - Jum'at"
        $table->string('schedule_time')->nullable()->after('schedule_info'); // Cth: "09:00 - 11:00"
        $table->string('photo_url')->nullable()->after('schedule_time');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('teachers', function (Blueprint $table) {
            //
        });
    }
};
