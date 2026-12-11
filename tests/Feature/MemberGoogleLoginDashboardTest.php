<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class MemberGoogleLoginDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_projects_table_has_selesai_at_column(): void
    {
        $this->assertTrue(Schema::hasColumn('projects', 'selesai_at'));
    }

    public function test_member_can_login_with_google_and_open_dashboard_without_server_error(): void
    {
        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = 'google-member-001';
        $socialiteUser->name = 'Member Google Test';
        $socialiteUser->email = 'member.google.test@gmail.com';

        $driver = Mockery::mock();
        $driver->shouldReceive('setHttpClient')->once()->andReturnSelf();
        $driver->shouldReceive('stateless')->once()->andReturnSelf();
        $driver->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($driver);

        $callbackResponse = $this->withSession(['google_login_role' => 'member'])
            ->get('/auth/google/callback');

        $callbackResponse->assertRedirect(route('dashboard'));

        $dashboardResponse = $this->get(route('dashboard'));
        $dashboardResponse->assertStatus(200);
        $dashboardResponse->assertSee('Dashboard Member');
    }

    public function test_creator_can_open_dashboard_and_riwayat_proyek_without_server_error(): void
    {
        $creator = User::factory()->create([
            'role' => 'creator',
            'email_verified_at' => now(),
        ]);

        $this->actingAs($creator)
            ->get(route('dashboard'))
            ->assertStatus(200)
            ->assertSee('Dashboard Creator');

        $this->actingAs($creator)
            ->get(route('proyek.riwayat'))
            ->assertStatus(200);
    }
}
