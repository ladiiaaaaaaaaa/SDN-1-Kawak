@extends('layouts.app')

@section('title', 'Prestasi')

@section('content')
<div class="container py-5">
    <h1 class="mb-5 text-center" style="color: #1a5f7a;"><i class="fas fa-trophy"></i> Prestasi {{ $school->name }}</h1>

    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-body text-center p-5">
                    <i class="fas fa-star" style="font-size: 4rem; color: #d32f2f;"></i>
                    <h4 class="mt-3" style="color: #1a5f7a;">Pencapaian Luar Biasa</h4>
                    <p class="text-muted">Sekolah kami terus berprestasi dalam berbagai bidang akademik dan non-akademik.</p>
                    <p class="text-muted">Kami bangga dengan pencapaian siswa-siswi kami yang luar biasa.</p>
                    
                    <div class="mt-5 text-start">
                        <h5 style="color: #2c5aa0; border-bottom: 2px solid #ffffff; padding-bottom: 10px;">Penghargaan Terbaru:</h5>
                        <ul class="list-group list-group-flush">
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="border-left: 3px solid #27ae60;">
                                <span><i class="fas fa-check" style="color: #27ae60; margin-right: 10px;"></i>Akreditasi A</span>
                                <span class="badge" style="background-color: #27ae60;">2025</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="border-left: 3px solid #2c5aa0;">
                                <span><i class="fas fa-medal" style="color: #2c5aa0; margin-right: 10px;"></i>Juara Umum OSN Tingkat Kabupaten</span>
                                <span class="badge" style="background-color: #2c5aa0;">2024</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="border-left: 3px solid #d32f2f;">
                                <span><i class="fas fa-leaf" style="color: #27ae60; margin-right: 10px;"></i>Penghargaan Sekolah Ramah Lingkungan</span>
                                <span class="badge" style="background-color: #d32f2f;">2024</span>
                            </li>
                            <li class="list-group-item d-flex justify-content-between align-items-center" style="border-left: 3px solid #1a5f7a;">
                                <span><i class="fas fa-heart" style="color: #1a5f7a; margin-right: 10px;"></i>Sekolah Sehat Nasional</span>
                                <span class="badge" style="background-color: #1a5f7a;">2023</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="mt-5 text-center">
        <a href="{{ route('home') }}" class="btn btn-outline-primary">
            <i class="fas fa-arrow-left"></i> Kembali ke Beranda
        </a>
    </div>
</div>
@endsection
