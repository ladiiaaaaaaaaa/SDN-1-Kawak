@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-8 offset-md-2">
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background: linear-gradient(135deg, #1a5f7a 0%, #2c5aa0 100%); border: none;">
                    <h4 class="mb-0 text-white"><i class="fas fa-pen-alt"></i> Formulir Pendaftaran Siswa Baru</h4>
                </div>
                <div class="card-body p-4">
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

                    <form action="{{ route('registration.submit') }}" method="POST">
                        @csrf

                        <h5 class="mb-3 mt-4" style="color: #1a5f7a; border-bottom: 2px solid #ffffff; padding-bottom: 10px;">
                            <i class="fas fa-child"></i> Data Siswa
                        </h5>
                        
                        <div class="mb-3">
                            <label for="student_name" class="form-label fw-600">Nama Lengkap Siswa <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('student_name') is-invalid @enderror" 
                                   id="student_name" name="student_name" value="{{ old('student_name') }}" placeholder="Masukkan nama lengkap" required>
                            @error('student_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="student_gender" class="form-label fw-600">Jenis Kelamin <span class="text-danger">*</span></label>
                                <select class="form-select @error('student_gender') is-invalid @enderror" 
                                        id="student_gender" name="student_gender" required>
                                    <option value="">Pilih Jenis Kelamin</option>
                                    <option value="L" @if(old('student_gender') == 'L') selected @endif>Laki-laki</option>
                                    <option value="P" @if(old('student_gender') == 'P') selected @endif>Perempuan</option>
                                </select>
                                @error('student_gender')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="student_birth_date" class="form-label fw-600">Tanggal Lahir <span class="text-danger">*</span></label>
                                <input type="date" class="form-control @error('student_birth_date') is-invalid @enderror" 
                                       id="student_birth_date" name="student_birth_date" value="{{ old('student_birth_date') }}" required>
                                @error('student_birth_date')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="student_address" class="form-label fw-600">Alamat Lengkap <span class="text-danger">*</span></label>
                            <textarea class="form-control @error('student_address') is-invalid @enderror" 
                                      id="student_address" name="student_address" rows="3" placeholder="Masukkan alamat lengkap" required>{{ old('student_address') }}</textarea>
                            @error('student_address')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <hr style="border-color: #e0e0e0;">

                        <h5 class="mb-3" style="color: #2c5aa0; border-bottom: 2px solid #ffffff; padding-bottom: 10px;">
                            <i class="fas fa-user-tie"></i> Data Orang Tua / Wali
                        </h5>

                        <div class="mb-3">
                            <label for="parent_name" class="form-label fw-600">Nama Orang Tua / Wali <span class="text-danger">*</span></label>
                            <input type="text" class="form-control @error('parent_name') is-invalid @enderror" 
                                   id="parent_name" name="parent_name" value="{{ old('parent_name') }}" placeholder="Masukkan nama orang tua" required>
                            @error('parent_name')
                                <span class="invalid-feedback">{{ $message }}</span>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label for="parent_phone" class="form-label fw-600">Nomor WhatsApp <span class="text-danger">*</span></label>
                                <input type="tel" class="form-control @error('parent_phone') is-invalid @enderror" 
                                       id="parent_phone" name="parent_phone" value="{{ old('parent_phone') }}" placeholder="08xx-xxxx-xxxx" required>
                                @error('parent_phone')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>

                            <div class="col-md-6 mb-3">
                                <label for="parent_email" class="form-label fw-600">Email <span class="text-danger">*</span></label>
                                <input type="email" class="form-control @error('parent_email') is-invalid @enderror" 
                                       id="parent_email" name="parent_email" value="{{ old('parent_email') }}" placeholder="email@example.com" required>
                                @error('parent_email')
                                    <span class="invalid-feedback">{{ $message }}</span>
                                @enderror
                            </div>
                        </div>

                        <div class="mt-5">
                            <button type="submit" class="btn btn-primary btn-lg w-100">
                                <i class="fas fa-check-circle"></i> Kirim Pendaftaran
                            </button>
                        </div>
                    </form>

                    <div class="mt-3 text-center">
                        <p class="text-muted small"><span class="text-danger">*</span> = Wajib diisi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
