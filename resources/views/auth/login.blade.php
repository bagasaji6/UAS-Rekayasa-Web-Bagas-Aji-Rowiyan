@extends('layouts.app')

@section('title', 'Login Admin | Museum Nusantara')
@section('body-class', 'auth-page')

@section('content')
    <section class="auth-section">
        <div class="auth-card">
            <div class="auth-icon">M</div>
            <span class="eyebrow dark">Area Pengelola</span>
            <h1>Masuk Dashboard</h1>
            <p>Gunakan akun administrator untuk mengelola koleksi museum.</p>

            <form method="POST" action="{{ route('login.submit') }}">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}"
                           class="form-control @error('username') is-invalid @enderror"
                           placeholder="Masukkan username" required autofocus>
                    @error('username')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input id="password" type="password" name="password"
                           class="form-control @error('password') is-invalid @enderror"
                           placeholder="Masukkan password" required>
                    @error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror
                </div>
                <div class="form-check mb-4">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember">
                    <label class="form-check-label" for="remember">Ingat saya</label>
                </div>
                <button type="submit" class="btn btn-gold w-100 btn-lg">Masuk</button>
            </form>
            <a href="{{ route('home') }}" class="back-link d-block text-center mt-4">← Kembali ke website</a>
        </div>
    </section>
@endsection
