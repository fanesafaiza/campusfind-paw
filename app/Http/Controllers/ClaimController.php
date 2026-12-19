<?php

namespace App\Http\Controllers;

use App\Models\Claim;
use App\Models\Item;
use Illuminate\Http\Request;

class ClaimController extends Controller
{
    public function myClaims()
    {
        $claims = Claim::with('item')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('claims.my', compact('claims'));
    }

    public function store(Request $request, Item $item)
    {
        $validated = $request->validate([
            'proof_description' => ['required', 'string', 'min:10'],
            'proof_photo' => ['nullable', 'image', 'max:2048'],
        ]);

        if (auth()->user()->role !== 'mahasiswa'
            || $item->type !== 'temuan'
            || $item->status !== 'open'
            || (int) $item->user_id === (int) auth()->id()) {
            return back()->with('error', 'Barang ini tidak dapat diklaim.');
        }

        $alreadyClaimed = $item->claims()
            ->where('user_id', auth()->id())
            ->exists();

        if ($alreadyClaimed) {
            return redirect()->route('claims.my')->with('error', 'Kamu sudah mengajukan klaim untuk barang ini.');
        }

        $proofPath = null;
        if ($request->hasFile('proof_photo')) {
            $proofPath = $request->file('proof_photo')->store('claims', 'public');
        }

        Claim::create([
            'item_id' => $item->id,
            'user_id' => auth()->id(),
            'proof_description' => $validated['proof_description'],
            'proof_photo' => $proofPath,
            'status' => 'pending',
        ]);

        return redirect()->route('claims.my')->with('success', 'Pengajuan klaim berhasil dikirim.');
    }
}
