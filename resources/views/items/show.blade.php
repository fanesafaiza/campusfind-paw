@extends('layouts.app')

@section('content')
<div class="container" style="max-width:800px">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        @if ($item->image_path)
            <img src="{{ asset('storage/' . $item->image_path) }}" class="card-img-top" style="max-height:400px;object-fit:cover">
        @endif
        <div class="card-body">
            <span class="badge {{ $item->type === 'hilang' ? 'bg-danger' : 'bg-success' }}">{{ ucfirst($item->type) }}</span>
            <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
            <span class="badge bg-info text-dark">{{ $item->status }}</span>

            <h3 class="mt-2">{{ $item->title }}</h3>
            <p>{{ $item->description }}</p>
            <p class="mb-1"><strong>Lokasi:</strong> {{ $item->location }}</p>
            <p class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($item->date_occurred)->format('d M Y') }}</p>
            <p><strong>Dilaporkan oleh:</strong> {{ $item->user->name ?? '-' }}</p>

            @if ($item->image_path)
                <a href="{{ route('items.download', $item) }}" class="btn btn-outline-primary">Unduh Foto</a>
            @endif

            {{-- Tombol "Klaim Barang Ini" ditambahkan Anggota 3 di sini --}}

            @auth
                @if (auth()->id() === $item->user_id || auth()->user()->role === 'admin')
                    <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">Edit</a>
                    <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline"
                          onsubmit="return confirm('Hapus laporan ini?')">
                        @csrf @method('DELETE')
                        <button class="btn btn-danger">Hapus</button>
                    </form>
                @endif
            @endauth
        </div>
    </div>
    <a href="{{ route('items.index') }}" class="d-block mt-3">&larr; Kembali ke katalog</a>
</div>
@endsection