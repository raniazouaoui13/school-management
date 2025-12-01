<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('students', function (Blueprint $table) {
        if (!Schema::hasColumn('students', 'class_id')) {
            $table->unsignedBigInteger('class_id')->nullable()->after('phone');
        }
    });
}


    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
        if (Schema::hasColumn('students', 'class_id')) {
            $table->dropColumn('class_id');
        }
    });
    }
};
