@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px">
    @php $isAdmin = auth()->check() && auth()->user()->role === 'admin'; @endphp
    <h3 class="mb-3">{{ $isAdmin ? 'Input Barang (Logistik)' : 'Lapor Barang Hilang' }}</h3>

    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @if(!$isAdmin)
            <input type="hidden" name="type" value="hilang">
        @endif
        @include('items._form', ['isAdmin' => $isAdmin])
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
