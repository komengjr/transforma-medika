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
        font-size: 0.78rem;
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .event-banner-wrapper {
        position: relative;
        height: 195px;
        overflow: hidden;
        background-color: #0f172a;
    }

    .event-banner-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .event-banner-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to bottom, rgba(15, 23, 42, 0.15) 0%, rgba(15, 23, 42, 0.85) 100%);
    }

    .badge-event-tag {
        position: absolute;
        top: 12px;
        left: 12px;
        background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.68rem;
        letter-spacing: 0.04em;
        text-transform: uppercase;
        padding: 5px 12px;
        border-radius: 9999px;
        box-shadow: 0 2px 8px rgba(0, 0, 0, 0.25);
    }

    .event-banner-title {
        position: absolute;
        bottom: 12px;
        left: 14px;
        right: 14px;
        color: #ffffff;
        margin: 0;
        font-weight: 700;
        text-shadow: 0 2px 6px rgba(0, 0, 0, 0.6);
    }

    .info-pill {
        background-color: rgba(79, 70, 229, 0.06);
        border: 1px solid var(--ent-grid-border);
        border-radius: 10px;
        padding: 9px 12px;
        font-size: 0.8rem;
    }

    .sub-event-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        transition: transform 0.2s ease, box-shadow 0.2s ease, border-color 0.2s ease;
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.05);
    }

    .sub-event-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -6px rgba(79, 70, 229, 0.2);
        border-color: rgba(79, 70, 229, 0.55);
    }

    .sub-event-card-header {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.12) 0%, rgba(56, 189, 248, 0.08) 100%);
        border-bottom: 1px solid var(--ent-grid-border);
        padding: 11px 14px;
        border-top-left-radius: 12px;
        border-top-right-radius: 12px;
    }

    .atm-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-radius: 14px;
        padding: 16px;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 8px 18px rgba(15, 23, 42, 0.2);
        border: 1px solid rgba(99, 102, 241, 0.35);
    }

    .atm-card::after {
        content: '';
        position: absolute;
        top: -45%;
        right: -25%;
        width: 180px;
        height: 180px;
        background: rgba(255, 255, 255, 0.06);
        border-radius: 50%;
        pointer-events: none;
    }

    .atm-chip {
        width: 38px;
        height: 26px;
        background: linear-gradient(135deg, #fef08a 0%, #eab308 100%);
        border-radius: 6px;
        border: 1px solid #ca8a04;
    }

    .atm-number {
        font-family: 'JetBrains Mono', monospace;
        letter-spacing: 1.5px;
        font-size: 1.05rem;
        font-weight: 700;
        color: #f8fafc;
        text-shadow: 0 1px 2px rgba(0, 0, 0, 0.6);
    }

    .id-card {
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        border-radius: 12px;
        border: 1px solid var(--ent-grid-border);
        border-left: 4px solid #059669 !important;
        padding: 12px 14px;
        box-shadow: 0 3px 10px rgba(15, 23, 42, 0.05);
        transition: transform 0.18s ease;
    }

    .id-card:hover {
        transform: translateY(-2px);
    }

    .avatar-icon {
        width: 40px;
        height: 40px;
        border-radius: 50%;
        background-color: rgba(5, 150, 105, 0.15);
        color: #059669;
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-size: 1rem;
        flex-shrink: 0;
    }
</style>

<div class="modal-body p-0">
    <!-- Header Modal Banner -->
    <div class="ent-header-banner py-3 px-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div class="d-flex align-items-center gap-3">
            <div class="ent-glass-pill d-flex align-items-center justify-content-center" style="width: 44px; height: 44px;">
                <i class="fas fa-sliders-h text-info"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-0.5">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        SETUP EVENT
                    </span>
                    <span class="font-mono-code small" style="color: #cbd5e1;">{{ $data->event_data_code }}</span>
                </div>
                <h5 class="mb-0 text-white fw-bold" id="staticBackdropLabel">Form Setup Sub Event</h5>
                <p class="small mb-0" style="color: #cbd5e1;">
                    Support by <a class="text-info text-decoration-underline fw-semibold" href="#!">{{ env('APP_NAME') }}</a>
                </p>
            </div>
        </div>
    </div>

    <!-- Body Form -->
    <div class="p-3 p-md-4" style="background-color: var(--bs-body-bg, var(--ent-surface));">
        <div class="row g-3">
            <!-- Sidebar Info Event Utama -->
            <div class="col-lg-4">
                <div class="ent-card h-100">
                    <div class="event-banner-wrapper">
                        <img id="videoPreview" src="{{ Storage::url($data->event_data_template) }}" alt="Event Cover" />
                        <div class="event-banner-overlay"></div>
                        <span class="badge-event-tag"><i class="fas fa-star me-1"></i> Main Event</span>
                        <h6 class="event-banner-title">{{ $data->event_data_tittle }}</h6>
                    </div>

                    <div class="card-body p-3">
                        <div class="d-flex flex-column gap-2">
                            <div class="info-pill">
                                <small class="text-primary d-block fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">
                                    <i class="far fa-calendar-alt me-1"></i> Tanggal Pelaksanaan
                                </small>
                                <span class="small fw-semibold d-block font-mono-code">
                                    {{ $data->event_data_start_date }}
                                </span>
                                <span class="small text-muted font-mono-code">s/d {{ $data->event_data_end_date }}</span>
                            </div>

                            <div class="info-pill">
                                <small class="text-danger d-block fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">
                                    <i class="fas fa-map-marker-alt me-1"></i> Lokasi Event
                                </small>
                                <span class="small fw-semibold d-block">
                                    {{ $data->event_data_venue }}
                                </span>
                                <span class="small text-muted">{{ $data->event_data_city }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- REKENING SECTION (ATM MODEL) -->
            <div class="col-lg-4">
                <div class="ent-card h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                            <h6 class="fw-bold mb-0 text-primary d-flex align-items-center">
                                <i class="fas fa-credit-card me-2"></i> Data Rekening Event
                            </h6>
                            <button type="button" class="btn btn-sm btn-outline-primary ent-btn rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#collapseFormRekening">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>

                        <!-- Form Accordion Tambah Rekening -->
                        <div class="collapse mb-3" id="collapseFormRekening">
                            <form id="formAddRekening" class="p-3 rounded-3 border" style="border-color: var(--ent-grid-border) !important;" onsubmit="return false;">
                                @csrf
                                <input type="hidden" name="event_data_code" id="rek_event_data_code" value="{{ $data->event_data_code }}">

                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Nama Bank / E-Wallet <span class="text-danger">*</span></label>
                                    <input type="text" name="bank_name" id="bank_name" class="form-control form-control-sm" placeholder="Contoh: BCA / Mandiri / GoPay" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">No. Rekening / No. HP <span class="text-danger">*</span></label>
                                    <input type="text" name="account_number" id="account_number" class="form-control form-control-sm font-mono-code" placeholder="Contoh: 1234567890" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Atas Nama (a.n) <span class="text-danger">*</span></label>
                                    <input type="text" name="account_holder" id="account_holder" class="form-control form-control-sm" placeholder="Contoh: Panitia Event" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Cabang <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" name="bank_branch" id="bank_branch" class="form-control form-control-sm" placeholder="Contoh: KCU Pontianak">
                                </div>
                                <button type="button" id="btnSubmitRekening" onclick="submitRekeningAjax()" class="btn btn-sm ent-btn ent-btn-primary w-100 mt-2">Simpan Rekening</button>
                            </form>
                        </div>

                        <!-- List Rekening Render Modal ATM -->
                        <div id="listRekeningContainer" class="d-flex flex-column gap-3">
                        </div>
                    </div>
                </div>
            </div>

            <!-- CONTACT PERSON SECTION (NAME CARD MODEL) -->
            <div class="col-lg-4">
                <div class="ent-card h-100">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-center justify-content-between mb-3 pb-2 border-bottom" style="border-color: var(--ent-grid-border) !important;">
                            <h6 class="fw-bold mb-0 text-success d-flex align-items-center">
                                <i class="fas fa-address-book me-2"></i> Contact Person Event
                            </h6>
                            <button type="button" class="btn btn-sm btn-outline-success ent-btn rounded-pill px-3" data-bs-toggle="collapse" data-bs-target="#collapseFormContact">
                                <i class="fas fa-plus me-1"></i> Tambah
                            </button>
                        </div>

                        <!-- Form Accordion Tambah Contact -->
                        <div class="collapse mb-3" id="collapseFormContact">
                            <form id="formAddContact" class="p-3 rounded-3 border" style="border-color: var(--ent-grid-border) !important;" onsubmit="return false;">
                                @csrf
                                <input type="hidden" name="event_data_code" id="contact_event_data_code" value="{{ $data->event_data_code }}">

                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Nama Panitia <span class="text-danger">*</span></label>
                                    <input type="text" name="contact_name" id="contact_name" class="form-control form-control-sm" placeholder="Contoh: Ahmad" required>
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">Jabatan / Peran <span class="text-muted fw-normal">(Opsional)</span></label>
                                    <input type="text" name="contact_role" id="contact_role" class="form-control form-control-sm" placeholder="Contoh: Humas / Admin Tiket">
                                </div>
                                <div class="mb-2">
                                    <label class="form-label small fw-bold mb-1">No. WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" name="contact_number" id="contact_number" class="form-control form-control-sm font-mono-code" placeholder="Contoh: 08123456789" required>
                                </div>
                                <button type="button" id="btnSubmitContact" onclick="submitContactAjax()" class="btn btn-sm btn-success ent-btn w-100 mt-2">Simpan Contact</button>
                            </form>
                        </div>

                        <!-- List Contact Render Kartu Nama -->
                        <div id="listContactContainer" class="d-flex flex-column gap-2">
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= SEKSI SUB EVENT LIST ================= -->
        <div class="row g-3 mt-3">
            <div class="col-12">
                <div class="ent-card mb-3">
                    <div class="p-3 px-md-4 d-flex align-items-center justify-content-between border-bottom" style="border-color: var(--ent-grid-border) !important;">
                        <h6 class="mb-0 fw-bold d-flex align-items-center">
                            <i class="fas fa-cubes text-primary me-2"></i> Sub Event List
                        </h6>
                        <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill px-3">{{ count($sub_event) }} Sub Event</span>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3">
                            @forelse ($sub_event as $sub_events)
                            <div class="col-md-6 col-xl-4">
                                <div class="sub-event-card h-100 d-flex flex-column">
                                    <div class="sub-event-card-header d-flex justify-content-between align-items-center gap-2">
                                        <h6 class="mb-0 text-primary fw-bold small">
                                            <i class="fas fa-layer-group me-1"></i> {{ $sub_events->event_data_sub_name }}
                                        </h6>
                                        <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle" style="font-size: 0.68rem;">Aktif</span>
                                    </div>

                                    <div class="card-body p-3 d-flex flex-column flex-grow-1">
                                        <div class="mb-3 flex-grow-1">
                                            <div class="d-flex align-items-center mb-2">
                                                <i class="far fa-play-circle text-success me-2"></i>
                                                <div>
                                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Waktu Mulai</small>
                                                    <span class="small fw-semibold font-mono-code">{{ $sub_events->event_data_sub_start }}</span>
                                                </div>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                <i class="far fa-stop-circle text-danger me-2"></i>
                                                <div>
                                                    <small class="text-muted d-block" style="font-size: 0.7rem;">Waktu Selesai</small>
                                                    <span class="small fw-semibold font-mono-code">{{ $sub_events->event_data_sub_end }}</span>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="pt-2 border-top mt-auto" style="border-color: var(--ent-grid-border) !important;">
                                            <button class="btn btn-warning btn-sm w-100 ent-btn rounded-pill shadow-sm"
                                                type="button"
                                                id="button-add-type-peserta"
                                                data-code="{{ $sub_events->event_data_sub_code }}">
                                                <i class="fas fa-plus-circle me-1"></i> Add Class &amp; Session
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <div class="col-12">
                                <div class="text-center py-4 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                                    <i class="fas fa-folder-open text-muted fa-2x mb-2 opacity-50"></i>
                                    <p class="text-muted mb-0 small">Belum ada data sub event yang ditambahkan.</p>
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>

                <!-- Dynamic Menu Type Peserta Container -->
                <div class="ent-card mb-2" id="menu-type-peserta"></div>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer px-4 py-3 border-top d-flex justify-content-end" style="border-color: var(--ent-grid-border) !important;">
    <button class="btn btn-outline-secondary btn-sm ent-btn rounded-pill px-4" type="button" data-bs-dismiss="modal">
        <i class="fas fa-times me-1"></i> Tutup
    </button>
</div>

<script>
    window.eventCode = "{{ $data->event_data_code }}";

    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': '{{ csrf_token() }}'
        }
    });

    function loadRekening() {
        if (!window.eventCode) return;
        $.get(`/event/rekening/${window.eventCode}`, function(res) {
            let html = '';
            if (!res.data || res.data.length === 0) {
                html = `<div class="text-center py-3 text-muted fst-italic border rounded-3 small" style="border-color: var(--ent-grid-border) !important;">Belum ada data rekening ditambahkan.</div>`;
            } else {
                res.data.forEach(item => {
                    html += `
                    <div class="atm-card">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="fw-bold text-uppercase small text-warning">${item.bank_name}</span>
                            <button type="button" class="btn btn-sm text-danger p-0 border-0 btn-delete-rek" data-id="${item.id_event_data_rekening}">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </div>
                        <div class="d-flex align-items-center justify-content-between mb-3">
                            <div class="atm-chip"></div>
                            <small class="text-white-50" style="font-size: 0.72rem;">${item.bank_branch ?? 'UTAMA'}</small>
                        </div>
                        <div class="atm-number mb-2">${item.account_number}</div>
                        <div class="d-flex justify-content-between align-items-end text-uppercase" style="font-size: 0.7rem;">
                            <div>
                                <span class="text-white-50 d-block" style="font-size: 0.62rem;">Atas Nama</span>
                                <span class="fw-semibold text-white">${item.account_holder}</span>
                            </div>
                            <i class="fas fa-wifi text-white-50"></i>
                        </div>
                    </div>`;
                });
            }
            $('#listRekeningContainer').html(html);
        });
    }

    function loadContact() {
        if (!window.eventCode) return;
        $.get(`/event/contact/${window.eventCode}`, function(res) {
            let html = '';
            if (!res.data || res.data.length === 0) {
                html = `<div class="text-center py-3 text-muted fst-italic border rounded-3 small" style="border-color: var(--ent-grid-border) !important;">Belum ada data kontak ditambahkan.</div>`;
            } else {
                res.data.forEach(item => {
                    let initial = item.contact_name ? item.contact_name.charAt(0).toUpperCase() : 'C';
                    html += `
                    <div class="id-card d-flex align-items-center justify-content-between">
                        <div class="d-flex align-items-center gap-3">
                            <div class="avatar-icon shadow-sm">
                                ${initial}
                            </div>
                            <div>
                                <h6 class="mb-0 fw-bold small">${item.contact_name}</h6>
                                <span class="badge bg-success-subtle text-success border border-success-subtle mb-1" style="font-size: 0.68rem;">${item.contact_role ?? 'Panitia'}</span>
                                <div class="text-muted small d-flex align-items-center font-mono-code" style="font-size: 0.74rem;">
                                    <i class="fab fa-whatsapp text-success me-1"></i> ${item.contact_number}
                                </div>
                            </div>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-danger border-0 btn-delete-contact" data-id="${item.id_event_data_contact}">
                            <i class="fas fa-trash-alt"></i>
                        </button>
                    </div>`;
                });
            }
            $('#listContactContainer').html(html);
        });
    }

    loadRekening();
    loadContact();

    function submitRekeningAjax() {
        let form = $('#formAddRekening');

        if (!$('#bank_name').val() || !$('#account_number').val() || !$('#account_holder').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Mohon lengkapi field yang wajib diisi!'
            });
            return;
        }

        $.ajax({
            url: '/event/rekening/store',
            type: 'POST',
            data: form.serialize(),
            beforeSend: function() {
                $('#btnSubmitRekening').prop('disabled', true).text('Menyimpan...');
            },
            success: function(res) {
                form[0].reset();
                $('#collapseFormRekening').collapse('hide');
                loadRekening();
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: res.message || 'Rekening berhasil disimpan',
                    showConfirmButton: false,
                    timer: 1500
                });
            },
            error: function(xhr) {
                if (xhr.status === 419) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Sesi Kadaluarsa',
                        text: 'Token CSRF kadaluarsa. Silakan refresh halaman Anda.'
                    });
                } else {
                    let errorMsg = xhr.responseJSON?.message || 'Gagal menyimpan data rekening.';
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: errorMsg
                    });
                }
            },
            complete: function() {
                $('#btnSubmitRekening').prop('disabled', false).text('Simpan Rekening');
            }
        });
    }

    function submitContactAjax() {
        let form = $('#formAddContact');

        if (!$('#contact_name').val() || !$('#contact_number').val()) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Mohon lengkapi field yang wajib diisi!'
            });
            return;
        }

        $.ajax({
            url: '/event/contact/store',
            type: 'POST',
            data: form.serialize(),
            beforeSend: function() {
                $('#btnSubmitContact').prop('disabled', true).text('Menyimpan...');
            },
            success: function(res) {
                form[0].reset();
                $('#collapseFormContact').collapse('hide');
                loadContact();
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: res.message || 'Kontak berhasil disimpan',
                    showConfirmButton: false,
                    timer: 1500
                });
            },
            error: function(xhr) {
                let errorMsg = xhr.responseJSON?.message || 'Gagal menyimpan data kontak.';
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal',
                    text: errorMsg
                });
            },
            complete: function() {
                $('#btnSubmitContact').prop('disabled', false).text('Simpan Contact');
            }
        });
    }

    $(document).off('click', '.btn-delete-rek').on('click', '.btn-delete-rek', function() {
        let id = $(this).data('id');
        if (confirm("Hapus rekening ini?")) {
            $.ajax({
                url: `/event/rekening/delete/${id}`,
                type: 'DELETE',
                success: function(res) {
                    loadRekening();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Berhasil menghapus',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });
        }
    });

    $(document).off('click', '.btn-delete-contact').on('click', '.btn-delete-contact', function() {
        let id = $(this).data('id');
        if (confirm("Hapus kontak ini?")) {
            $.ajax({
                url: `/event/contact/delete/${id}`,
                type: 'DELETE',
                success: function(res) {
                    loadContact();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Berhasil menghapus',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });
        }
    });
</script>
