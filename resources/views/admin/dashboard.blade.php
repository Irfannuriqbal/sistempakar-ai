@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
<div class="row mb-4">
    <div class="col-md-3">
        <div class="stat-card">
            <h3>{{ $totalUsers }}</h3>
            <p class="text-muted">US Total User</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3>{{ $totalDiagnosa }}</h3>
            <p class="text-muted">DG Total Diagnosa</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3>{{ $totalGejala }}</h3>
            <p class="text-muted">GJ Total Gejala</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card">
            <h3>{{ $totalKerusakan }}</h3>
            <p class="text-muted">KR Total Kerusakan</p>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h5 class="mb-0">Menu Kelola Basis Pengetahuan</h5>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-3 mb-3">
                <a href="/admin/gejala" class="btn btn-primary w-100 btn-lg">
                    <div>GJ Gejala</div>
                    <small>Kelola Gejala</small>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="/admin/kerusakan" class="btn btn-warning w-100 btn-lg" style="color: white;">
                    <div>KR Kerusakan</div>
                    <small>Kelola Kerusakan</small>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="/admin/rule" class="btn btn-success w-100 btn-lg">
                    <div>RL Rule</div>
                    <small>Kelola Rule</small>
                </a>
            </div>
            <div class="col-md-3 mb-3">
                <a href="/admin/user" class="btn btn-info w-100 btn-lg" style="color: white;">
                    <div>US User</div>
                    <small>Kelola User</small>
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

