<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::dropIfExists('academic_years');
    }

    public function down(): void
    {
        Schema::create('academic_years', function ($table) {
            $table->id();
            $table->unsignedSmallInteger('start_year')->unique();
            $table->timestamps();
        });
    }
};
