<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'role')) {
                $table->enum('role', ['customer', 'admin'])->default('customer')->after('password');
            }

            if (!Schema::hasColumn('users', 'mfa_enabled')) {
                $table->boolean('mfa_enabled')->default(false)->after('role');
            }

            if (!Schema::hasColumn('users', 'mfa_secret')) {
                $table->string('mfa_secret')->nullable()->after('mfa_enabled');
            }

            if (!Schema::hasColumn('users', 'mfa_backup_code')) {
                $table->string('mfa_backup_code')->nullable()->after('mfa_secret');
            }

            if (!Schema::hasColumn('users', 'last_login_ip')) {
                $table->string('last_login_ip')->nullable()->after('mfa_backup_code');
            }

            if (!Schema::hasColumn('users', 'last_login_user_agent')) {
                $table->string('last_login_user_agent')->nullable()->after('last_login_ip');
            }
        });
    }

    public function down(): void
    {
        //
    }
};