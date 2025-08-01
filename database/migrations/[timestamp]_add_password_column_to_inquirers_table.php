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
            // Add password column if it doesn't exist
            if (!Schema::hasColumn('inquirers', 'password')) {
                $table->string('password');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquirers', function (Blueprint $table) {
            if (Schema::hasColumn('inquirers', 'password')) {
                $table->dropColumn('password');
            }
        });
    }
};