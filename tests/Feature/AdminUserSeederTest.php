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

    public function test_the_admin_comes_from_the_settings(): void
    {
        config(['app.admin' => ['email' => 'admin@example.test', 'password' => 'phrase-de-test']]);

        $this->seed(AdminUserSeeder::class);

        $this->assertTrue(Hash::check('phrase-de-test', User::where('email', 'admin@example.test')->sole()->password));
    }

    public function test_no_admin_is_created_without_a_password(): void
    {
        config(['app.admin' => ['email' => 'admin@example.test', 'password' => '']]);

        $this->seed(AdminUserSeeder::class);

        $this->assertSame(0, User::count());
    }
}
