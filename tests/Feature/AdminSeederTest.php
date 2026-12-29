<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\AdminSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_creates_admin_account_with_hashed_password(): void
    {
        $this->seed(AdminSeeder::class);
        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('Admin@123', $admin->password));
    }

    public function test_rerunning_seeder_preserves_existing_admin_password(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'password' => 'existing-admin-password',
        ]);

        $this->seed(AdminSeeder::class);

        $admin->refresh();

        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('existing-admin-password', $admin->password));
    }
}
