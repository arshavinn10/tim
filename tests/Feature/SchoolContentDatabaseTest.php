<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SchoolContentDatabaseTest extends TestCase
{
    use RefreshDatabase;

    public function test_school_content_tables_are_created(): void
    {
        foreach ([
            'school_profiles',
            'majors',
            'facilities',
            'posts',
            'achievements',
            'admissions',
            'gallery_items',
            'extracurriculars',
        ] as $table) {
            $this->assertTrue(Schema::hasTable($table), "Expected table [{$table}] to exist.");
        }

        $this->assertFalse(Schema::hasColumn('contact_messages', 'created_by'));
    }

    public function test_content_remains_when_its_creator_is_deleted(): void
    {
        $user = User::factory()->create();
        $post = $user->posts()->create([
            'type' => 'berita',
            'title' => 'Berita Sekolah',
            'slug' => 'berita-sekolah',
            'body' => 'Isi berita.',
        ]);

        $user->delete();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'created_by' => null,
        ]);
    }

    public function test_admin_can_open_each_content_resource(): void
    {
        $this->get('/admin/posts')->assertRedirect('/admin/login');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $this->actingAs($admin);

        foreach ([
            '/admin/school-profiles',
            '/admin/majors',
            '/admin/facilities',
            '/admin/posts',
            '/admin/achievements',
            '/admin/admissions',
            '/admin/gallery-items',
            '/admin/extracurriculars',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }
}
