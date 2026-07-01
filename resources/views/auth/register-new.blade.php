@extends('layouts.app')

@section('title', 'Daftar - Fixoria Service Laptop')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card mt-5 mb-5" style="border: 1px solid #e0e0e0;">
            <div class="card-body p-4">
                <h3 class="text-center mb-1" style="font-weight: 700; color: #1a1a1a;">Buat Akun Baru</h3>
                <p class="text-center mb-4" style="color: #666666;">Daftar untuk mulai menggunakan Fixoria</p>

                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="name" class="form-label" style="color: #1a1a1a; font-weight: 500;">Nama Lengkap</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" value="{{ old('name') }}" required style="color: #1a1a1a; border-color: #e0e0e0;">
                        @error('name')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #1a1a1a; font-weight: 500;">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required style="color: #1a1a1a; border-color: #e0e0e0;">
                        @error('email')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label" style="color: #1a1a1a; font-weight: 500;">Password</label>
                        <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" required style="color: #1a1a1a; border-color: #e0e0e0;">
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="password_confirmation" class="form-label" style="color: #1a1a1a; font-weight: 500;">Konfirmasi Password</label>
                        <input type="password" class="form-control" id="password_confirmation" name="password_confirmation" required style="color: #1a1a1a; border-color: #e0e0e0;">
                    </div>

                    <button type="submit" class="btn w-100 mb-3" style="font-weight: 600; background-color: #1a1a1a; color: white; border: none;">Daftar Akun</button>
                </form>

                <hr style="border-color: #e0e0e0;">

                <div class="text-center">
                    <p style="color: #666666;">Sudah punya akun? <a href="{{ route('login') }}" style="color: #1a1a1a; font-weight: 600; text-decoration: none;">Masuk di sini</a></p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
