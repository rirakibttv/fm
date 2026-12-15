<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_departments', function (Blueprint $table) {
            $table->id();
            $table->string('code', 40)->unique();
            $table->string('name')->unique();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        $now = now();
        DB::table('employee_departments')->insert([
            ['code' => 'OFFICE', 'name' => 'Office Section', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'PARBOILING', 'name' => 'Parboiling Section', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'MILLING', 'name' => 'Milling Section', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'BOILER', 'name' => 'Boiler Section', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
            ['code' => 'TRANSPORT', 'name' => 'Transport Section', 'is_active' => true, 'created_at' => $now, 'updated_at' => $now],
        ]);

        Schema::table('employees', function (Blueprint $table) {
            $table->foreignId('department_id')->nullable()->constrained('employee_departments')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('employees', function (Blueprint $table) {
            $table->dropConstrainedForeignId('department_id');
        });

        Schema::dropIfExists('employee_departments');
    }
};
