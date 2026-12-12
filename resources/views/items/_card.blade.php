<div class="col-md-4 mb-4">
    <div class="card h-100">
        @if ($item->image_path)
            <img src="{{ asset('storage/' . $item->image_path) }}" class="card-img-top" style="height:200px;object-fit:cover" alt="{{ $item->title }}">
        @else
            <div class="bg-light text-center text-muted py-5">Tanpa foto</div>
        @endif
        <div class="card-body">
            <span class="badge {{ $item->type === 'hilang' ? 'bg-danger' : 'bg-success' }}">{{ ucfirst($item->type) }}</span>
            <span class="badge bg-secondary">{{ $item->category->name ?? '-' }}</span>
            <h5 class="card-title mt-2">{{ $item->title }}</h5>
            <p class="card-text text-muted mb-1">{{ $item->location }}</p>
            <small class="text-muted">{{ \Carbon\Carbon::parse($item->date_occurred)->format('d M Y') }}</small>
        </div>
        <div class="card-footer bg-white">
            <a href="{{ route('items.show', $item) }}" class="btn btn-sm btn-primary">Detail</a>
        </div>
    </div>
</div>