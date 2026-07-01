@extends('layouts.app')

@section('title', 'Hasil Diagnosa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        @if($diagnosa->kerusakan)
            <div class="alert alert-success alert-lg" role="alert">
                <h4 class="alert-heading">✅ Hasil Diagnosis Ditemukan</h4>
                <hr>
                <h2 class="mb-3">{{ $diagnosa->kerusakan->nama }}</h2>
                <p class="lead mb-4">{{ $diagnosa->kerusakan->rekomendasi }}</p>
            </div>
        @else
            <div class="alert alert-warning alert-lg" role="alert">
                <h4 class="alert-heading">⚠️ Hasil Tidak Dapat Dipastikan</h4>
                <hr>
                <p class="mb-0">
                    Berdasarkan gejala-gejala yang Anda pilih, sistem tidak dapat memastikan jenis kerusakan yang Anda alami. 
                    Silakan konsultasi dengan teknisi profesional untuk diagnosis yang lebih akurat.
                </p>
            </div>
        @endif

        <div class="card mt-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">✓ Gejala yang Anda Pilih</h5>
            </div>
            <div class="table-responsive">
                <table class="table table-hover mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Kode</th>
                            <th>Gejala</th>
                            <th>Pertanyaan</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $detail)
                            @if($detail->jawaban)
                                <tr class="table-success">
                                    <td><strong>{{ $detail->gejala->kode }}</strong></td>
                                    <td>{{ $detail->gejala->deskripsi }}</td>
                                    <td>{{ Str::limit($detail->gejala->pertanyaan, 50) }}</td>
                                </tr>
                            @endif
                        @empty
                            <tr>
                                <td colspan="3" class="text-center py-3">Tidak ada gejala yang dipilih</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-4 d-flex gap-2">
            <a href="/user/diagnosa" class="btn btn-primary">🔄 Diagnosa Ulang</a>
            <a href="/user/riwayat" class="btn btn-secondary">📚 Lihat Riwayat</a>
            <a href="/user/dashboard" class="btn btn-secondary">Home</a>
        </div>
    </div>
</div>
@endsection
