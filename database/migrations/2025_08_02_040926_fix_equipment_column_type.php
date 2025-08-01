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
            // Change equipment column from text to json if it exists and is text
            if (Schema::hasColumn('reservations', 'equipment')) {
                $table->json('equipment')->nullable()->change();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Change equipment column back to text if needed
            if (Schema::hasColumn('reservations', 'equipment')) {
                $table->text('equipment')->nullable()->change();
            }
        });
    }
};
