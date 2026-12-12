@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3>Katalog Barang</h3>
        @auth
            <a href="{{ route('items.create') }}" class="btn btn-primary">+ Lapor Barang</a>
        @endauth
    </div>

    <div class="row">
        @forelse ($items as $item)
            @include('items._card')
        @empty
            <p class="text-muted">Belum ada laporan barang.</p>
        @endforelse
    </div>

    {{ $items->links('pagination::bootstrap-5') }}
</div>
@endsection