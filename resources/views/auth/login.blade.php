@extends('layouts.app')
@section('title', 'Masuk - Jendela Dunia')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-5">
        <div class="card-luxury p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: var(--maroon);">Selamat Datang</h2>
                <p class="text-muted small">Masuk ke Perpustakaan Digital Jendela Dunia</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('login') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Username</label>
                    <input type="text" name="username" class="form-control" value="{{ old('username') }}" required autofocus>
                </div>
                <div class="mb-4">
                    <label class="form-label fw-semibold">Password</label>
                    <input type="password" name="password" class="form-control" required>
                </div>
                <button type="submit" class="btn btn-maroon w-100 py-2 fw-semibold">Masuk</button>
            </form>

            <div class="text-center mt-3 small">
                Belum punya akun? <a href="{{ route('register') }}" style="color: var(--maroon);" class="fw-semibold">Daftar di sini</a>
            </div>
        </div>
    </div>
</div>
@endsection