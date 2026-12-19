@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
        <div>
            <h3 class="mb-0">Katalog Barang Temuan</h3>
            <small class="text-muted">Barang fisik di logistik yang siap diajukan klaim</small>
        </div>
        @auth
            @if(auth()->user()->role === 'admin')
                <a href="{{ route('items.create') }}" class="btn btn-primary">+ Input Temuan</a>
            @endif
        @endauth
    </div>

    <form method="GET" action="{{ route('items.index') }}" class="row g-2 mb-4">
        <div class="col-md-6">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari nama barang atau lokasi...">
        </div>
        <div class="col-md-4">
            <select name="category_id" class="form-select">
                <option value="">Semua Kategori</option>
                @foreach(($categories ?? []) as $category)
                    <option value="{{ $category->id }}" @selected(request('category_id') == $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-outline-primary w-100">Filter</button>
            @if(request()->hasAny(['q', 'category_id']))
                <a href="{{ route('items.index') }}" class="btn btn-outline-secondary">Reset</a>
            @endif
        </div>
    </form>

    <div class="row">
        @forelse ($items as $item)
            @include('items._card')
        @empty
            <p class="text-muted">Belum ada barang temuan yang sesuai.</p>
        @endforelse
    </div>

    {{ $items->withQueryString()->links('pagination::bootstrap-5') }}
</div>
@endsection
