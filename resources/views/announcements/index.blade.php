@extends('layouts.app')

@section('title', 'Pengumuman')

@section('content')
<div class="container py-5">
    <h1 class="mb-5" style="color: #1a5f7a;"><i class="fas fa-bullhorn"></i> Pengumuman</h1>

    <div class="row">
        <div class="col-md-8">
            @forelse($announcements as $announcement)
            <div class="card mb-4 border-0" style="border-left: 4px solid 
                @if($announcement->category === 'academic') #2c5aa0
                @elseif($announcement->category === 'event') #d32f2f
                @elseif($announcement->category === 'holiday') #27ae60
                @else #7f8c8d
                @endif !important; box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                <div class="card-body">
                    <div class="mb-2">
                        <span class="badge" style="background-color: 
                            @if($announcement->category === 'academic') #2c5aa0
                            @elseif($announcement->category === 'event') #d32f2f
                            @elseif($announcement->category === 'holiday') #27ae60
                            @else #7f8c8d
                            @endif">
                            {{ ucfirst(str_replace('_', ' ', $announcement->category)) }}
                        </span>
                    </div>
                    <h5 class="card-title" style="color: #1a5f7a;">{{ $announcement->title }}</h5>
                    <p class="card-text text-muted">{{ Str::limit($announcement->content, 300) }}</p>
                    <small class="text-muted">
                        <i class="fas fa-calendar" style="color: #d32f2f;"></i> {{ $announcement->starts_at->format('d F Y') }}
                        @if($announcement->ends_at)
                            - {{ $announcement->ends_at->format('d F Y') }}
                        @endif
                    </small>
                    @if(strlen($announcement->content) > 300)
                        <br>
                        <a href="#" class="btn btn-sm mt-2" style="color: #2c5aa0; background: none; border: none; padding-left: 0;" data-bs-toggle="modal" data-bs-target="#announcementModal{{ $announcement->id }}">
                            Baca selengkapnya <i class="fas fa-arrow-right"></i>
                        </a>
                    @endif
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="announcementModal{{ $announcement->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0" style="box-shadow: 0 8px 32px rgba(26, 95, 122, 0.2);">
                        <div class="modal-header" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); border: none;">
                            <h5 class="modal-title text-white">{{ $announcement->title }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
                        </div>
                        <div class="modal-body">
                            {{ $announcement->content }}
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info border-0" style="background-color: #e3f2fd; border-left: 4px solid #2c5aa0 !important; color: #1565c0;">
                <i class="fas fa-info-circle"></i> Tidak ada pengumuman saat ini.
            </div>
            @endforelse

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $announcements->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 mb-4" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background-color: #2c5aa0; border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-tag"></i> Kategori</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item border-0" style="border-left: 3px solid #2c5aa0 !important; padding-left: 15px;">
                            <a href="#" class="text-decoration-none" style="color: #1a5f7a;"><i class="fas fa-book"></i> Akademik</a>
                        </li>
                        <li class="list-group-item border-0" style="border-left: 3px solid #d32f2f !important; padding-left: 15px;">
                            <a href="#" class="text-decoration-none" style="color: #d32f2f;"><i class="fas fa-calendar-check"></i> Acara/Event</a>
                        </li>
                        <li class="list-group-item border-0" style="border-left: 3px solid #27ae60 !important; padding-left: 15px;">
                            <a href="#" class="text-decoration-none" style="color: #27ae60;"><i class="fas fa-holiday"></i> Libur</a>
                        </li>
                    </ul>
                </div>
            </div>
            
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-calendar-alt"></i> Kalender Akademik</h5>
                </div>
                <div class="card-body">
                    <p class="text-muted small">Lihat jadwal lengkap acara dan kegiatan sekolah.</p>
                    <a href="{{ route('announcements.calendar') }}" class="btn btn-sm w-100" style="background-color: #1a5f7a; color: white; border: none;">
                        Lihat Kalender
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
