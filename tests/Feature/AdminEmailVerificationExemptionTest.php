<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminEmailVerificationExemptionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_skillconnect_can_login_without_email_verification(): void
    {
        $admin = User::factory()->unverified()->create([
            'name' => 'Admin SkillConnect',
            'email' => 'admin@skillconnect.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $this->assertNull($admin->email_verified_at);
        $this->assertTrue($admin->isEmailVerificationExempt());
        $this->assertTrue($admin->hasVerifiedEmail());

        $response = $this->post('/login', [
            'email' => 'admin@skillconnect.com',
            'password' => 'password123',
            'login_role' => 'admin',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($admin);
    }

    public function test_unverified_regular_member_is_blocked_from_logging_in(): void
    {
        $member = User::factory()->unverified()->create([
            'email' => 'member.unverified@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);

        $this->assertFalse($member->isEmailVerificationExempt());
        $this->assertFalse($member->hasVerifiedEmail());

        $response = $this->post('/login', [
            'email' => 'member.unverified@gmail.com',
            'password' => 'password123',
            'login_role' => 'member',
        ]);

        $response->assertRedirect('/?role=member#masuk');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_verified_regular_member_can_login_normally(): void
    {
        $member = User::factory()->create([
            'email' => 'member.verified@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'member',
        ]);

        $this->assertTrue($member->hasVerifiedEmail());

        $response = $this->post('/login', [
            'email' => 'member.verified@gmail.com',
            'password' => 'password123',
            'login_role' => 'member',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($member);
    }
}
