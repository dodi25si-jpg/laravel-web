<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_login_tampil_dengan_field_email(): void
    {
        $this->get(route('auth'))
            ->assertOk()
            ->assertSee('name="email"', false)
            ->assertSee('name="password"', false);
    }

    public function test_admin_login_benar_diarahkan_ke_dashboard_admin(): void
    {
        $admin = User::factory()->admin()->create(['password' => 'rahasia123']);

        $this->post(route('auth.login'), ['email' => $admin->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_login_benar_diarahkan_ke_home(): void
    {
        $customer = User::factory()->create(['password' => 'rahasia123']);

        $this->post(route('auth.login'), ['email' => $customer->email, 'password' => 'rahasia123'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_login_password_salah_ditolak_dengan_alert(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);

        $this->from(route('auth'))
            ->post(route('auth.login'), ['email' => $user->email, 'password' => 'salah-banget'])
            ->assertRedirect(route('auth'))
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_email_tidak_terdaftar_ditolak(): void
    {
        $this->post(route('auth.login'), ['email' => 'tidakada@example.com', 'password' => 'apapun123'])
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_login_dengan_username_sama_password_tidak_lagi_lolos(): void
    {
        // Bug lama: username === password dianggap valid tanpa cek database.
        $this->post(route('auth.login'), ['email' => 'abc@example.com', 'password' => 'abc@example.com'])
            ->assertSessionHas('error');

        $this->assertGuest();
    }

    public function test_validasi_login_wajib_isi(): void
    {
        $this->post(route('auth.login'), [])
            ->assertSessionHasErrors(['email', 'password']);
    }

    public function test_logout_mengakhiri_sesi(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('logout'))
            ->assertRedirect(route('auth'));

        $this->assertGuest();
    }
}
