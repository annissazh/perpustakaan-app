<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Tambah kolom durasi/hari pinjam di tabel borrowings
        Schema::table('borrowings', function (Blueprint $table) {
            $table->integer('duration_days')->default(7)->after('due_date'); // Default durasi peminjaman 7 hari
        });
    }

    public function down(): void
    {
        Schema::table('borrowings', function (Blueprint $table) {
            $table->dropColumn('duration_days');
        });
    }
};