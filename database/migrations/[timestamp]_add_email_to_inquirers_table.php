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
        Schema::table('inquirers', function (Blueprint $table) {
            if (!Schema::hasColumn('inquirers', 'email')) {
                $table->string('email')->unique(); // Removed the after('last_name') part
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquirers', function (Blueprint $table) {
            if (Schema::hasColumn('inquirers', 'email')) {
                $table->dropColumn('email');
            }
        });
    }
};