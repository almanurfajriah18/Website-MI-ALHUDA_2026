<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('ppdb_settings', function (Blueprint $table) {
            $table->boolean('online_open')->default(true)->after('steps_offline');
            $table->boolean('offline_open')->default(true)->after('online_open');

            $table->string('closing_title_online')->nullable()->after('closing_message');
            $table->text('closing_message_online')->nullable()->after('closing_title_online');
            $table->string('closing_title_offline')->nullable()->after('closing_message_online');
            $table->text('closing_message_offline')->nullable()->after('closing_title_offline');
            $table->string('closing_title_both')->nullable()->after('closing_message_offline');
            $table->text('closing_message_both')->nullable()->after('closing_title_both');
        });
    }

    public function down(): void
    {
        Schema::table('ppdb_settings', function (Blueprint $table) {
            $table->dropColumn([
                'online_open',
                'offline_open',
                'closing_title_online',
                'closing_message_online',
                'closing_title_offline',
                'closing_message_offline',
                'closing_title_both',
                'closing_message_both',
            ]);
        });
    }
};
