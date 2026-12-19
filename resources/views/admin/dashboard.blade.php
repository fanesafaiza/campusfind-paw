@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-0">Dashboard Admin CampusFind</h3>
        <small class="text-muted">Ringkasan laporan, pengumuman barang hilang, verifikasi klaim, dan data barang</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('items.create') }}" class="btn btn-success">+ Input Temuan</a>
        <a href="{{ route('admin.categories.index') }}" class="btn btn-primary">Kelola Kategori</a>
    </div>
</div>

{{-- Kartu Ringkasan --}}
<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-primary text-white">
            <div class="card-body">
                <div class="small">Total Barang</div>
                <h2 class="fw-bold mb-0">{{ $totalItems }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-success text-white">
            <div class="card-body">
                <div class="small">Barang Status Open</div>
                <h2 class="fw-bold mb-0">{{ $openItems }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-warning text-dark">
            <div class="card-body">
                <div class="small">Klaim Menunggu</div>
                <h2 class="fw-bold mb-0">{{ $pendingClaims }}</h2>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card border-0 shadow-sm bg-info text-dark">
            <div class="card-body">
                <div class="small">Total Kategori</div>
                <h2 class="fw-bold mb-0">{{ $totalCategories }}</h2>
            </div>
        </div>
    </div>
</div>

{{-- Announce / Pengumuman Barang Hilang (Open) --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Announce Barang Hilang (Aktif)</div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Kategori</th>
                    <th>Lokasi</th>
                    <th>Pelapor</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lostAnnouncements as $index => $item)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $item->title }}</td>
                    <td>{{ $item->category->name ?? '-' }}</td>
                    <td>{{ $item->location }}</td>
                    <td>{{ $item->user->name ?? '-' }}</td>
                    <td class="text-center">
                        <form action="{{ route('admin.items.archive', $item->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="button" class="btn btn-sm btn-outline-secondary btn-confirm" data-msg="Arsipkan pengumuman barang hilang ini?">
                                Arsipkan
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Tidak ada pengumuman barang hilang aktif.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel Verifikasi Klaim --}}
<div class="card border-0 shadow-sm mb-4">
    <div class="card-header bg-white fw-bold">Verifikasi Pengajuan Klaim</div>
    <div class="card-body table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Barang</th>
                    <th>Pengaju (NIM)</th>
                    <th>Bukti Klaim</th>
                    <th>Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($claims as $index => $claim)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td class="fw-semibold">{{ $claim->item->title ?? '-' }}</td>
                    <td>
                        {{ $claim->user->name ?? '-' }}<br>
                        <small class="text-muted">{{ $claim->user->nim ?? '-' }}</small>
                    </td>
                    <td>{{ Str::limit($claim->proof_description, 50) }}</td>
                    <td>
                        @if($claim->status === 'pending')
                            <span class="badge bg-warning text-dark">Pending</span>
                        @elseif($claim->status === 'approved')
                            <span class="badge bg-success">Approved</span>
                        @else
                            <span class="badge bg-danger">Rejected</span>
                        @endif
                    </td>
                    <td class="text-center">
                        @if($claim->status === 'pending')
                            <form action="{{ route('admin.claims.approve', $claim->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="button" class="btn btn-sm btn-success btn-confirm" data-msg="Setujui pengajuan klaim ini?">Setujui</button>
                            </form>
                            <form action="{{ route('admin.claims.reject', $claim->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('PATCH')
                                <button type="button" class="btn btn-sm btn-danger btn-confirm" data-msg="Tolak pengajuan klaim ini?">Tolak</button>
                            </form>
                        @elseif($claim->status === 'approved')
                            <a href="{{ route('claims.pdf', $claim->id) }}" target="_blank" class="btn btn-sm btn-outline-primary">
                                Cetak PDF & QR
                            </a>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center text-muted py-3">Belum ada pengajuan klaim.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- Tabel DataTables Semua Barang + Filter --}}
<div class="card border-0 shadow-sm">
    <div class="card-header bg-white fw-bold">Semua Laporan Barang (DataTables)</div>
    <div class="card-body">
        <div class="row g-2 mb-3">
            <div class="col-md-4">
                <select id="filterType" class="form-select form-select-sm">
                    <option value="">Semua Tipe</option>
                    <option value="temuan">Temuan</option>
                    <option value="hilang">Hilang</option>
                </select>
            </div>
            <div class="col-md-4">
                <select id="filterCategory" class="form-select form-select-sm">
                    <option value="">Semua Kategori</option>
                    @foreach(($categories ?? []) as $category)
                        <option value="{{ $category->id }}">{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <select id="filterStatus" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="open">Open</option>
                    <option value="claimed">Claimed</option>
                    <option value="closed">Closed</option>
                </select>
            </div>
        </div>
        <div class="table-responsive">
            <table id="itemsTable" class="table table-bordered table-striped w-100">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Judul Barang</th>
                        <th>Kategori</th>
                        <th>Tipe</th>
                        <th>Lokasi</th>
                        <th>Tanggal</th>
                        <th>Pelapor</th>
                        <th>Status</th>
                    </tr>
                </thead>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function() {
        const table = $('#itemsTable').DataTable({
            processing: true,
            serverSide: true,
            ajax: {
                url: "{{ route('admin.items.data') }}",
                data: function (d) {
                    d.type = $('#filterType').val();
                    d.category_id = $('#filterCategory').val();
                    d.status = $('#filterStatus').val();
                }
            },
            columns: [
                { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false },
                { data: 'title', name: 'title' },
                { data: 'category_name', name: 'category.name' },
                { data: 'type', name: 'type' },
                { data: 'location', name: 'location' },
                { data: 'date_occurred', name: 'date_occurred' },
                { data: 'reporter_name', name: 'user.name' },
                { data: 'status', name: 'status' }
            ]
        });

        $('#filterType, #filterCategory, #filterStatus').on('change', function () {
            table.ajax.reload();
        });

        $(document).on('click', '.btn-confirm', function(e) {
            e.preventDefault();
            let form = $(this).closest('form');
            let message = $(this).data('msg');
            Swal.fire({
                title: 'Konfirmasi',
                text: message,
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'Ya, Lanjutkan',
                cancelButtonText: 'Batal'
            }).then((result) => {
                if (result.isConfirmed) {
                    form.submit();
                }
            });
        });
    });
</script>
@endpush
