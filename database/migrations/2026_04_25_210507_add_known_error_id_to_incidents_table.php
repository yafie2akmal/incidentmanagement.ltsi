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
        Schema::table('incidents', function (Blueprint $table) {
            // Menambahkan kolom foreign key yang bisa dikosongkan jika insiden belum memiliki Known Error
            $table->foreignId('known_error_id')->nullable()->constrained('known_errors')->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Menghapus relasi terlebih dahulu, baru menghapus kolomnya
            $table->dropForeign(['known_error_id']);
            $table->dropColumn('known_error_id');
        });
    }
};