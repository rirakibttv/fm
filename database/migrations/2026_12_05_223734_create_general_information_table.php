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
        Schema::create('general_information', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('legacy_orid')->nullable()->index();
            $table->string('code', 40)->unique();
            $table->text('main_expense')->nullable();
            $table->text('sub_expense');
            $table->text('address')->nullable();
            $table->text('account_name')->nullable();
            $table->date('source_created_at')->nullable();
            $table->text('bind_product')->nullable();
            $table->string('mobile', 40)->nullable();
            $table->string('type', 40);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('general_information');
    }
};
