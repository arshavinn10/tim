<?php

namespace Tests\Feature;

use App\Models\ContactMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_form_is_available_to_visitors(): void
    {
        $this->get('/kontak')
            ->assertOk()
            ->assertSee('Kirim pesan ke admin')
            ->assertSee(route('contact.store'));
    }

    public function test_valid_contact_message_is_saved_for_admin(): void
    {
        $this->post(route('contact.store'), [
            'name' => 'Nadia Siswa',
            'email' => 'nadia@example.test',
            'phone' => '08123456789',
            'message' => 'Saya ingin bertanya tentang pendaftaran sekolah.',
        ])
            ->assertRedirect(route('kontak'))
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Nadia Siswa',
            'email' => 'nadia@example.test',
            'phone' => '08123456789',
            'is_read' => false,
        ]);
    }

    public function test_invalid_contact_message_is_not_saved(): void
    {
        $this->from('/kontak')->post(route('contact.store'), [
            'name' => '',
            'email' => 'not-an-email',
            'message' => 'Singkat',
        ])
            ->assertRedirect('/kontak')
            ->assertSessionHasErrors(['name', 'email', 'message']);

        $this->assertDatabaseCount('contact_messages', 0);
    }

    public function test_only_admin_users_can_open_the_inbox(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');

        $user = User::factory()->create();
        $this->actingAs($user)->get('/admin')->assertForbidden();

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($admin)->get('/admin/contact-messages')->assertOk();
    }

    public function test_filament_login_page_is_available(): void
    {
        $this->get('/admin/login')->assertOk();
    }

    public function test_new_messages_are_unread_by_default(): void
    {
        $message = ContactMessage::create([
            'name' => 'Rudi',
            'email' => 'rudi@example.test',
            'message' => 'Informasi pendaftaran untuk tahun depan.',
        ]);

        $this->assertFalse($message->is_read);
    }
}
