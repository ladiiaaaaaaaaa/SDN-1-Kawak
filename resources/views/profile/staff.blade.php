@extends('layouts.app')

@section('title', 'Tim Guru')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center" style="color: #1a5f7a;"><i class="fas fa-users"></i> Tim Guru & Staff {{ $school->name }}</h1>

    <div class="row">
        @forelse($staff as $person)
        <div class="col-md-4 mb-4">
            <div class="card text-center h-100 border-0" style="box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease, box-shadow 0.3s ease; overflow: hidden;" onmouseover="this.style.transform='translateY(-5px)'; this.style.boxShadow='0 8px 24px rgba(26, 95, 122, 0.2)'" onmouseout="this.style.transform='translateY(0)'; this.style.boxShadow='0 4px 12px rgba(26, 95, 122, 0.1)'">
                @if($person->photo)
                    <img src="{{ asset('storage/' . $person->photo) }}" class="card-img-top" alt="{{ $person->name }}" style="height: 300px; object-fit: cover;">
                @else
                    <div class="bg-light" style="height: 300px; display: flex; align-items: center; justify-content: center;">
                        <i class="fas fa-user-circle" style="font-size: 5rem; color: #d0d0d0; color: #1a5f7a;"></i>
                    </div>
                @endif
                <div class="card-body d-flex flex-column" style="border-top: 3px solid #1a5f7a;">
                    <h5 class="card-title" style="color: #1a5f7a;">{{ $person->name }}</h5>
                    <p class="card-text fw-bold" style="color: #2c5aa0;">{{ $person->position }}</p>
                    @if($person->bio)
                        <p class="card-text text-muted small">{{ $person->bio }}</p>
                    @endif
                    @if($person->nip)
                        <small class="text-muted">NIP: {{ $person->nip }}</small>
                    @endif
                </div>
                <div class="card-footer bg-white border-0">
                    @if($person->email)
                        <a href="mailto:{{ $person->email }}" class="btn btn-sm" style="color: #2c5aa0; border-color: #2c5aa0;">
                            <i class="fas fa-envelope"></i> Email
                        </a>
                    @endif
                    @if($person->phone)
                        <a href="tel:{{ $person->phone }}" class="btn btn-sm" style="color: #d32f2f; border-color: #d32f2f;">
                            <i class="fas fa-phone"></i> Hubungi
                        </a>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-12 text-center">
            <p class="text-muted">Belum ada data guru.</p>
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
