<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Make id UUID
            if (Schema::getColumnType('users', 'id') !== 'char') {
                $table->uuid('id')->change();
            }

            // Add columns only if they don't exist
            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->unique()->nullable()->after('id');
            }
            if (!Schema::hasColumn('users', 'google_id')) {
                $table->string('google_id')->unique()->nullable()->after('email');
            }
            if (Schema::hasColumn('users', 'password')) {
                $table->renameColumn('password', 'password_hash');
            }
            if (!Schema::hasColumn('users', 'auth_provider')) {
                $table->enum('auth_provider', ['phone', 'email', 'google'])
                      ->default('phone')
                      ->after('password_hash');
            }
            if (!Schema::hasColumn('users', 'phone_verified')) {
                $table->boolean('phone_verified')->default(false)->after('auth_provider');
            }
            if (!Schema::hasColumn('users', 'email_verified')) {
                $table->boolean('email_verified')->default(false)->after('phone_verified');
            }
            if (!Schema::hasColumn('users', 'country_code')) {
                $table->string('country_code')->nullable()->after('email_verified');
            }
            if (!Schema::hasColumn('users', 'language')) {
                $table->string('language')->default('en')->after('country_code');
            }
            if (!Schema::hasColumn('users', 'notification_preferences')) {
                $table->json('notification_preferences')->nullable()->after('language');
            }
            if (!Schema::hasColumn('users', 'last_login')) {
                $table->timestamp('last_login')->nullable()->after('notification_preferences');
            }
        });
    }

    public function down(): void
    {
        // Optional - rollback logic
    }
};