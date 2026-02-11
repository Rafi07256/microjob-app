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
        Schema::table('users', function (Blueprint $table) {
            $table->decimal('earnings', 10, 3)->default(0.000); // ইউজারের আয়
            $table->decimal('deposit', 10, 3)->default(0.000);  // ইউজারের ডিপোজিট
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['earnings', 'deposit']);
        });
    }
};