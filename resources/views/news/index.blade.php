@extends('layouts.app')

@section('title', 'Berita')

@section('content')
<div class="container py-5">
    <h1 class="mb-5" style="color: #1a5f7a;"><i class="fas fa-newspaper"></i> Berita Sekolah</h1>

    <div class="row">
        <div class="col-md-8">
            @forelse($news as $item)
            <div class="card border-0 mb-4" style="box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(26, 95, 122, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(26, 95, 122, 0.1)'">
                @if($item->featured_image)
                    <img src="{{ asset('storage/' . $item->featured_image) }}" class="card-img-top" alt="{{ $item->title }}" style="height: 300px; object-fit: cover; border-radius: 0.25rem 0.25rem 0 0;">
                @endif
                <div class="card-body">
                    <h5 class="card-title" style="color: #2c5aa0;">{{ $item->title }}</h5>
                    <small class="text-muted">
                        <i class="fas fa-calendar-alt" style="color: #d32f2f;"></i> {{ $item->published_at->format('d F Y') }}
                        @if($item->staff)
                            | <i class="fas fa-user" style="color: #1a5f7a;"></i> {{ $item->staff->name }}
                        @endif
                    </small>
                    <p class="card-text mt-3">{{ Str::limit(strip_tags($item->content), 200) }}</p>
                    <a href="{{ route('news.show', $item) }}" class="btn btn-sm" style="background-color: #1a5f7a; color: white; border: none;">
                        Baca Selengkapnya <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>
            @empty
            <div class="alert alert-info border-0" style="background-color: #e3f2fd; border-left: 4px solid #2c5aa0 !important; color: #1565c0;">
                <i class="fas fa-info-circle"></i> Belum ada berita.
            </div>
            @endforelse

            <!-- Pagination -->
            <div class="d-flex justify-content-center">
                {{ $news->links('pagination::bootstrap-5') }}
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 mb-4 sticky-top" style="top: 20px; box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-search"></i> Pencarian Berita</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('news.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" class="form-control" name="search" placeholder="Cari berita..." style="border-color: #d0d0d0;">
                            <button class="btn btn-primary" type="submit" style="background-color: #2c5aa0; border: none;">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
