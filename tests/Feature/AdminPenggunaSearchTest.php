<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPenggunaSearchTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_search_users_by_full_name(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.search@skillconnect.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi.santoso@gmail.com',
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Citra Lestari',
            'email' => 'citra.lestari@gmail.com',
            'role' => 'creator',
        ]);

        $response = $this->actingAs($admin)->get('/admin/pengguna?search=Budi');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Citra Lestari');
        $response->assertSee('value="Budi"', false);
    }

    public function test_search_is_case_insensitive_and_works_across_pagination(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.paginate@skillconnect.com',
            'role' => 'admin',
        ]);

        User::factory()->count(10)->create([
            'name' => 'Pengguna Biasa',
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Zulfa Khairunnisa',
            'email' => 'zulfa.khairunnisa@gmail.com',
            'role' => 'creator',
        ]);

        $response = $this->actingAs($admin)->get('/admin/pengguna?search=zulfa');

        $response->assertOk();
        $response->assertSee('Zulfa Khairunnisa');
        $response->assertDontSee('Pengguna Biasa');
    }

    public function test_search_preserves_query_string_in_pagination_links(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.links@skillconnect.com',
            'role' => 'admin',
        ]);

        for ($i = 1; $i <= 10; $i++) {
            User::factory()->create([
                'name' => 'Kandidat Nusantara '.$i,
                'role' => 'member',
            ]);
        }

        $response = $this->actingAs($admin)->get('/admin/pengguna?search=Nusantara');

        $response->assertOk();
        $response->assertSee('search=Nusantara', false);
        $response->assertSee('page=2', false);
    }

    public function test_search_with_no_matching_name_displays_empty_state_message(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.empty@skillconnect.com',
            'role' => 'admin',
        ]);

        $response = $this->actingAs($admin)->get('/admin/pengguna?search=TidakAdaNamaIni');

        $response->assertOk();
        $response->assertSee('TidakAdaNamaIni');
        $response->assertSee('tidak ditemukan');
    }

    public function test_search_with_fewer_than_three_characters_does_not_filter_users(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.minlen@skillconnect.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi.minlen@gmail.com',
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Citra Lestari',
            'email' => 'citra.minlen@gmail.com',
            'role' => 'creator',
        ]);

        $response = $this->actingAs($admin)->get('/admin/pengguna?search=Bu');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertSee('Citra Lestari');
    }

    public function test_ajax_live_search_returns_filtered_table_partial_with_three_characters(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin.ajax@skillconnect.com',
            'role' => 'admin',
        ]);

        User::factory()->create([
            'name' => 'Budi Santoso',
            'email' => 'budi.ajax@gmail.com',
            'role' => 'member',
        ]);

        User::factory()->create([
            'name' => 'Citra Lestari',
            'email' => 'citra.ajax@gmail.com',
            'role' => 'creator',
        ]);

        $response = $this->actingAs($admin)
            ->withHeader('X-Requested-With', 'XMLHttpRequest')
            ->get('/admin/pengguna?search=Bud');

        $response->assertOk();
        $response->assertSee('Budi Santoso');
        $response->assertDontSee('Citra Lestari');
        $response->assertDontSee('<!DOCTYPE html>', false);
    }
}
