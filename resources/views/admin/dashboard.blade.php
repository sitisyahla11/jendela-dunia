@extends('layouts.app')
@section('title', 'Dashboard Admin - Jendela Dunia')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center mb-4">
    <div>
        <h2 class="fw-bold mb-0" style="color: var(--maroon);">Dashboard Administrator</h2>
        <p class="text-muted small mb-0">Kelola seluruh data perpustakaan digital Jendela Dunia</p>
    </div>
    <div class="dropdown">
        <button class="btn btn-maroon dropdown-toggle" type="button" data-bs-toggle="dropdown">
            Generate Laporan
        </button>
        <ul class="dropdown-menu dropdown-menu-end">
            <li><a class="dropdown-item" target="_blank" href="{{ route('admin.laporan', 'buku') }}">Cetak Data Buku</a></li>
            <li><a class="dropdown-item" target="_blank" href="{{ route('admin.laporan', 'user') }}">Cetak Data User</a></li>
            <li><a class="dropdown-item" target="_blank" href="{{ route('admin.laporan', 'peminjaman') }}">Cetak Laporan Peminjaman & Pengembalian</a></li>
            <li><a class="dropdown-item" target="_blank" href="{{ route('admin.laporan', 'petugas') }}">Cetak Data Petugas</a></li>
        </ul>
    </div>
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

<ul class="nav nav-tabs mb-4" id="adminTab" role="tablist">
    <li class="nav-item"><button class="nav-link active fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-buku">Data Buku</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-kategori">Kategori</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-pinjam">Peminjaman & Kembali</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-petugas">Data Petugas</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-user">Data User</button></li>
    <li class="nav-item"><button class="nav-link fw-semibold" data-bs-toggle="tab" data-bs-target="#tab-ulasan">Data Ulasan</button></li>
</ul>

<div class="tab-content">
    <!-- 1. DATA BUKU -->
    <div class="tab-pane fade show active" id="tab-buku">
        <div class="card-luxury p-4 mb-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Tambah Buku Baru</h5>
            <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="row g-2">
                @csrf
                <div class="col-md-2"><input type="text" name="judul" class="form-control" placeholder="Judul Buku" required></div>
                <div class="col-md-2"><input type="text" name="penulis" class="form-control" placeholder="Penulis" required></div>
                <div class="col-md-2"><input type="text" name="penerbit" class="form-control" placeholder="Penerbit" required></div>
                <div class="col-md-1"><input type="number" name="tahun_terbit" class="form-control" placeholder="Tahun" required></div>
                <div class="col-md-1"><input type="number" name="stok" class="form-control" placeholder="Stok" value="1" required></div>
                <div class="col-md-2"><input type="file" name="cover" class="form-control" accept="image/*"></div>
                <div class="col-md-1">
                    <select name="kategori_ids[]" class="form-select" multiple size="1">
                        @foreach($kategoris as $k)
                            <option value="{{ $k->id }}">{{ $k->nama_kategori }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-1"><button class="btn btn-maroon w-100">Simpan</button></div>
            </form>
        </div>

        <div class="card-luxury p-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Daftar Buku & Validasi Input Petugas</h5>
            <div class="table-responsive">
                <table class="table table-bordered align-middle small">
                    <thead class="table-light">
                        <tr>
                            <th>Cover</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Penerbit</th>
                            <th>Tahun</th>
                            <th>Stok</th>
                            <th>Kategori</th>
                            <th>Status Validasi</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($bukus as $b)
                            <tr>
                                <td class="text-center">
                                    @if($b->cover)
                                        <img src="{{ asset('storage/' . $b->cover) }}" alt="{{ $b->judul }}" style="width: 48px; height: 68px; object-fit: cover; border-radius: 4px;">
                                    @else
                                        <span class="badge bg-secondary">Tanpa Cover</span>
                                    @endif
                                </td>
                                <td class="fw-semibold">{{ $b->judul }}</td>
                                <td>{{ $b->penulis }}</td>
                                <td>{{ $b->penerbit }}</td>
                                <td>{{ $b->tahun_terbit }}</td>
                                <td>{{ $b->stok }}</td>
                                <td>{{ $b->kategoris->pluck('nama_kategori')->join(', ') ?: '-' }}</td>
                                <td>
                                    @if($b->is_validated)
                                        <span class="badge bg-success">Tervalidasi</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Validasi</span>
                                    @endif
                                </td>
                                <td class="d-flex gap-1">
                                    @if(!$b->is_validated)
                                        <form action="{{ route('admin.buku.validasi', $b->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-success">Validasi</button>
                                        </form>
                                    @endif
                                    <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST" onsubmit="return confirm('Hapus buku ini?')">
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
    </div>

    <!-- 2. KATEGORI -->
    <div class="tab-pane fade" id="tab-kategori">
        <div class="card-luxury p-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Kelola Kategori Buku</h5>
            <form action="{{ route('admin.kategori.store') }}" method="POST" class="d-flex gap-2 mb-3" style="max-width: 450px;">
                @csrf
                <input type="text" name="nama_kategori" class="form-control" placeholder="Nama Kategori Baru" required>
                <button class="btn btn-maroon">Tambah</button>
            </form>
            <table class="table table-bordered align-middle" style="max-width: 650px;">
                <thead class="table-light"><tr><th>Nama Kategori</th><th width="180">Aksi</th></tr></thead>
                <tbody>
                    @foreach($kategoris as $k)
                        <tr>
                            <td>
                                <form action="{{ route('admin.kategori.update', $k->id) }}" method="POST" class="d-flex gap-2">
                                    @csrf @method('PUT')
                                    <input type="text" name="nama_kategori" class="form-control form-control-sm" value="{{ $k->nama_kategori }}" required>
                                    <button class="btn btn-sm btn-outline-maroon">Edit</button>
                                </form>
                            </td>
                            <td>
                                <form action="{{ route('admin.kategori.destroy', $k->id) }}" method="POST" onsubmit="return confirm('Hapus kategori?')">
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

    <!-- 3. PEMINJAMAN & PENGEMBALIAN -->
    <div class="tab-pane fade" id="tab-pinjam">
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
                                        <form action="{{ route('admin.peminjaman.pinjam', $p->id) }}" method="POST">
                                            @csrf
                                            <button class="btn btn-sm btn-maroon">Setujui Pinjam</button>
                                        </form>
                                    @elseif($p->status_peminjaman === 'Dipinjam')
                                        <form action="{{ route('admin.peminjaman.kembali', $p->id) }}" method="POST">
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
    </div>

    <!-- 4. DATA PETUGAS -->
    <div class="tab-pane fade" id="tab-petugas">
        <div class="card-luxury p-4 mb-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Tambah Akun Petugas</h5>
            <form action="{{ route('admin.petugas.store') }}" method="POST" class="row g-2">
                @csrf
                <div class="col-md-2"><input type="text" name="nama_lengkap" class="form-control" placeholder="Nama Lengkap" required></div>
                <div class="col-md-2"><input type="text" name="username" class="form-control" placeholder="Username" required></div>
                <div class="col-md-2"><input type="email" name="email" class="form-control" placeholder="Email" required></div>
                <div class="col-md-2"><input type="password" name="password" class="form-control" placeholder="Password" required></div>
                <div class="col-md-3"><input type="text" name="alamat" class="form-control" placeholder="Alamat" required></div>
                <div class="col-md-1"><button class="btn btn-maroon w-100">Tambah</button></div>
            </form>
        </div>

        <div class="card-luxury p-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Daftar Petugas</h5>
            <table class="table table-bordered align-middle small">
                <thead class="table-light"><tr><th>Nama</th><th>Username</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($petugas as $pt)
                        <tr>
                            <td>{{ $pt->nama_lengkap }}</td>
                            <td>{{ $pt->username }}</td>
                            <td>{{ $pt->email }}</td>
                            <td>{{ $pt->alamat }}</td>
                            <td>
                                <form action="{{ route('admin.petugas.destroy', $pt->id) }}" method="POST" onsubmit="return confirm('Hapus petugas?')">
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

    <!-- 5. DATA USER -->
    <div class="tab-pane fade" id="tab-user">
        <div class="card-luxury p-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Kelola Data User (Peminjam)</h5>
            <table class="table table-bordered align-middle small">
                <thead class="table-light"><tr><th>Nama Lengkap</th><th>Username</th><th>Email</th><th>Alamat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($users as $usr)
                        <tr>
                            <td>{{ $usr->nama_lengkap }}</td>
                            <td>{{ $usr->username }}</td>
                            <td>{{ $usr->email }}</td>
                            <td>{{ $usr->alamat }}</td>
                            <td>
                                <form action="{{ route('admin.user.destroy', $usr->id) }}" method="POST" onsubmit="return confirm('Hapus user ini?')">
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

    <!-- 6. DATA ULASAN -->
    <div class="tab-pane fade" id="tab-ulasan">
        <div class="card-luxury p-4">
            <h5 class="fw-bold mb-3" style="color: var(--maroon);">Kelola Ulasan Buku</h5>
            <table class="table table-bordered align-middle small">
                <thead class="table-light"><tr><th>User</th><th>Buku</th><th>Rating</th><th>Ulasan</th><th>Aksi</th></tr></thead>
                <tbody>
                    @foreach($ulasans as $ul)
                        <tr>
                            <td>{{ $ul->user->nama_lengkap }}</td>
                            <td>{{ $ul->buku->judul }}</td>
                            <td>{{ $ul->rating }} / 5</td>
                            <td>{{ $ul->ulasan }}</td>
                            <td>
                                <form action="{{ route('admin.ulasan.destroy', $ul->id) }}" method="POST" onsubmit="return confirm('Hapus ulasan?')">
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
</div>
@endsection