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
        // Tambahkan baris ini untuk menghapus tabel yang nyangkut
        Schema::dropIfExists('known_errors');
        
        Schema::create('known_errors', function (Blueprint $table) {
            $table->id();
            $table->string('error_code')->unique(); // Format otomatis: KE-YYYY-001
            $table->string('title');
            $table->text('description')->nullable();
            $table->text('root_cause')->nullable();
            $table->text('workaround')->nullable();
            $table->text('resolution')->nullable();
            $table->string('impact'); // Ditambahkan agar sesuai dengan form input di Controller
            $table->string('category')->nullable();
            $table->string('subcategory')->nullable();
            $table->enum('status', ['draft', 'published', 'retired'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('known_errors');
    }
};