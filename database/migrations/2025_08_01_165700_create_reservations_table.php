<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateReservationsTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Only create the table if it doesn't exist
        if (!Schema::hasTable('reservations')) {
            Schema::create('reservations', function (Blueprint $table) {
                $table->id();
                $table->string('title');
                $table->unsignedBigInteger('venue_id');
                $table->dateTime('start_time');
                $table->dateTime('end_time');
                $table->integer('capacity');
                $table->text('purpose');
                $table->json('equipment')->nullable();
                $table->unsignedBigInteger('user_id');
                $table->string('status')->default('pending');
                $table->timestamps();
            });
        } else {
            // If table exists, check for missing columns and add them
            Schema::table('reservations', function (Blueprint $table) {
                if (!Schema::hasColumn('reservations', 'title')) {
                    $table->string('title');
                }
                if (!Schema::hasColumn('reservations', 'venue_id')) {
                    $table->unsignedBigInteger('venue_id');
                }
                if (!Schema::hasColumn('reservations', 'start_time')) {
                    $table->dateTime('start_time');
                }
                if (!Schema::hasColumn('reservations', 'end_time')) {
                    $table->dateTime('end_time');
                }
                if (!Schema::hasColumn('reservations', 'capacity')) {
                    $table->integer('capacity');
                }
                if (!Schema::hasColumn('reservations', 'user_id')) {
                    $table->unsignedBigInteger('user_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        // Don't drop the table in down() since we're not sure if we created it
        // or just modified it in up()
    }
}