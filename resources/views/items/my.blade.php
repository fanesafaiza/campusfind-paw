@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Laporan Saya</h3>
        <a href="{{ route('items.create') }}" class="btn btn-primary">+ Lapor Barang</a>
    </div>

    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="row">
        @forelse ($items as $item)
            @include('items._card')
        @empty
            <p class="text-muted">Kamu belum membuat laporan.</p>
        @endforelse
    </div>

    {{ $items->links('pagination::bootstrap-5') }}
</div>
@endsection