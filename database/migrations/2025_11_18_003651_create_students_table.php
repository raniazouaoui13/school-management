<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('students', function (Blueprint $table) {
    if (!Schema::hasColumn('students', 'first_name')) {
        $table->string('first_name');
    }
    if (!Schema::hasColumn('students', 'last_name')) {
        $table->string('last_name');
    }
    if (!Schema::hasColumn('students', 'birth_date')) {
        $table->date('birth_date');
    }
    if (!Schema::hasColumn('students', 'gender')) {
        $table->string('gender');
    }
    if (!Schema::hasColumn('students', 'phone')) {
        $table->string('phone');
    }
    if (!Schema::hasColumn('students', 'email')) {
        $table->string('email');
    }
});


    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
