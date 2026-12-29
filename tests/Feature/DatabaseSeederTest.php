<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_rerunning_seeder_preserves_existing_test_user_and_does_not_duplicate_users(): void
    {
        $testUser = User::factory()->create([
            'name' => 'Existing Test User',
            'email' => 'test@example.com',
            'password' => 'existing-test-password',
        ]);

        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $testUser->refresh();

        $this->assertSame('Existing Test User', $testUser->name);
        $this->assertTrue(Hash::check('existing-test-password', $testUser->password));
        $this->assertDatabaseCount('users', 2);
    }
}
