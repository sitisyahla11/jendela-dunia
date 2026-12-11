@extends('layouts.app')
@section('title', $judulLaporan . ' - Jendela Dunia')

@section('content')
<div class="card-luxury p-4 p-md-5">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-4">
        <div>
            <h2 class="fw-bold mb-0" style="color: var(--maroon);">Perpustakaan Digital Jendela Dunia</h2>
            <h5 class="text-muted mb-0">{{ $judulLaporan }}</h5>
        </div>
        <button onclick="window.print()" class="btn btn-maroon no-print">Cetak Laporan</button>
    </div>

    <div class="table-responsive">
        @if($jenis === 'buku')
            <table class="table table-bordered small">
                <thead class="table-light">
                    <tr><th>No</th><th>Judul</th><th>Penulis</th><th>Penerbit</th><th>Tahun</th><th>Stok</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->judul }}</td>
                            <td>{{ $row->penulis }}</td>
                            <td>{{ $row->penerbit }}</td>
                            <td>{{ $row->tahun_terbit }}</td>
                            <td>{{ $row->stok }}</td>
                            <td>{{ $row->is_validated ? 'Tervalidasi' : 'Belum Validasi' }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($jenis === 'user' || $jenis === 'petugas')
            <table class="table table-bordered small">
                <thead class="table-light">
                    <tr><th>No</th><th>Nama Lengkap</th><th>Username</th><th>Email</th><th>Alamat</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->nama_lengkap }}</td>
                            <td>{{ $row->username }}</td>
                            <td>{{ $row->email }}</td>
                            <td>{{ $row->alamat }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @elseif($jenis === 'peminjaman')
            <table class="table table-bordered small">
                <thead class="table-light">
                    <tr><th>No</th><th>Nama User</th><th>Judul Buku</th><th>Tgl. Pinjam</th><th>Tgl. Kembali</th><th>Status</th></tr>
                </thead>
                <tbody>
                    @foreach($data as $i => $row)
                        <tr>
                            <td>{{ $i + 1 }}</td>
                            <td>{{ $row->user->nama_lengkap }}</td>
                            <td>{{ $row->buku->judul }}</td>
                            <td>{{ $row->tanggal_peminjaman }}</td>
                            <td>{{ $row->tanggal_pengembalian ?? '-' }}</td>
                            <td>{{ $row->status_peminjaman }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    </div>
</div>
@endsection