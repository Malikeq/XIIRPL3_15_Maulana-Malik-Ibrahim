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
        // Step 1: Add user_id column (nullable first)
        Schema::table('event_staff', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('event_id')->constrained('users')->onDelete('cascade');
        });

        // Step 2: Migrate data from staff_id to user_id
        // Find user_id based on staff email
        DB::statement("
            UPDATE event_staff es
            INNER JOIN staff s ON es.staff_id = s.id
            INNER JOIN users u ON s.email = u.email
            SET es.user_id = u.id
            WHERE es.user_id IS NULL
        ");

        // Step 3: Make user_id NOT NULL after data migration
        Schema::table('event_staff', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
        });

        // Step 4: Drop old foreign key and column
        Schema::table('event_staff', function (Blueprint $table) {
            $table->dropForeign(['staff_id']);
            $table->dropColumn('staff_id');
        });

        // Step 5: Update unique constraint to use user_id instead of staff_id
        Schema::table('event_staff', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'staff_id']);
            $table->unique(['event_id', 'user_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Step 1: Add staff_id column back
        Schema::table('event_staff', function (Blueprint $table) {
            $table->foreignId('staff_id')->nullable()->after('event_id')->constrained('staff')->onDelete('cascade');
        });

        // Step 2: Migrate data back from user_id to staff_id
        DB::statement("
            UPDATE event_staff es
            INNER JOIN users u ON es.user_id = u.id
            INNER JOIN staff s ON u.email = s.email
            SET es.staff_id = s.id
            WHERE es.staff_id IS NULL
        ");

        // Step 3: Make staff_id NOT NULL
        Schema::table('event_staff', function (Blueprint $table) {
            $table->foreignId('staff_id')->nullable(false)->change();
        });

        // Step 4: Drop user_id foreign key and column
        Schema::table('event_staff', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });

        // Step 5: Restore unique constraint
        Schema::table('event_staff', function (Blueprint $table) {
            $table->dropUnique(['event_id', 'user_id']);
            $table->unique(['event_id', 'staff_id']);
        });
    }
};
