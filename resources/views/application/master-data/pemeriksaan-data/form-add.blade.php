<style>
    .ent-modal-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
    }

    .ent-nav-tabs .nav-link {
        border: 1px solid transparent;
        border-bottom: none;
        border-radius: 10px 10px 0 0;
        font-weight: 700;
        font-size: 0.78rem;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color);
        padding: 9px 16px;
        transition: all 0.15s ease;
    }

    .ent-nav-tabs .nav-link:hover {
        color: var(--bs-body-color);
        background-color: rgba(79, 70, 229, 0.06);
    }

    .ent-nav-tabs .nav-link.active {
        background-color: var(--bs-body-bg);
        color: #4f46e5;
        border-color: rgba(99, 102, 241, 0.28);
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
        font-weight: 600;
        padding: 8px 12px;
    }

    .ent-info-banner {
        background: rgba(79, 70, 229, 0.07);
        border: 1px solid rgba(99, 102, 241, 0.28);
        border-radius: 12px;
        padding: 12px 16px;
    }
</style>

<div class="modal-content border-0" style="border-radius: 18px; overflow: hidden;">
    <div class="modal-header py-3 px-4 ent-modal-header d-flex justify-content-between align-items-center">
        <div>
            <span class="badge rounded-pill mb-1" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc; font-size: 0.68rem; font-weight: 700; letter-spacing: 0.04em;">
                <i class="fas fa-microscope me-1"></i> MASTER PEMERIKSAAN
            </span>
            <h5 class="mb-0 fw-bold text-white" id="staticBackdropLabel">
                <i class="fas fa-plus-circle me-2 text-info"></i>Tambah Data Pemeriksaan
            </h5>
        </div>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
    </div>

    <div class="modal-body p-0">
        <ul class="nav nav-tabs ent-nav-tabs px-4 pt-3" id="myTab" role="tablist" style="background-color: rgba(79, 70, 229, 0.04); border-bottom: 1px solid rgba(99, 102, 241, 0.28);">
            <li class="nav-item me-1" role="presentation">
                <button class="nav-link active" id="satuan-tab" data-bs-toggle="tab" data-bs-target="#satuan" type="button" role="tab" aria-selected="true">
                    <i class="fas fa-edit me-1"></i> Input Satuan
                </button>
            </li>
            <li class="nav-item" role="presentation">
                <button class="nav-link" id="import-tab" data-bs-toggle="tab" data-bs-target="#import" type="button" role="tab" aria-selected="false">
                    <i class="fas fa-file-excel me-1"></i> Import Excel
                </button>
            </li>
        </ul>

        <div class="tab-content" id="myTabContent">
            <!-- TAB 1: INPUT SATUAN -->
            <div class="tab-pane fade show active p-4" id="satuan" role="tabpanel">
                <form id="form-add-pemeriksaan" class="row g-3" action="{{ route('master_pemeriksaan_data_save') }}" method="post">
                    @csrf

                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Kode Layanan</label>
                        <input class="form-control ent-form-readonly font-mono-code" type="text" placeholder="Auto Generate (Misal: LAB-001)" readonly />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tipe Layanan <span class="text-danger">*</span></label>
                        <select name="tipe_layanan_id" class="form-select ent-form-control" required>
                            <option value="">-- Pilih Tipe Layanan --</option>
                            @foreach ($cat as $cats)
                            <option value="{{ $cats->id }}">{{ strtoupper($cats->nama_tipe) }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-8">
                        <label class="form-label fw-bold small">Nama Pemeriksaan <span class="text-danger">*</span></label>
                        <input class="form-control ent-form-control" type="text" name="nama_layanan" placeholder="Misal: Cek Darah Lengkap" required />
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-bold small">Jenis Pemeriksaan <span class="text-danger">*</span></label>
                        <select name="is_paket" class="form-select ent-form-control" required>
                            <option value="0">SATUAN (NON-PAKET)</option>
                            <option value="1">PAKET PEMERIKSAAN</option>
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Tarif Dasar (Rp) <span class="text-danger">*</span></label>
                        <input class="form-control ent-form-control font-mono-code" type="number" name="harga" placeholder="0" min="0" required />
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-bold small">Estimasi Waktu (Menit)</label>
                        <input class="form-control ent-form-control font-mono-code" type="number" name="estimasi_waktu_menit" value="15" min="1" />
                    </div>

                    <div class="col-12 mt-4 pt-3 d-flex justify-content-end gap-2" style="border-top: 1px solid rgba(99, 102, 241, 0.2);">
                        <button type="button" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 10px; font-weight: 600;" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-sm px-4 text-white" id="btn-save-pemeriksaan" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); border: none; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                            <i class="fas fa-save me-1"></i> Simpan Data
                        </button>
                    </div>
                </form>
            </div>

            <!-- TAB 2: IMPORT EXCEL -->
            <div class="tab-pane fade p-4" id="import" role="tabpanel">
                <div class="ent-info-banner mb-4">
                    <h6 class="fw-bold mb-1 text-primary">
                        <i class="fas fa-info-circle me-1"></i> Panduan Import
                    </h6>
                    <small class="text-secondary fw-semibold">
                        Pastikan format kolom Excel sesuai dengan template. Jika kosong, kode layanan akan digenerate secara otomatis.
                    </small>
                </div>

                <form id="form-import-pemeriksaan" class="row g-3" action="{{ route('master_pemeriksaan_import') }}" method="post" enctype="multipart/form-data">
                    @csrf
                    <div class="col-12 mb-2">
                        <a href="{{ url('/master-data/pemeriksaan/download-template') }}" class="btn btn-outline-primary w-100 py-2" style="border-radius: 10px; font-weight: 600; border-color: rgba(99, 102, 241, 0.35);">
                            <i class="fas fa-download me-1"></i> Download Template Excel
                        </a>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-bold small">Upload File Excel (.xlsx / .csv) <span class="text-danger">*</span></label>
                        <input class="form-control ent-form-control" type="file" name="file_excel" accept=".xlsx, .xls, .csv" required />
                    </div>
                    <div class="col-12 mt-4 pt-3 d-flex justify-content-end gap-2" style="border-top: 1px solid rgba(99, 102, 241, 0.2);">
                        <button type="button" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 10px; font-weight: 600;" data-bs-dismiss="modal">
                            <i class="fas fa-times me-1"></i> Batal
                        </button>
                        <button type="submit" class="btn btn-sm px-4 text-white" style="background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%); border: none; border-radius: 10px; font-weight: 600; box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);">
                            <i class="fas fa-upload me-1"></i> Upload &amp; Proses
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
