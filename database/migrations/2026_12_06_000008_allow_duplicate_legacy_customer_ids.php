<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['legacy_id']);
            $table->string('legacy_code', 32)->nullable()->unique()->after('legacy_id');
        });
    }

    public function down(): void
    {
        Schema::table('customers', function (Blueprint $table) {
            $table->dropUnique(['legacy_code']);
            $table->dropColumn('legacy_code');
            $table->unique('legacy_id');
        });
    }
};
