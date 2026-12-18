<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\Berita;
use App\Models\ContactMessage;
use App\Models\Extracurricular;
use App\Models\ExtracurricularEntry;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Keahlian;
use App\Models\Prestasi;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AllModelsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        DB::table('users')->updateOrInsert(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Administrator',
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => $now,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        DB::table('users')->updateOrInsert(
            ['email' => 'customer@example.com'],
            [
                'name' => 'Customer',
                'role' => User::ROLE_CUSTOMER,
                'email_verified_at' => $now,
                'password' => Hash::make('password'),
                'remember_token' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        );

        $admin = User::where('email', 'admin@example.com')->firstOrFail();

        SchoolProfile::updateOrCreate(
            ['school_name' => 'SMK Contoh Indonesia'],
            [
                'history' => 'Sekolah ini berdiri untuk menyediakan pendidikan vokasi berkualitas.',
                'vision' => 'Menjadi sekolah kejuruan unggul dan berkarakter.',
                'mission' => "Melaksanakan pendidikan berbasis kompetensi.\nMengembangkan karakter dan kepedulian siswa.",
                'principal_name' => 'Drs. Ahmad Hidayat',
                'address' => 'Jl. Pendidikan No. 1, Indonesia',
                'phone' => '081234567890',
                'email' => 'info@smkcontoh.sch.id',
            ],
        );

        Keahlian::updateOrCreate(
            ['slug' => 'rekayasa-perangkat-lunak'],
            [
                'created_by' => $admin->id,
                'name' => 'Rekayasa Perangkat Lunak',
                'description' => 'Mempelajari pengembangan perangkat lunak dan teknologi informasi.',
                'is_active' => true,
            ],
        );

        Facility::updateOrCreate(
            ['slug' => 'laboratorium-komputer'],
            [
                'created_by' => $admin->id,
                'name' => 'Laboratorium Komputer',
                'description' => 'Laboratorium untuk praktik pemrograman dan jaringan.',
                'is_active' => true,
            ],
        );

        Berita::updateOrCreate(
            ['slug' => 'penerimaan-siswa-baru'],
            [
                'created_by' => $admin->id,
                'type' => 'news',
                'title' => 'Penerimaan Siswa Baru',
                'excerpt' => 'Informasi terbaru mengenai penerimaan peserta didik baru.',
                'body' => 'Pendaftaran akan dibuka sesuai jadwal yang tercantum pada halaman penerimaan.',
                'status' => 'published',
                'published_at' => $now,
            ],
        );

        Prestasi::updateOrCreate(
            ['title' => 'Juara Lomba Kompetensi Siswa'],
            [
                'created_by' => $admin->id,
                'description' => 'Siswa meraih juara pada lomba tingkat kabupaten.',
                'achievement_date' => '2026-10-15',
                'is_published' => true,
            ],
        );

        Admission::updateOrCreate(
            ['academic_year' => '2027/2028', 'title' => 'Penerimaan Peserta Didik Baru'],
            [
                'created_by' => $admin->id,
                'description' => 'Informasi pendaftaran peserta didik baru tahun ajaran 2027/2028.',
                'requirements' => "- Akta kelahiran\n- Kartu keluarga\n- Ijazah atau surat keterangan lulus",
                'registration_start_date' => '2027-05-01',
                'registration_end_date' => '2027-06-30',
                'registration_url' => 'https://smkcontoh.sch.id/ppdb',
                'status' => 'published',
            ],
        );

        GalleryItem::updateOrCreate(
            ['title' => 'Kegiatan Belajar Mengajar'],
            [
                'created_by' => $admin->id,
                'media_type' => 'image',
                'caption' => 'Suasana kegiatan belajar mengajar di sekolah.',
                'media_source' => '/images/gallery/kegiatan-belajar.jpg',
                'is_published' => true,
            ],
        );

        foreach (Extracurricular::all() as $extracurricular) {
            ExtracurricularEntry::updateOrCreate(
                ['slug' => $extracurricular->slug],
                [
                    'created_by' => $admin->id,
                    'name' => $extracurricular->title,
                    'description' => $extracurricular->text,
                    'is_active' => true,
                ],
            );
        }

        ContactMessage::updateOrCreate(
            ['email' => 'orangtua@example.com', 'name' => 'Orang Tua Siswa'],
            [
                'phone' => '081298765432',
                'message' => 'Saya ingin menanyakan informasi penerimaan peserta didik baru.',
                'is_read' => false,
            ],
        );
    }
}
