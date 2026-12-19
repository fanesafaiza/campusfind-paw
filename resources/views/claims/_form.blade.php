<div class="card border-primary mt-4 shadow-sm">
    <div class="card-header bg-primary text-white fw-semibold">
        Ajukan Klaim Kepemilikan
    </div>
    <div class="card-body">
        <p class="text-muted small mb-3">
            Sertakan ciri spesifik atau bukti kepemilikan yang tidak terlihat jelas di foto agar admin dapat memverifikasi klaim kamu.
        </p>

        <form action="{{ route('claims.store', $item->id) }}" method="POST" enctype="multipart/form-data"
              onsubmit="if (!confirm('Kirim pengajuan klaim dengan data ini?')) return false; const btn = this.querySelector('button[type=submit]'); btn.disabled = true; btn.innerText = 'Mengirim...';">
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
                <div class="form-text">Minimal 10 karakter.</div>
                @error('proof_description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="proof_image" class="form-label fw-medium">
                    Foto Bukti Pendukung (Opsional)
                </label>
                <input
                    type="file"
                    name="proof_image"
                    id="proof_image"
                    accept="image/jpeg,image/png,image/jpg"
                    class="form-control @error('proof_image') is-invalid @enderror"
                >
                <div class="form-text">Format JPG, JPEG, atau PNG, maksimal 2 MB.</div>
                @error('proof_image')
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
