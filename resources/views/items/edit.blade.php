@extends('layouts.app')

@section('content')
<div class="container" style="max-width:700px">
    <h3 class="mb-3">Edit Laporan</h3>
    <form action="{{ route('items.update', $item) }}" method="POST" enctype="multipart/form-data">
        @method('PUT')
        @include('items._form')
        <button class="btn btn-primary">Perbarui</button>
        <a href="{{ route('items.show', $item) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection