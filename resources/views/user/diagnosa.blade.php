@extends('layouts.app')

@section('title', 'Form Diagnosa')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">❓ Form Diagnosa Kerusakan Laptop</h5>
            </div>
            <div class="card-body p-4">
                <p class="text-muted mb-4">
                    Silakan jawab pertanyaan-pertanyaan berikut dengan jujur. Sistem akan menganalisis gejala-gejala yang Anda alami 
                    untuk menentukan kemungkinan penyebab masalah laptop Anda.
                </p>

                <form method="POST" action="/user/proses-diagnosa">
                    @csrf

                    @php
                        $groupsAlreadyProvided = isset($gejalaGroups)
                            && $gejalaGroups instanceof \Illuminate\Support\Collection
                            && $gejalaGroups->count() > 0
                            && $gejalaGroups->first() instanceof \Illuminate\Support\Collection;

                        $gejalaGroups = $groupsAlreadyProvided
                            ? $gejalaGroups
                            : ($gejalas ?? collect())
                                ->groupBy(function ($gejala) {
                                    return $gejala->kategori ?: 'Lainnya';
                                })
                                ->sortKeys();
                    @endphp

                    <div class="accordion" id="gejalaAccordionLegacy">
                        <div class="alert alert-info mb-4">
                            <strong>Ingin ngobrol langsung dengan chatbot?</strong> Klik tombol <em>Chatbot AI</em> di bawah untuk menerangkan keluhan Anda secara bebas.
                        </div>
                        @foreach($gejalaGroups as $kategori => $items)
                            <div class="accordion-item">
                                <h2 class="accordion-header" id="headingLegacy_{{ $loop->index }}">
                                    <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#collapseLegacy_{{ $loop->index }}" aria-expanded="false" aria-controls="collapseLegacy_{{ $loop->index }}">
                                        <strong>{{ $kategori }}</strong>
                                        <span class="text-muted ms-2">({{ $items->count() }})</span>
                                    </button>
                                </h2>
                                <div id="collapseLegacy_{{ $loop->index }}" class="accordion-collapse collapse" aria-labelledby="headingLegacy_{{ $loop->index }}" data-bs-parent="#gejalaAccordionLegacy">
                                    <div class="accordion-body">
                                        @foreach($items->sortBy('kode') as $gejala)
                                            <div class="form-check mb-3 p-3 border rounded">
                                                <input class="form-check-input" type="checkbox" name="gejala[{{ $gejala->id }}]" id="gejala_{{ $gejala->id }}" value="1">
                                                <label class="form-check-label w-100" for="gejala_{{ $gejala->id }}">
                                                    <strong>{{ $gejala->pertanyaan }}</strong>
                                                    <div class="text-muted small mt-1">{{ $gejala->kode }}: {{ $gejala->deskripsi }}</div>
                                                </label>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="d-flex flex-column flex-md-row gap-2 mt-4">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Proses Diagnosa
                        </button>
                        <a href="/user/chatbot" class="btn btn-outline-primary btn-lg">
                            Chatbot AI
                        </a>
                        <a href="/user/dashboard" class="btn btn-secondary btn-lg">Batal</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
