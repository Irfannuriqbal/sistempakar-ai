@extends('layouts.app')

@section('title', 'Form Diagnosa - Sistem Pakar')

@section('content')
<div class="mb-4">
    <h2 style="font-size: 2rem; font-weight: 700; color: #1a1a1a; margin-bottom: 0.5rem;">🔍 Diagnosa Kerusakan Laptop</h2>
    <p style="color: #666666;">Jawab pertanyaan berikut untuk mendapatkan diagnosa kerusakan laptop Anda</p>
</div>

<div class="row justify-content-center">
    <div class="col-lg-8">
        <div class="card">
            <div class="card-body p-4">
                <div class="alert alert-info mb-4" role="alert" style="background-color: #eaf7ff; border-color: #cfe2ff; color: #084298;">
                    <strong>Ingin menjelaskan keluhan dalam kata-kata?</strong> Gunakan tombol <em>Chatbot AI</em> di bawah untuk ngobrol dengan sistem.
                </div>
                <form method="POST" action="/user/proses-diagnosa">
                    @csrf

                    <div class="accordion" id="gejalaAccordion">
                        @foreach(($gejalaGroups ?? collect(['Lainnya' => $gejalas])) as $kategori => $items)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="heading_{{ $loop->index }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapse_{{ $loop->index }}" aria-expanded="false" aria-controls="collapse_{{ $loop->index }}">
                                        <span style="font-weight: 700; color: #1a1a1a;">{{ $kategori }}</span>
                                        <span class="text-muted" style="margin-left: 0.5rem; font-size: 0.9rem;">({{ $items->count() }})</span>
                                    </button>
                                </h2>
                                <div id="collapse_{{ $loop->index }}" class="accordion-collapse collapse" aria-labelledby="heading_{{ $loop->index }}" data-bs-parent="#gejalaAccordion">
                                    <div class="accordion-body" style="padding: 0.75rem 1rem;">
                                        @foreach($items->sortBy('kode') as $gejala)
                                            <div class="mb-3 pb-3 border-bottom" style="border-color: #e0e0e0;">
                                                <div class="form-check">
                                                    <input class="form-check-input" type="checkbox" name="gejala[{{ $gejala->id }}]" id="gejala_{{ $gejala->id }}" value="1" style="width: 1.25rem; height: 1.25rem; margin-top: 0.25rem;">
                                                    <label class="form-check-label w-100" for="gejala_{{ $gejala->id }}" style="cursor: pointer; margin-left: 0.5rem;">
                                                        <div style="margin-bottom: 0.3rem;">
                                                            <strong style="color: #1a1a1a;">{{ $gejala->pertanyaan }}</strong>
                                                        </div>
                                                        <div class="text-muted" style="font-size: 0.85rem; margin-left: 1.5rem;">
                                                            {{ $gejala->kode }}: {{ $gejala->deskripsi }}
                                                        </div>
                                                    </label>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4 d-flex gap-2">
                        <button type="submit" class="btn btn-primary flex-grow-1" style="font-weight: 600; padding: 0.75rem;">
                            ✓ Proses Diagnosa
                        </button>
                    </div>
                </form>

                <div class="mt-3 d-flex justify-content-end gap-2">
                    <a href="/user/chatbot" class="btn btn-outline-primary" style="font-weight: 600; padding: 0.75rem 1.5rem;">
                        <span style="margin-right: 0.5rem;">💬</span> Chatbot AI
                    </a>
                    <a href="/user/dashboard" class="btn btn-secondary" style="font-weight: 600; padding: 0.75rem 1.5rem;">
                        Batal
                    </a>
                </div>
            </div>
        </div>

        <div class="alert alert-info mt-4" role="alert" style="background-color: #d1ecf1; border-color: #bee5eb; color: #0c5460;">
            <strong>💡 Tips:</strong> Pilih semua gejala yang Anda alami pada laptop Anda untuk hasil diagnosa yang lebih akurat.
        </div>
    </div>
</div>
@endsection
