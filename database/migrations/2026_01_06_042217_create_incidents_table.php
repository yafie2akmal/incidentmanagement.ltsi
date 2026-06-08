<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('incidents', function (Blueprint $table) {
            $table->id();

            // Auto-generated
            $table->string('incident_number')->unique();

            // ITIL fields
            $table->string('raised_by')->nullable();
            $table->string('received_by')->nullable();
            $table->string('location')->nullable();

            $table->boolean('is_major')->default(false);
            // $table->boolean('sla_breached')->default(false);

            $table->date('incident_date')->nullable();
            $table->time('incident_time')->nullable();
            $table->integer('duration_minutes')->nullable();

            // Incident core
            $table->string('short_description')->nullable();
            $table->text('description')->nullable();
            $table->string('category');
            $table->string('subcategory')->nullable();
            $table->string('priority');
            $table->string('state');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('incidents');
    }
};
