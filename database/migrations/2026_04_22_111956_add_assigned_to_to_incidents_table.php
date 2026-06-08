<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('incidents', function (Blueprint $table) {
            // Menambahkan kolom assigned_to setelah kolom closed_at (atau state)
            $table->string('assigned_to')->nullable()->after('closed_at');
        });
    }

    public function down()
    {
        Schema::table('incidents', function (Blueprint $table) {
            $table->dropColumn('assigned_to');
        });
    }
};