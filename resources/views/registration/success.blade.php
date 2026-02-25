@extends('layouts.app')

@section('title', 'Pendaftaran Berhasil')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-md-6 offset-md-3 text-center">
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-body p-5">
                    <div style="font-size: 4rem; color: #27ae60; margin-bottom: 20px; animation: scaleIn 0.6s ease-out;">
                        <i class="fas fa-check-circle"></i>
                    </div>
                    <h2 class="mt-4 mb-3" style="color: #1a5f7a;">Terima Kasih!</h2>
                    <p class="lead text-muted">Pendaftaran Anda telah berhasil diterima.</p>
                    
                    <div class="alert alert-info border-0 mt-4" style="background-color: #e3f2fd; color: #1565c0; border-left: 4px solid #2c5aa0;">
                        <strong><i class="fas fa-info-circle"></i> Informasi Penting:</strong><br>
                        Tim kami akan segera menghubungi Anda melalui nomor WhatsApp atau email yang Anda berikan untuk verifikasi data dan proses selanjutnya.
                    </div>

                    <div class="mt-5 text-start">
                        <h5 style="color: #2c5aa0;">Langkah Selanjutnya:</h5>
                        <ol class="text-muted">
                            <li>Menunggu konfirmasi dari sekolah</li>
                            <li>Verifikasi data pendaftaran</li>
                            <li>Tes penerimaan siswa baru (jika diperlukan)</li>
                            <li>Pengumuman hasil seleksi</li>
                            <li>Daftar ulang dan pembayaran biaya pendaftaran</li>
                        </ol>
                    </div>

                    <div class="mt-5">
                        <a href="{{ route('home') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-home"></i> Kembali ke Beranda
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    @keyframes scaleIn {
        from {
            transform: scale(0);
            opacity: 0;
        }
        to {
            transform: scale(1);
            opacity: 1;
        }
    }
</style>
@endsection
