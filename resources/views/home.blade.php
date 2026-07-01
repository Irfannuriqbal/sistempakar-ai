@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card border-0 shadow-lg">
                <div class="card-body p-5 text-center">
                    <h1 class="mb-4">🔧 Sistem Pakar Diagnosa Kerusakan Laptop</h1>
                    <p class="lead text-muted mb-4">
                        Sistem cerdas untuk mendiagnosa masalah pada laptop Anda menggunakan metode Backward Chaining
                    </p>
                    <div class="row g-3 mt-4">
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h5>👤 Pengguna Baru?</h5>
                                    <p class="text-muted small">Buat akun untuk mulai diagnosa</p>
                                    <a href="{{ route('register') }}" class="btn btn-primary">Daftar</a>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="card bg-light border-0">
                                <div class="card-body">
                                    <h5>🔐 Sudah Punya Akun?</h5>
                                    <p class="text-muted small">Login untuk melanjutkan</p>
                                    <a href="{{ route('login') }}" class="btn btn-primary">Login</a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-4 border-0 shadow">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Fitur Sistem</h5>
                </div>
                <div class="card-body">
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item"><strong>✓ Diagnosa Interaktif:</strong> Sistem akan menanyakan gejala-gejala yang Anda alami</li>
                        <li class="list-group-item"><strong>✓ Metode Backward Chaining:</strong> Algoritma cerdas untuk menentukan penyebab masalah</li>
                        <li class="list-group-item"><strong>✓ Rekomendasi:</strong> Solusi dan saran perbaikan untuk setiap masalah</li>
                        <li class="list-group-item"><strong>✓ Riwayat:</strong> Simpan dan lihat riwayat diagnosa Anda</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
