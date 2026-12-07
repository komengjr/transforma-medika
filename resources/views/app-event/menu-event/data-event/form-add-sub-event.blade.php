<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.8rem;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .ent-form-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.08);
    }

    .ent-input-group .input-group-text {
        background-color: rgba(79, 70, 229, 0.08);
        border-color: var(--ent-grid-border);
        color: var(--ent-indigo);
    }

    .ent-input-group .form-control {
        border-color: var(--ent-grid-border);
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        font-size: 0.85rem;
    }

    .ent-input-group .form-control:focus {
        border-color: var(--ent-indigo);
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15);
    }
</style>

<div class="modal-body p-0">
    <!-- Banner Header -->
    <div class="ent-header-banner py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="ent-glass-pill d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="fas fa-calendar-plus text-info"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-0.5 flex-wrap">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        SUB EVENT
                    </span>
                    <span class="font-mono-code small" style="color: #cbd5e1;">{{ $code }}</span>
                </div>
                <h5 class="mb-0 text-white fw-bold" id="staticBackdropLabel">Form Add Sub Event</h5>
                <p class="small mb-0" style="color: #cbd5e1;">
                    Support by <a class="text-info text-decoration-underline fw-semibold" href="#!">{{ env('APP_NAME') }}</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Body Form -->
    <div class="p-3 p-md-4" style="background-color: var(--bs-body-bg, var(--ent-surface));">
        <div class="ent-form-card p-3 p-md-4">
            <form class="row g-3" id="form-input-sub-event">
                @csrf
                <input type="hidden" name="data_code" value="{{ $code }}">

                <div class="col-12">
                    <label for="subEventName" class="form-label fw-bold small mb-1">
                        Sub Event Name <span class="text-danger">*</span>
                    </label>
                    <div class="input-group ent-input-group">
                        <span class="input-group-text"><i class="fas fa-layer-group"></i></span>
                        <input type="text" id="subEventName" name="name" class="form-control form-control-lg" placeholder="Masukkan nama sub event..." required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="subEventStart" class="form-label fw-bold small mb-1">
                        Sub Event Start <span class="text-danger">*</span>
                    </label>
                    <div class="input-group ent-input-group">
                        <span class="input-group-text"><i class="far fa-calendar-check text-success"></i></span>
                        <input type="date" id="subEventStart" name="start" class="form-control form-control-lg font-mono-code" required>
                    </div>
                </div>

                <div class="col-md-6">
                    <label for="subEventEnd" class="form-label fw-bold small mb-1">
                        Sub Event End <span class="text-danger">*</span>
                    </label>
                    <div class="input-group ent-input-group">
                        <span class="input-group-text"><i class="far fa-calendar-times text-danger"></i></span>
                        <input type="date" id="subEventEnd" name="end" class="form-control form-control-lg font-mono-code" required>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
    <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">
        <i class="fas fa-times me-1"></i> Batal
    </button>
    <span id="menu-add-data-sub-event">
        <button class="btn btn-success ent-btn px-4" id="button-simpan-data-sub-event">
            <i class="fas fa-save me-1"></i> Simpan Data
        </button>
    </span>
</div>
