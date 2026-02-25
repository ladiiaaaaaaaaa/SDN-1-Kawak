@extends('layouts.app')

@section('title', 'Hubungi Kami')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <h1 class="mb-4" style="color: #1a5f7a;"><i class="fas fa-envelope"></i> Hubungi Kami</h1>

            @if ($errors->any())
            <div class="alert alert-danger border-0" style="border-left: 4px solid #c62828 !important;">
                <strong><i class="fas fa-exclamation-circle"></i> Mohon perbaiki kesalahan berikut:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            @if (session('success'))
            <div class="alert alert-success alert-dismissible fade show border-0" style="border-left: 4px solid #27ae60 !important;" role="alert">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
            @endif

            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-paper-plane"></i> Form Hubungi Kami</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('contact.submit') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label fw-600">Nama Lengkap <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('name') is-invalid @enderror" 
                                   id="name" name="name" value="{{ old('name') }}" required>
                            @error('name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label fw-600">Email <span class="text-danger">*</span></label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" 
                                   id="email" name="email" value="{{ old('email') }}" required>
                            @error('email')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="phone" class="form-label fw-600">Nomor Telepon <span class="text-danger">*</span></label>
                            <input type="tel" class="form-control @error('phone') is-invalid @enderror" 
                                   id="phone" name="phone" value="{{ old('phone') }}" required>
                            @error('phone')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="subject" class="form-label fw-600">Subjek <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('subject') is-invalid @enderror" 
                                   id="subject" name="subject" value="{{ old('subject') }}" required>
                            @error('subject')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="message" class="form-label fw-600">Pesan <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('message') is-invalid @enderror" 
                                      id="message" name="message" rows="5" required>{{ old('message') }}</textarea>
                            @error('message')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <button type="submit" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-paper-plane"></i> Kirim Pesan
                        </button>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card border-0 mb-4" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, #2c5aa0 0%, #1a5f7a 100%); border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-phone"></i> Informasi Kontak</h5>
                </div>
                <div class="card-body">
                    <p>
                        <i class="fas fa-phone" style="color: #d32f2f; width: 25px;"></i> <strong>Telepon:</strong><br>
                        (0274) 123-4567
                    </p>
                    <p>
                        <i class="fas fa-envelope" style="color: #2c5aa0; width: 25px;"></i> <strong>Email:</strong><br>
                        <a href="mailto:sekolah@example.com" style="color: #1a5f7a;">sekolah@example.com</a>
                    </p>
                    <p>
                        <i class="fas fa-map-marker-alt" style="color: #27ae60; width: 25px;"></i> <strong>Alamat:</strong><br>
                        Jl. Sekolah No. 123<br>
                        Yogyakarta 55000
                    </p>
                </div>
            </div>

            <div class="card border-0 mb-4" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background-color: #2c5aa0; border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-clock"></i> Jam Kerja</h5>
                </div>
                <div class="card-body">
                    <p>
                        <strong style="color: #1a5f7a;">Senin - Jumat:</strong><br>
                        07:00 - 16:00
                    </p>
                    <p>
                        <strong style="color: #2c5aa0;">Sabtu:</strong><br>
                        07:00 - 12:00
                    </p>
                    <p>
                        <strong style="color: #d32f2f;">Minggu & Hari Libur:</strong><br>
                        Tutup
                    </p>
                </div>
            </div>

            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background-color: #1a5f7a; border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-share-alt"></i> Ikuti Kami</h5>
                </div>
                <div class="card-body">
                    <div>
                        <a href="#" class="btn btn-outline-primary btn-sm me-2 mb-2"><i class="fab fa-facebook"></i> Facebook</a><br>
                        <a href="#" class="btn btn-outline-info btn-sm me-2 mb-2"><i class="fab fa-instagram"></i> Instagram</a><br>
                        <a href="#" class="btn btn-outline-success btn-sm"><i class="fab fa-whatsapp"></i> WhatsApp</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
