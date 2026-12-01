<style>
    .ent-batch-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
        border-radius: 12px 12px 0 0;
    }

    .ent-form-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        margin-bottom: 5px;
    }

    .ent-input-group-text {
        background-color: rgba(79, 70, 229, 0.07) !important;
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-right: none !important;
        border-radius: 10px 0 0 10px !important;
        color: #4f46e5 !important;
        padding-left: 12px;
        padding-right: 12px;
    }

    [data-bs-theme="dark"] .ent-input-group-text,
    .dark .ent-input-group-text {
        background-color: rgba(129, 140, 248, 0.12) !important;
        border-color: rgba(129, 140, 248, 0.32) !important;
        color: #a5b4fc !important;
    }

    .ent-form-control {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-left: none !important;
        border-radius: 0 10px 10px 0 !important;
        font-weight: 600 !important;
        font-size: 0.8rem !important;
        min-height: 40px;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .ent-form-control:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    /* Choices.js Terintegrasi Mode Terang & Gelap */
    .ent-batch-form .choices {
        margin-bottom: 0;
    }

    .ent-batch-form .choices__inner {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        font-weight: 600 !important;
        font-size: 0.8rem !important;
        min-height: 40px !important;
        padding: 6px 12px !important;
        display: flex;
        align-items: center;
    }

    .ent-batch-form .choices.is-focused .choices__inner,
    .ent-batch-form .choices.is-open .choices__inner {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    .ent-batch-form .choices__list--dropdown,
    .ent-batch-form .choices__list[aria-expanded] {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        z-index: 1060;
    }

    .ent-batch-form .choices__input {
        background-color: transparent !important;
        color: var(--bs-body-color) !important;
        font-size: 0.8rem !important;
    }

    .ent-batch-form .choices__list--dropdown .choices__item--selectable.is-highlighted,
    .ent-batch-form .choices__list[aria-expanded] .choices__item--selectable.is-highlighted {
        background-color: #4f46e5 !important;
        color: #ffffff !important;
    }

    .ent-btn-save-batch {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff !important;
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
        transition: all 0.18s ease;
    }

    .ent-btn-save-batch:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.3);
    }

    .ent-form-footer {
        background-color: rgba(79, 70, 229, 0.04);
        border-top: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 0 0 12px 12px;
    }
</style>

<div class="card border-0 mb-0 bg-transparent ent-batch-form">
    <!-- Header Banner Panel Kanan -->
    <div class="card-header ent-batch-banner py-3 px-3 px-md-4">
        <div class="d-flex align-items-center justify-content-between">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-info text-dark text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.04em;">
                        <i class="fas fa-boxes-packing me-1"></i> Input Batch Baru
                    </span>
                    <span class="font-mono-code" style="color: #94a3b8; font-size: 0.72rem;">{{ $code }}</span>
                </div>
                <h6 class="mb-0 text-white fw-bold" id="staticBackdropLabel">
                    Form Add Batch Obat
                </h6>
                <small style="color: #cbd5e1; font-size: 0.7rem;">Support by {{ env('APP_LABEL') }}</small>
            </div>
        </div>
    </div>

    <!-- Body Panel Form -->
    <div class="card-body p-3 p-md-4">
        <form class="row g-3" id="form-save-batch">
            @csrf
            <input type="hidden" name="code" value="{{ $code }}">

            <div class="col-12">
                <label for="grn" class="form-label ent-form-label">No GRN / Penerimaan</label>
                <select name="grn" class="form-select choices-single-company" id="grn">
                    <option value="">-- Pilih GRN --</option>
                    @foreach ($grns as $grnItem)
                    <option value="{{ $grnItem->farm_grn_code }}">
                        {{ $grnItem->farm_grn_code }} — {{ $grnItem->farm_po_code ?? '-' }} ({{ $grnItem->farm_supplier_name ?? '-' }})
                    </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6">
                <label class="form-label ent-form-label">Stok Obat</label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-cubes"></i></span>
                    <input type="number" name="stok" class="form-control ent-form-control font-mono-code" placeholder="Jumlah stok..." min="0" required>
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label ent-form-label">Lokasi Penyimpanan (Rak)</label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-map-marker-alt"></i></span>
                    <input type="text" name="rak" class="form-control ent-form-control" placeholder="Kode rak...">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label ent-form-label">Tanggal Masuk</label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="far fa-calendar-alt"></i></span>
                    <input type="date" name="masuk" class="form-control ent-form-control font-mono-code" value="{{ date('Y-m-d') }}">
                </div>
            </div>

            <div class="col-md-6">
                <label class="form-label ent-form-label">Tanggal Kadaluarsa (Exp)</label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-hourglass-end"></i></span>
                    <input type="date" name="exp" class="form-control ent-form-control font-mono-code" required>
                </div>
            </div>
        </form>
    </div>

    <!-- Footer Panel -->
    <div class="card-footer ent-form-footer py-3 px-3 px-md-4 d-flex justify-content-end align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-secondary rounded-3 px-3 py-2 fw-semibold btn-load-batch" data-code="{{ $code }}">
            Lihat Batch
        </button>
        <span id="menu-add-data-batch">
            <button type="button" class="btn ent-btn-save-batch btn-sm px-4 py-2" id="button-simpan-batch-obat">
                <i class="fas fa-save me-1"></i> Simpan Data Batch
            </button>
        </span>
    </div>
</div>

<script>
    (function() {
        const elGrn = document.querySelector("#form-save-batch .choices-single-company");
        if (elGrn && window.Choices && !elGrn.dataset.choicesInitialized) {
            elGrn.dataset.choicesInitialized = "1";
            new window.Choices(elGrn, {
                searchEnabled: true,
                itemSelectText: '',
                placeholder: true,
                shouldSort: false
            });
        }
    })();
</script>
