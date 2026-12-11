@extends('layouts.app')
@section('title', 'Riwayat & Ulasan - Jendela Dunia')

@section('content')
<div class="card-luxury p-4 mb-4">
    <h3 class="fw-bold mb-3" style="color: var(--maroon);">Riwayat Peminjaman & Pengembalian</h3>
    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Cover</th>
                    <th>Judul Buku</th>
                    <th>Penulis / Penerbit</th>
                    <th>Tgl. Pinjam</th>
                    <th>Tgl. Kembali</th>
                    <th>Status</th>
                    <th>Aksi & Cetak Bukti</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $i => $p)
                    <tr>
                        <td>{{ $i + 1 }}</td>
                        <td class="text-center">
                            @if($p->buku->cover)
                                <img src="{{ asset('storage/' . $p->buku->cover) }}" alt="{{ $p->buku->judul }}" style="width: 42px; height: 60px; object-fit: cover; border-radius: 4px;">
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="fw-semibold">{{ $p->buku->judul }}</td>
                        <td>{{ $p->buku->penulis }} / {{ $p->buku->penerbit }}</td>
                        <td>{{ $p->tanggal_peminjaman }}</td>
                        <td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
                        <td>
                            <span class="badge {{ $p->status_peminjaman === 'Dipinjam' ? 'bg-warning text-dark' : ($p->status_peminjaman === 'Dikembalikan' ? 'bg-success' : 'bg-secondary') }}">
                                {{ $p->status_peminjaman }}
                            </span>
                        </td>
                        <td class="d-flex gap-1 flex-wrap">
                            @if($p->status_peminjaman === 'Dipinjam')
                                <form action="{{ route('user.kembali', $p->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-maroon">Kembalikan</button>
                                </form>
                                <a href="{{ route('user.cetak', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-dark">Cetak Bukti Pinjam</a>
                            @elseif($p->status_peminjaman === 'Dikembalikan')
                                <a href="{{ route('user.cetak', $p->id) }}" target="_blank" class="btn btn-sm btn-outline-success">Cetak Bukti Kembali</a>
                            @else
                                <span class="text-muted small">Menunggu konfirmasi</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted">Belum ada riwayat peminjaman.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="card-luxury p-4">
    <h3 class="fw-bold mb-3" style="color: var(--maroon);">Tulis & Kelola Ulasan Buku</h3>
    <form action="{{ route('user.ulasan.store') }}" method="POST" class="row g-3 mb-4 p-3 rounded" style="background-color: var(--cream);">
        @csrf
        <div class="col-md-4">
            <label class="form-label fw-semibold">Pilih Buku</label>
            <select name="buku_id" class="form-select" required>
                <option value="">-- Pilih Buku --</option>
                @foreach($bukuDipinjam as $b)
                    <option value="{{ $b->id }}">{{ $b->judul }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label fw-semibold">Rating (1-5)</label>
            <select name="rating" class="form-select" required>
                @for($r = 5; $r >= 1; $r--)
                    <option value="{{ $r }}">{{ $r }} Bintang</option>
                @endfor
            </select>
        </div>
        <div class="col-md-4">
            <label class="form-label fw-semibold">Isi Ulasan</label>
            <input type="text" name="ulasan" class="form-control" placeholder="Tulis kesanmu..." required>
        </div>
        <div class="col-md-2 d-flex align-items-end">
            <button type="submit" class="btn btn-maroon w-100">Kirim Ulasan</button>
        </div>
    </form>

    <div class="table-responsive">
        <table class="table table-bordered align-middle">
            <thead class="table-light">
                <tr>
                    <th>Buku</th>
                    <th>Rating</th>
                    <th>Ulasan</th>
                    <th width="220">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ulasans as $u)
                    <tr>
                        <form action="{{ route('user.ulasan.update', $u->id) }}" method="POST">
                            @csrf
                            @method('PUT')
                            <td class="fw-semibold">{{ $u->buku->judul }}</td>
                            <td width="130">
                                <select name="rating" class="form-select form-select-sm">
                                    @for($r = 5; $r >= 1; $r--)
                                        <option value="{{ $r }}" {{ $u->rating == $r ? 'selected' : '' }}>{{ $r }} ★</option>
                                    @endfor
                                </select>
                            </td>
                            <td>
                                <input type="text" name="ulasan" class="form-control form-control-sm" value="{{ $u->ulasan }}" required>
                            </td>
                            <td class="d-flex gap-1">
                                <button type="submit" class="btn btn-sm btn-outline-maroon">Update</button>
                        </form>
                                <form action="{{ route('user.ulasan.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger">Hapus</button>
                                </form>
                            </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted">Belum ada ulasan yang ditulis.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection