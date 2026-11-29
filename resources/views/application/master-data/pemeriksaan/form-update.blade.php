<style>
    .ent-modal-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
    }

    .ent-form-control {
        border: 1px solid rgba(99, 102, 241, 0.28);
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 600;
        padding: 8px 12px;
    }

    .ent-form-control:focus {
        border-color: #4f46e5;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
    }

    .ent-form-readonly {
        background-color: rgba(100, 116, 139, 0.08);
        border: 1px dashed rgba(99, 102, 241, 0.35);
        border-radius: 10px;
        font-size: 0.84rem;
        font-weight: 700;
        padding: 8px 12px;
    }
</style>

<div class="modal-content border-0" style="border-radius: 18px; overflow: hidden;">
    <div class="modal-header py-3 px-4 ent-modal-header d-flex justify-content-between align-items-center">
        <div>
            <span class="badge rounded-pill mb-1" style="background: rgba(251, 191, 36, 0.18); border: 1px solid rgba(251, 191, 36, 0.45); color: #fde68a; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em;">
                <i class="fas fa-sliders-h me-1"></i> EDIT MASTER PEMERIKSAAN
            </span>
            <h5 class="mb-0 fw-bold text-white" id="staticBackdropLabel">
                <i class="far fa-edit me-2 text-warning"></i>Update Data Pemeriksaan
            </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body p-4">
        <form id="form-update-pemeriksaan" class="row g-3" action="{{ route('master_pemeriksaan_update_save') }}" method="post">
            @csrf
            <!-- Input Hidden Kode Layanan Lama -->
            <input type="hidden" name="kode_layanan" value="{{ $data->kode_layanan }}">

            <div class="col-md-6">
                <label class="form-label fw-bold small">Kode Layanan</label>
                <input class="form-control ent-form-readonly font-mono-code text-primary" type="text" value="{{ $data->kode_layanan }}" readonly />
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold small">Tipe Layanan <span class="text-danger">*</span></label>
                <select name="tipe_layanan_id" class="form-select ent-form-control" required>
                    <option value="">-- Pilih Tipe Layanan --</option>
                    @foreach ($cat as $cats)
                    <option value="{{ $cats->id }}" {{ $data->tipe_layanan_id == $cats->id ? 'selected' : '' }}>
                        {{ strtoupper($cats->nama_tipe) }}
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-8">
                <label class="form-label fw-bold small">Nama Pemeriksaan <span class="text-danger">*</span></label>
                <input class="form-control ent-form-control" type="text" name="nama_layanan" value="{{ $data->nama_layanan }}" required />
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Jenis Pemeriksaan <span class="text-danger">*</span></label>
                <select name="is_paket" class="form-select ent-form-control" required>
                    <option value="0" {{ $data->is_paket == 0 ? 'selected' : '' }}>SATUAN (NON-PAKET)</option>
                    <option value="1" {{ $data->is_paket == 1 ? 'selected' : '' }}>PAKET PEMERIKSAAN</option>
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label fw-bold small">Tarif Dasar (Rp) <span class="text-danger">*</span></label>
                <input class="form-control ent-form-control font-mono-code" type="number" name="harga" value="{{ round($data->harga) }}" min="0" required />
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">Estimasi Waktu (Menit)</label>
                <input class="form-control ent-form-control font-mono-code" type="number" name="estimasi_waktu_menit" value="{{ $data->estimasi_waktu_menit }}" min="1" />
            </div>

            <div class="col-md-12">
                <label class="form-label fw-bold small">Status Layanan <span class="text-danger">*</span></label>
                <select name="is_active" class="form-select ent-form-control" required>
                    <option value="1" {{ $data->is_active == 1 ? 'selected' : '' }}>AKTIF</option>
                    <option value="0" {{ $data->is_active == 0 ? 'selected' : '' }}>NON-AKTIF</option>
                </select>
            </div>

            <div class="col-12 mt-4 pt-3 d-flex justify-content-end gap-2" style="border-top: 1px solid rgba(99, 102, 241, 0.2);">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 10px; font-weight: 600;" data-bs-dismiss="modal">
                    <i class="fas fa-times me-1"></i> Batal
                </button>
                <button type="submit" class="btn btn-sm px-4 text-white" id="btn-update-pemeriksaan" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); border: none; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                    <i class="fas fa-save me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
