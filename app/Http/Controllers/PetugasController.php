<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetugasController extends Controller
{
    public function dashboard()
    {
        $bukus = Buku::with('kategoris')->latest()->get();
        $kategoris = KategoriBuku::all();
        $peminjamans = Peminjaman::with(['user', 'buku'])->latest()->get();

        return view('petugas.dashboard', compact('bukus', 'kategoris', 'peminjamans'));
    }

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
            'is_validated' => false,
        ]);

        if (!empty($validated['kategori_ids'])) {
            $buku->kategoris()->sync($validated['kategori_ids']);
        }

        return back()->with('success', 'Data buku ditambahkan dan menunggu validasi Admin.');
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
            'is_validated' => false,
        ]);

        $buku->kategoris()->sync($validated['kategori_ids'] ?? []);

        return back()->with('success', 'Data buku berhasil diperbarui dan menunggu validasi ulang Admin.');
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

        return back()->with('success', 'Peminjaman dikonfirmasi (Dipinjam).');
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

        return back()->with('success', 'Pengembalian dikonfirmasi (Dikembalikan).');
    }

    public function cetakLaporan($jenis)
    {
        return match ($jenis) {
            'buku' => view('laporan.cetak', [
                'judulLaporan' => 'Laporan Data Buku',
                'jenis' => 'buku',
                'data' => Buku::with('kategoris')->get(),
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