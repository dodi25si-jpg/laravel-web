<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Password;
use Tests\TestCase;

class PasswordResetTest extends TestCase
{
    use RefreshDatabase;

    public function test_halaman_lupa_password_tampil(): void
    {
        $this->get(route('password.request'))->assertOk()->assertSee('Lupa Password');
        $this->get(route('auth'))->assertSee('Lupa password?');
    }

    public function test_tautan_reset_dikirim_ke_email_terdaftar(): void
    {
        Notification::fake();
        $user = User::factory()->create();

        $this->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('success');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_email_tidak_terdaftar_tidak_dikirimi_tapi_pesan_tetap_sama(): void
    {
        Notification::fake();

        $this->post(route('password.email'), ['email' => 'hantu@example.com'])
            ->assertSessionHas('success');

        Notification::assertNothingSent();
    }

    public function test_reset_password_dengan_token_valid_lalu_login_password_baru(): void
    {
        $user = User::factory()->create(['password' => 'passwordlama']);
        $token = Password::createToken($user);

        $this->get(route('password.reset', ['token' => $token, 'email' => $user->email]))
            ->assertOk()
            ->assertSee('Reset Password');

        $this->post(route('password.update'), [
            'token' => $token,
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertRedirect(route('auth'))->assertSessionHas('success');

        // password lama tidak berlaku, password baru berlaku
        $this->post(route('auth.login'), ['email' => $user->email, 'password' => 'passwordlama'])
            ->assertSessionHas('error');
        $this->assertGuest();

        $this->post(route('auth.login'), ['email' => $user->email, 'password' => 'passwordbaru123']);
        $this->assertAuthenticatedAs($user);
    }

    public function test_reset_dengan_token_salah_ditolak(): void
    {
        $user = User::factory()->create(['password' => 'passwordlama']);

        $this->post(route('password.update'), [
            'token' => 'token-ngawur',
            'email' => $user->email,
            'password' => 'passwordbaru123',
            'password_confirmation' => 'passwordbaru123',
        ])->assertSessionHas('error');

        $this->post(route('auth.login'), ['email' => $user->email, 'password' => 'passwordbaru123']);
        $this->assertGuest();
    }

    public function test_validasi_password_baru(): void
    {
        $user = User::factory()->create();
        $token = Password::createToken($user);

        $this->post(route('password.update'), [
            'token' => $token, 'email' => $user->email,
            'password' => 'pendek', 'password_confirmation' => 'beda',
        ])->assertSessionHasErrors('password');
    }
}
