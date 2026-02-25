@extends('layouts.app')

@section('title', 'Tentang Kami')

@section('content')
<div class="container py-5">
    <h1 class="mb-4"><i class="fas fa-school"></i> Tentang <span style="color: #1a5f7a;">{{ $school->name }}</span></h1>
    
    <div class="row">
        <div class="col-md-8">
            <div class="card border-0 mb-4" style="box-shadow: var(--soft-shadow);">
                <div class="card-body">
                    <h4 class="card-title" style="color: #1a5f7a; border-bottom: 3px solid #1a5f7a; padding-bottom: 10px;">
                        <i class="fas fa-building"></i> Profil Sekolah
                    </h4>
                    <div style="line-height: 2; margin-top: 20px;">
                        <p><strong style="color: #2c3e50;">Nama:</strong> {{ $school->name }}</p>
                        <p><strong style="color: #2c3e50;">NPSN:</strong> {{ $school->npsn }}</p>
                        <p><strong style="color: #2c3e50;">Kepala Sekolah:</strong> {{ $school->principal_name }}</p>
                        <p><strong style="color: #2c3e50;">Tahun Berdiri:</strong> {{ $school->founded_year }}</p>
                        <p><strong style="color: #2c3e50;">Akreditasi:</strong> <span class="badge" style="background: linear-gradient(135deg, #27ae60 0%, #229954 100%); color: white; padding: 8px 14px; font-size: 0.9rem;">{{ $school->accreditation }}</span></p>
                        <p><strong style="color: #2c3e50;">Alamat:</strong> {{ $school->address }}, {{ $school->city }}, {{ $school->province }} {{ $school->postal_code }}</p>
                    </div>
                </div>
            </div>

            <div class="card border-0 mb-4" style="box-shadow: var(--soft-shadow);">
                <div class="card-body">
                    <h4 class="card-title" style="color: #1a5f7a; border-bottom: 3px solid #ffffff; padding-bottom: 10px;">
                        <i class="fas fa-file-alt"></i> Deskripsi
                    </h4>
                    <p style="line-height: 1.8; margin-top: 15px;">{{ $school->description }}</p>
                </div>
            </div>

            <div class="card border-0 mb-4" style="box-shadow: var(--soft-shadow);">
                <div class="card-body">
                    <h4 class="card-title" style="color: #2c5aa0; border-bottom: 3px solid #2c5aa0; padding-bottom: 10px;">
                        <i class="fas fa-star"></i> Visi
                    </h4>
                    <blockquote class="blockquote" style="border-left: 4px solid #2c5aa0; padding-left: 15px; margin-top: 15px;">
                        <p class="mb-0" style="font-size: 1.05rem; line-height: 1.8;">{{ $school->vision }}</p>
                    </blockquote>
                </div>
            </div>

            <div class="card border-0 mb-4" style="box-shadow: var(--soft-shadow);">
                <div class="card-body">
                    <h4 class="card-title" style="color: #1a5f7a; border-bottom: 3px solid #ffffff; padding-bottom: 10px;">
                        <i class="fas fa-bullseye"></i> Misi
                    </h4>
                    <blockquote class="blockquote" style="border-left: 4px solid #d32f2f; padding-left: 15px; margin-top: 15px;">
                        <p class="mb-0" style="font-size: 1.05rem; line-height: 1.8;">{{ $school->mission }}</p>
                    </blockquote>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            @if($school->logo)
                <div class="card border-0 mb-4" style="box-shadow: var(--soft-shadow);">
                    <img src="{{ asset('storage/' . $school->logo) }}" class="card-img-top" alt="{{ $school->name }}" style="border-radius: 8px;">
                </div>
            @endif

            <div class="card border-0" style="box-shadow: var(--soft-shadow);">
                <div class="card-body">
                    <h5 class="card-title" style="color: #1a5f7a; border-bottom: 2px solid #ffffff; padding-bottom: 10px;">
                        <i class="fas fa-phone-alt"></i> Hubungi Kami
                    </h5>
                    <div style="margin-top: 15px;">
                        <p style="margin-bottom: 15px;">
                            <i class="fas fa-phone" style="color: #1a5f7a; width: 25px;"></i>
                            <strong style="color: #2c3e50;">Telepon:</strong><br>
                            <span style="margin-left: 30px; color: #7f8c8d;">{{ $school->phone }}</span>
                        </p>
                        <p style="margin-bottom: 15px;">
                            <i class="fas fa-envelope" style="color: #2c5aa0; width: 25px;"></i>
                            <strong style="color: #2c3e50;">Email:</strong><br>
                            <span style="margin-left: 30px;"><a href="mailto:{{ $school->email }}" style="color: #7f8c8d; text-decoration: none;">{{ $school->email }}</a></span>
                        </p>
                        @if($school->website)
                            <p>
                                <i class="fas fa-globe" style="color: #d32f2f; width: 25px;"></i>
                                <strong style="color: #2c3e50;">Website:</strong><br>
                                <span style="margin-left: 30px; color: #7f8c8d;">{{ $school->website }}</span>
                            </p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5">
        <a href="{{ route('home') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
