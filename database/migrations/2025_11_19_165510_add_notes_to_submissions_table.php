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
        Schema::table('submissions', function (Blueprint $table) {
            // INI YANG KURANG TADI:
            // Menambahkan kolom 'notes' tipe text, boleh kosong, ditaruh setelah 'status'
            $table->text('notes')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('submissions', function (Blueprint $table) {
            // Menghapus kolom jika migrasi dibatalkan (rollback)
            $table->dropColumn('notes');
        });
    }
};