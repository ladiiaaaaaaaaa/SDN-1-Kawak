@extends('layouts.app')

@section('title', 'Kalender Akademik')

@section('content')
<div class="container py-5">
    <h1 class="mb-5" style="color: #1a5f7a;"><i class="fas fa-calendar-alt"></i> Kalender Akademik {{ request('year', date('Y')) }}</h1>

    <div class="row">
        <div class="col-md-3 mb-4">
            <div class="card border-0" style="box-shadow: 0 8px 24px rgba(26, 95, 122, 0.15);">
                <div class="card-header" style="background-color: #2c5aa0; border: none;">
                    <h5 class="mb-0 text-white"><i class="fas fa-filter"></i> Pilih Tahun</h5>
                </div>
                <div class="card-body">
                    <form method="GET" action="{{ route('announcements.calendar') }}">
                        <select name="year" class="form-select" onchange="this.form.submit()">
                            <option value="2025/2026" @if(request('year') == '2025/2026') selected @endif>2025/2026</option>
                            <option value="2026/2027" @if(request('year') == '2026/2027') selected @endif>2026/2027</option>
                        </select>
                    </form>
                </div>
            </div>
        </div>

        <div class="col-md-9">
            @forelse($events as $event)
            <div class="card mb-3 border-0" style="box-shadow: 0 4px 12px rgba(26, 95, 122, 0.1); transition: transform 0.3s ease;" onmouseover="this.style.transform='translateX(5px)'" onmouseout="this.style.transform='translateX(0)'">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col-auto">
                            <div class="text-center" style="background: linear-gradient(135deg, #e3f2fd 0%, #f0f4ff 100%); padding: 15px 20px; border-radius: 8px; width: 80px; border-left: 4px solid #2c5aa0;">
                                <div style="font-size: 1.5rem; font-weight: 700; color: #2c5aa0;">
                                    {{ $event->date->format('d') }}
                                </div>
                                <small style="color: #1a5f7a;">{{ $event->date->format('M Y') }}</small>
                            </div>
                        </div>
                        <div class="col">
                            <h5 class="card-title mb-1" style="color: #1a5f7a;">{{ $event->title }}</h5>
                            <span class="badge" style="background-color: #d32f2f;">{{ ucfirst(str_replace('_', ' ', $event->type)) }}</span>
                            @if($event->description)
                                <p class="card-text text-muted mt-2 small">{{ $event->description }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
            @empty
            <div class="alert alert-info border-0" style="background-color: #e3f2fd; border-left: 4px solid #2c5aa0 !important; color: #1565c0;">
                <i class="fas fa-calendar-check"></i> Tidak ada event untuk tahun akademik yang dipilih.
            </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
