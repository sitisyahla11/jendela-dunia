@extends('layouts.app')
@section('title', 'Daftar Akun - Jendela Dunia')

@section('content')
<div class="row justify-content-center my-4">
    <div class="col-md-6">
        <div class="card-luxury p-4 p-md-5">
            <div class="text-center mb-4">
                <h2 class="fw-bold" style="color: var(--maroon);">Registrasi Anggota</h2>
                <p class="text-muted small">Bergabung dengan Perpustakaan Digital Jendela Dunia</p>
            </div>

            @if($errors->any())
                <div class="alert alert-danger small">
                    <ul class="mb-0 ps-3">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('register') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" class="form-control" value="{{ old('nama_lengkap') }}" required>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Username</label>
                        <input type="text" name="username" class="form-control" value="{{ old('username') }}" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Email</label>
                        <input type="email" name="email" class="form-control" value="{{ old('email') }}" required>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Alamat Lengkap</label>
                    <textarea name="alamat" rows="2" class="form-control" required>{{ old('alamat') }}</textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label fw-semibold">Password</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                    <div class="col-md-6 mb-4">
                        <label class="form-label fw-semibold">Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-maroon w-100 py-2 fw-semibold">Daftar Sekarang</button>
            </form>

            <div class="text-center mt-3 small">
                Sudah punya akun? <a href="{{ route('login') }}" style="color: var(--maroon);" class="fw-semibold">Masuk</a>
            </div>
        </div>
    </div>
</div>
@endsection