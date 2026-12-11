@extends('layouts.app')
@section('title', 'Dashboard Petugas - Jendela Dunia')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--maroon);">Dashboard Petugas</h2>
        <p class="text-muted small mb-0">Pendataan buku, layanan peminjaman, dan laporan</p>
    </div>
    <div class="dropdown">
        <button class="btn btn-maroon dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Generate Laporan
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" target="_blank" href="{{ route('petugas.laporan', 'buku') }}">Cetak Data Buku</a></li>
            <li><a class="dropdown-item" target="_blank" href="{{ route('petugas.laporan', 'peminjaman') }}">Cetak Laporan Peminjaman & Pengembalian</a></li>
        </ul>
    </div>
</div>

<div class="card-luxury p-4 mb-4">
    <h5 class="fw-bold mb-3" style="color: var(--maroon);">Input Data Buku Baru (Menunggu Validasi Admin)</h5>
    <form action="{{ route('petugas.buku.store') }}" method="POST" class="row g-2">
        @csrf
        <div class="col-md-3"><input type="text" name="judul" class="form-control" placeholder="Judul Buku" required></div>
        <div class="col-md-2"><input type="text" name="penulis" class="form-control" placeholder="Penulis" required></div>
        <div class="col-md-2"><input type="text" name="penerbit" class="form-control" placeholder="Penerbit" required></div>
        <div class="col-md-1"><input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun" required></div>
        <div class="col-md-1"><input type="number" name="stok" class="form-control" placeholder="Stok" value="1" required></div>
        <div class="col-md-2">
            <select name="kategori_ids[]" class="form-select" multiple size="1">
                @foreach($kategoris as $k)
                    <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-1"><button class="btn btn-maroon w-100">Simpan</button></div>
    </form>
</div>

<div class="card-luxury p-4 mb-4">
    <h5 class="fw-bold mb-3" style="color: var(--maroon);">Data Buku & Status Validasi Admin</h5>
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Judul</th>
                    <th>Penulis</th>
                    <th>Penerbit</th>
                    <th>Tahun</th>
                    <th>Stok</th>
                    <th>Status Validasi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($bukus as $b)
                    <tr>
                        <td class="fw-semibold">{{ $b->judul }}</td>
                        <td>{{ $b->penulis }}</td>
                        <td>{{ $b->penerbit }}</td>
                        <td>{{ $b->tahun_terbit }}</td>
                        <td>{{ $b->stok }}</td>
                        <td>
                            @if($b->is_validated)
                                <span class="badge bg-success">Sudah Divalidasi Admin</span>
                            @else
                                <span class="badge bg-warning text-dark">Belum Divalidasi</span>
                            @endif
                        </td>
                        <td>
                            <form action="{{ route('petugas.buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>

<div class="card-luxury p-4">
    <h5 class="fw-bold mb-3" style="color: var(--maroon);">Kelola Peminjaman & Pengembalian</h5>
    <div class="table-responsive">
        <table class="table table-bordered align-middle small">
            <thead class="table-light">
                <tr>
                    <th>Peminjam</th>
                    <th>Judul Buku</th>
                    <th>Tgl. Pinjam</th>
                    <th>Tgl. Kembali</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @foreach($peminjamans as $p)
                    <tr>
                        <td>{{ $p->user->nama_lengkap }}</td>
                        <td>{{ $p->buku->judul }}</td>
                        <td>{{ $p->tanggal_peminjaman }}</td>
                        <td>{{ $p->tanggal_pengembalian ?? '-' }}</td>
                        <td><span class="badge bg-dark">{{ $p->status_peminjaman }}</span></td>
                        <td class="d-flex gap-1">
                            @if($p->status_peminjaman === 'Menunggu')
                                <form action="{{ route('petugas.peminjaman.pinjam', $p->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-maroon">Setujui Pinjam</button>
                                </form>
                            @elseif($p->status_peminjaman === 'Dipinjam')
                                <form action="{{ route('petugas.peminjaman.kembali', $p->id) }}" method="POST">
                                    @csrf
                                    <button class="btn btn-sm btn-success">Konfirmasi Kembali</button>
                                </form>
                            @else
                                <span class="text-muted">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection