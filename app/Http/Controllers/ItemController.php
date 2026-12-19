<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Item;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ItemController extends Controller
{
    // Katalog publik (hanya yang masih open)
    public function index()
    {
        $items = Item::with(['category', 'user'])
            ->where('status', 'open')
            ->latest()
            ->paginate(9);

        return view('items.index', compact('items'));
    }

    // Laporan milik saya
    public function myItems()
    {
        $items = Item::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(9);

        return view('items.my', compact('items'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        return view('items.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'type'          => 'required|in:hilang,temuan',
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'location'      => 'required|string|max:255',
            'date_occurred' => 'required|date',
            'image'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }
        unset($data['image']);

        $data['user_id'] = auth()->id();
        $data['status'] = 'open';

        $item = Item::create($data);

        return redirect()->route('items.show', $item)
            ->with('success', 'Laporan berhasil ditambahkan.');
    }

    public function show(Item $item)
    {
        $item->load(['category', 'user']);
        return view('items.show', compact('item'));
    }

    public function edit(Item $item)
    {
        $this->authorizeOwner($item);
        $categories = Category::orderBy('name')->get();
        return view('items.edit', compact('item', 'categories'));
    }

    public function update(Request $request, Item $item)
    {
        $this->authorizeOwner($item);

        $data = $request->validate([
            'category_id'   => 'required|exists:categories,id',
            'type'          => 'required|in:hilang,temuan',
            'title'         => 'required|string|max:255',
            'description'   => 'required|string',
            'location'      => 'required|string|max:255',
            'date_occurred' => 'required|date',
            'image'         => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {
            if ($item->image_path) {
                Storage::disk('public')->delete($item->image_path);
            }
            $data['image_path'] = $request->file('image')->store('items', 'public');
        }
        unset($data['image']);

        $item->update($data);

        return redirect()->route('items.show', $item)
            ->with('success', 'Laporan berhasil diperbarui.');
    }

    // Arsipkan pengumuman/laporan (khusus admin, histori tetap tersimpan)
    public function archive(Item $item)
    {
        abort_unless(auth()->user()->role === 'admin', 403);

        $item->update([
            'status' => 'closed', // ganti ke 'archived' kalau enum DB kalian pakai itu
        ]);

        return back()->with('success', 'Laporan berhasil diarsipkan dan disembunyikan dari katalog aktif.');
    }

    // Hapus permanen (untuk spam / duplikat / salah input)
    public function destroy(Item $item)
    {
        $this->authorizeOwner($item);

        if ($item->image_path) {
            Storage::disk('public')->delete($item->image_path);
        }
        $item->delete();

        return redirect()->route('items.my')
            ->with('success', 'Laporan berhasil dihapus.');
    }

    public function downloadImage(Item $item)
    {
        abort_unless(
            $item->image_path && Storage::disk('public')->exists($item->image_path),
            404
        );

        return Storage::disk('public')->download($item->image_path);
    }

    // Hanya pemilik laporan atau admin
    private function authorizeOwner(Item $item): void
    {
        abort_unless(
            auth()->id() === $item->user_id || auth()->user()->role === 'admin',
            403
        );
    }
}
