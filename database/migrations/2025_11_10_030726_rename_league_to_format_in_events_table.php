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
        // Check if 'league' column exists, if so update data first
        if (Schema::hasColumn('events', 'league')) {
            // First, update existing data to match new format values
            DB::table('events')->where('league', 'LIKE', '%Premier League%')
                ->orWhere('league', 'LIKE', '%La Liga%')
                ->orWhere('league', 'LIKE', '%Serie A%')
                ->orWhere('league', 'LIKE', '%Bundesliga%')
                ->update(['league' => 'League']);
            
            DB::table('events')->where('league', 'LIKE', '%Champions League%')
                ->orWhere('league', 'LIKE', '%Cup%')
                ->update(['league' => 'Cup']);
            
            DB::table('events')->whereNotIn('league', ['League', 'Cup'])
                ->update(['league' => 'League']);

            Schema::table('events', function (Blueprint $table) {
                // Rename league column to format
                $table->renameColumn('league', 'format');
            });
        } elseif (Schema::hasColumn('events', 'format')) {
            // Column already renamed, just update the enum type
            // First update any invalid values
            DB::table('events')->whereNotIn('format', ['League', 'Cup', 'Friendly Match', 'Tournament', 'Exhibition'])
                ->update(['format' => 'League']);
        }

        // Change format column to enum
        DB::statement("ALTER TABLE `events` MODIFY COLUMN `format` ENUM('League', 'Cup', 'Friendly Match', 'Tournament', 'Exhibition') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('events', 'format')) {
            // Change format back to string first
            DB::statement("ALTER TABLE `events` MODIFY COLUMN `format` VARCHAR(100) NOT NULL");
            
            Schema::table('events', function (Blueprint $table) {
                // Rename format column back to league
                $table->renameColumn('format', 'league');
            });
        }
    }
};
