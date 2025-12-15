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
        Schema::table('events', function (Blueprint $table) {
            $table->string('image_path')->nullable()->after('description');
        });

        Schema::table('matches', function (Blueprint $table) {
            $table->string('home_team_image_path')->nullable()->after('home_team');
            $table->string('away_team_image_path')->nullable()->after('away_team');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            $table->dropColumn(['home_team_image_path', 'away_team_image_path']);
        });

        Schema::table('events', function (Blueprint $table) {
            $table->dropColumn('image_path');
        });
    }
};
