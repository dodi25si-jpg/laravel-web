<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthRegisterTest extends TestCase
{
    use RefreshDatabase;

    private function payload(array $override = []): array
    {
        return array_merge([
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ], $override);
    }

    public function test_registrasi_membuat_user_dengan_role_customer(): void
    {
        $this->post(route('auth.register'), $this->payload())
            ->assertRedirect(route('auth'))
            ->assertSessionHas('success');

        $user = User::where('email', 'budi@example.com')->firstOrFail();
        $this->assertSame(User::ROLE_CUSTOMER, $user->role);
        $this->assertNotSame('rahasia123', $user->password); // ter-hash
    }

    public function test_registrasi_tidak_bisa_memaksa_role_admin(): void
    {
        $this->post(route('auth.register'), $this->payload(['role' => 'admin']));

        $this->assertSame(User::ROLE_CUSTOMER, User::where('email', 'budi@example.com')->firstOrFail()->role);
    }

    public function test_user_yang_baru_daftar_langsung_bisa_login(): void
    {
        $this->post(route('auth.register'), $this->payload());

        $this->post(route('auth.login'), ['email' => 'budi@example.com', 'password' => 'rahasia123'])
            ->assertRedirect(route('home'));

        $this->assertAuthenticated();
    }

    public function test_validasi_registrasi(): void
    {
        User::factory()->create(['email' => 'budi@example.com']);

        $this->post(route('auth.register'), $this->payload(['password_confirmation' => 'beda']))
            ->assertSessionHasErrors(['email', 'password']);

        $this->assertSame(1, User::count());
    }
}
