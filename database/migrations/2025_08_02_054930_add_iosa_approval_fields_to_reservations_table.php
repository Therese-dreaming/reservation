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
        Schema::table('reservations', function (Blueprint $table) {
            $table->boolean('iosa_approved')->default(false)->after('status');
            $table->timestamp('iosa_approved_at')->nullable()->after('iosa_approved');
            $table->string('status')->default('pending')->change(); // Ensure status can handle new values
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            $table->dropColumn(['iosa_approved', 'iosa_approved_at']);
        });
    }
};
