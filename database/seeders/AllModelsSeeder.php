<?php

namespace Database\Seeders;

use App\Models\Admission;
use App\Models\AdmissionApplication;
use App\Models\Berita;
use App\Models\ContactMessage;
use App\Models\Facility;
use App\Models\GalleryItem;
use App\Models\Keahlian;
use App\Models\Prestasi;
use App\Models\SchoolProfile;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AllModelsSeeder extends Seeder
{
    public function run(): void
    {
        $now = now();

        $admin = User::updateOrCreate(
            ['email' => 'Admin01@gmail.com'],
            [
                'name' => 'Admin 1',
                'password' => Hash::make('ADMIN 01'),
            ],
        );

        SchoolProfile::updateOrCreate(
            ['school_name' => 'SMK Contoh Indonesia'],
            [
                'address' => 'Jl. Pendidikan No. 1, Indonesia',
                'phone' => '081234567890',
                'email' => 'info@smkcontoh.sch.id',
                'logo' => '',
                'description' => 'Sekolah ini berdiri untuk menyediakan pendidikan vokasi berkualitas.',
                'vision' => 'Menjadi sekolah kejuruan unggul dan berkarakter.',
                'mission' => "Melaksanakan pendidikan berbasis kompetensi.\nMengembangkan karakter dan kepedulian siswa.",
                'principal_name' => 'Drs. Ahmad Hidayat',
                'principal_photo' => '',
            ],
        );

        Keahlian::updateOrCreate(
            ['name' => 'Rekayasa Perangkat Lunak'],
            [
                'description' => 'Mempelajari pengembangan perangkat lunak dan teknologi informasi.',
                'image' => '',
            ],
        );

        Facility::updateOrCreate(
            ['name' => 'Laboratorium Komputer'],
            [
                'description' => 'Laboratorium untuk praktik pemrograman dan jaringan.',
                'image' => '',
            ],
        );

        Berita::updateOrCreate(
            ['slug' => 'penerimaan-siswa-baru'],
            [
                'user_id' => $admin->id,
                'type' => 'pengumuman',
                'title' => 'Penerimaan Siswa Baru',
                'content' => 'Pendaftaran akan dibuka sesuai jadwal yang tercantum pada halaman penerimaan.',
                'thumbnail' => '',
                'status' => 'published',
                'published_at' => $now,
            ],
        );

        Prestasi::updateOrCreate(
            ['title' => 'Juara Lomba Kompetensi Siswa'],
            [
                'description' => 'Siswa meraih juara pada lomba tingkat kabupaten.',
                'achievement_date' => '2026-10-15',
                'image' => '',
            ],
        );

        Admission::updateOrCreate(
            ['title' => 'Penerimaan Peserta Didik Baru'],
            [
                'description' => 'Informasi pendaftaran peserta didik baru tahun ajaran 2027/2028.',
                'start_date' => '2026-12-01',
                'end_date' => '2027-01-31',
                'status' => 'published',
            ],
        );

        GalleryItem::updateOrCreate(
            ['title' => 'Kegiatan Belajar Mengajar'],
            [
                'description' => 'Suasana kegiatan belajar mengajar di sekolah.',
                'image' => '/images/gallery/kegiatan-belajar.jpg',
            ],
        );

        $major = Keahlian::where('name', 'Rekayasa Perangkat Lunak')->firstOrFail();
        $admission = Admission::where('title', 'Penerimaan Peserta Didik Baru')->firstOrFail();

        AdmissionApplication::updateOrCreate(
            ['nisn' => '1234567890'],
            [
                'admission_id' => $admission->id,
                'major_id' => $major->id,
                'applicant_name' => 'Calon Peserta Didik',
                'birth_place' => 'Bandung',
                'birth_date' => '2010-01-01',
                'gender' => 'Laki-laki',
                'email' => 'calon@example.com',
                'phone' => '081234567891',
                'address' => 'Jl. Contoh No. 2, Bandung',
                'origin_school' => 'SMP Contoh',
                'status' => 'pending',
            ],
        );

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
