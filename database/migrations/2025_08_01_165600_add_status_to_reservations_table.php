<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddStatusToReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('reservations', function (Blueprint $table) {
            // First check if purpose column doesn't exist and add it
            if (!Schema::hasColumn('reservations', 'purpose')) {
                $table->text('purpose')->nullable();
            }
            
            // Then add status column (without the 'after' clause)
            if (!Schema::hasColumn('reservations', 'status')) {
                $table->string('status')->default('pending');
            }
            
            // Add equipment column if it doesn't exist
            if (!Schema::hasColumn('reservations', 'equipment')) {
                $table->json('equipment')->nullable();
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('reservations', function (Blueprint $table) {
            // Only drop columns if they exist
            if (Schema::hasColumn('reservations', 'status')) {
                $table->dropColumn('status');
            }
            
            if (Schema::hasColumn('reservations', 'equipment')) {
                $table->dropColumn('equipment');
            }
            
            if (Schema::hasColumn('reservations', 'purpose')) {
                $table->dropColumn('purpose');
            }
        });
    }
}