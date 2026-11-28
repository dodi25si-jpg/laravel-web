<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationTest extends TestCase
{
    use RefreshDatabase;

    /** Contoh route area admin (GET) */
    private function adminPages(): array
    {
        return ['/Admin', '/product', '/category', '/customer', '/order', '/review', '/user', '/user/create'];
    }

    public function test_tamu_diarahkan_ke_login_saat_buka_halaman_admin(): void
    {
        foreach ($this->adminPages() as $url) {
            $this->get($url)->assertRedirect(route('auth'));
        }
    }

    public function test_customer_ditolak_403_di_semua_halaman_admin(): void
    {
        $this->actingAs(User::factory()->create());

        foreach ($this->adminPages() as $url) {
            $this->get($url)->assertForbidden();
        }
    }

    public function test_customer_tidak_bisa_mengubah_data_admin_lewat_post_atau_delete(): void
    {
        $this->actingAs(User::factory()->create());
        $target = User::factory()->create();

        $this->post(route('user.store'), [
            'name' => 'Hacker', 'email' => 'h@example.com',
            'password' => 'rahasia123', 'password_confirmation' => 'rahasia123',
        ])->assertForbidden();

        $this->delete(route('user.destroy', $target->id))->assertForbidden();

        $this->assertDatabaseMissing('users', ['email' => 'h@example.com']);
        $this->assertDatabaseHas('users', ['id' => $target->id]);
    }

    public function test_admin_boleh_membuka_halaman_admin(): void
    {
        $this->actingAs(User::factory()->admin()->create());

        foreach ($this->adminPages() as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_halaman_publik_tetap_bisa_dibuka_tamu(): void
    {
        $this->get('/')->assertOk();
        $this->get(route('auth'))->assertOk();
        $this->get(route('register'))->assertOk();
    }

    public function test_user_yang_sudah_login_tidak_bisa_buka_halaman_login_atau_register(): void
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->get(route('auth'))->assertRedirect(route('admin.dashboard'));
        $this->get(route('register'))->assertRedirect(route('admin.dashboard'));

        $this->actingAs(User::factory()->create());
        $this->get(route('auth'))->assertRedirect(route('home'));
    }

    public function test_logout_hanya_untuk_user_login(): void
    {
        $this->post(route('logout'))->assertRedirect(route('auth'));
    }
}
