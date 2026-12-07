<style>
    .ent-modal-header-grad {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }

    .ent-modal-pill {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        width: 44px;
        height: 44px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ent-modal-badge {
        border-radius: 9999px;
        padding: 3px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.66rem;
        letter-spacing: 0.04em;
        background: rgba(56, 189, 248, 0.2);
        border: 1px solid rgba(56, 189, 248, 0.4);
        color: #7dd3fc;
    }

    .ent-form-floating {
        position: relative;
    }

    .ent-form-floating label {
        position: absolute;
        top: 5px;
        left: 42px;
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
    }

    .ent-input-icon {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-right: none !important;
        border-radius: 10px 0 0 10px !important;
        background: rgba(79, 70, 229, 0.08) !important;
        color: #6366f1 !important;
        padding: 0 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-width: 38px;
    }

    .ent-modal-input {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-left: none !important;
        border-radius: 0 10px 10px 0 !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 19px !important;
        padding-bottom: 5px !important;
        padding-left: 4px !important;
        font-size: 0.82rem !important;
        height: 46px !important;
        transition: all 0.2s ease;
    }

    .ent-modal-textarea {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-left: none !important;
        border-radius: 0 10px 10px 0 !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 22px !important;
        padding-bottom: 8px !important;
        padding-left: 4px !important;
        font-size: 0.82rem !important;
        min-height: 92px;
        transition: all 0.2s ease;
    }

    .ent-modal-input:focus,
    .ent-modal-textarea:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-btn-save-event {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 0.82rem;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        transition: all 0.18s ease;
    }

    .ent-btn-save-event:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-modal-footer {
        border-top: 1px solid rgba(99, 102, 241, 0.22);
    }
</style>

<div class="modal-body p-0">
    <!-- Header Modal -->
    <div class="ent-modal-header-grad py-3 px-4 pe-5">
        <div class="d-flex align-items-center gap-3">
            <div class="ent-modal-pill">
                <i class="fas fa-calendar-plus fs-5 text-info"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <span class="ent-modal-badge">
                        <i class="fas fa-bullhorn me-1"></i> EVENT BROADCAST
                    </span>
                    <span class="small" style="color: #cbd5e1;">
                        Support by <a class="fw-semibold text-info text-decoration-none" href="#!">Transforma</a>
                    </span>
                </div>
                <h5 class="mb-0 fw-bold" id="staticBackdropLabel" style="color: white;">Form Add Event Broadcast</h5>
            </div>
        </div>
    </div>

    <!-- Body Form -->
    <div class="p-4">
        <form class="row g-3" id="form-input-event">
            @csrf

            <div class="col-md-6">
                <div class="ent-form-floating d-flex align-items-stretch">
                    <label for="event_name">Event Name</label>
                    <span class="ent-input-icon"><i class="fas fa-calendar-day"></i></span>
                    <input type="text" id="event_name" name="name"
                        class="form-control ent-modal-input flex-grow-1"
                        placeholder="Masukkan nama event...">
                </div>
            </div>

            <div class="col-md-6">
                <div class="ent-form-floating d-flex align-items-stretch">
                    <label for="event_location">Event Location</label>
                    <span class="ent-input-icon"><i class="fas fa-map-marker-alt"></i></span>
                    <input type="text" id="event_location" name="location"
                        class="form-control ent-modal-input flex-grow-1"
                        placeholder="Masukkan lokasi event...">
                </div>
            </div>

            <div class="col-md-6">
                <div class="ent-form-floating d-flex align-items-stretch">
                    <label for="event_class">Event Class</label>
                    <span class="ent-input-icon"><i class="fas fa-layer-group"></i></span>
                    <input type="text" id="event_class" name="class"
                        class="form-control ent-modal-input flex-grow-1"
                        placeholder="Masukkan kelas / kategori event...">
                </div>
            </div>

            <div class="col-md-6">
                <div class="ent-form-floating d-flex align-items-stretch">
                    <label for="dengan-rupiah">Event Date</label>
                    <span class="ent-input-icon"><i class="fas fa-clock"></i></span>
                    <input type="date" id="dengan-rupiah" name="date"
                        class="form-control ent-modal-input flex-grow-1">
                </div>
            </div>

            <div class="col-12">
                <div class="ent-form-floating d-flex align-items-stretch">
                    <label for="event_desc">Description</label>
                    <span class="ent-input-icon align-items-start pt-3"><i class="fas fa-align-left"></i></span>
                    <textarea id="event_desc" name="desc" rows="3"
                        class="form-control ent-modal-textarea flex-grow-1"
                        placeholder="Tuliskan deskripsi event..."></textarea>
                </div>
            </div>
        </form>
    </div>
</div>

<div class="modal-footer px-4 py-3 ent-modal-footer">
    <span id="menu-add-data-event" class="ms-auto">
        <button type="button" class="btn ent-btn-save-event" id="button-simpan-data-event">
            <i class="fas fa-save me-1"></i> Simpan Data
        </button>
    </span>
</div>

<script>
    if (document.querySelector('#data_barang')) {
        new DataTable('#data_barang', {
            responsive: true
        });
    }
</script>
<script src="{{ asset('asset/js/rupiah.js') }}"></script>
