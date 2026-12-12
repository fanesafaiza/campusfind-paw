<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class ClaimController extends Controller
{
    // 1. Proses Simpan Pengajuan Klaim + Upload Foto Bukti (Modul 12 & 14)
    public function store(Request $request, Item $item)
    {
        // Cegah klaim jika barang bukan 'open' atau merupakan laporan milik sendiri
        if ($item->status !== 'open' || $item->user_id === Auth::id()) {
            return back()->with('error', 'Barang ini sudah diklaim atau merupakan laporan Anda sendiri.');
        }

        $validated = $request->validate([
            'proof_description' => 'required|string|min:10',
            'proof_image' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ], [
            'proof_description.required' => 'Ciri-ciri khusus barang wajib diisi untuk verifikasi.',
            'proof_description.min' => 'Jelaskan ciri-ciri khusus barang minimal 10 karakter.',
            'proof_image.image' => 'File bukti harus berupa gambar (JPG, JPEG, atau PNG).',
            'proof_image.max' => 'Ukuran foto bukti maksimal 2 MB.',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_image')) {
            $proofPath = $request->file('proof_image')->store('claims', 'public');
        }

        Claim::create([
            'item_id' => $item->id,
            'user_id' => Auth::id(),
            'proof_description' => $validated['proof_description'],
            'proof_image' => $proofPath,
            'status' => 'pending',
        ]);

        // Ubah status barang menjadi 'claimed' agar tidak diklaim ganda
        $item->update(['status' => 'claimed']);

        // Kompatibel sebelum maupun sesudah package SweetAlert dari Anggota 4 di-merge
        if (function_exists('alert')) {
            alert()->success('Klaim Terkirim', 'Pengajuan klaim Anda sedang diverifikasi oleh Admin.');
        }

        return redirect()->route('claims.my')
            ->with('success', 'Pengajuan klaim berhasil dikirim! Silakan tunggu verifikasi Admin.');
    }

    // 2. Halaman Riwayat Klaim Mahasiswa (/my-claims)
    public function myClaims()
    {
        $claims = Claim::with(['item.category'])
            ->where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('claims.my', compact('claims'));
    }

    // 3. Unduh File Foto Bukti Klaim dari Storage (Syarat Wajib Modul 14)
    public function downloadProof(Claim $claim)
    {
        abort_unless($claim->proof_image && Storage::disk('public')->exists($claim->proof_image), 404);

        return Storage::disk('public')->download($claim->proof_image);
    }
}
