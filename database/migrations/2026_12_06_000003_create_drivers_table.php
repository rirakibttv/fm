<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('drivers', function (Blueprint $table) {
            $table->id();
            $table->string('code', 32)->nullable()->unique();
            $table->string('name');
            $table->string('organization')->nullable();
            $table->string('vehicle_number', 100)->nullable()->index();
            $table->text('address')->nullable();
            $table->date('joined_at')->nullable();
            $table->decimal('salary', 14, 2)->default(0);
            $table->string('mobile_number', 30)->nullable()->index();
            $table->string('alternate_mobile', 30)->nullable();
            $table->decimal('opening_balance', 14, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
