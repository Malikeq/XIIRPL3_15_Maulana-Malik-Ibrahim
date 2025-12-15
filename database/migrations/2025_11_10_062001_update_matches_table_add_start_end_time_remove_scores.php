<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            // Drop score columns first
            $table->dropColumn(['home_score', 'away_score']);
        });
        
        // Use raw SQL for column rename and add (Laravel's renameColumn has limitations)
        DB::statement('ALTER TABLE `matches` CHANGE COLUMN `match_time` `start_time` TIME NOT NULL');
        DB::statement('ALTER TABLE `matches` ADD COLUMN `end_time` TIME NULL AFTER `start_time`');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            // Add back score columns
            $table->integer('home_score')->nullable()->after('status');
            $table->integer('away_score')->nullable()->after('home_score');
            
            // Remove end_time column
            $table->dropColumn('end_time');
            
            // Rename start_time back to match_time
            $table->renameColumn('start_time', 'match_time');
        });
    }
};
