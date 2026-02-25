# Setup Website Sekolah Dasar Negeri (SDN 1 Kawak)

Website ini adalah implementasi lengkap website sekolah dasar dengan fitur-fitur modern dan interaktif.

## Fitur-Fitur Utama

### 1. **Halaman Utama (Homepage)**
- Hero section dengan tagline sekolah
- Statistik sekolah (jumlah siswa, guru, akreditasi, tahun berdiri)
- Informasi tentang sekolah (visi, misi, deskripsi)
- Pengumuman terbaru
- Berita terkini
- Galeri kegiatan
- Tim guru
- Call-to-action untuk pendaftaran

### 2. **Profil Sekolah**
- **Tentang Kami**: Informasi lengkap sekolah, visi, misi, kontak
- **Tim Guru**: Daftar lengkap guru dan staff dengan foto, email, telepon
- **Fasilitas**: Galeri fasilitas sekolah
- **Prestasi**: Penghargaan dan pencapaian sekolah

### 3. **Berita & Artikel**
- Daftar berita dengan pagination
- Halaman detail berita dengan artikel lengkap
- Berita terkait
- Pencarian berita
- Filter berdasarkan penulis/tanggal

### 4. **Pengumuman**
- Daftar pengumuman terukategori (akademik, event, libur, dll)
- Tampilan modal untuk membaca selengkapnya
- Filter berdasarkan kategori

### 5. **Kalender Akademik**
- Tampilan timeline event sekolah
- Dipilah berdasarkan tahun akademik
- Kategori event (ujian, libur, kegiatan, dll)

### 6. **Galeri**
- Galeri foto kegiatan, fasilitas, dan acara
- Filter berdasarkan kategori
- Modal lightbox untuk melihat foto full size
- Pagination

### 7. **Pendaftaran Siswa Baru**
- Formulir pendaftaran online
- Validasi form
- Penyimpanan data ke database
- Halaman sukses dengan informasi next steps

### 8. **Formulir Kontak**
- Hubungi sekolah
- Form validasi
- Pengiriman email otomatis
- Informasi kontak lengkap

## Struktur Database

### Tabel-Tabel Utama:

1. **school_profiles** - Profil sekolah
2. **staff** - Data guru dan staff
3. **students** - Data siswa (dari pendaftaran)
4. **news** - Berita dan artikel
5. **announcements** - Pengumuman
6. **galleries** - Foto galeri
7. **academic_calendars** - Kalender akademik

## Routes

```
GET    /                              -> Home
GET    /profil                        -> Profile detail
GET    /profil/guru                   -> Tim guru
GET    /profil/fasilitas             -> Fasilitas
GET    /profil/prestasi              -> Prestasi
GET    /berita                        -> Daftar berita
GET    /berita/{slug}                -> Detail berita
GET    /pengumuman                    -> Daftar pengumuman
GET    /pengumuman/kalender          -> Kalender akademik
GET    /galeri                        -> Galeri foto
POST   /hubungi/submit               -> Submit form kontak
GET    /pendaftaran                   -> Form pendaftaran
POST   /pendaftaran/submit           -> Submit pendaftaran
GET    /pendaftaran/sukses           -> Halaman sukses pendaftaran
```

## Instalasi & Setup

### 1. Clone atau copy project
```bash
cd c:\laragon\www\sdn1kawakv2
```

### 2. Install dependencies
```bash
composer install
```

### 3. Setup file environment
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Jalankan migrations
```bash
php artisan migrate
```

### 5. Seed database dengan data contoh
```bash
php artisan db:seed
```

### 6. Link storage untuk upload file
```bash
php artisan storage:link
```

### 7. Jalankan development server
```bash
php artisan serve
```

Buka browser ke: `http://localhost:8000`

## Models & Relationships

### SchoolProfile
- Menyimpan profil/informasi sekolah

### Staff (Guru/Admin)
- Has Many: News, Announcements
- Email, phone, NIP, photo

### News
- Belongs To: Staff
- Title, slug, content, featured image
- Published/draft status

### Announcement
- Belongs To: Staff
- Categorized (academic, event, holiday, etc)
- Date range (starts_at, ends_at)

### Student
- Data siswa dari pendaftaran
- Tracking data orang tua
- Status aktif/nonaktif

### Gallery
- Foto-foto kegiatan
- Categorized (kegiatan, fasilitas, guru, dll)
- Order/sorting

### AcademicCalendar
- Event/tanggal penting akademik
- Type: ujian, libur, kegiatan, dll
- Academic year identifier

## Kustomisasi

### Mengubah Warna Tema
Edit file `resources/views/layouts/app.blade.php` dan ubah CSS variables:
```css
:root {
    --primary-color: #2563eb;      /* Warna biru utama */
    --secondary-color: #1e40af;    /* Warna biru gelap */
    --light-color: #f0f9ff;        /* Warna background terang */
}
```

### Menambah Halaman Baru
1. Buat controller baru di `app/Http/Controllers/`
2. Buat route di `routes/web.php`
3. Buat view di `resources/views/`

### Upload Foto
- Tempat penyimpanan: `storage/app/public/`
- Akses via: `asset('storage/path-to-file')`

## Fitur yang Bisa Ditambahkan

1. **Portal Orang Tua** - Login untuk melihat nilai siswa
2. **Blog/Artikel Edukasi** - Tips dan trik pembelajaran
3. **Sistem Download** - Unduh dokumen, formulir, peraturan
4. **Video Pembelajaran** - Embed video pembelajaran
5. **Testimoni** - Koleksi testimoni siswa/orang tua
6. **Shop/Merchandise** - Penjualan merchandise sekolah
7. **Event Booking** - Reservasi ruang/fasilitas
8. **SMS/WhatsApp Notifikasi** - Notifikasi otomatis
9. **Admin Dashboard** - CRUD untuk semua data
10. **Export PDF/Excel** - Export laporan

## Support & Bantuan

Untuk pertanyaan lebih lanjut, hubungi tim development sekolah.

---

**Website dibuat dengan Laravel 11 + Bootstrap 5**
**Updated: Februari 2026**
