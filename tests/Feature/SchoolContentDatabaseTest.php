<?php

namespace Tests\Feature;

use App\Models\Admission;
use App\Models\Keahlian;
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
            'admission_applications',
            'galleries',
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
            'content' => 'Isi berita.',
            'thumbnail' => '',
            'status' => 'draft',
        ]);

        $user->delete();

        $this->assertDatabaseHas('posts', [
            'id' => $post->id,
            'user_id' => null,
        ]);
    }

    public function test_admin_can_open_each_content_resource(): void
    {
        $this->get('/admin/posts')->assertRedirect('/admin/login');

        $admin = User::factory()->create();
        $this->actingAs($admin);

        foreach ([
            '/admin/school-profiles',
            '/admin/majors',
            '/admin/facilities',
            '/admin/posts',
            '/admin/achievements',
            '/admin/admissions',
            '/admin/galleries',
            '/admin/extracurriculars',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_pmb_form_is_available(): void
    {
        $this->get('/pmb')->assertOk()->assertSee('Formulir Pendaftaran PMB');
    }

    public function test_pmb_application_can_be_submitted(): void
    {
        $admission = Admission::create([
            'title' => 'Penerimaan Aktif',
            'description' => 'Periode pengujian',
            'start_date' => now()->subDay(),
            'end_date' => now()->addDay(),
            'status' => 'published',
            'academic_year' => '2026/2027',
        ]);

        $major = Keahlian::create([
            'name' => 'Jurusan Pengujian',
            'description' => 'Jurusan pengujian',
            'image' => '',
            'slug' => 'jurusan-pengujian',
            'is_active' => true,
        ]);

        $this->post('/pmb', [
            'admission_id' => $admission->id,
            'major_id' => $major->id,
            'applicant_name' => 'Calon Peserta',
            'nisn' => '1234567890',
            'birth_place' => 'Bogor',
            'birth_date' => '2010-01-01',
            'gender' => 'Laki-laki',
            'email' => 'calon@example.test',
            'phone' => '081234567890',
            'address' => 'Jl. Pengujian',
            'origin_school' => 'SMP Pengujian',
        ])
            ->assertRedirect('/pmb')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('admission_applications', [
            'admission_id' => $admission->id,
            'major_id' => $major->id,
            'applicant_name' => 'Calon Peserta',
            'status' => 'pending',
        ]);
    }
}
