@extends('layouts.app')

@section('title', 'Galeri')

@section('content')
<div class="container py-5">
    <h1 class="mb-5" style="color: #1a5f7a;"><i class="fas fa-images"></i> Galeri Sekolah</h1>

    <div class="row mb-4">
        <div class="col-md-12">
            <div class="btn-group" role="group">
                <a href="{{ route('gallery.index') }}" class="btn btn-outline-primary @if(!request('category')) active @endif" style="--bs-btn-active-bg: #1a5f7a; --bs-btn-active-border-color: #1a5f7a; border-color: #2c5aa0; color: #2c5aa0;">
                    Semua
                </a>
                @foreach($categories as $cat)
                <a href="{{ route('gallery.index', ['category' => $cat]) }}" 
                   class="btn btn-outline-primary @if(request('category') == $cat) active @endif" style="--bs-btn-active-bg: #1a5f7a; --bs-btn-active-border-color: #1a5f7a; border-color: #2c5aa0; color: #2c5aa0;">
                    {{ ucfirst(str_replace('_', ' ', $cat)) }}
                </a>
                @endforeach
            </div>
        </div>
    </div>

    <div class="row">
        @forelse($galleries as $gallery)
        <div class="col-md-4 mb-4">
            <div class="card h-100 cursor-pointer border-0" style="box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden;" data-bs-toggle="modal" data-bs-target="#galleryModal{{ $gallery->id }}" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(26, 95, 122, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(26, 95, 122, 0.1)'">
                <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 250px; object-fit: cover;">
                <div class="card-body">
                    <h5 class="card-title" style="color: #1a5f7a;">{{ $gallery->title }}</h5>
                    @if($gallery->description)
                        <p class="card-text text-muted small">{{ Str::limit($gallery->description, 100) }}</p>
                    @endif
                </div>
            </div>

            <!-- Modal -->
            <div class="modal fade" id="galleryModal{{ $gallery->id }}" tabindex="-1">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content border-0" style="box-shadow: 0 8px 32px rgba(26, 95, 122, 0.2);">
                        <button type="button" class="btn-close position-absolute top-0 end-0 m-2 btn-close-white" data-bs-dismiss="modal" style="z-index: 10;"></button>
                        <img src="{{ asset('storage/' . $gallery->image) }}" class="w-100" alt="{{ $gallery->title }}">
                        <div class="modal-body" style="border-top: 3px solid #1a5f7a;">
                            <h5 class="modal-title" style="color: #1a5f7a;">{{ $gallery->title }}</h5>
                            @if($gallery->description)
                                <p class="text-muted">{{ $gallery->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada galeri.</p>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($galleries->hasPages())
    <div class="d-flex justify-content-center mt-5">
        {{ $galleries->links('pagination::bootstrap-5') }}
    </div>
    @endif
</div>

<style>
    .cursor-pointer {
        cursor: pointer;
    }
</style>
@endsection
