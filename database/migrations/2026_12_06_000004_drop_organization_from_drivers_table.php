<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('drivers', 'organization')) {
            Schema::table('drivers', function (Blueprint $table) {
                $table->dropColumn('organization');
            });
        }
    }

    public function down(): void
    {
        if (! Schema::hasColumn('drivers', 'organization')) {
            Schema::table('drivers', function (Blueprint $table) {
                $table->string('organization')->nullable();
            });
        }
    }
};
