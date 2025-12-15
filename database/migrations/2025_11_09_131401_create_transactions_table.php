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
        Schema::create('transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->string('transaction_code', 50)->unique();
            $table->decimal('total_amount', 12, 2);
            $table->string('payment_method', 50);
            $table->enum('status', ['pending', 'processing', 'success', 'failed', 'expired', 'cancelled', 'refunded'])->default('pending');
            
            // Midtrans integration fields
            $table->string('midtrans_order_id', 100)->nullable()->unique();
            $table->string('midtrans_transaction_id', 100)->nullable();
            $table->string('midtrans_payment_type', 50)->nullable();
            $table->string('midtrans_va_number', 50)->nullable();
            $table->timestamp('midtrans_expiry_time')->nullable();
            $table->text('midtrans_redirect_url')->nullable();
            $table->json('midtrans_callback_data')->nullable();
            
            $table->text('notes')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();

            // Indexes
            $table->index('user_id');
            $table->index('status');
            $table->index('created_at');
            $table->index(['user_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('transactions');
    }
};
