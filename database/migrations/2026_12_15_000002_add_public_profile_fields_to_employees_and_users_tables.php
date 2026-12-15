<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            $table->string('profile_photo_path')->nullable();
            $table->string('facebook_url', 2048)->nullable();
            $table->string('whatsapp_url', 2048)->nullable();
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->string('profile_photo_path')->nullable();
            $table->string('facebook_url', 2048)->nullable();
            $table->string('whatsapp_url', 2048)->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table): void {
            $table->dropColumn(['profile_photo_path', 'facebook_url', 'whatsapp_url']);
        });

        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn(['profile_photo_path', 'facebook_url', 'whatsapp_url']);
        });
    }
};
