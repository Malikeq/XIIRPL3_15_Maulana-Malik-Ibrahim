<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     * 
     * Note: This migration drops the staff table after migrating to use users table directly.
     * Make sure to run the change_event_staff_to_use_user_id_instead_of_staff_id migration first.
     */
    public function up(): void
    {
        // Only drop if table exists and event_staff has been migrated
        if (Schema::hasTable('staff')) {
            // Check if event_staff table has user_id column (migration was successful)
            if (Schema::hasColumn('event_staff', 'user_id')) {
                Schema::dropIfExists('staff');
            } else {
                throw new \Exception('Cannot drop staff table: event_staff migration must be run first!');
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Recreate staff table structure (without data)
        if (!Schema::hasTable('staff')) {
            Schema::create('staff', function (Blueprint $table) {
                $table->id();
                $table->string('name', 255);
                $table->string('email', 255)->unique();
                $table->string('phone', 20);
                $table->string('role', 100);
                $table->text('notes')->nullable();
                $table->timestamps();

                // Indexes
                $table->index('role');
            });
        }
    }
};
