<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\SchoolProfile;
use App\Models\Staff;
use App\Models\News;
use App\Models\Announcement;
use App\Models\Gallery;
use App\Models\AcademicCalendar;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Seed School Profile
        SchoolProfile::create([
            'name' => 'SDN 1 Kawak',
            'slug' => 'sdn-1-kawak',
            'description' => 'SDN 1 Kawak adalah institusi pendidikan yang berkomitmen untuk memberikan pendidikan berkualitas, holistik, dan berbasis karakter kepada siswa-siswanya. Dengan fasilitas modern dan tenaga pengajar yang berpengalaman, kami mempersiapkan generasi muda yang cerdas, kreatif, dan berkarakter untuk masa depan yang cerah.',
            'vision' => 'Mewujudkan generasi yang cerdas, berkarakter, mandiri, dan berprestasi serta mencintai lingkungan',
            'mission' => 'Menyelenggarakan pendidikan berkualitas yang mengembangkan potensi siswa secara optimal; Menciptakan lingkungan belajar yang aman, nyaman, dan inspiratif; Membangun karakter dan nilai-nilai moral yang kuat; Mengembangkan kreativitas dan keterampilan abad 21',
            'logo' => null,
            'address' => 'Jalan Pendidikan No. 123',
            'city' => 'Yogyakarta',
            'province' => 'Daerah Istimewa Yogyakarta',
            'postal_code' => '55000',
            'phone' => '(0274) 123-4567',
            'email' => 'sekolah@example.com',
            'website' => 'www.sdn1kawak.sch.id',
            'principal_name' => 'Drs. H. Sujiman, M.Pd',
            'npsn' => '20401234',
            'founded_year' => '2005',
            'accreditation' => 'A',
        ]);

        // Seed Staff/Guru
        $staff = [
            ['name' => 'Drs. H. Sujiman, M.Pd', 'position' => 'Kepala Sekolah', 'email' => 'kepala@sekolah.com', 'phone' => '081234567890', 'nip' => '195807151982031001'],
            ['name' => 'Hj. Siti Nurhaliza, S.Pd', 'position' => 'Guru Kelas I', 'email' => 'guru1@sekolah.com', 'phone' => '081234567891', 'nip' => '196503051990032001'],
            ['name' => 'Budi Santoso, S.Pd', 'position' => 'Guru Kelas II', 'email' => 'guru2@sekolah.com', 'phone' => '081234567892', 'nip' => '196701151995031002'],
            ['name' => 'Ibu Ratna Dewi, S.Pd.I', 'position' => 'Guru Agama Islam', 'email' => 'guru.agama@sekolah.com', 'phone' => '081234567893', 'nip' => '196904011989032001'],
            ['name' => 'Bambang Irawan, S.Pd', 'position' => 'Guru Penjasorkes', 'email' => 'guru.penjasorg@sekolah.com', 'phone' => '081234567894', 'nip' => '197105101993031003'],
            ['name' => 'Santi Wijaya, S.Pd', 'position' => 'Guru Seni', 'email' => 'guru.seni@sekolah.com', 'phone' => '081234567895', 'nip' => '197203011997032002'],
        ];

        foreach ($staff as $person) {
            Staff::create(array_merge($person, ['is_active' => true]));
        }

        // Seed News
        $newsItems = [
            ['title' => 'Program Literasi Sekolah Dimulai', 'content' => 'Program literasi digital telah diluncurkan untuk meningkatkan kemampuan baca-tulis siswa. Kegiatan ini melibatkan semua kelas dengan metode pembelajaran yang interaktif dan menyenangkan.'],
            ['title' => 'Siswa SDN 1 Kawak Raih Juara Lomba Cerdas Cermat', 'content' => 'Tim siswa SDN 1 Kawak berhasil meraih juara pertama dalam lomba cerdas cermat tingkat kecamatan. Prestasi ini adalah hasil dari kerja keras siswa dan bimbingan guru yang luar biasa.'],
            ['title' => 'Pelatihan Guru Tentang Pembelajaran Berdiferensiasi', 'content' => 'Para guru SDN 1 Kawak mengikuti pelatihan tentang pembelajaran berdiferensiasi untuk memastikan setiap siswa mendapatkan pembelajaran yang sesuai dengan kebutuhan mereka.'],
        ];

        $staffIds = Staff::pluck('id')->toArray();
        foreach ($newsItems as $news) {
            News::create(array_merge($news, [
                'slug' => \Str::slug($news['title']),
                'staff_id' => $staffIds[array_rand($staffIds)],
                'published_at' => now()->subDays(rand(1, 30)),
                'is_published' => true,
            ]));
        }

        // Seed Announcements
        $announcements = [
            ['title' => 'Pengumuman Penerimaan Siswa Baru Tahun Akademik 2026/2027', 'content' => 'Pendaftaran siswa baru SDN 1 Kawak tahun akademik 2026/2027 telah dibuka. Daftar mulai tanggal 1 Maret 2026 hingga 30 April 2026. Persyaratan dan formulir pendaftaran dapat diakses di halaman website kami.', 'category' => 'academic', 'starts_at' => now(), 'ends_at' => now()->addDays(60)],
            ['title' => 'Libur Semester Genap', 'content' => 'Libur semester genap akan dimulai tanggal 1 Juni 2026 sampai dengan 13 Juni 2026. Siswa dimohon untuk menggunakan masa libur ini sebaik-baiknya untuk istirahat dan belajar di rumah.', 'category' => 'holiday', 'starts_at' => now()->addDays(100), 'ends_at' => now()->addDays(113)],
            ['title' => 'Acara Perpisahan Siswa Kelas VI', 'content' => 'Acara perpisahan siswa kelas VI akan dilaksanakan pada tanggal 25 Mei 2026 di halaman sekolah. Keluarga dan teman-teman siswa diundang untuk merayakan momen spesial ini bersama.', 'category' => 'event', 'starts_at' => now()->addDays(90)],
        ];

        foreach ($announcements as $announcement) {
            Announcement::create(array_merge($announcement, [
                'staff_id' => $staffIds[array_rand($staffIds)],
                'is_active' => true,
            ]));
        }

        // Seed Academic Calendar
        $academicCalendar = [
            ['title' => 'Hari Pertama Masuk Sekolah', 'date' => '2026-07-13', 'type' => 'academic', 'academic_year' => '2026/2027'],
            ['title' => 'Upacara Bendera Setiap Hari Senin', 'date' => '2026-07-20', 'type' => 'academic', 'academic_year' => '2026/2027'],
            ['title' => 'Libur Hari Raya Idul Fitri', 'date' => '2026-04-10', 'type' => 'holiday', 'academic_year' => '2025/2026'],
            ['title' => 'Ujian Tengah Semester Ganjil', 'date' => '2026-09-14', 'type' => 'academic', 'academic_year' => '2026/2027'],
            ['title' => 'Ujian Akhir Semester Ganjil', 'date' => '2026-11-16', 'type' => 'academic', 'academic_year' => '2026/2027'],
            ['title' => 'Libur Semester Ganjil', 'date' => '2026-12-21', 'type' => 'holiday', 'academic_year' => '2026/2027'],
        ];

        foreach ($academicCalendar as $event) {
            AcademicCalendar::create($event);
        }

        // Seed Gallery
        $galleries = [
            ['title' => 'Lapangan Olahraga', 'description' => 'Lapangan olahraga modern dengan rumput sintetis', 'category' => 'fasilitas', 'order' => 1],
            ['title' => 'Perpustakaan Sekolah', 'description' => 'Perpustakaan dengan koleksi buku lengkap', 'category' => 'fasilitas', 'order' => 2],
            ['title' => 'Lab Komputer', 'description' => 'Laboratorium komputer dengan 30 unit komputer', 'category' => 'fasilitas', 'order' => 3],
            ['title' => 'Upacara Bendera', 'description' => 'Upacara bendera hari Senin', 'category' => 'kegiatan', 'order' => 1],
            ['title' => 'Kegiatan Olahraga', 'description' => 'Siswa-siswi melakukan kegiatan olahraga', 'category' => 'kegiatan', 'order' => 2],
            ['title' => 'Unjuk Karya Siswa', 'description' => 'Pameran karya siswa di ruang utama sekolah', 'category' => 'kegiatan', 'order' => 3],
        ];

        foreach ($galleries as $gallery) {
            Gallery::create(array_merge($gallery, [
                'image' => 'galleries/default.jpg',
                'is_published' => true,
            ]));
        }
    }
}
