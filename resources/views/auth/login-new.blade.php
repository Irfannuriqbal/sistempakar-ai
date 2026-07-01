@extends('layouts.app')

@section('title', 'Masuk - Fixoria Service Laptop')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card mt-5 mb-5" style="border: 1px solid #e0e0e0;">
            <div class="card-body p-4">
                <h3 class="text-center mb-1" style="font-weight: 700; color: #1a1a1a;">Masuk ke Fixoria</h3>
                <p class="text-center mb-4" style="color: #666666;">Masukkan kredensial Anda untuk akses</p>

                <form method="POST" action="{{ route('login') }}">
                    @csrf

                    <div class="mb-3">
                        <label for="email" class="form-label" style="color: #1a1a1a; font-weight: 500;">Email</label>
                        <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" value="{{ old('email') }}" required autofocus style="color: #1a1a1a; border-color: #e0e0e0;">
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

                    <button type="submit" class="btn w-100 mb-3" style="font-weight: 600; background-color: #1a1a1a; color: white; border: none;">Masuk</button>
                </form>

                <hr style="border-color: #e0e0e0;">

                <div class="text-center mb-3">
                    <p style="color: #666666;">Belum punya akun? <a href="{{ route('register') }}" style="color: #1a1a1a; font-weight: 600; text-decoration: none;">Daftar di sini</a></p>
                </div>

                <div class="alert" style="background-color: #f5f5f5; border: 1px solid #e0e0e0; color: #1a1a1a;">
                    <strong>Demo Akun:</strong>
                    <ul class="mb-0 mt-2" style="font-size: 0.9rem;">
                        <li>Email: <code>admin@gmail.com</code></li>
                        <li>Password: <code>password</code></li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
