<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insert the five required users for venue reservation system
        $users = [
            [
                'name' => 'IOSA Office',
                'email' => 'iosa@pcc.edu.ph',
                'role' => 'IOSA',
                'password' => Hash::make('iosa123'),
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Ms. Mhadel',
                'email' => 'mhadel@pcc.edu.ph',
                'role' => 'Ms. Mhadel',
                'password' => Hash::make('mhadel123'),
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'GSU Office',
                'email' => 'gsu@pcc.edu.ph',
                'role' => 'GSU',
                'password' => Hash::make('gsu123'),
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Office of the President',
                'email' => 'otp@pcc.edu.ph',
                'role' => 'Office of the President',
                'password' => Hash::make('otp123'),
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
            [
                'name' => 'Regular User',
                'email' => 'user@pcc.edu.ph',
                'role' => 'Users',
                'password' => Hash::make('user123'),
                'email_verified_at' => Carbon::now(),
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now(),
            ],
        ];

        // Insert all users into the database
        DB::table('users')->insert($users);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Remove the inserted users
        DB::table('users')->whereIn('email', [
            'iosa@pcc.edu.ph',
            'mhadel@pcc.edu.ph',
            'gsu@pcc.edu.ph',
            'otp@pcc.edu.ph',
            'user@pcc.edu.ph'
        ])->delete();
    }
};
