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

    public function test_filament_user_command_creates_an_admin_using_the_database_default(): void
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

        $this->assertSame(User::ROLE_ADMIN, $admin->role);
        $this->assertTrue(Hash::check($password, $admin->password));
        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk();
    }

    public function test_public_registration_always_creates_a_customer(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertDontSee('name="role"', false);

        $this->post('/register', [
            'name' => 'Nadia Siswa',
            'email' => 'nadia@example.test',
            'password' => 'customer-password',
            'password_confirmation' => 'customer-password',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('home'));

        $customer = User::query()->where('email', 'nadia@example.test')->firstOrFail();

        $this->assertSame(User::ROLE_CUSTOMER, $customer->role);
        $this->assertAuthenticatedAs($customer);
    }

    public function test_public_login_accepts_customers_but_not_admins(): void
    {
        $this->get('/login')->assertOk();

        $customer = User::factory()->create([
            'email' => 'customer@example.test',
            'password' => Hash::make('customer-password'),
        ]);

        $this->post('/login', [
            'email' => $customer->email,
            'password' => 'customer-password',
            'role' => User::ROLE_ADMIN,
        ])->assertRedirect(route('home'));

        $this->assertAuthenticatedAs($customer);

        $this->post('/logout')->assertRedirect(route('home'));
        $this->assertGuest();

        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('admin-password'),
            'role' => User::ROLE_ADMIN,
        ]);

        $this->post('/login', [
            'email' => $admin->email,
            'password' => 'admin-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_only_admin_role_can_access_the_filament_panel(): void
    {
        $customer = User::factory()->create();
        $this->actingAs($customer)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk();
    }
}
