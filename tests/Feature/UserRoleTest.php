<?php

namespace Tests\Feature;

use App\Models\User;
use Filament\Commands\MakeUserCommand;
use Illuminate\Contracts\Console\Kernel as ConsoleKernel;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserRoleTest extends TestCase
{
    use RefreshDatabase;

    public function test_filament_user_command_creates_a_user(): void
    {
        $this->assertSame(
            MakeUserCommand::class,
            get_class(app(ConsoleKernel::class)->findCommand('make:filament-user')),
        );

        $password = 'safe-test-password';

        $this->artisan('make:filament-user', [
            '--name' => 'School Admin',
            '--email' => 'filament-admin@example.test',
            '--password' => $password,
            '--panel' => 'admin',
        ])->assertExitCode(0);

        $admin = User::query()->where('email', 'filament-admin@example.test')->firstOrFail();

        $this->assertTrue(Hash::check($password, $admin->password));
        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk();
    }

    public function test_public_registration_and_login_routes_are_not_available(): void
    {
        $this->get('/register')->assertNotFound();
        $this->get('/login')->assertNotFound();
    }

    public function test_any_database_user_can_access_the_filament_panel(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin/contact-messages')->assertOk();
    }
}
