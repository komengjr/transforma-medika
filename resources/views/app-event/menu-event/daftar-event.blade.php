@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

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

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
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

    .ent-search-box {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.22);
        border-radius: 12px;
        backdrop-filter: blur(8px);
        overflow: hidden;
    }

    .ent-search-box input {
        background: transparent !important;
        border: none !important;
        color: #ffffff !important;
        font-size: 0.85rem !important;
        box-shadow: none !important;
    }

    .ent-search-box input::placeholder {
        color: rgba(255, 255, 255, 0.65) !important;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--bs-body-bg, var(--ent-surface));
        transition: transform 0.2s ease, box-shadow 0.2s ease;
        overflow: visible;
    }

    .ent-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.16);
    }

    .ent-card.event-disabled {
        opacity: 0.78;
    }

    .event-cover-wrap {
        border-top-left-radius: 15px;
        border-top-right-radius: 15px;
        overflow: hidden;
        position: relative;
        height: 175px;
    }

    .event-cover {
        width: 100%;
        height: 175px;
        object-fit: cover;
        transition: transform 0.3s ease;
    }

    .ent-card:hover .event-cover {
        transform: scale(1.03);
    }

    .event-action-dropdown {
        position: relative;
        z-index: 25;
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

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 9px 8px;
        letter-spacing: 0.03em;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 8px;
        vertical-align: middle;
        font-size: 0.78rem;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')

{{-- 1. BANNER HEADER & PENCARIAN --}}
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-calendar-alt fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-layer-group me-1"></i> EVENT MANAGEMENT
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Total: {{ count($data) }} Event</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Daftar <span class="fw-normal" style="color: #cbd5e1;">Event &amp; Kegiatan</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola, telusuri, dan verifikasi pendaftaran peserta, sesi, serta pelunasan event.</p>
                        </div>
                    </div>

                    <div class="col-lg-5">
                        <div class="input-group ent-search-box">
                            <span class="input-group-text bg-transparent border-0 text-info ps-3">
                                <i class="fas fa-search"></i>
                            </span>
                            <input type="text" id="filterTitle" class="form-control py-2.5"
                                placeholder="Cari judul atau kode event...">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- 2. GRID CARD EVENT --}}
<div class="row g-3 mb-4" id="eventCardGrid">
    @forelse ($data as $item)
    @php
    $isExpired = \Carbon\Carbon::parse($item->event_data_reg_deadline)->endOfDay()->isPast();
    @endphp

    <div class="col-12 col-md-6 col-lg-3 event-item" data-title="{{ strtolower($item->event_data_tittle . ' ' . $item->event_data_code) }}">
        <div class="ent-card h-100 d-flex flex-column {{ $isExpired ? 'event-disabled' : '' }}">
            {{-- Cover Image --}}
            <div class="event-cover-wrap">
                @if ($item->event_data_cover)
                <img src="{{ asset('storage/' . $item->event_data_cover) }}" class="event-cover" alt="{{ $item->event_data_tittle }}">
                @else
                <div class="h-100 w-100 d-flex align-items-center justify-content-center text-white"
                    style="background: linear-gradient(135deg, #1e1b4b 0%, #312e81 100%);">
                    <i class="fas fa-calendar-alt fa-3x opacity-50"></i>
                </div>
                @endif

                <div class="position-absolute top-0 start-0 end-0 p-2 d-flex justify-content-between align-items-center">
                    <span class="badge bg-dark bg-opacity-75 text-white font-mono-code" style="font-size: 0.68rem;">
                        {{ $item->event_data_code }}
                    </span>
                    @if ($isExpired)
                    <span class="badge bg-danger"><i class="fas fa-lock me-1"></i> Expired</span>
                    @elseif ($item->event_data_status == 1)
                    <span class="badge bg-success">Aktif</span>
                    @else
                    <span class="badge bg-secondary">Draft</span>
                    @endif
                </div>
            </div>

            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                {{-- Judul Event --}}
                <h6 class="fw-bold mb-2" style="line-height: 1.35;">{{ $item->event_data_tittle }}</h6>

                {{-- Metadata --}}
                <div class="text-muted small mb-2" style="font-size: 0.76rem;">
                    <div class="mb-1 text-truncate" title="{{ $item->event_data_venue }}, {{ $item->event_data_city }}">
                        <i class="fas fa-map-marker-alt text-danger fa-fw me-1"></i>
                        {{ $item->event_data_venue }}, {{ $item->event_data_city }}
                    </div>
                    <div class="mb-1">
                        <i class="far fa-calendar-alt text-primary fa-fw me-1"></i>
                        {{ \Carbon\Carbon::parse($item->event_data_start_date)->translatedFormat('d M Y, H:i') }}
                    </div>
                    <div>
                        <i class="far fa-clock {{ $isExpired ? 'text-danger' : 'text-warning' }} fa-fw me-1"></i>
                        Deadline: {{ \Carbon\Carbon::parse($item->event_data_reg_deadline)->translatedFormat('d M Y') }}
                    </div>
                </div>

                {{-- Deskripsi Ringkas --}}
                <p class="text-muted small flex-grow-1 mb-3" style="font-size: 0.75rem;">
                    {{ Str::limit(strip_tags($item->event_data_desc), 85, '...') }}
                </p>

                {{-- Action Dropdown --}}
                <div class="pt-2 border-top mt-auto d-flex justify-content-between align-items-center">
                    <div class="dropdown event-action-dropdown">
                        <button class="btn {{ $isExpired ? 'btn-outline-secondary' : 'ent-btn-primary' }} btn-sm ent-btn px-3 d-inline-flex align-items-center gap-2 dropdown-toggle"
                            type="button" id="dropdownMenuButton{{ $item->id_event_data }}" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fas fa-cog"></i>
                            <span>Aksi Event</span>
                        </button>

                        <ul class="dropdown-menu shadow-lg rounded-3 p-2 mt-1" aria-labelledby="dropdownMenuButton{{ $item->id_event_data }}" style="min-width: 225px; z-index: 1055;">
                            <li>
                                <button class="dropdown-item d-flex align-items-center rounded-2 py-2 px-3 btn-modal-detail {{ $isExpired ? 'disabled text-muted' : '' }}"
                                    data-code="{{ $item->event_data_code }}" {{ $isExpired ? 'disabled' : '' }}>
                                    <i class="fas fa-info-circle fa-fw me-2 text-primary"></i>
                                    <span class="small fw-semibold">Detail Event</span>
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center rounded-2 py-2 px-3 btn-modal-session {{ $isExpired ? 'disabled text-muted' : '' }}"
                                    data-code="{{ $item->event_data_code }}" {{ $isExpired ? 'disabled' : '' }}>
                                    <i class="fas fa-clock fa-fw me-2 text-warning"></i>
                                    <span class="small fw-semibold">Check Session</span>
                                </button>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1 opacity-50">
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center rounded-2 py-2 px-3 btn-modal-peserta"
                                    data-code="{{ $item->event_data_code }}">
                                    <i class="fas fa-users fa-fw me-2 text-success"></i>
                                    <span class="small fw-semibold">Lihat Peserta</span>
                                </button>
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center rounded-2 py-2 px-3 btn-modal-survey"
                                    data-code="{{ $item->event_data_code }}">
                                    <i class="fas fa-poll-h fa-fw me-2 text-info"></i>
                                    <span class="small fw-semibold">Data Survey Peserta</span>
                                </button>
                            </li>
                            <li>
                                <hr class="dropdown-divider my-1 opacity-50">
                            </li>
                            <li>
                                <button class="dropdown-item d-flex align-items-center rounded-2 py-2 px-3 btn-modal-verifikasi {{ $isExpired ? 'disabled text-muted' : '' }}"
                                    data-code="{{ $item->event_data_code }}" {{ $isExpired ? 'disabled' : '' }}>
                                    <i class="fas fa-check-circle fa-fw me-2 text-success"></i>
                                    <span class="small fw-semibold">Verifikasi Pelunasan</span>
                                </button>
                            </li>
                        </ul>
                    </div>

                    <span class="text-muted small font-mono-code">#{{ $item->id_event_data }}</span>
                </div>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12" id="emptyDatabaseMsg">
        <div class="ent-card p-5 text-center">
            <i class="fas fa-folder-open fa-3x text-muted mb-3 opacity-50"></i>
            <h6 class="fw-bold text-muted mb-0">Belum ada data event.</h6>
        </div>
    </div>
    @endforelse

    {{-- Notifikasi jika pencarian kosong --}}
    <div class="col-12 d-none" id="notFoundMsg">
        <div class="ent-card p-5 text-center">
            <i class="fas fa-search-minus fa-3x text-muted mb-3 opacity-50"></i>
            <h6 class="fw-bold text-muted mb-0">Event tidak ditemukan.</h6>
        </div>
    </div>
</div>

{{-- ==================== MODAL CONTAINERS ==================== --}}

{{-- Modal 1: Detail Event --}}
<div class="modal fade" id="modalDetailEvent" tabindex="-1" aria-labelledby="modalDetailEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0" id="modalDetailEventLabel">
                    <i class="fas fa-info-circle text-info me-2"></i>Detail Event
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4" id="contentModalDetail">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted small mb-0">Memuat data detail event...</p>
                </div>
            </div>
            <div class="modal-footer px-4 py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 2: Check Session --}}
<div class="modal fade" id="modalSessionEvent" tabindex="-1" aria-labelledby="modalSessionEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0" id="modalSessionEventLabel">
                    <i class="fas fa-clock text-warning me-2"></i>Daftar Session &amp; Class Event
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4" id="contentModalSession">
                <div class="text-center py-4">
                    <div class="spinner-border text-warning" role="status"></div>
                    <p class="mt-2 text-muted small mb-0">Memuat data session...</p>
                </div>
            </div>
            <div class="modal-footer px-4 py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 3: Lihat Peserta --}}
<div class="modal fade" id="modalPesertaEvent" tabindex="-1" aria-labelledby="modalPesertaEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0" id="modalPesertaEventLabel">
                    <i class="fas fa-users text-info me-2"></i>Daftar Peserta Registered
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4" id="contentModalPeserta">
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="mt-2 text-muted small mb-0">Memuat data peserta...</p>
                </div>
            </div>
            <div class="modal-footer px-4 py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

{{-- Modal 4: Data Survey Peserta --}}
<div class="modal fade" id="modalSurveyEvent" tabindex="-1" aria-labelledby="modalSurveyEventLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0" id="modalSurveyEventLabel">
                    <i class="fas fa-poll-h text-info me-2"></i>Data Survey Peserta Event
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4" id="contentModalSurvey">
                <div class="text-center py-4">
                    <div class="spinner-border text-info" role="status"></div>
                    <p class="mt-2 text-muted small mb-0">Memuat data survey peserta...</p>
                </div>
            </div>
            <div class="modal-footer px-4 py-2">
                <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('filterTitle');
        const eventItems = document.querySelectorAll('.event-item');
        const notFoundMsg = document.getElementById('notFoundMsg');

        searchInput.addEventListener('input', function(e) {
            const query = e.target.value.toLowerCase().trim();
            let visibleCount = 0;

            eventItems.forEach(function(item) {
                const title = item.getAttribute('data-title');
                if (title.includes(query)) {
                    item.classList.remove('d-none');
                    visibleCount++;
                } else {
                    item.classList.add('d-none');
                }
            });

            if (visibleCount === 0 && eventItems.length > 0) {
                notFoundMsg.classList.remove('d-none');
            } else {
                notFoundMsg.classList.add('d-none');
            }
        });

        const modalDetail = new bootstrap.Modal(document.getElementById('modalDetailEvent'));
        const modalSession = new bootstrap.Modal(document.getElementById('modalSessionEvent'));
        const modalPeserta = new bootstrap.Modal(document.getElementById('modalPesertaEvent'));
        const modalSurvey = new bootstrap.Modal(document.getElementById('modalSurveyEvent'));

        const routeDetailUrl = "{{ route('menu_event_daftar_get_detail', ['code' => 'XXX']) }}";
        const routeSessionUrl = "{{ route('menu_event_get_session', ['code' => 'XXX']) }}";
        const routePesertaUrl = "{{ route('menu_event_daftar_get_peserta', ['code' => 'XXX']) }}";
        const routeSurveyUrl = "{{ route('menu_event_daftar_get_survay', ['code' => 'XXX']) }}";

        // 1. AJAX DETAIL EVENT
        document.querySelectorAll('.btn-modal-detail:not([disabled])').forEach(button => {
            button.addEventListener('click', function() {
                const eventCode = this.getAttribute('data-code');
                const container = document.getElementById('contentModalDetail');

                container.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted small mb-0">Memuat data detail event...</p>
                    </div>`;
                modalDetail.show();

                const url = routeDetailUrl.replace('XXX', eventCode);

                fetch(url)
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success') {
                            const data = res.data;
                            container.innerHTML = `
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle mb-0">
                                        <tr><th width="30%">Kode Event</th><td class="font-mono-code fw-bold">${data.event_data_code}</td></tr>
                                        <tr><th>Judul Event</th><td><strong>${data.event_data_tittle}</strong></td></tr>
                                        <tr><th>Lokasi / Venue</th><td>${data.event_data_venue}, ${data.event_data_city}</td></tr>
                                        <tr><th>Alamat</th><td>${data.event_data_address}</td></tr>
                                        <tr><th>Tanggal Mulai</th><td class="font-mono-code">${data.event_data_start_date}</td></tr>
                                        <tr><th>Tanggal Selesai</th><td class="font-mono-code">${data.event_data_end_date}</td></tr>
                                        <tr><th>Deadline Reg.</th><td class="font-mono-code">${data.event_data_reg_deadline}</td></tr>
                                        <tr><th>Deskripsi</th><td>${data.event_data_desc}</td></tr>
                                    </table>
                                </div>
                            `;
                        } else {
                            container.innerHTML = `<div class="alert alert-warning mb-0">${res.message}</div>`;
                        }
                    })
                    .catch(() => {
                        container.innerHTML = `<div class="alert alert-danger mb-0">Gagal mengambil data dari server.</div>`;
                    });
            });
        });

        // 2. AJAX CHECK SESSION
        document.querySelectorAll('.btn-modal-session:not([disabled])').forEach(button => {
            button.addEventListener('click', function() {
                const eventCode = this.getAttribute('data-code');
                const container = document.getElementById('contentModalSession');

                container.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-warning" role="status"></div>
                        <p class="mt-2 text-muted small mb-0">Memuat data session...</p>
                    </div>`;
                modalSession.show();

                const url = routeSessionUrl.replace('XXX', eventCode);

                fetch(url)
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success' && res.data.length > 0) {
                            let rows = '';
                            res.data.forEach((item, idx) => {
                                const sessionName = item.event_data_sub_session_name || 'Session';
                                const sessionNameLower = sessionName.toLowerCase();

                                let btnClass = 'btn-outline-primary';
                                let btnIcon = 'fas fa-external-link-alt';

                                if (sessionNameLower.includes('check in') || sessionNameLower.includes('check-in') || sessionNameLower.includes('masuk')) {
                                    btnClass = 'btn-outline-success';
                                    btnIcon = 'fas fa-sign-in-alt';
                                } else if (sessionNameLower.includes('check out') || sessionNameLower.includes('check-out') || sessionNameLower.includes('keluar')) {
                                    btnClass = 'btn-outline-danger';
                                    btnIcon = 'fas fa-sign-out-alt';
                                } else if (sessionNameLower.includes('doorprize') || sessionNameLower.includes('undian') || sessionNameLower.includes('hadiah')) {
                                    btnClass = 'btn-outline-warning';
                                    btnIcon = 'fas fa-gift';
                                } else if (sessionNameLower.includes('makan') || sessionNameLower.includes('lunch') || sessionNameLower.includes('snack')) {
                                    btnClass = 'btn-outline-info';
                                    btnIcon = 'fas fa-utensils';
                                }

                                rows += `
                                    <tr>
                                        <td class="text-center font-mono-code">${idx + 1}</td>
                                        <td>
                                            <strong>${item.event_data_sub_name}</strong><br>
                                            <small class="text-muted font-mono-code">Sub: ${item.event_data_sub_code}</small>
                                        </td>
                                        <td>
                                            <span class="fw-bold">${sessionName}</span><br>
                                            <small class="text-muted font-mono-code">Sess: ${item.event_data_sub_session_code}</small>
                                        </td>
                                        <td>
                                            <i class="far fa-clock text-primary me-1"></i> ${item.event_data_sub_start || '-'}<br>
                                            <small class="text-muted">s/d ${item.event_data_sub_end || '-'}</small>
                                        </td>
                                        <td class="text-center">
                                            <button type="button"
                                                    class="btn btn-sm ${btnClass} ent-btn btn-execute-session"
                                                    data-session-code="${item.event_data_sub_session_code}"
                                                    data-session-name="${sessionName}"
                                                    data-sub-code="${item.event_data_sub_code}">
                                                <i class="${btnIcon} me-1"></i> ${sessionName}
                                            </button>
                                        </td>
                                    </tr>
                                `;
                            });

                            container.innerHTML = `
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Sub Event</th>
                                                <th>Nama Session</th>
                                                <th>Waktu Sub Event</th>
                                                <th class="text-center">Aksi Session</th>
                                            </tr>
                                        </thead>
                                        <tbody>${rows}</tbody>
                                    </table>
                                </div>
                            `;
                        } else {
                            container.innerHTML = `<div class="alert alert-info mb-0">Belum ada data session untuk event ini.</div>`;
                        }
                    })
                    .catch(() => {
                        container.innerHTML = `<div class="alert alert-danger mb-0">Gagal mengambil data session dari server.</div>`;
                    });
            });
        });

        document.getElementById('contentModalSession').addEventListener('click', function(e) {
            const btnSession = e.target.closest('.btn-execute-session');
            if (btnSession) {
                const sessionCode = btnSession.getAttribute('data-session-code');
                const subCode = btnSession.getAttribute('data-sub-code');
                window.location.href = `{{ url('admin/session/execute') }}?session_code=${sessionCode}&sub_code=${subCode}`;
            }
        });

        // 3. AJAX LIHAT PESERTA
        let allParticipantsData = [];
        let allClassOptions = [];
        let currentPage = 1;
        const rowsPerPage = 10;

        document.querySelectorAll('.btn-modal-peserta').forEach(button => {
            button.addEventListener('click', function() {
                const eventCode = this.getAttribute('data-code');
                const container = document.getElementById('contentModalPeserta');

                container.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-primary" role="status"></div>
                        <p class="mt-2 text-muted small mb-0">Memuat data peserta &amp; pilihan filter...</p>
                    </div>`;
                modalPeserta.show();

                const url = routePesertaUrl.replace('XXX', eventCode);

                fetch(url)
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success' && res.data.length > 0) {
                            allParticipantsData = res.data;
                            allClassOptions = res.classes || [];
                            currentPage = 1;

                            let subEventOptions = '<option value="">-- Semua Sub Event --</option>';
                            if (res.sub_events) {
                                res.sub_events.forEach(sub => {
                                    subEventOptions += `<option value="${sub.event_data_sub_code}">${sub.event_data_sub_name}</option>`;
                                });
                            }

                            let classOptions = '<option value="">-- Semua Class --</option>';
                            if (res.classes) {
                                res.classes.forEach(c => {
                                    classOptions += `<option value="${c.id_event_data_sub_class}">${c.event_data_sub_class_name}</option>`;
                                });
                            }

                            container.innerHTML = `
                                <div class="p-3 rounded-3 border mb-3" style="border-color: var(--ent-grid-border) !important;">
                                    <div class="row g-2">
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold mb-1">Cari Nama / No. Reg / Booking</label>
                                            <input type="text" id="filterSearchName" class="form-control form-control-sm" placeholder="Ketik kata kunci...">
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold mb-1">Sub Event</label>
                                            <select id="filterSubEvent" class="form-select form-select-sm">
                                                ${subEventOptions}
                                            </select>
                                        </div>
                                        <div class="col-md-4">
                                            <label class="form-label small fw-bold mb-1">Class</label>
                                            <select id="filterClass" class="form-select form-select-sm">
                                                ${classOptions}
                                            </select>
                                        </div>
                                    </div>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-custom align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>No. Reg</th>
                                                <th>No. Booking</th>
                                                <th>Peserta</th>
                                                <th>Sub Event</th>
                                                <th>Class &amp; Room</th>
                                                <th class="text-center">Bayar</th>
                                                <th class="text-center">Kehadiran</th>
                                            </tr>
                                        </thead>
                                        <tbody id="tablePesertaBody"></tbody>
                                    </table>
                                </div>

                                <div class="d-flex justify-content-between align-items-center mt-3 pt-2 border-top">
                                    <div class="small text-muted" id="paginationInfo">Menampilkan 0 data</div>
                                    <nav>
                                        <ul class="pagination pagination-sm mb-0" id="paginationNav"></ul>
                                    </nav>
                                </div>
                            `;

                            renderFilteredPesertaTable();

                            document.getElementById('filterSearchName').addEventListener('input', function() {
                                currentPage = 1;
                                renderFilteredPesertaTable();
                            });

                            document.getElementById('filterSubEvent').addEventListener('change', function() {
                                currentPage = 1;
                                const selectedSubCode = this.value;
                                const classSelect = document.getElementById('filterClass');

                                let filteredClassesHtml = '<option value="">-- Semua Class --</option>';
                                allClassOptions.forEach(c => {
                                    if (!selectedSubCode || c.event_data_sub_code === selectedSubCode) {
                                        filteredClassesHtml += `<option value="${c.id_event_data_sub_class}">${c.event_data_sub_class_name}</option>`;
                                    }
                                });
                                classSelect.innerHTML = filteredClassesHtml;

                                renderFilteredPesertaTable();
                            });

                            document.getElementById('filterClass').addEventListener('change', function() {
                                currentPage = 1;
                                renderFilteredPesertaTable();
                            });

                        } else {
                            container.innerHTML = `<div class="alert alert-info mb-0">Belum ada peserta yang terdaftar pada event ini.</div>`;
                        }
                    })
                    .catch(() => {
                        container.innerHTML = `<div class="alert alert-danger mb-0">Gagal mengambil data peserta dari server.</div>`;
                    });
            });
        });

        function renderFilteredPesertaTable() {
            const tbody = document.getElementById('tablePesertaBody');
            const pageInfo = document.getElementById('paginationInfo');
            const pageNav = document.getElementById('paginationNav');

            const keyword = (document.getElementById('filterSearchName')?.value || '').toLowerCase().trim();
            const selectedSub = document.getElementById('filterSubEvent')?.value || '';
            const selectedClass = document.getElementById('filterClass')?.value || '';

            const filtered = allParticipantsData.filter(item => {
                const matchName = !keyword ||
                    (item.full_name && item.full_name.toLowerCase().includes(keyword)) ||
                    (item.registration_code && item.registration_code.toLowerCase().includes(keyword)) ||
                    (item.qr_code_token && item.qr_code_token.toLowerCase().includes(keyword));

                const matchSub = !selectedSub || item.event_data_sub_code === selectedSub;
                const matchClass = !selectedClass || String(item.id_event_data_sub_class) === String(selectedClass);

                return matchName && matchSub && matchClass;
            });

            if (filtered.length === 0) {
                tbody.innerHTML = `<tr><td colspan="8" class="text-center text-muted py-3">Tidak ada data peserta yang cocok.</td></tr>`;
                pageInfo.innerHTML = `Menampilkan 0 data`;
                pageNav.innerHTML = '';
                return;
            }

            const totalData = filtered.length;
            const totalPages = Math.ceil(totalData / rowsPerPage);
            if (currentPage > totalPages) currentPage = totalPages;

            const startIndex = (currentPage - 1) * rowsPerPage;
            const endIndex = Math.min(startIndex + rowsPerPage, totalData);
            const paginatedData = filtered.slice(startIndex, endIndex);

            let rows = '';
            paginatedData.forEach((p, idx) => {
                let paymentBadge = p.payment_status === 'paid' ? '<span class="badge bg-success">Paid</span>' :
                    p.payment_status === 'pending' ? '<span class="badge bg-warning text-dark">Pending</span>' :
                    p.payment_status === 'failed' ? '<span class="badge bg-danger">Failed</span>' :
                    '<span class="badge bg-secondary">Cancelled</span>';

                let attendanceBadge = p.attendance_status === 'present' ? '<span class="badge bg-primary">Hadir</span>' :
                    p.attendance_status === 'registered' ? '<span class="badge bg-info text-dark">Terdaftar</span>' :
                    p.attendance_status === 'absent' ? '<span class="badge bg-danger">Absen</span>' : '-';

                rows += `
                    <tr>
                        <td class="text-center font-mono-code">${startIndex + idx + 1}</td>
                        <td>
                            <strong class="font-mono-code">${p.registration_code}</strong><br>
                            <small class="text-muted">${p.registration_date}</small>
                        </td>
                        <td>
                            ${p.qr_code_token
                                ? `<span class="badge bg-dark font-mono-code">${p.qr_code_token}</span>`
                                : '<span class="text-muted small">-</span>'}
                        </td>
                        <td>
                            <strong>${p.full_name}</strong><br>
                            <small class="text-muted">${p.email} | ${p.phone_number || '-'}</small>
                        </td>
                        <td>
                            ${p.event_data_sub_name
                                ? `<strong class="text-primary">${p.event_data_sub_name}</strong>`
                                : '<span class="text-muted small">-</span>'}
                        </td>
                        <td>
                            ${p.event_data_sub_class_name
                                ? `<strong>${p.event_data_sub_class_name}</strong><br>
                                   <small class="text-muted"><i class="fas fa-door-open me-1"></i> ${p.event_data_sub_class_room || '-'}</small>`
                                : '<span class="text-muted small">-</span>'}
                        </td>
                        <td class="text-center">${paymentBadge}</td>
                        <td class="text-center">${attendanceBadge}</td>
                    </tr>
                `;
            });

            tbody.innerHTML = rows;
            pageInfo.innerHTML = `Menampilkan <strong>${startIndex + 1}</strong> - <strong>${endIndex}</strong> dari <strong>${totalData}</strong> data`;

            let navHtml = `
                <li class="page-item ${currentPage === 1 ? 'disabled' : ''}">
                    <button class="page-link" onclick="changePage(${currentPage - 1})">&laquo;</button>
                </li>`;

            for (let i = 1; i <= totalPages; i++) {
                navHtml += `
                    <li class="page-item ${i === currentPage ? 'active' : ''}">
                        <button class="page-link" onclick="changePage(${i})">${i}</button>
                    </li>`;
            }

            navHtml += `
                <li class="page-item ${currentPage === totalPages ? 'disabled' : ''}">
                    <button class="page-link" onclick="changePage(${currentPage + 1})">&raquo;</button>
                </li>`;

            pageNav.innerHTML = navHtml;
        }

        window.changePage = function(page) {
            currentPage = page;
            renderFilteredPesertaTable();
        };

        // 4. AJAX DATA SURVEY PESERTA
        document.querySelectorAll('.btn-modal-survey').forEach(button => {
            button.addEventListener('click', function() {
                const eventCode = this.getAttribute('data-code');
                const container = document.getElementById('contentModalSurvey');

                container.innerHTML = `
                    <div class="text-center py-4">
                        <div class="spinner-border text-info" role="status"></div>
                        <p class="mt-2 text-muted small mb-0">Memuat data survey peserta...</p>
                    </div>`;
                modalSurvey.show();

                const url = routeSurveyUrl.replace('XXX', eventCode);

                fetch(url)
                    .then(response => response.json())
                    .then(res => {
                        if (res.status === 'success' && res.data && res.data.length > 0) {
                            let rows = '';

                            res.data.forEach((participant, idx) => {
                                let surveyAnswersRows = '';

                                if (participant.surveys && participant.surveys.length > 0) {
                                    participant.surveys.forEach((s, sIdx) => {
                                        surveyAnswersRows += `
                                            <tr>
                                                <td width="5%" class="text-center fw-bold font-mono-code">${sIdx + 1}</td>
                                                <td width="55%" class="fw-semibold">${s.survey_question}</td>
                                                <td width="40%">
                                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-1">${s.survey_answer}</span>
                                                </td>
                                            </tr>
                                        `;
                                    });
                                } else {
                                    surveyAnswersRows = `<tr><td colspan="3" class="text-center text-muted">Belum ada rincian jawaban.</td></tr>`;
                                }

                                rows += `
                                    <tr>
                                        <td class="text-center font-mono-code">${idx + 1}</td>
                                        <td>
                                            <strong>${participant.full_name}</strong><br>
                                            <small class="text-muted font-mono-code"><i class="fas fa-id-badge me-1"></i> ${participant.participant_code || '-'}</small>
                                        </td>
                                        <td>${participant.email || '-'}</td>
                                        <td>${participant.phone_number || '-'}</td>
                                        <td class="text-center">
                                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2 py-1">
                                                ${participant.total_answers} Pertanyaan Terjawab
                                            </span>
                                        </td>
                                        <td class="text-center">
                                            <button class="btn btn-sm btn-outline-info ent-btn rounded-pill px-3" type="button" data-bs-toggle="collapse" data-bs-target="#collapseSurvey${participant.id_participant}" aria-expanded="false">
                                                <i class="fas fa-list me-1"></i> Lihat Jawaban
                                            </button>
                                        </td>
                                    </tr>
                                    <tr class="collapse" id="collapseSurvey${participant.id_participant}">
                                        <td colspan="6" class="p-3">
                                            <div class="p-3 rounded-3 border" style="border-color: var(--ent-grid-border) !important;">
                                                <h6 class="fw-bold text-info mb-2 small">
                                                    <i class="fas fa-clipboard-list me-2"></i>Rincian Jawaban Survey (${participant.full_name})
                                                </h6>
                                                <table class="table table-custom align-middle mb-0">
                                                    <thead>
                                                        <tr>
                                                            <th class="text-center">No</th>
                                                            <th>Pertanyaan Survey</th>
                                                            <th>Jawaban Peserta</th>
                                                        </tr>
                                                    </thead>
                                                    <tbody>
                                                        ${surveyAnswersRows}
                                                    </tbody>
                                                </table>
                                            </div>
                                        </td>
                                    </tr>
                                `;
                            });

                            container.innerHTML = `
                                <div class="table-responsive">
                                    <table class="table table-custom align-middle mb-0">
                                        <thead>
                                            <tr>
                                                <th class="text-center">#</th>
                                                <th>Nama Peserta</th>
                                                <th>Email</th>
                                                <th>No. WA</th>
                                                <th class="text-center">Status Survey</th>
                                                <th class="text-center">Aksi Rincian</th>
                                            </tr>
                                        </thead>
                                        <tbody>${rows}</tbody>
                                    </table>
                                </div>
                            `;
                        } else {
                            container.innerHTML = `<div class="alert alert-info mb-0">Belum ada data survey yang diisi oleh peserta pada event ini.</div>`;
                        }
                    })
                    .catch(() => {
                        container.innerHTML = `<div class="alert alert-danger mb-0">Gagal mengambil data survey dari server.</div>`;
                    });
            });
        });
    });
</script>
<script>
    document.querySelectorAll('.btn-modal-verifikasi:not([disabled])').forEach(button => {
        button.addEventListener('click', function() {
            const eventCode = this.getAttribute('data-code');

            Swal.fire({
                title: 'Verifikasi Pelunasan',
                text: 'Masukkan Nomor Registrasi Peserta:',
                input: 'text',
                inputPlaceholder: 'Contoh: REG-123456',
                showCancelButton: true,
                confirmButtonText: '<i class="fas fa-check me-1"></i> Verifikasi',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#059669',
                cancelButtonColor: '#64748b',
                inputValidator: (value) => {
                    if (!value) {
                        return 'Nomor registrasi wajib diisi!';
                    }
                }
            }).then((result) => {
                if (result.isConfirmed) {
                    const noRegistrasi = result.value;

                    Swal.fire({
                        title: 'Memproses...',
                        text: 'Sedang memverifikasi pelunasan...',
                        allowOutsideClick: false,
                        didOpen: () => {
                            Swal.showLoading();
                        }
                    });

                    const rawRoute = "{{ route('menu_event_daftar_verifikasi_pelunasan', ['code' => 'XXX']) }}";
                    const finalUrl = rawRoute.replace('XXX', eventCode);

                    fetch(finalUrl, {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            },
                            body: JSON.stringify({
                                event_code: eventCode,
                                registration_code: noRegistrasi
                            })
                        })
                        .then(response => response.json())
                        .then(res => {
                            if (res.status === true) {
                                Swal.fire({
                                    icon: 'success',
                                    title: 'Berhasil!',
                                    text: res.message,
                                    timer: 1800,
                                    showConfirmButton: false
                                }).then(() => {
                                    location.reload();
                                });
                            } else {
                                Swal.fire({
                                    icon: 'error',
                                    title: 'Gagal!',
                                    text: res.message
                                });
                            }
                        })
                        .catch(() => {
                            Swal.fire({
                                icon: 'error',
                                title: 'Terjadi Kesalahan',
                                text: 'Gagal menghubungkan ke server.'
                            });
                        });
                }
            });
        });
    });
</script>
@endsection
