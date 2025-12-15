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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('transactions')->onDelete('cascade');
            $table->foreignId('ticket_category_id')->constrained('ticket_categories')->onDelete('restrict');
            $table->string('ticket_code', 50)->unique();
            $table->string('qr_code', 255)->nullable();
            $table->string('seat_number', 20)->nullable();
            $table->decimal('price', 12, 2);
            $table->enum('status', ['reserved', 'sold', 'used', 'cancelled', 'refunded'])->default('reserved');
            $table->timestamp('scanned_at')->nullable();
            $table->foreignId('scanned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('transaction_id');
            $table->index('ticket_category_id');
            $table->index('status');
            $table->index('scanned_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
