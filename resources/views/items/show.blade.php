@extends('layouts.app')

@section('content')
<div class="container py-3" style="max-width:800px">
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="card shadow-sm">
        @if ($item->image_path)
            <img src="{{ asset('storage/' . $item->image_path) }}" class="card-img-top"
                 alt="{{ $item->title }}" style="max-height:400px;object-fit:cover">
        @endif

        <div class="card-body">
            <div class="d-flex flex-wrap gap-1 mb-2">
                <span class="badge {{ $item->type === 'hilang' ? 'bg-danger' : 'bg-success' }}">
                    {{ ucfirst($item->type) }}
                </span>
                <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
                <span class="badge bg-info text-dark">{{ $item->status }}</span>
            </div>

            <h3 class="mt-2 mb-2">{{ $item->title }}</h3>
            <p class="text-muted">{{ $item->description }}</p>

            <ul class="list-unstyled small mb-4">
                <li class="mb-1"><strong>Lokasi:</strong> {{ $item->location }}</li>
                <li class="mb-1"><strong>Tanggal:</strong> {{ \Carbon\Carbon::parse($item->date_occurred)->format('d M Y') }}</li>
                <li><strong>Dilaporkan oleh:</strong> {{ $item->user->name ?? '-' }}</li>
            </ul>

            @php
                $user = auth()->user();
                $canClaim = false;
                $alreadyClaimed = false;

                if ($user) {
                    $canClaim = $user->role === 'mahasiswa'
                        && $item->type === 'temuan'
                        && $item->status === 'open'
                        && (int) $user->id !== (int) $item->user_id;

                    if ($canClaim) {
                        $alreadyClaimed = $item->claims()
                            ->where('user_id', $user->id)
                            ->whereIn('status', ['pending', 'approved'])
                            ->exists();
                    }
                }
            @endphp

            <div class="d-flex flex-wrap gap-2 align-items-center">
                @if ($item->image_path)
                    <a href="{{ route('items.download', $item) }}" class="btn btn-outline-primary">
                        Unduh Foto
                    </a>
                @endif

                @auth
                    @if ($canClaim)
                        @if ($alreadyClaimed)
                            <a href="{{ route('claims.my') }}" class="btn btn-outline-success">
                                Klaim Sudah Diajukan
                            </a>
                        @else
                            <button type="button" class="btn btn-primary"
                                    data-bs-toggle="collapse" data-bs-target="#claimFormCollapse"
                                    aria-expanded="{{ $errors->any() ? 'true' : 'false' }}"
                                    aria-controls="claimFormCollapse">
                                Klaim Barang Ini
                            </button>
                        @endif
                    @endif

                    @if ((int) auth()->id() === (int) $item->user_id || auth()->user()->role === 'admin')
                        <a href="{{ route('items.edit', $item) }}" class="btn btn-warning">Edit</a>
                        <form action="{{ route('items.destroy', $item) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Hapus laporan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Hapus</button>
                        </form>
                    @endif
                @endauth
            </div>

            @auth
                @if ($canClaim && ! $alreadyClaimed)
                    <div class="collapse {{ $errors->any() ? 'show' : '' }} mt-3" id="claimFormCollapse">
                        @if (\Illuminate\Support\Facades\View::exists('claims._form'))
                            @include('claims._form', ['item' => $item])
                        @else
                            <div class="alert alert-warning mb-0">
                                Partial form klaim (<code>claims._form</code>) belum ditemukan.
                            </div>
                        @endif
                    </div>
                @elseif (! $canClaim)
                    @if ((int) auth()->id() === (int) $item->user_id)
                        <div class="alert alert-secondary mt-3 mb-0">
                            Ini adalah laporan yang kamu buat sendiri.
                        </div>
                    @elseif ($item->type === 'hilang')
                        <div class="alert alert-secondary mt-3 mb-0">
                            Ini adalah pengumuman <strong>barang hilang</strong>. Jika menemukannya, laporkan sebagai barang temuan atau serahkan ke Admin/Pos Keamanan.
                        </div>
                    @elseif ($item->status !== 'open')
                        <div class="alert alert-info mt-3 mb-0">
                            Barang ini sudah tidak menerima klaim baru (status: <strong>{{ strtoupper($item->status) }}</strong>).
                        </div>
                    @elseif (auth()->user()->role === 'admin')
                        <div class="alert alert-light border mt-3 mb-0">
                            Akun Admin memverifikasi klaim melalui Dashboard Admin.
                        </div>
                    @endif
                @endif
            @else
                @if ($item->type === 'temuan' && $item->status === 'open')
                    <div class="alert alert-light border mt-3 mb-0 d-flex justify-content-between align-items-center flex-wrap gap-2">
                        <span>Login dengan akun mahasiswa untuk mengajukan klaim barang temuan ini.</span>
                        <a href="{{ route('login') }}" class="btn btn-primary btn-sm">Login</a>
                    </div>
                @endif
            @endauth
        </div>
    </div>

    <a href="{{ route('items.index') }}" class="d-block mt-3 text-decoration-none">&larr; Kembali ke katalog</a>
</div>
@endsection
