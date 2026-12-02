<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $email = 'rrawdhohardhillah@gmail.com';
        $now = now();

        $existing = DB::table('users')->where('email', $email)->first();

        if ($existing) {
            $updates = [
                'role' => 'admin',
                'updated_at' => $now,
            ];

            if (is_null($existing->email_verified_at)) {
                $updates['email_verified_at'] = $now;
            }

            DB::table('users')->where('id', $existing->id)->update($updates);
        } else {
            DB::table('users')->insert([
                'name' => 'R. Rawdhoh Ardhillah',
                'email' => $email,
                'email_verified_at' => $now,
                'password' => Hash::make(Str::random(32)),
                'role' => 'admin',
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('users')
            ->where('email', 'rrawdhohardhillah@gmail.com')
            ->update([
                'role' => 'member',
                'updated_at' => now(),
            ]);
    }
};
