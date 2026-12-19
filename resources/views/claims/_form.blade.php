<div class="card border-primary mt-4 shadow-sm">
    <div class="card-header bg-primary text-white fw-semibold">
        Ajukan Klaim Kepemilikan
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">
            Sertakan ciri spesifik atau bukti kepemilikan yang tidak terlihat jelas di foto agar admin dapat memverifikasi klaim kamu.
        </p>

        <form action="{{ route('claims.store', $item->id) }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="mb-3">
                <label for="proof_description" class="form-label fw-medium">
                    Alasan / Ciri Bukti Kepemilikan <span class="text-danger">*</span>
                </label>
                <textarea
                    name="proof_description"
                    id="proof_description"
                    rows="4"
                    class="form-control @error('proof_description') is-invalid @enderror"
                    placeholder="Contoh: Warna casing dalam, stiker di bagian belakang, isi dompet, atau waktu terakhir terlihat..."
                    required
                >{{ old('proof_description') }}</textarea>
                @error('proof_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="proof_photo" class="form-label fw-medium">
                    Foto Bukti Pendukung (Opsional)
                </label>
                <input
                    type="file"
                    name="proof_photo"
                    id="proof_photo"
                    accept="image/*"
                    class="form-control @error('proof_photo') is-invalid @enderror"
                >
                @error('proof_photo')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex justify-content-end gap-2">
                <button type="submit" class="btn btn-primary">
                    Kirim Pengajuan Klaim
                </button>
            </div>
        </form>
    </div>
</div>
