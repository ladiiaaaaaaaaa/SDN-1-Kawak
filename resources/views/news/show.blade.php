@extends('layouts.app')

@section('title', $news->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            @if($news->featured_image)
                <img src="{{ asset('storage/' . $news->featured_image) }}" class="img-fluid rounded mb-4" alt="{{ $news->title }}" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.2);">
            @endif

            <article>
                <h1 style="color: #1a5f7a; margin-bottom: 20px;">{{ $news->title }}</h1>
                <div class="text-muted mb-4" style="border-bottom: 2px solid #ffffff; padding-bottom: 15px;">
                    <i class="fas fa-calendar-alt" style="color: #d32f2f;"></i> {{ $news->published_at->format('d F Y') }}
                    @if($news->staff)
                        | <i class="fas fa-user" style="color: #2c5aa0;"></i> {{ $news->staff->name }}
                    @endif
                </div>

                <div class="lead" style="color: #2c3e50; line-height: 1.8; font-size: 16px;">
                    {!! $news->content !!}
                </div>
            </article>

            <hr style="border-top: 2px solid #e0e0e0; margin: 40px 0;">

            <div class="mt-5">
                <a href="{{ route('news.index') }}" class="btn btn-outline-primary">
                    <i class="fas fa-arrow-left"></i> Kembali ke Berita
                </a>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background-color: #2c5aa0; border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-newspaper"></i> Berita Terkait</h5>
                </div>
                <div class="card-body">
                    @forelse($relatedNews as $item)
                    <div class="mb-3" style="border-left: 3px solid #1a5f7a; padding-left: 15px;">
                        <h6 class="mb-2">
                            <a href="{{ route('news.show', $item) }}" class="text-decoration-none" style="color: #2c5aa0;">
                                {{ Str::limit($item->title, 50) }}
                            </a>
                        </h6>
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i> {{ $item->published_at->format('d M Y') }}
                        </small>
                    </div>
                    @empty
                    <p class="text-muted">Tidak ada berita terkait.</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
