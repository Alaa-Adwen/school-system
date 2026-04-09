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
        Schema::table('students', function (Blueprint $table) {
            $table->date('entry_date')->nullable()->change();
            $table->string('academic_year')->nullable()->change();
            $table->enum('status', ['مواطن', 'لاجئ'])->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->date('entry_date')->nullable(false)->change();
            $table->string('academic_year')->nullable(false)->change();
            $table->enum('status', ['مواطن', 'لاجئ'])->nullable(false)->change();
        });
    }
};
