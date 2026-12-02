<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\RedirectResponse;
use Laravel\Socialite\Facades\Socialite;
use Laravel\Socialite\Two\User as SocialiteUser;
use Mockery;
use Tests\TestCase;

class AdminGoogleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_redirect_to_google_stores_admin_role_in_session(): void
    {
        $driver = Mockery::mock();
        $driver->shouldReceive('with')
            ->once()
            ->with(['prompt' => 'select_account'])
            ->andReturnSelf();
        $driver->shouldReceive('redirect')
            ->once()
            ->andReturn(new RedirectResponse('https://accounts.google.com/o/oauth2/auth'));

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($driver);

        $response = $this->get('/auth/google?role=admin');

        $response->assertRedirect('https://accounts.google.com/o/oauth2/auth');
        $response->assertSessionHas('google_login_role', 'admin');
    }

    public function test_existing_admin_can_login_with_google_from_admin_tab(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin SkillConnect',
            'email' => 'admin.google@gmail.com',
            'role' => 'admin',
            'google_id' => null,
        ]);

        $this->mockGoogleCallbackUser('google-admin-123', 'Admin SkillConnect', 'admin.google@gmail.com');

        $response = $this->withSession(['google_login_role' => 'admin'])
            ->get('/auth/google/callback');

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin->fresh());
        $this->assertSame('google-admin-123', $admin->fresh()->google_id);
    }

    public function test_unregistered_google_account_cannot_login_or_register_as_admin(): void
    {
        $this->mockGoogleCallbackUser('google-stranger-456', 'Admin Stranger', 'stranger.admin@gmail.com');

        $response = $this->withSession(['google_login_role' => 'admin'])
            ->get('/auth/google/callback');

        $response->assertRedirect('/?role=admin#masuk');
        $response->assertSessionHas('error', 'Akun Google ini tidak terdaftar sebagai Administrator.');
        $this->assertGuest();
        $this->assertDatabaseMissing('users', ['email' => 'stranger.admin@gmail.com']);
    }

    public function test_non_admin_user_cannot_login_with_google_through_admin_tab(): void
    {
        User::factory()->create([
            'name' => 'Regular Member',
            'email' => 'member.google@gmail.com',
            'role' => 'member',
        ]);

        $this->mockGoogleCallbackUser('google-member-789', 'Regular Member', 'member.google@gmail.com');

        $response = $this->withSession(['google_login_role' => 'admin'])
            ->get('/auth/google/callback');

        $response->assertRedirect('/?role=admin#masuk');
        $response->assertSessionHas('error');
        $this->assertGuest();
    }

    public function test_rrawdhohardhillah_is_seeded_by_migration_as_verified_admin_and_can_login_with_google(): void
    {
        $admin = User::where('email', 'rrawdhohardhillah@gmail.com')->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertNotNull($admin->email_verified_at);

        $this->mockGoogleCallbackUser('google-rawdhoh-001', 'R. Rawdhoh Ardhillah', 'rrawdhohardhillah@gmail.com');

        $response = $this->withSession(['google_login_role' => 'admin'])
            ->get('/auth/google/callback');

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin->fresh());
        $this->assertSame('google-rawdhoh-001', $admin->fresh()->google_id);
    }

    protected function mockGoogleCallbackUser(string $id, string $name, string $email): void
    {
        $socialiteUser = new SocialiteUser;
        $socialiteUser->id = $id;
        $socialiteUser->name = $name;
        $socialiteUser->email = $email;

        $driver = Mockery::mock();
        $driver->shouldReceive('setHttpClient')->once()->andReturnSelf();
        $driver->shouldReceive('stateless')->once()->andReturnSelf();
        $driver->shouldReceive('user')->once()->andReturn($socialiteUser);

        Socialite::shouldReceive('driver')
            ->once()
            ->with('google')
            ->andReturn($driver);
    }
}
