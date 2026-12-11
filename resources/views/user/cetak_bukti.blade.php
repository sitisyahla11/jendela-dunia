@extends('layouts.app')
@section('title', 'Cetak Bukti - Jendela Dunia')

@section('content')
<div class="card-luxury p-5 mx-auto" style="max-width: 650px;">
    <div class="text-center border-bottom pb-3 mb-4">
        <h2 class="fw-bold mb-1" style="color: var(--maroon);">Perpustakaan Digital Jendela Dunia</h2>
        <p class="text-muted mb-0">Bukti Transaksi {{ $peminjaman->status_peminjaman }}</p>
    </div>

    <table class="table table-borderless">
        <tr>
            <th width="38%">Nama User</th>
            <td>: {{ $peminjaman->user->nama_lengkap }}</td>
        </tr>
        <tr>
            <th>Judul Buku</th>
            <td>: {{ $peminjaman->buku->judul }}</td>
        </tr>
        <tr>
            <th>Penulis</th>
            <td>: {{ $peminjaman->buku->penulis }}</td>
        </tr>
        <tr>
            <th>Penerbit</th>
            <td>: {{ $peminjaman->buku->penerbit }}</td>
        </tr>
        <tr>
            <th>Tgl. Pinjam</th>
            <td>: {{ $peminjaman->tanggal_peminjaman }}</td>
        </tr>
        <tr>
            <th>Tgl. Kembali</th>
            <td>: {{ $peminjaman->tanggal_pengembalian ?? '-' }}</td>
        </tr>
        <tr>
            <th>Status</th>
            <td>: <span class="badge bg-dark px-3 py-2">{{ $peminjaman->status_peminjaman }}</span></td>
        </tr>
    </table>

    <div class="d-flex justify-content-between mt-4 pt-3 border-top no-print">
        <a href="{{ route('user.riwayat') }}" class="btn btn-outline-secondary">Kembali</a>
        <button onclick="window.print()" class="btn btn-maroon px-4">Cetak Bukti (Print / PDF)</button>
    </div>
</div>
@endsection