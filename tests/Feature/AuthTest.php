<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_is_accessible(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke Si MIA')
            ->assertSee('placeholder="Username"', false);
    }

    public function test_register_page_is_accessible(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat Akun Si MIA');
    }

    public function test_guests_are_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/tools')->assertRedirect('/login');
        $this->get('/borrowings')->assertRedirect('/login');
    }

    public function test_user_can_login_with_valid_credentials(): void
    {
        $user = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_cannot_login_with_invalid_password(): void
    {
        User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'password',
        ]);

        $response = $this->from('/login')->post('/login', [
            'email' => 'admin@example.com',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_user_can_logout(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->post('/logout');

        $response->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_user_can_login_with_username(): void
    {
        $user = User::factory()->create([
            'username' => 'budi',
            'password' => 'password',
            'role' => 'peminjam',
        ]);

        $response = $this->post('/login', [
            'email' => 'budi',
            'password' => 'password',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    public function test_user_can_register_with_username(): void
    {
        $response = $this->post('/register', [
            'username' => 'Siswa01',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ]);

        $response->assertRedirect('/dashboard');

        $user = User::where('username', 'siswa01')->first();
        $this->assertNotNull($user);
        $this->assertSame('siswa01', $user->name);
        $this->assertSame('peminjam', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_peminjam_can_view_inventory_but_cannot_manage_tools(): void
    {
        $user = User::factory()->create(['role' => 'peminjam']);

        $this->actingAs($user)->get('/tools')->assertOk();
        $this->actingAs($user)->get('/tools/create')->assertForbidden();
        $this->actingAs($user)->post('/tools', [])->assertForbidden();
    }

    public function test_petugas_cannot_manage_tools(): void
    {
        $user = User::factory()->create(['role' => 'petugas']);

        $this->actingAs($user)->get('/tools/create')->assertForbidden();
        $this->actingAs($user)->post('/tools', [])->assertForbidden();
    }

    public function test_admin_can_open_create_tool_form(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/tools/create')->assertOk();
    }
}
