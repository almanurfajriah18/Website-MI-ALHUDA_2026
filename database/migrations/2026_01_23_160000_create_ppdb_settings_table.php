<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('ppdb_settings', function (Blueprint $table) {
            $table->id();
            $table->string('brochure')->nullable();
            $table->text('requirements')->nullable();
            $table->text('steps')->nullable();
            $table->boolean('closing_active')->default(true);
            $table->string('closing_title')->nullable();
            $table->text('closing_message')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppdb_settings');
    }
};
