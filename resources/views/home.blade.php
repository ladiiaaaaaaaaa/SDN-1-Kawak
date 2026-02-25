@extends('layouts.app')

@section('title', 'Beranda - SDN 1 Kawak')

@section('content')
<!-- Hero Section -->
<div class="hero-section text-center">
    <div class="container">
        <h1><i class="fas fa-graduation-cap"></i> SDN 1 Kawak</h1>
        <p class="lead">Membangun generasi cerdas, berkarakter, dan mandiri</p>
        <a href="{{ route('registration.form') }}" class="btn btn-light btn-lg me-2">
            <i class="fas fa-pen-alt"></i> Daftar Sekarang
        </a>
        <a href="{{ route('profile.show') }}" class="btn btn-outline-light btn-lg">
            <i class="fas fa-info-circle"></i> Pelajari Lebih Lanjut
        </a>
    </div>
</div>

<!-- Statistics Section with Interactive Cards -->
<section class="py-5 bg-light">
    <div class="container">
        <div class="row text-center">
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div style="font-size: 2.5rem; color: #1a5f7a; margin-bottom: 15px;">
                            <i class="fas fa-users"></i>
                        </div>
                        <h2 class="text-dark" style="font-size: 2rem;">600+</h2>
                        <p class="text-muted">Siswa Aktif</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div style="font-size: 2.5rem; color: #2c5aa0; margin-bottom: 15px;">
                            <i class="fas fa-chalkboard-user"></i>
                        </div>
                        <h2 class="text-dark" style="font-size: 2rem;">30+</h2>
                        <p class="text-muted">Guru Berkualitas</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div style="font-size: 2.5rem; color: #d32f2f; margin-bottom: 15px;">
                            <i class="fas fa-star"></i>
                        </div>
                        <h2 class="text-dark" style="font-size: 2rem;">{{ $school?->accreditation ?? 'A' }}</h2>
                        <p class="text-muted">Akreditasi</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3 mb-4">
                <div class="card h-100 shadow-sm border-0">
                    <div class="card-body p-4">
                        <div style="font-size: 2.5rem; color: #27ae60; margin-bottom: 15px;">
                            <i class="fas fa-calendar"></i>
                        </div>
                        <h2 class="text-dark" style="font-size: 2rem;">{{ $school?->founded_year ?? '2005' }}</h2>
                        <p class="text-muted">Tahun Berdiri</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Tentang Sekolah -->
@if($school)
<section class="py-5">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-6 mb-4">
                <h2 class="mb-4">Tentang <span style="color: #1a5f7a;">{{ $school->name }}</span></h2>
                <p style="font-size: 1.05rem; line-height: 1.8;">{{ Str::limit($school->description, 500) }}</p>
                <h5 class="mt-4" style="color: #1a5f7a; border-left: 4px solid #1a5f7a; padding-left: 12px;">✨ Visi</h5>
                <p class="text-muted">{{ Str::limit($school->vision, 300) }}</p>
                <h5 class="mt-3" style="color: #2c5aa0; border-left: 4px solid #2c5aa0; padding-left: 12px;">🎯 Misi</h5>
                <p class="text-muted">{{ Str::limit($school->mission, 300) }}</p>
                <a href="{{ route('profile.show') }}" class="btn btn-primary mt-3">
                    <i class="fas fa-arrow-right"></i> Selengkapnya
                </a>
            </div>
            <div class="col-md-6">
                @if($school->logo)
                    <img src="{{ asset('storage/' . $school->logo) }}" class="img-fluid rounded" alt="{{ $school->name }}" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                @else
                    <div class="bg-light rounded p-5 text-center" style="background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%); min-height: 300px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-image" style="font-size: 5rem; color: rgba(0,0,0,0.1);"></i>
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>
@endif

<!-- Pengumuman Terbaru -->
@if($announcements->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-5 text-center"><i class="fas fa-bell"></i> Pengumuman Terbaru</h2>
        <div class="row">
            @foreach($announcements as $announcement)
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0">
                    <div class="card-body">
                        <span class="announcement-badge announcement-{{ $announcement->category }}">
                            {{ ucfirst(str_replace('_', ' ', $announcement->category)) }}
                        </span>
                        <h5 class="card-title">{{ $announcement->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit($announcement->content, 150) }}</p>
                        <small class="text-muted">
                            <i class="fas fa-calendar-alt"></i> {{ $announcement->starts_at->format('d M Y') }}
                        </small>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center">
            <a href="{{ route('announcements.index') }}" class="btn btn-primary">
                Lihat Semua Pengumuman <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Berita Terbaru -->
@if($news->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="mb-5 text-center"><i class="fas fa-newspaper"></i> Berita Terbaru</h2>
        <div class="row">
            @foreach($news as $item)
            <div class="col-md-6 mb-4">
                <div class="card h-100 border-0">
                    @if($item->featured_image)
                        <img src="{{ asset('storage/' . $item->featured_image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 200px; object-fit: cover;">
                    @else
                        <div class="bg-light" style="height: 200px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                            <i class="fas fa-image" style="font-size: 3rem; color: rgba(0,0,0,0.1);"></i>
                        </div>
                    @endif
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $item->title }}</h5>
                        <p class="card-text text-muted">{{ Str::limit(strip_tags($item->content), 100) }}</p>
                        <small class="text-muted mb-3">
                            <i class="fas fa-calendar-alt"></i> {{ $item->published_at->format('d M Y') }}
                        </small>
                        <a href="{{ route('news.show', $item) }}" class="btn btn-sm btn-primary mt-auto">
                            Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center">
            <a href="{{ route('news.index') }}" class="btn btn-primary">
                Lihat Semua Berita <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Galeri -->
@if($galleries->count() > 0)
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="mb-5 text-center"><i class="fas fa-images"></i> Galeri Kegiatan</h2>
        <div class="row">
            @foreach($galleries->take(6) as $gallery)
            <div class="col-md-4 mb-4">
                <div class="card overflow-hidden border-0" style="height: 250px; cursor: pointer;" data-bs-toggle="modal" data-bs-target="#galleryModal{{ $gallery->id }}">
                    <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 100%; object-fit: cover; transition: transform 0.4s ease;">
                    <div class="card-img-overlay d-flex align-items-end" style="background: linear-gradient(to top, rgba(0,0,0,0.6), transparent);">
                        <div class="text-white">
                            <h6 class="card-title text-white">{{ $gallery->title }}</h6>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center">
            <a href="{{ route('gallery.index') }}" class="btn btn-primary">
                Lihat Galeri Lengkap <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Tim Guru -->
@if($staff->count() > 0)
<section class="py-5">
    <div class="container">
        <h2 class="mb-5 text-center"><i class="fas fa-chalkboard-user"></i> Tim Guru Kami</h2>
        <div class="row">
            @foreach($staff as $person)
            <div class="col-md-4 mb-4">
                <div class="card text-center border-0">
                    @if($person->photo)
                        <img src="{{ asset('storage/' . $person->photo) }}" class="card-img-top" alt="{{ $person->name }}" style="height: 250px; object-fit: cover;">
                    @else
                        <div class="bg-light" style="height: 250px; display: flex; align-items: center; justify-content: center; background: linear-gradient(135deg, #e3f2fd 0%, #f5f5f5 100%);">
                            <i class="fas fa-user-circle" style="font-size: 4rem; color: rgba(0,0,0,0.1);"></i>
                        </div>
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $person->name }}</h5>
                        <p class="card-text text-muted" style="color: #1a5f7a !important; font-weight: 600;">{{ $person->position }}</p>
                        @if($person->email)
                            <small class="text-muted"><i class="fas fa-envelope"></i> {{ $person->email }}</small>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center">
            <a href="{{ route('profile.staff') }}" class="btn btn-primary">
                Lihat Semua Guru <i class="fas fa-arrow-right"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- CTA Section -->
<section class="py-5" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); color: white;">
    <div class="container text-center">
        <h2 class="mb-4" style="font-size: 2.2rem; font-weight: 800;">Bergabunglah Bersama Kami</h2>
        <p class="lead mb-4">Mulai perjalanan pendidikan yang berkualitas hari ini</p>
        <a href="{{ route('registration.form') }}" class="btn btn-light btn-lg me-2">
            <i class="fas fa-pen-fancy"></i> Daftar Sekarang
        </a>
        <a href="{{ route('contact.form') }}" class="btn btn-outline-light btn-lg">
            <i class="fas fa-phone"></i> Hubungi Kami
        </a>
    </div>
</section>

@endsection
