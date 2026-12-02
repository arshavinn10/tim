<?php

namespace Tests\Feature;

// use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * A basic test example.
     */
    public function test_the_application_returns_a_successful_response(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    public function test_school_pages_are_served_successfully(): void
    {
        foreach ([
            '/',
            '/profil-sekolah',
            '/visi-misi',
            '/sejarah',
            '/program-studi',
            '/kegiatan',
            '/kegiatan/galeri-foto',
            '/kegiatan/galeri-video',
            '/kegiatan/prestasi',
            '/ekstrakurikuler',
            '/ekstrakurikuler/paskibra',
            '/kontak',
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_unknown_extracurricular_slug_returns_not_found(): void
    {
        $this->get('/ekstrakurikuler/tidak-ada')->assertNotFound();
    }
}
