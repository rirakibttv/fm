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
            $table->string('transaction_no', 40)->unique();
            $table->string('type', 32)->index();
            $table->date('transaction_date')->index();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('bank_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('general_information_id')->nullable()->constrained('general_information')->nullOnDelete();
            $table->string('party_name')->nullable();
            $table->string('truck_no', 100)->nullable();
            $table->string('memo_no', 100)->nullable();
            $table->string('order_no', 100)->nullable();
            $table->string('do_no', 100)->nullable();
            $table->text('description')->nullable();
            $table->string('payment_method', 20)->default('Cash');
            $table->string('reference_number', 100)->nullable();
            $table->decimal('discount', 14, 2)->default(0);
            $table->decimal('other_charges', 14, 2)->default(0);
            $table->decimal('subtotal', 14, 2)->default(0);
            $table->decimal('total_amount', 14, 2)->default(0);
            $table->decimal('paid_amount', 14, 2)->default(0);
            $table->decimal('balance_amount', 14, 2)->default(0);
            $table->timestamps();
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
