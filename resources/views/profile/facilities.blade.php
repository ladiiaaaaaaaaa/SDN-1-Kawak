@extends('layouts.app')

@section('title', 'Fasilitas')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center" style="color: #1a5f7a;"><i class="fas fa-building"></i> Fasilitas {{ $school->name }}</h1>

    <div class="row">
        @forelse($galleries as $gallery)
        <div class="col-md-4 mb-4">
            <div class="card overflow-hidden h-100 border-0" style="box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(26, 95, 122, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(26, 95, 122, 0.1)'">
                <img src="{{ asset('storage/' . $gallery->image) }}" class="card-img-top" alt="{{ $gallery->title }}" style="height: 250px; object-fit: cover;">
                <div class="card-body d-flex flex-column" style="border-top: 3px solid #2c5aa0;">
                    <h5 class="card-title" style="color: #1a5f7a;">{{ $gallery->title }}</h5>
                    @if($gallery->description)
                        <p class="card-text text-muted">{{ $gallery->description }}</p>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada data fasilitas.</p>
        </div>
        @endforelse
    </div>

    <div class="mt-5">
        <a href="{{ route('home') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
