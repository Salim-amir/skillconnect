<?php

namespace Tests\Feature;

use App\Models\User;
use App\Notifications\EmailOtpNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class QaFixesIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_receives_otp_on_register_and_can_verify_email_with_otp(): void
    {
        Notification::fake();

        $response = $this->post('/register', [
            'name' => 'Member OTP Test',
            'email' => 'member.otp@gmail.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'member',
        ]);

        $user = User::where('email', 'member.otp@gmail.com')->firstOrFail();

        $response->assertRedirect(route('verification.otp.form', ['email' => $user->email]));
        $this->assertNull($user->email_verified_at);
        $this->assertNotNull($user->email_otp_code);

        $sentOtp = null;
        Notification::assertSentTo($user, EmailOtpNotification::class, function ($notification) use (&$sentOtp) {
            $sentOtp = $notification->otpCode;

            return strlen($sentOtp) === 6;
        });

        // Wrong OTP should fail
        $badResponse = $this->post(route('verification.otp.verify'), [
            'email' => $user->email,
            'otp' => '000000' === $sentOtp ? '111111' : '000000',
        ]);
        $badResponse->assertSessionHasErrors('otp');
        $this->assertFalse($user->fresh()->hasVerifiedEmail());

        // Correct OTP should verify and clear OTP
        $goodResponse = $this->post(route('verification.otp.verify'), [
            'email' => $user->email,
            'otp' => $sentOtp,
        ]);
        $goodResponse->assertRedirect('/?role=member#masuk');
        $this->assertTrue($user->fresh()->hasVerifiedEmail());
        $this->assertNull($user->fresh()->email_otp_code);
    }

    public function test_admin_sees_new_registration_notification_and_can_mark_as_read(): void
    {
        $admin = User::create([
            'name' => 'Admin Utama',
            'email' => 'admin@skillconnect.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        $newUser = User::create([
            'name' => 'Pendaftar Baru',
            'email' => 'pendaftar.baru@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);

        $dashboardResponse = $this->actingAs($admin)->get('/dashboard');
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('1 Pengguna Baru Mendaftar');
        $dashboardResponse->assertSee($newUser->name);

        $markReadResponse = $this->actingAs($admin)->post(route('admin.notifications.read'));
        $markReadResponse->assertRedirect();
        $this->assertNotNull($admin->fresh()->last_seen_registrations_at);

        $afterReadResponse = $this->actingAs($admin)->get('/dashboard');
        $afterReadResponse->assertStatus(200);
        $afterReadResponse->assertDontSee('Pengguna Baru Mendaftar');
    }
}
