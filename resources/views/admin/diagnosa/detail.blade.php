@extends('layouts.app')

@section('title', 'Detail Diagnosa - Sistem Pakar')

@section('content')
<div class="d-flex align-items-center mb-4">
    <a href="/admin/diagnosa" class="btn btn-sm me-3" style="background-color: #666666; color: white; border: none;">← Kembali</a>
    <div>
        <h2 class="mb-0" style="color: #1a1a1a; font-weight: 700;"><span style="display:inline-flex;width:30px;height:30px;align-items:center;justify-content:center;border-radius:7px;background:#1a1a1a;color:#fff;font-size:.62rem;font-weight:700;letter-spacing:.3px;margin-right:.45rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><rect x="5" y="4" width="14" height="16" rx="2"></rect><path d="M9 9h6"></path><path d="M9 13h6"></path></svg></span>Detail Diagnosa</h2>
        <small style="color: #666666;">ID: {{ $diagnosa->id }}</small>
    </div>
</div>

<div class="row">
    <div class="col-md-8">
        <div class="card mb-3" style="border: 1px solid #e0e0e0; border-radius: 8px;">
            <div class="card-header" style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                <h5 class="mb-0" style="color: #1a1a1a; font-weight: 600;">Informasi Diagnosa</h5>
            </div>
            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong style="color: #1a1a1a;">User:</strong> <span style="color: #666666;">{{ $diagnosa->user->name }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong style="color: #1a1a1a;">Email:</strong> <span style="color: #666666;">{{ $diagnosa->user->email }}</span>
                    </div>
                </div>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <strong style="color: #1a1a1a;">Tanggal Diagnosa:</strong> <span style="color: #666666;">{{ $diagnosa->created_at->format('d/m/Y H:i:s') }}</span>
                    </div>
                    <div class="col-md-6">
                        <strong style="color: #1a1a1a;">Hasil:</strong>
                        @if($diagnosa->kerusakan)
                            <span class="badge" style="background-color: #388e3c; color: white;">{{ $diagnosa->kerusakan->nama }}</span>
                        @else
                            <span class="badge" style="background-color: #ff9800; color: white;">Tidak dapat dipastikan</span>
                        @endif
                    </div>
                </div>

                @if($diagnosa->kerusakan)
                    <div class="alert mt-3 mb-0" style="background-color: #e3f2fd; border: 1px solid #90caf9; color: #1a1a1a; border-radius: 4px;">
                        <strong>Rekomendasi Perbaikan:</strong>
                        <p class="mb-0 mt-2">{{ $diagnosa->kerusakan->rekomendasi }}</p>
                    </div>
                @endif
            </div>
        </div>

        <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
            <div class="card-header" style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                <h5 class="mb-0" style="color: #1a1a1a; font-weight: 600;">✓ Gejala yang Dipilih ({{ count($details) }} gejala)</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                        <tr>
                            <th style="color: #1a1a1a; font-weight: 600;">Kode</th>
                            <th style="color: #1a1a1a; font-weight: 600;">Deskripsi</th>
                            <th style="color: #1a1a1a; font-weight: 600;">Pertanyaan</th>
                            <th style="width: 100px; color: #1a1a1a; font-weight: 600;">Jawaban</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $detail)
                            <tr style="background-color: @if($detail->jawaban) #e8f5e9 @else #ffebee @endif; border-bottom: 1px solid #e0e0e0;">
                                <td><strong style="color: #1a1a1a;">{{ $detail->gejala->kode }}</strong></td>
                                <td style="color: #666666;">{{ $detail->gejala->deskripsi }}</td>
                                <td style="color: #666666;">{{ Str::limit($detail->gejala->pertanyaan, 40) }}</td>
                                <td>
                                    @if($detail->jawaban)
                                        <span class="badge" style="background-color: #388e3c; color: white;">✓ Ya</span>
                                    @else
                                        <span class="badge" style="background-color: #f44336; color: white;">✗ Tidak</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-3" style="color: #666666;">Tidak ada data</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="card" style="border: 1px solid #e0e0e0; border-radius: 8px;">
            <div class="card-header" style="background-color: #f5f5f5; border-bottom: 1px solid #e0e0e0;">
                <h5 class="mb-0" style="color: #1a1a1a; font-weight: 600;">Statistik</h5>
            </div>
            <div class="card-body">
                <div class="mb-3">
                    <small style="color: #666666; display: block;">Total Gejala Dipilih</small>
                    <h3 style="color: #1a1a1a; font-weight: 700;">{{ count($details) }}</h3>
                </div>
                <div class="mb-3">
                    <small style="color: #666666; display: block;">Gejala Sesuai</small>
                    <h3 style="color: #388e3c; font-weight: 700;">{{ $details->where('jawaban', true)->count() }}</h3>
                </div>
                <div class="mb-3">
                    <small style="color: #666666; display: block;">Persentase Kesesuaian</small>
                    <h3 style="color: #2196f3; font-weight: 700;">
                        {{ count($details) > 0 ? round(($details->where('jawaban', true)->count() / count($details)) * 100) : 0 }}%
                    </h3>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


