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
            if (!Schema::hasColumn('inquirers', 'first_name')) {
                $table->string('first_name');
            }
            if (!Schema::hasColumn('inquirers', 'last_name')) {
                $table->string('last_name');
            }
            if (!Schema::hasColumn('inquirers', 'role')) {
                $table->string('role');
            }
            if (!Schema::hasColumn('inquirers', 'status')) {
                $table->enum('status', ['active', 'inactive'])->default('active');
            }
            if (!Schema::hasColumn('inquirers', 'password')) {
                $table->string('password');
            }
            if (!Schema::hasColumn('inquirers', 'last_login')) {
                $table->timestamp('last_login')->nullable();
            }
            if (!Schema::hasColumn('inquirers', 'remember_token')) {
                $table->rememberToken();
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inquirers', function (Blueprint $table) {
            $table->dropColumn([
                'first_name',
                'last_name',
                'role',
                'status',
                'password',
                'last_login',
                'remember_token'
            ]);
        });
    }
};