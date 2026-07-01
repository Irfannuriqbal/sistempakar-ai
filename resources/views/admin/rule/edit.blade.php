@extends('layouts.app')

@section('title', 'Edit Rule')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><span style="display:inline-flex;width:22px;height:22px;align-items:center;justify-content:center;border-radius:5px;border:1px solid rgba(255,255,255,0.6);font-size:.58rem;font-weight:700;margin-right:.4rem;"><svg viewBox="0 0 24 24" style="width:14px;height:14px;stroke:currentColor;fill:none;stroke-width:1.9;stroke-linecap:round;stroke-linejoin:round;"><path d="M8 7h11"></path><path d="M8 12h11"></path><path d="M8 17h11"></path><path d="M4 7h.01"></path><path d="M4 12h.01"></path><path d="M4 17h.01"></path></svg></span>Edit Rule</h5>
            </div>
            <div class="card-body p-4">
                <form method="POST" action="/admin/rule/{{ $rule->id }}">
                    @csrf
                    @method('PUT')
                    
                    <div class="mb-3">
                        <label for="kode" class="form-label">Kode Rule</label>
                        <input type="text" class="form-control @error('kode') is-invalid @enderror" id="kode" name="kode" value="{{ old('kode', $rule->kode) }}" required>
                        @error('kode')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="kerusakan_id" class="form-label">Kerusakan</label>
                        <select class="form-control @error('kerusakan_id') is-invalid @enderror" id="kerusakan_id" name="kerusakan_id" required>
                            <option value="">-- Pilih Kerusakan --</option>
                            @foreach($kerusakans as $kerusakan)
                                <option value="{{ $kerusakan->id }}" @if(old('kerusakan_id', $rule->kerusakan_id) == $kerusakan->id) selected @endif>
                                    {{ $kerusakan->kode }} - {{ $kerusakan->nama }}
                                </option>
                            @endforeach
                        </select>
                        @error('kerusakan_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="operator" class="form-label">Operator</label>
                        <select class="form-control @error('operator') is-invalid @enderror" id="operator" name="operator" required>
                            <option value="">-- Pilih Operator --</option>
                            <option value="AND" @if(old('operator', $rule->operator) === 'AND') selected @endif>AND (Semua harus terpenuhi)</option>
                            <option value="OR" @if(old('operator', $rule->operator) === 'OR') selected @endif>OR (Minimal satu terpenuhi)</option>
                        </select>
                        @error('operator')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Gejala yang termasuk dalam rule ini</label>
                        <div class="border rounded p-3" style="max-height: 300px; overflow-y: auto;">
                            @foreach($gejalas as $gejala)
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="checkbox" name="gejala_ids[]" value="{{ $gejala->id }}" id="gejala_{{ $gejala->id }}" @if(in_array($gejala->id, old('gejala_ids', $selectedGejalas))) checked @endif>
                                    <label class="form-check-label" for="gejala_{{ $gejala->id }}">
                                        <strong>{{ $gejala->kode }}</strong> - {{ $gejala->deskripsi }}
                                    </label>
                                </div>
                            @endforeach
                        </div>
                        @error('gejala_ids')
                            <small class="text-danger">{{ $message }}</small>
                        @enderror
                    </div>

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">Perbarui</button>
                        <a href="/admin/rule" class="btn btn-secondary">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection


