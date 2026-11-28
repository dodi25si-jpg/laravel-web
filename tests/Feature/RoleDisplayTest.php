<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleDisplayTest extends TestCase
{
    use RefreshDatabase;

    public function test_header_dan_sidebar_admin_menampilkan_nama_dan_role_admin(): void
    {
        $admin = User::factory()->admin()->create(['name' => 'Rina Admin']);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Rina Admin')
            ->assertSee('>Admin<', false)
            ->assertSee(route('logout'), false);
    }

    public function test_navbar_customer_menampilkan_nama_dan_role_pelanggan(): void
    {
        $customer = User::factory()->create(['name' => 'Budi Pelanggan']);

        $this->actingAs($customer)
            ->get(route('home'))
            ->assertOk()
            ->assertSee('Budi Pelanggan')
            ->assertSee('Pelanggan')
            ->assertSee(route('logout'), false)
            ->assertDontSee('Dashboard Admin');
    }

    public function test_navbar_tamu_menampilkan_tombol_login_bukan_logout(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Daftar Akun')
            ->assertDontSee(route('logout'), false);
    }
}
