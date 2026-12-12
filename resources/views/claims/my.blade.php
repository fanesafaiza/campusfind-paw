@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h3 class="fw-bold mb-0">Riwayat Pengajuan Klaim Saya</h3>
        <a href="{{ route('items.index') }}" class="btn btn-outline-primary btn-sm">
            &larr; Kembali ke Katalog
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card shadow-sm">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th width="5%">No</th>
                            <th>Nama Barang</th>
                            <th>Kategori</th>
                            <th>Ciri Khusus yang Diajukan</th>
                            <th>Bukti Foto</th>
                            <th>Status</th>
                            <th>Token / Tiket</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($claims as $index => $claim)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td class="fw-semibold">
                                    <a href="{{ route('items.show', $claim->item_id) }}" class="text-decoration-none">
                                        {{ $claim->item->title ?? '-' }}
                                    </a>
                                </td>
                                <td>{{ $claim->item->category->name ?? '-' }}</td>
                                <td>{{ $claim->proof_description }}</td>
                                <td>
                                    @if($claim->proof_image)
                                        <a href="{{ route('claims.downloadProof', $claim->id) }}" class="btn btn-sm btn-outline-primary">
                                            Unduh Bukti
                                        </a>
                                    @else
                                        <span class="text-muted small">Tidak dilampirkan</span>
                                    @endif
                                </td>
                                <td>
                                    @if($claim->status === 'approved')
                                        <span class="badge bg-success">Disetujui</span>
                                    @elseif($claim->status === 'rejected')
                                        <span class="badge bg-danger">Ditolak</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Menunggu Verifikasi</span>
                                    @endif
                                </td>
                                <td>
                                    @if($claim->status === 'approved' && $claim->qr_token)
                                        <div class="d-flex flex-column gap-1">
                                            <code>{{ $claim->qr_token }}</code>
                                            <a href="{{ route('claims.pdf', $claim->id) }}" class="btn btn-sm btn-success">
                                                Cetak PDF
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-4">
                                    Anda belum pernah mengajukan klaim barang.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
