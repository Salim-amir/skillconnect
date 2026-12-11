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
        if (! Schema::hasColumn('users', 'email_otp_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email_otp_code', 255)->nullable()->after('email_verified_at');
            });

            return;
        }

        Schema::table('users', function (Blueprint $table) {
            $table->string('email_otp_code', 255)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasColumn('users', 'email_otp_code')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('email_otp_code', 20)->nullable()->change();
            });
        }
    }
};
