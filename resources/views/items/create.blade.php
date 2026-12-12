@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px">
    <h3 class="mb-3">Lapor Barang</h3>
    <form action="{{ route('items.store') }}" method="POST" enctype="multipart/form-data">
        @include('items._form')
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('items.index') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection