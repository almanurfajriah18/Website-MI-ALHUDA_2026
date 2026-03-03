<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (! Schema::hasTable('data_gurus')) {
            return;
        }

        DB::statement('ALTER TABLE `data_gurus` MODIFY `nip` VARCHAR(255) NULL');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (! Schema::hasTable('data_gurus')) {
            return;
        }

        DB::statement('ALTER TABLE `data_gurus` MODIFY `nip` VARCHAR(255) NOT NULL');
    }
};
