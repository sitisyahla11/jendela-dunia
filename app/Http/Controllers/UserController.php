<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use App\Models\Peminjaman;
use App\Models\UlasanBuku;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = Buku::with(['kategoris', 'ulasans.user'])
            ->where('is_validated', true);

        if ($request->filled('kategori')) {
            $query->whereHas('kategoris', function ($q) use ($request) {
                $q->where('kategori_bukus.id', $request->kategori);
            });
        }

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('judul', 'like', "%{$cari}%")
                  ->orWhere('penulis', 'like', "%{$cari}%")
                  ->orWhere('penerbit', 'like', "%{$cari}%");
            });
        }

        $bukus = $query->latest()->get();
        $kategoris = KategoriBuku::all();

        return view('user.katalog', compact('bukus', 'kategoris'));
    }

    public function ajukanPinjam($buku_id)
    {
        $buku = Buku::where('is_validated', true)->findOrFail($buku_id);

        if ($buku->stok < 1) {
            return back()->with('error', 'Stok buku sedang habis.');
        }

        $sudahPinjam = Peminjaman::where('user_id', auth()->id())
            ->where('buku_id', $buku->id)
            ->whereIn('status_peminjaman', ['Menunggu', 'Dipinjam'])
            ->exists();

        if ($sudahPinjam) {
            return back()->with('error', 'Kamu masih memiliki pengajuan atau peminjaman aktif untuk buku ini.');
        }

        Peminjaman::create([
            'user_id' => auth()->id(),
            'buku_id' => $buku->id,
            'tanggal_peminjaman' => now()->toDateString(),
            'tanggal_pengembalian' => null,
            'status_peminjaman' => 'Menunggu',
        ]);

        return redirect()->route('user.riwayat')->with('success', 'Pengajuan peminjaman berhasil dikirim. Menunggu konfirmasi Admin/Petugas.');
    }

    public function ajukanKembali($id)
    {
        $peminjaman = Peminjaman::where('user_id', auth()->id())->findOrFail($id);

        if ($peminjaman->status_peminjaman !== 'Dipinjam') {
            return back()->with('error', 'Hanya peminjaman berstatus Dipinjam yang dapat diajukan pengembalian.');
        }

        $peminjaman->update([
            'tanggal_pengembalian' => now()->toDateString(),
            'status_peminjaman' => 'Dikembalikan',
        ]);

        $peminjaman->buku->increment('stok');

        return back()->with('success', 'Buku berhasil dikembalikan.');
    }

    public function riwayat()
    {
        $peminjamans = Peminjaman::with('buku')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $ulasans = UlasanBuku::with('buku')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        $bukuDipinjam = Buku::where('is_validated', true)->get();

        return view('user.riwayat', compact('peminjamans', 'ulasans', 'bukuDipinjam'));
    }

    public function storeUlasan(Request $request)
    {
        $validated = $request->validate([
            'buku_id' => ['required', 'exists:bukus,id'],
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ulasan' => ['required', 'string'],
        ]);

        UlasanBuku::create([
            'user_id' => auth()->id(),
            'buku_id' => $validated['buku_id'],
            'rating' => $validated['rating'],
            'ulasan' => $validated['ulasan'],
        ]);

        return back()->with('success', 'Ulasan berhasil disimpan.');
    }

    public function updateUlasan(Request $request, $id)
    {
        $ulasan = UlasanBuku::where('user_id', auth()->id())->findOrFail($id);

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'ulasan' => ['required', 'string'],
        ]);

        $ulasan->update($validated);

        return back()->with('success', 'Ulasan berhasil diperbarui.');
    }

    public function destroyUlasan($id)
    {
        $ulasan = UlasanBuku::where('user_id', auth()->id())->findOrFail($id);
        $ulasan->delete();

        return back()->with('success', 'Ulasan berhasil dihapus.');
    }

    public function cetakBukti($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('user.cetak_bukti', compact('peminjaman'));
    }
}