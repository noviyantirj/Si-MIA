<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminUserSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_seeder_skips_when_credentials_are_missing(): void
    {
        config([
            'simia.admin.email' => null,
            'simia.admin.username' => null,
            'simia.admin.password' => null,
        ]);

        $this->seed(AdminUserSeeder::class);

        $this->assertDatabaseCount('users', 0);
    }

    public function test_admin_seeder_uses_configured_credentials(): void
    {
        config([
            'simia.admin.name' => 'Admin Uji',
            'simia.admin.email' => 'admin-uji@example.test',
            'simia.admin.username' => 'admin-uji',
            'simia.admin.password' => 'password-uji-yang-kuat',
        ]);

        User::factory()->create([
            'email' => 'admin-lama@example.test',
            'role' => 'admin',
        ]);

        $this->seed(AdminUserSeeder::class);

        $admin = User::where('email', 'admin-uji@example.test')->first();

        $this->assertNotNull($admin);
        $this->assertSame('Admin Uji', $admin->name);
        $this->assertSame('admin-uji', $admin->username);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('password-uji-yang-kuat', $admin->password));
        $this->assertDatabaseHas('users', [
            'email' => 'admin-lama@example.test',
            'role' => 'peminjam',
        ]);
    }
}
