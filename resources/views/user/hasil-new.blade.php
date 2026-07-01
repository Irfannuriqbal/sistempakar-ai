@extends('layouts.app')

@section('title', 'Hasil Diagnosa - Sistem Pakar')

@section('content')
<div class="mb-4">
    <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">📊 Hasil Diagnosa</h2>
    <p style="color: #666666;">Berikut adalah hasil analisis berdasarkan gejala yang Anda pilih</p>
</div>

<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        @if($diagnosa->kerusakan)
            <div class="card" style="border-left: 4px solid #388e3c; background-color: #f1f8f5;">
                <div class="card-body p-4">
                    <h4 style="color: #388e3c; font-weight: 700; margin-bottom: 0.5rem;">✓ Hasil Diagnosa Ditemukan</h4>
                    <hr style="border-color: rgba(56, 142, 60, 0.2);">
                    
                    <h3 style="color: #1a1a1a; font-weight: 700; margin-bottom: 1rem;">
                        {{ $diagnosa->kerusakan->nama }}
                    </h3>
                    
                    <div style="background: white; padding: 1.5rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #e0e0e0;">
                        <h6 style="color: #1a1a1a; font-weight: 700; margin-bottom: 1rem;">🔧 Rekomendasi Perbaikan:</h6>
                        <p style="color: #666666; line-height: 1.8;">
                            {{ $diagnosa->kerusakan->rekomendasi }}
                        </p>
                    </div>

                    @if(!empty($analisis['rule']))
                        <div style="background: white; padding: 1.5rem; border-radius: 6px; margin-bottom: 1.5rem; border: 1px solid #e0e0e0;">
                            <h6 style="color: #1a1a1a; font-weight: 700; margin-bottom: 1rem;">🧠 Alasan Diagnosa:</h6>
                            <p style="color: #666666; line-height: 1.8; margin-bottom: 0.75rem;">
                                Sistem memilih <strong>{{ $analisis['rule']->kode }}</strong> karena gejala yang dipilih paling sesuai dengan pola kerusakan ini.
                            </p>
                            @if(!empty($analisis['match_reason']))
                                <p style="color: #666666; line-height: 1.8; margin-bottom: 0.75rem;">
                                    {{ $analisis['match_reason'] }}
                                </p>
                            @endif
                            <div class="row g-3">
                                <div class="col-md-4">
                                    <div style="background: #f7f7f7; border: 1px solid #e6e6e6; border-radius: 6px; padding: 1rem;">
                                        <div style="font-size: 0.875rem; color: #666;">Tingkat Keyakinan</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #1a1a1a;">
                                            {{ number_format($analisis['match_percentage'] ?? 0, 2) }}%
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div style="background: #f7f7f7; border: 1px solid #e6e6e6; border-radius: 6px; padding: 1rem;">
                                        <div style="font-size: 0.875rem; color: #666;">Gejala Cocok</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #1a1a1a;">
                                            {{ $analisis['matched_count'] ?? 0 }}/{{ $analisis['total_gejala'] ?? 0 }}
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div style="background: #f7f7f7; border: 1px solid #e6e6e6; border-radius: 6px; padding: 1rem;">
                                        <div style="font-size: 0.875rem; color: #666;">Rule Terpakai</div>
                                        <div style="font-size: 1.5rem; font-weight: 700; color: #1a1a1a;">
                                            {{ $analisis['rule']->kode }}
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="mt-3">
                                <div style="font-size: 0.875rem; color: #666; margin-bottom: 0.5rem;">Gejala yang memperkuat hasil ini:</div>
                                <div class="d-flex flex-wrap gap-2">
                                    @forelse(($analisis['matched_gejalas'] ?? []) as $matchedGejala)
                                        <span class="badge" style="background: #1a1a1a; color: #fff; padding: 0.5rem 0.75rem; border-radius: 999px;">
                                            {{ $matchedGejala->kode }} - {{ $matchedGejala->deskripsi }}
                                        </span>
                                    @empty
                                        <span class="text-muted">Tidak ada gejala yang terpetakan pada rule terbaik.</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    @endif

                    <div class="alert alert-info" role="alert" style="background-color: #e3f2fd; border-color: #bbdefb; color: #0d47a1;">
                        <strong>ℹ Catatan:</strong> Hasil ini adalah diagnosa awal. Untuk mendapatkan solusi yang lebih akurat, sebaiknya konsultasikan dengan teknisi profesional.
                    </div>
                </div>
            </div>
        @else
            <div class="card" style="border-left: 4px solid #ff9800; background-color: #fff8f5;">
                <div class="card-body p-4">
                    <h4 style="color: #e65100; font-weight: 700; margin-bottom: 0.5rem;">⚠ Hasil Tidak Dapat Dipastikan</h4>
                    <hr style="border-color: rgba(230, 81, 0, 0.2);">
                    <p style="color: #e65100; line-height: 1.8;">
                        Berdasarkan gejala-gejala yang Anda pilih, sistem tidak dapat memastikan jenis kerusakan hardware yang sesuai. 
                        Kemungkinan penyebab masalah lebih kompleks atau tidak termasuk dalam basis pengetahuan sistem.
                    </p>
                    @if(!empty($analisis['rule']))
                        <p style="color: #e65100; line-height: 1.8;">
                            Rule terdekat yang sempat cocok adalah <strong>{{ $analisis['rule']->kode }}</strong> dengan tingkat kecocokan {{ number_format($analisis['match_percentage'] ?? 0, 2) }}%.
                        </p>
                    @endif
                    <p style="color: #e65100; line-height: 1.8;">
                        <strong>💡 Rekomendasi:</strong> Silakan konsultasi dengan teknisi laptop profesional untuk diagnosis yang lebih akurat.
                    </p>
                </div>
            </div>
        @endif
    </div>
</div>

<!-- GEJALA YANG DIPILIH -->
<div class="row justify-content-center mb-4">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header">
                <h5 class="mb-0">✓ Gejala yang Anda Pilih</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead style="background-color: #f5f5f5;">
                        <tr>
                            <th style="font-weight: 600; color: #1a1a1a;">Kode</th>
                            <th style="font-weight: 600; color: #1a1a1a;">Gejala</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $detail)
                            @if($detail->jawaban)
                                <tr>
                                    <td style="font-weight: 600; color: #1a1a1a;">{{ $detail->gejala->kode }}</td>
                                    <td>{{ $detail->gejala->deskripsi }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-3 text-muted">Tidak ada gejala yang dipilih</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- ACTION BUTTONS -->
<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="d-flex gap-2 flex-wrap justify-content-center">
            <a href="/user/diagnosa" class="btn btn-primary" style="font-weight: 600; padding: 0.75rem 1.5rem;">
                🔄 Diagnosa Ulang
            </a>
            <a href="/user/riwayat" class="btn btn-secondary" style="font-weight: 600; padding: 0.75rem 1.5rem;">
                📚 Lihat Riwayat
            </a>
            <a href="/user/dashboard" class="btn btn-secondary" style="font-weight: 600; padding: 0.75rem 1.5rem;">
                🏠 Dashboard
            </a>
        </div>
    </div>
</div>
@endsection
