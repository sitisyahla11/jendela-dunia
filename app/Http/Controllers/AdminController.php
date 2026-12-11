<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    public function dashboard()
    {
        $kategoris = KategoriBuku::latest()->get();
        $bukus = Buku::with('kategoris')->latest()->get();
        $petugas = User::where('role', 'petugas')->latest()->get();
        $users = User::where('role', 'user')->latest()->get();
        $peminjamans = Peminjaman::with(['user', 'buku'])->latest()->get();
        $ulasans = UlasanBuku::with(['user', 'buku'])->latest()->get();

        return view('admin.dashboard', compact(
            'kategoris', 'bukus', 'petugas', 'users', 'peminjamans', 'ulasans'
        ));
    }

    // --- KATEGORI ---
    public function storeKategori(Request $request)
    {
        $request->validate(['nama_kategori' => ['required', 'string', 'max:255']]);
        KategoriBuku::create(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function updateKategori(Request $request, $id)
    {
        $request->validate(['nama_kategori' => ['required', 'string', 'max:255']]);
        KategoriBuku::findOrFail($id)->update(['nama_kategori' => $request->nama_kategori]);
        return back()->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroyKategori($id)
    {
        KategoriBuku::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus.');
    }

    // --- BUKU & VALIDASI ---
    public function storeBuku(Request $request)
    {
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer'],
            'stok' => ['required', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kategori_ids' => ['nullable', 'array'],
        ]);

        $coverPath = null;
        if ($request->hasFile('cover')) {
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $buku = Buku::create([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'penerbit' => $validated['penerbit'],
            'tahun_terbit' => $validated['tahun_terbit'],
            'stok' => $validated['stok'],
            'cover' => $coverPath,
            'is_validated' => true,
        ]);

        if (!empty($validated['kategori_ids'])) {
            $buku->kategoris()->sync($validated['kategori_ids']);
        }

        return back()->with('success', 'Buku berhasil ditambahkan dan tervalidasi.');
    }

    public function updateBuku(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $validated = $request->validate([
            'judul' => ['required', 'string', 'max:255'],
            'penulis' => ['required', 'string', 'max:255'],
            'penerbit' => ['required', 'string', 'max:255'],
            'tahun_terbit' => ['required', 'integer'],
            'stok' => ['required', 'integer', 'min:0'],
            'cover' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'kategori_ids' => ['nullable', 'array'],
        ]);

        $coverPath = $buku->cover;
        if ($request->hasFile('cover')) {
            if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
                Storage::disk('public')->delete($buku->cover);
            }
            $coverPath = $request->file('cover')->store('covers', 'public');
        }

        $buku->update([
            'judul' => $validated['judul'],
            'penulis' => $validated['penulis'],
            'penerbit' => $validated['penerbit'],
            'tahun_terbit' => $validated['tahun_terbit'],
            'stok' => $validated['stok'],
            'cover' => $coverPath,
        ]);

        $buku->kategoris()->sync($validated['kategori_ids'] ?? []);

        return back()->with('success', 'Data buku berhasil diperbarui.');
    }

    public function destroyBuku($id)
    {
        $buku = Buku::findOrFail($id);

        if ($buku->cover && Storage::disk('public')->exists($buku->cover)) {
            Storage::disk('public')->delete($buku->cover);
        }

        $buku->delete();

        return back()->with('success', 'Data buku berhasil dihapus.');
    }

    public function validasiBuku($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->update(['is_validated' => true]);
        return back()->with('success', 'Buku berhasil divalidasi dan tampil di katalog.');
    }

    // --- KELOLA PETUGAS (CRUD) ---
    public function storePetugas(Request $request)
    {
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
        ]);

        User::create([
            'username' => $validated['username'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'nama_lengkap' => $validated['nama_lengkap'],
            'alamat' => $validated['alamat'],
            'role' => 'petugas',
        ]);

        return back()->with('success', 'Akun petugas berhasil ditambahkan.');
    }

    public function updatePetugas(Request $request, $id)
    {
        $petugas = User::where('role', 'petugas')->findOrFail($id);
        $validated = $request->validate([
            'username' => ['required', 'string', 'max:255', 'unique:users,username,' . $petugas->id],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $petugas->id],
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'password' => ['nullable', 'string', 'min:6'],
        ]);

        $data = [
            'username' => $validated['username'],
            'email' => $validated['email'],
            'nama_lengkap' => $validated['nama_lengkap'],
            'alamat' => $validated['alamat'],
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petugas->update($data);
        return back()->with('success', 'Data petugas berhasil diperbarui.');
    }

    public function destroyPetugas($id)
    {
        User::where('role', 'petugas')->findOrFail($id)->delete();
        return back()->with('success', 'Akun petugas berhasil dihapus.');
    }

    // --- KELOLA USER (RUD) ---
    public function updateUser(Request $request, $id)
    {
        $user = User::where('role', 'user')->findOrFail($id);
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'alamat' => ['required', 'string'],
        ]);

        $user->update($validated);
        return back()->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroyUser($id)
    {
        User::where('role', 'user')->findOrFail($id)->delete();
        return back()->with('success', 'Data user berhasil dihapus.');
    }

    // --- PEMINJAMAN & PENGEMBALIAN ---
    public function konfirmasiPinjam($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        if ($peminjaman->status_peminjaman === 'Menunggu') {
            if ($peminjaman->buku->stok < 1) {
                return back()->with('error', 'Stok buku tidak mencukupi.');
            }
            $peminjaman->update([
                'status_peminjaman' => 'Dipinjam',
                'tanggal_peminjaman' => $peminjaman->tanggal_peminjaman ?? now()->toDateString(),
            ]);
            $peminjaman->buku->decrement('stok');
        }

        return back()->with('success', 'Status peminjaman diubah menjadi Dipinjam.');
    }

    public function konfirmasiKembali($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        if ($peminjaman->status_peminjaman !== 'Dikembalikan') {
            $peminjaman->update([
                'status_peminjaman' => 'Dikembalikan',
                'tanggal_pengembalian' => now()->toDateString(),
            ]);
            $peminjaman->buku->increment('stok');
        }

        return back()->with('success', 'Status peminjaman diubah menjadi Dikembalikan.');
    }

    // --- KELOLA ULASAN (CRUD) ---
    public function destroyUlasan($id)
    {
        UlasanBuku::findOrFail($id)->delete();
        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    // --- GENERATE LAPORAN ---
    public function cetakLaporan($jenis)
    {
        return match ($jenis) {
            'buku' => view('laporan.cetak', [
                'judulLaporan' => 'Laporan Data Buku',
                'jenis' => 'buku',
                'data' => Buku::with('kategoris')->get(),
            ]),
            'user' => view('laporan.cetak', [
                'judulLaporan' => 'Laporan Data User',
                'jenis' => 'user',
                'data' => User::where('role', 'user')->get(),
            ]),
            'petugas' => view('laporan.cetak', [
                'judulLaporan' => 'Laporan Data Petugas',
                'jenis' => 'petugas',
                'data' => User::where('role', 'petugas')->get(),
            ]),
            'peminjaman' => view('laporan.cetak', [
                'judulLaporan' => 'Laporan Peminjaman & Pengembalian',
                'jenis' => 'peminjaman',
                'data' => Peminjaman::with(['user', 'buku'])->latest()->get(),
            ]),
            default => abort(404),
        };
    }
}