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
        Schema::table('matches', function (Blueprint $table) {
            if (!Schema::hasColumn('matches', 'sales_start_date')) {
                $table->date('sales_start_date')->nullable()->after('match_date')->index();
            }
            if (!Schema::hasColumn('matches', 'sales_end_date')) {
                $table->date('sales_end_date')->nullable()->after('sales_start_date')->index();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('matches', function (Blueprint $table) {
            if (Schema::hasColumn('matches', 'sales_end_date')) {
                $table->dropColumn('sales_end_date');
            }
            if (Schema::hasColumn('matches', 'sales_start_date')) {
                $table->dropColumn('sales_start_date');
            }
        });
    }
};

