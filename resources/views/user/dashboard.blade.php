@extends('layouts.app')

@section('title', 'User Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-6">
        <div class="stat-card">
            <h3>{{ $totalDiagnosa }}</h3>
            <p class="text-muted">📋 Total Diagnosa</p>
        </div>
    </div>
    <div class="col-md-6">
        <div class="stat-card">
            <h3>{{ $hasilTerakhir?->kerusakan?->nama ?? 'Belum ada' }}</h3>
            <p class="text-muted">🔧 Hasil Diagnosa Terakhir</p>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">🆕 Mulai Diagnosa Baru</h5>
            </div>
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">Diagnosis masalah laptop Anda dengan sistem pakar kami</p>
                <a href="/user/diagnosa" class="btn btn-primary btn-lg">Mulai Sekarang</a>
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">📚 Lihat Riwayat</h5>
            </div>
            <div class="card-body text-center py-5">
                <p class="text-muted mb-3">Lihat hasil diagnosis sebelumnya</p>
                <a href="/user/riwayat" class="btn btn-primary btn-lg">Lihat Riwayat</a>
            </div>
        </div>
    </div>
</div>

@if($hasilTerakhir)
    <div class="card mt-4">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0">🕐 Diagnosa Terakhir Anda</h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <strong>Tanggal:</strong> {{ $hasilTerakhir->created_at->format('d/m/Y H:i') }}
                </div>
                <div class="col-md-6">
                    <strong>Hasil:</strong>
                    @if($hasilTerakhir->kerusakan)
                        <span class="badge bg-success">{{ $hasilTerakhir->kerusakan->nama }}</span>
                    @else
                        <span class="badge bg-warning">Tidak dapat dipastikan</span>
                    @endif
                </div>
            </div>
            <div class="mt-3">
                <a href="/user/hasil/{{ $hasilTerakhir->id }}" class="btn btn-sm btn-info text-white">Lihat Detail</a>
            </div>
        </div>
    </div>
@endif
@endsection
