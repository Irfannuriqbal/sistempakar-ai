@extends('layouts.app')

@section('title', 'Edit Kerusakan')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;border:1px solid rgba(255,255,255,0.6);font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M14.5 6.5l3 3"></path><path d="M5 19l5.3-1.2 8-8-4.1-4.1-8 8L5 19z"></path></svg></span>Edit Kerusakan</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="/admin/kerusakan/{{ $kerusakan->id }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode Kerusakan</label>
                        <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $kerusakan->kode) }}" required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="nama" class="form-label">Nama Kerusakan</label>
                        <input type="text" class="form-control @error('nama') is-invalid @enderror" id="nama" name="nama" value="{{ old('nama', $kerusakan->nama) }}" required>
                        @error('nama')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="rekomendasi" class="form-label">Rekomendasi</label>
                        <textarea class="form-control @error('rekomendasi') is-invalid @enderror" id="rekomendasi" name="rekomendasi" rows="4" required>{{ old('rekomendasi', $kerusakan->rekomendasi) }}</textarea>
                        @error('rekomendasi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="/admin/kerusakan" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


