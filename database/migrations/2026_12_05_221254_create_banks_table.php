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
        Schema::create('banks', function (Blueprint $table) {
            $table->id();
            $table->string('legacy_row_key', 80)->nullable()->unique();
            $table->unsignedBigInteger('legacy_orid')->nullable()->index();
            $table->string('bank_name')->nullable();
            $table->string('account_number', 100)->nullable()->index();
            $table->string('routing_number', 100)->nullable();
            $table->string('account_name')->nullable();
            $table->string('mobile_number', 50)->nullable();
            $table->boolean('is_active')->default(true);
            $table->text('address')->nullable();
            $table->string('type', 80)->nullable();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banks');
    }
};
