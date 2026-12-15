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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('legacy_row_key', 80)->nullable()->unique();
            $table->unsignedBigInteger('legacy_snid')->nullable()->index();
            $table->string('product_code', 80)->nullable()->unique();
            $table->string('barcode', 100)->nullable()->index();
            $table->string('brand', 120)->nullable();
            $table->text('brand_info');
            $table->string('product_class', 80)->nullable();
            $table->decimal('sell_rate', 14, 2)->nullable();
            $table->decimal('p_case', 14, 2)->default(0);
            $table->string('unit', 60);
            $table->decimal('sd_rate', 14, 2)->default(0);
            $table->decimal('in_val', 14, 2)->default(0);
            $table->decimal('vat', 14, 2)->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
