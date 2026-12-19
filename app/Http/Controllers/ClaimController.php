<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClaimController extends Controller
{
    public function myClaims()
    {
        $claims = Claim::with(['item.category'])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('claims.my', compact('claims'));
    }

    public function store(Request $request, Item $item)
    {
        $user = auth()->user();

        // Guard satu pintu dijalankan sebelum validasi input
        if (
            $user->role !== 'mahasiswa'
            || $item->type !== 'temuan'
            || $item->status !== 'open'
            || (int) $item->user_id === (int) $user->id
        ) {
            return back()->with('error', 'Barang ini tidak dapat diklaim.');
        }

        $validated = $request->validate([
            'proof_description' => ['required', 'string', 'min:10'],
            'proof_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ], [
            'proof_description.required' => 'Ciri-ciri khusus barang wajib diisi.',
            'proof_description.min' => 'Jelaskan ciri-ciri khusus barang minimal 10 karakter.',
            'proof_image.image' => 'File bukti harus berupa gambar.',
            'proof_image.mimes' => 'Format foto bukti yang diizinkan hanya JPG, JPEG, atau PNG.',
            'proof_image.max' => 'Ukuran foto bukti maksimal 2 MB.',
        ]);

        $result = DB::transaction(function () use ($request, $item, $user, $validated) {
            $lockedItem = Item::whereKey($item->id)->lockForUpdate()->firstOrFail();

            if (
                $lockedItem->type !== 'temuan'
                || $lockedItem->status !== 'open'
                || (int) $lockedItem->user_id === (int) $user->id
            ) {
                return ['ok' => false, 'message' => 'Barang ini tidak dapat diklaim.'];
            }

            $alreadyClaimed = $lockedItem->claims()
                ->where('user_id', $user->id)
                ->whereIn('status', ['pending', 'approved'])
                ->exists();

            if ($alreadyClaimed) {
                return ['ok' => false, 'message' => 'Kamu sudah memiliki klaim aktif untuk barang ini.'];
            }

            $proofPath = null;
            if ($request->hasFile('proof_image')) {
                $proofPath = $request->file('proof_image')->store('claims', 'public');
            }

            Claim::create([
                'item_id' => $lockedItem->id,
                'user_id' => $user->id,
                'proof_description' => $validated['proof_description'],
                'proof_image' => $proofPath,
                'status' => 'pending',
            ]);

            return ['ok' => true];
        });

        if (! $result['ok']) {
            return redirect()->route('claims.my')->with('error', $result['message']);
        }

        return redirect()->route('claims.my')->with('success', 'Pengajuan klaim berhasil dikirim.');
    }

    public function downloadProof(Claim $claim)
    {
        $user = auth()->user();

        abort_unless($user->role === 'admin' || (int) $claim->user_id === (int) $user->id, 403);
        abort_unless($claim->proof_image && Storage::disk('public')->exists($claim->proof_image), 404);

        return Storage::disk('public')->download($claim->proof_image);
    }
}
