@extends('layouts.app')
@section('title', 'Katalog Buku - Jendela Dunia')

@section('content')
<div class="card-luxury p-4 mb-4 text-center" style="background: linear-gradient(135deg, #6B0F1A, #4A0810); color: #FAF6F0;">
    <h1 class="fw-bold mb-2">Perpustakaan Digital Jendela Dunia</h1>
    <p class="mb-3 opacity-75">Temukan koleksi buku pilihan, ajukan peminjaman, dan bagikan ulasan bacaanmu.</p>
    <form action="{{ route('home') }}" method="GET" class="row g-2 justify-content-center">
        <div class="col-md-5">
            <input type="text" name="cari" class="form-control" placeholder="Cari judul, penulis, atau penerbit..." value="{{ request('cari') }}">
        </div>
        <div class="col-md-3">
            <select name="kategori" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach($kategoris as $kat)
                    <option value="{{ $kat->id }}" {{ request('kategori') == $kat->id ? 'selected' : '' }}>
                        {{ $kat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-light fw-semibold w-100">Cari Buku</button>
        </div>
    </form>
</div>

<div class="row g-4">
    @forelse($bukus as $buku)
        <div class="col-md-4">
            <div class="card-luxury p-4 h-100 d-flex flex-column">
                <div class="mb-3 text-center">
                    @if($buku->cover)
                        <img src="{{ asset('storage/' . $buku->cover) }}" alt="{{ $buku->judul }}" class="img-fluid rounded" style="height: 220px; width: 100%; object-fit: cover;">
                    @else
                        <div class="d-flex align-items-center justify-content-center rounded text-muted" style="height: 220px; background-color: var(--cream-soft); border: 1px dashed var(--cream-border);">
                            Tidak ada cover
                        </div>
                    @endif
                </div>

                <div class="mb-2">
                    @foreach($buku->kategoris as $kat)
                        <span class="badge badge-maroon">{{ $kat->nama_kategori }}</span>
                    @endforeach
                </div>

                <h4 class="fw-bold mb-1" style="color: var(--maroon);">{{ $buku->judul }}</h4>
                <p class="text-muted small mb-2">
                    Penulis: <strong>{{ $buku->penulis }}</strong><br>
                    Penerbit: {{ $buku->penerbit }} ({{ $buku->tahun_terbit }})
                </p>
                <p class="small mb-3">
                    Stok Tersedia: <span class="badge {{ $buku->stok > 0 ? 'bg-success' : 'bg-danger' }}">{{ $buku->stok }}</span>
                </p>

                <div class="border-top pt-2 mb-3 small">
                    <strong>Ulasan Pembaca ({{ $buku->ulasans->count() }}):</strong>
                    @forelse($buku->ulasans->take(2) as $u)
                        <div class="mt-1 p-2 rounded" style="background-color: var(--cream);">
                            <span class="fw-semibold">{{ $u->user->nama_lengkap }}</span> (★ {{ $u->rating }}/5):
                            <div class="text-muted">{{ $u->ulasan }}</div>
                        </div>
                    @empty
                        <div class="text-muted fst-italic">Belum ada ulasan.</div>
                    @endforelse
                </div>

                <div class="mt-auto">
                    @auth
                        @if(auth()->user()->role === 'user')
                            <form action="{{ route('user.pinjam', $buku->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="btn btn-maroon w-100" {{ $buku->stok < 1 ? 'disabled' : '' }}>
                                    {{ $buku->stok > 0 ? 'Ajukan Peminjaman' : 'Stok Habis' }}
                                </button>
                            </form>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-outline-maroon w-100">Login untuk Meminjam</a>
                    @endauth
                </div>
            </div>
        </div>
    @empty
        <div class="col-12 text-center py-5">
            <p class="text-muted">Belum ada buku yang tersedia di katalog.</p>
        </div>
    @endforelse
</div>
@endsection