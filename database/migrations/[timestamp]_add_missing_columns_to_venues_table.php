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
        Schema::table('venues', function (Blueprint $table) {
            if (!Schema::hasColumn('venues', 'name')) {
                $table->string('name');
            }
            if (!Schema::hasColumn('venues', 'capacity')) {
                $table->integer('capacity')->default(0);
            }
            if (!Schema::hasColumn('venues', 'description')) {
                $table->text('description')->nullable();
            }
            if (!Schema::hasColumn('venues', 'is_available')) {
                $table->boolean('is_available')->default(true);
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('venues', function (Blueprint $table) {
            $table->dropColumn(['name', 'capacity', 'description', 'is_available']);
        });
    }
};