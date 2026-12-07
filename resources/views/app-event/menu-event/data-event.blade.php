@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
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

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: visible !important;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
        border-bottom-left-radius: 16px !important;
        border-bottom-right-radius: 16px !important;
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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.78rem;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover {
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-table-wrap {
        width: 100%;
        overflow: visible !important;
    }

    .table-custom {
        width: 100% !important;
        max-width: 100% !important;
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
        padding: 10px 8px;
        letter-spacing: 0.03em;
        white-space: normal;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 9px 8px;
        vertical-align: middle;
        font-size: 0.78rem;
        white-space: normal;
        word-break: break-word;
    }

    .table-custom td:last-child {
        white-space: nowrap;
        word-break: normal;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
    }

    #example_wrapper > .row:first-child,
    #example_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #example_wrapper > .row:last-child,
    #example_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 16px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    .event-thumb-container {
        width: 52px;
        height: 52px;
        border-radius: 10px;
        overflow: hidden;
        border: 1px solid var(--ent-grid-border);
        display: flex;
        align-items: center;
        justify-content: center;
        transition: transform 0.2s ease;
    }

    .event-thumb-container:hover {
        transform: scale(1.06);
    }

    .event-thumb-container img {
        width: 100%;
        height: 100%;
        object-fit: cover;
    }

    .sub-event-list {
        padding-left: 0;
        list-style: none;
        margin-bottom: 0;
        display: flex;
        flex-wrap: wrap;
        gap: 4px;
    }

    .sub-event-item {
        font-size: 0.68rem;
        background: rgba(79, 70, 229, 0.1);
        color: var(--bs-body-color);
        padding: 3px 8px;
        border-radius: 6px;
        border: 1px solid rgba(99, 102, 241, 0.28);
        font-weight: 600;
    }

    .dropdown-menu-modern {
        border: 1px solid var(--ent-grid-border) !important;
        box-shadow: 0 15px 35px rgba(15, 23, 42, 0.22) !important;
        border-radius: 12px !important;
        padding: 8px !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        z-index: 9999 !important;
    }

    .dropdown-menu-modern .dropdown-item {
        border-radius: 8px;
        padding: 8px 12px;
        font-size: 0.8rem;
        font-weight: 600;
        color: var(--bs-body-color);
        transition: all 0.16s ease;
    }

    .dropdown-menu-modern .dropdown-item:hover {
        background-color: rgba(79, 70, 229, 0.14);
        color: var(--bs-body-color);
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
<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/brodcast.png') }}" alt="Broadcast Icon" width="40" height="40" class="img-fluid" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-calendar-alt me-1"></i> SYSTEM DATA CENTER
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Event, Sub-Event &amp; Peserta</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                {{ Env('APP_LABEL') }} <span class="fw-normal" style="color: #cbd5e1;">Management Data Event</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola daftar acara, sub-event, peserta, form registrasi, dan survei dalam satu tempat.</p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-layer-group me-1"></i> Total: {{ count($data) }} Event
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. DATA TABLE CARD CONTAINER -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-layer-group text-primary"></i>
            <div>
                <h6 class="mb-0 fw-bold">Management Data Event</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Daftar seluruh event aktif dan pengaturannya</small>
            </div>
        </div>
        <div>
            <div class="btn-group position-relative" role="group">
                <button class="btn ent-btn ent-btn-primary dropdown-toggle px-3 py-2" id="btnGroupVerticalDropHeader"
                    type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-plus-circle me-1"></i> Tambah Menu
                </button>
                <div class="dropdown-menu dropdown-menu-end dropdown-menu-modern" aria-labelledby="btnGroupVerticalDropHeader">
                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-brodcast"
                        id="button-add-event" data-code="123">
                        <i class="far fa-edit me-2 text-primary"></i> Add Event Broadcast
                    </button>
                    <div class="dropdown-divider my-1 opacity-50"></div>
                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-cabang"
                        id="button-add-123" data-code="123">
                        <i class="far fa-folder-open me-2 text-info"></i> Add Sub Event
                    </button>
                </div>
            </div>
        </div>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table id="example" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th class="text-center">Gambar</th>
                        <th>Nama Event</th>
                        <th>Lokasi Event</th>
                        <th>Waktu Mulai</th>
                        <th>Waktu Berakhir</th>
                        <th>Sub Event</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $no = 1;
                    @endphp
                    @foreach ($data as $datas)
                    <tr>
                        <td class="text-center font-mono-code fw-bold">{{ $no++ }}</td>
                        <td class="text-center">
                            <div class="event-thumb-container mx-auto">
                                @if ($datas->event_data_cover == '')
                                <img src="{{ asset('img/cover.png') }}" alt="Default Cover" id="videoPreview">
                                @else
                                <img src="{{ Storage::url($datas->event_data_cover) }}" alt="Event Cover" />
                                @endif
                            </div>
                        </td>
                        <td>
                            <span class="fw-bold d-block mb-1">{{ $datas->event_data_tittle }}</span>
                            <span class="badge bg-dark text-white" style="font-size: 0.66rem;">
                                <i class="fas fa-barcode me-1"></i>{{ $datas->event_data_code }}
                            </span>
                        </td>
                        <td>
                            <span class="small fw-medium d-flex align-items-center">
                                <i class="fas fa-map-marker-alt text-danger me-1.5"></i>{{ $datas->event_data_venue }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle font-mono-code" style="font-size: 0.68rem;">
                                <i class="far fa-clock me-1"></i>{{ $datas->event_data_start_date }}
                            </span>
                        </td>
                        <td>
                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle font-mono-code" style="font-size: 0.68rem;">
                                <i class="far fa-clock me-1"></i>{{ $datas->event_data_end_date }}
                            </span>
                        </td>
                        <td>
                            @php
                            $sub = App\Models\Event\SubEventModel::where('event_data_code',$datas->event_data_code)->get();
                            @endphp
                            <ul class="sub-event-list">
                                @forelse ($sub as $subs)
                                <li class="sub-event-item">
                                    <i class="fas fa-angle-right me-1 text-primary"></i>{{ $subs->event_data_sub_name }}
                                </li>
                                @empty
                                <span class="small text-muted fst-italic"><i class="fas fa-info-circle me-1"></i>Belum ada sub-event</span>
                                @endforelse
                            </ul>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">
                                <i class="fas fa-check-circle me-1"></i>Aktif (0)
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="btn-group position-relative" role="group">
                                <button class="btn btn-sm btn-outline-primary ent-btn dropdown-toggle px-3" id="btnGroupRow{{ $datas->event_data_code }}"
                                    type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <i class="fas fa-cog me-1"></i> Opsi
                                </button>
                                <div class="dropdown-menu dropdown-menu-end dropdown-menu-modern text-dark" aria-labelledby="btnGroupRow{{ $datas->event_data_code }}">
                                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-event-full"
                                        id="button-detail-event" data-code="{{$datas->event_data_code}}">
                                        <i class="far fa-edit fa-fw me-2 text-warning"></i> Setup Event
                                    </button>
                                    <button class="dropdown-item d-flex align-items-center btn-trigger-add-peserta"
                                        data-bs-toggle="modal"
                                        data-bs-target="#modal-add-peserta"
                                        data-code="{{$datas->event_data_code}}">
                                        <i class="fas fa-users fa-fw me-2 text-info"></i> Tambah Peserta Event
                                    </button>
                                    <div class="dropdown-divider my-1 opacity-50"></div>
                                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-event-full"
                                        id="button-form-registrasi-peserta" data-code="{{$datas->event_data_code}}">
                                        <i class="fab fa-wpforms fa-fw me-2 text-success"></i> Form Registrasi Peserta
                                    </button>
                                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-event-full-data"
                                        id="button-form-survay-peserta" data-code="{{$datas->event_data_code}}">
                                        <i class="fab fa-wpforms fa-fw me-2 text-success"></i> Form Survey Peserta
                                    </button>
                                    <div class="dropdown-divider my-1 opacity-50"></div>
                                    <button class="dropdown-item d-flex align-items-center" data-bs-toggle="modal" data-bs-target="#modal-event"
                                        id="button-add-sub-event" data-code="{{$datas->event_data_code}}">
                                        <i class="fas fa-calendar-plus fa-fw me-2 text-primary"></i> Add Sub Event
                                    </button>
                                    <div class="dropdown-divider my-1 opacity-50"></div>
                                    <button class="dropdown-item d-flex align-items-center" onclick='window.open(`{{ route("menu_event_data_form_self_registrasi",["kode"=>$datas->event_data_code]) }}`, "_blank");'>
                                        <i class="fas fa-external-link-alt fa-fw me-2 text-secondary"></i> Self Register
                                    </button>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- MODAL OVERLAY STYLING -->
<div class="modal fade" id="modal-event" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-event"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-event-full" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95%;">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close btn btn-sm btn-circle d-flex flex-center transition-base"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-event-full"></div>
        </div>
    </div>
</div>

<!-- Modal Tambah Peserta Event -->
<div class="modal fade" id="modal-add-peserta" tabindex="-1" aria-labelledby="modalAddPesertaLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0" id="modalAddPesertaLabel">
                    <i class="fas fa-user-plus me-2 text-info"></i>Tambah Peserta Event
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-3 p-md-4 ent-body-surface">
                <!-- Step 1: Pilih Sub Event & Sub Event Class -->
                <div class="p-3 rounded-3 border mb-3" style="border-color: var(--ent-grid-border) !important;">
                    <h6 class="fw-bold border-bottom pb-2 mb-3 small text-uppercase">1. Pilih Kelas Target</h6>
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Sub Event <span class="text-danger">*</span></label>
                            <select class="form-select select-sub-event-target" required>
                                <option value="">-- Pilih Sub Event --</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label fw-bold small">Sub Event Class <span class="text-danger">*</span></label>
                            <select class="form-select select-sub-class-target" required disabled>
                                <option value="">-- Pilih Sub Event Dahulu --</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- Step 2: Tab Navigasi Pilih Metode Input -->
                <h6 class="fw-bold mb-2 small text-uppercase">2. Pilih Metode Input Peserta</h6>
                <ul class="nav nav-tabs nav-justified mb-3" id="pesertaTab" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold small" id="manual-tab" data-bs-toggle="tab" data-bs-target="#tab-manual" type="button" role="tab" aria-controls="tab-manual" aria-selected="true">
                            <i class="fas fa-user-edit me-2 text-info"></i>Input Manual / Pilih Peserta
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link fw-bold small" id="excel-tab" data-bs-toggle="tab" data-bs-target="#tab-excel" type="button" role="tab" aria-controls="tab-excel" aria-selected="false">
                            <i class="fas fa-file-excel me-2 text-success"></i>Import Excel Massal
                        </button>
                    </li>
                </ul>

                <div class="tab-content" id="pesertaTabContent">
                    <!-- Tab 1: Form Input Manual / Pilih Existing -->
                    <div class="tab-pane fade show active" id="tab-manual" role="tabpanel" aria-labelledby="manual-tab">
                        <form id="form-add-peserta-manual">
                            @csrf
                            <input type="hidden" name="event_data_code" class="input_event_data_code">
                            <input type="hidden" name="id_event_data_sub_class" class="hidden_id_event_data_sub_class">

                            <div class="p-3 rounded-3 border mb-3" style="border-color: var(--ent-grid-border) !important;">
                                <label class="form-label fw-bold small mb-2">Sumber Data Peserta:</label>
                                <div class="d-flex gap-4 flex-wrap">
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="participant_mode" id="mode_existing" value="existing" checked>
                                        <label class="form-check-label fw-bold text-primary small" for="mode_existing">
                                            <i class="fas fa-database me-1"></i> Pilih dari Database (Terdaftar)
                                        </label>
                                    </div>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="participant_mode" id="mode_new" value="new">
                                        <label class="form-check-label fw-bold text-success small" for="mode_new">
                                            <i class="fas fa-user-plus me-1"></i> Input Peserta Baru
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- SECTION A: EXISTING -->
                            <div id="wrapper-existing-participant" class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Cari Data Peserta <span class="text-danger">*</span></label>
                                    <select class="form-select select2-existing-participant" name="id_participant" style="width: 100%;">
                                        <option value="">-- Cari Nama / Email / No. HP Peserta --</option>
                                    </select>
                                    <small class="text-muted">Ketikkan nama, email, atau nomor HP peserta yang sudah tersimpan di database.</small>
                                </div>
                                <div class="col-md-12">
                                    <label class="form-label fw-bold small">Status Pembayaran <span class="text-danger">*</span></label>
                                    <select class="form-select" name="payment_status_existing" required>
                                        <option value="paid" selected>PAID (Lunas)</option>
                                        <option value="pending">PENDING (Menunggu Pembayaran)</option>
                                        <option value="cancelled">CANCELLED (Dibatalkan)</option>
                                    </select>
                                </div>
                            </div>

                            <!-- SECTION B: NEW -->
                            <div id="wrapper-new-participant" class="row g-3 d-none">
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Nama Lengkap <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="full_name" placeholder="Masukkan nama peserta">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Email <span class="text-danger">*</span></label>
                                    <input type="email" class="form-control" name="email" placeholder="contoh@email.com">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">No. WhatsApp <span class="text-danger">*</span></label>
                                    <input type="text" class="form-control" name="phone_number" placeholder="08123456789">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Jenis Kelamin</label>
                                    <select class="form-select" name="gender">
                                        <option value="">-- Pilih --</option>
                                        <option value="L">Laki-laki</option>
                                        <option value="P">Perempuan</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">NIK / No. KTP / Paspor</label>
                                    <input type="text" class="form-control" name="identity_number" placeholder="Nomor Identitas">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Instansi / Perusahaan</label>
                                    <input type="text" class="form-control" name="institution" placeholder="Nama instansi">
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Status Pembayaran <span class="text-danger">*</span></label>
                                    <select class="form-select" name="payment_status">
                                        <option value="paid" selected>PAID (Lunas)</option>
                                        <option value="pending">PENDING (Menunggu Pembayaran)</option>
                                        <option value="cancelled">CANCELLED (Dibatalkan)</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label fw-bold small">Alamat</label>
                                    <input type="text" class="form-control" name="address" placeholder="Alamat singkat">
                                </div>
                            </div>

                            <div class="text-end mt-4 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn ent-btn ent-btn-primary px-4" id="btn-save-manual">
                                    <i class="fas fa-save me-1"></i> Simpan Peserta Manual
                                </button>
                            </div>
                        </form>
                    </div>

                    <!-- Tab 2: Form Import Excel -->
                    <div class="tab-pane fade" id="tab-excel" role="tabpanel" aria-labelledby="excel-tab">
                        <form id="form-import-excel" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="event_data_code" class="input_event_data_code">
                            <input type="hidden" name="id_event_data_sub_class" class="hidden_id_event_data_sub_class">

                            <div class="alert alert-info d-flex align-items-center mb-3">
                                <i class="fas fa-info-circle fa-2x me-3"></i>
                                <div class="small">
                                    <strong>Petunjuk Import Excel:</strong><br>
                                    Unggah file spreadsheet <code>.xlsx</code> atau <code>.csv</code> sesuai format template.
                                    <br>
                                    <a href="{{ route('admin.peserta.download-template') }}" class="fw-bold text-decoration-underline me-2">
                                        <i class="fas fa-download me-1"></i>Download Template Excel
                                    </a>
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Pilih File Excel (.xlsx, .xls, .csv) <span class="text-danger">*</span></label>
                                <input type="file" class="form-control" name="file_excel" accept=".xlsx, .xls, .csv" required>
                            </div>

                            <div class="mb-3">
                                <label class="form-label fw-bold small">Default Status Pembayaran untuk Semua Peserta Import <span class="text-danger">*</span></label>
                                <select class="form-select" name="default_payment_status" required>
                                    <option value="paid" selected>PAID (Lunas)</option>
                                    <option value="pending">PENDING (Menunggu Pembayaran)</option>
                                </select>
                            </div>

                            <div class="text-end mt-4 d-flex justify-content-end gap-2">
                                <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                                <button type="submit" class="btn btn-success ent-btn px-4" id="btn-save-excel">
                                    <i class="fas fa-file-upload me-1"></i> Import Peserta Excel
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal Kelola Survey -->
<div class="modal fade" id="modal-event-full-data" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold text-white mb-0" id="adminSurveyModalTitle">Kelola Survey Event</h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4 ent-body-surface">
                <!-- Box Copy Link Survey Peserta -->
                <div class="alert alert-primary d-flex align-items-center justify-content-between mb-3">
                    <div>
                        <small class="fw-bold d-block text-uppercase">Link Form Survey Peserta:</small>
                        <span id="labelSurveyUrl" class="font-mono-code text-break small"></span>
                    </div>
                    <button class="btn btn-sm btn-light border text-primary fw-bold px-3 ms-2" onclick="copySurveyLink()">
                        <i class="fas fa-copy me-1"></i> Copy Link
                    </button>
                </div>

                <!-- Form Tambah Pertanyaan Baru -->
                <form id="formAddQuestion" class="p-3 rounded-3 border mb-4" style="border-color: var(--ent-grid-border) !important;">
                    @csrf
                    <input type="hidden" id="admin_id_event_data" name="id_event_data">
                    <h6 class="fw-bold mb-3 small text-uppercase"><i class="fas fa-plus-circle me-1 text-success"></i> Tambah Pertanyaan Custom</h6>
                    <div class="row g-2">
                        <div class="col-md-8">
                            <input type="text" name="question" class="form-control" placeholder="Tuliskan Pertanyaan..." required>
                        </div>
                        <div class="col-md-4">
                            <select name="type" class="form-select" required>
                                <option value="rating">Rating (1-5 Bintang)</option>
                                <option value="text">Isian Teks / Uraian</option>
                            </select>
                        </div>
                    </div>
                    <div class="mt-3 text-end">
                        <button type="submit" class="btn btn-success btn-sm ent-btn px-3">
                            <i class="fas fa-save me-1"></i> Simpan Pertanyaan
                        </button>
                    </div>
                </form>

                <!-- List Pertanyaan Yang Ada -->
                <h6 class="fw-bold mb-2 small text-uppercase">Daftar Pertanyaan Survey</h6>
                <div class="table-responsive">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th>Pertanyaan</th>
                                <th style="width: 130px;">Tipe Input</th>
                                <th class="text-center" style="width: 80px;">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="surveyQuestionsList">
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="{{ asset('vendors/tinymce/tinymce.min.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    $(document).ready(function() {
        new DataTable('#example', {
            responsive: false,
            autoWidth: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari event / kode / lokasi..."
            },
            pageLength: 10
        });
    });
</script>

<script>
    $(document).on("click", "#button-detail-event", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-event-full').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_detail_event') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-event-full').html(data);
        }).fail(function() {
            $('#menu-event-full').html('<div class="p-4 text-center text-danger fw-bold">Gagal memuat data event.</div>');
        });
    });

    $(document).on("click", "#button-add-type-peserta", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-type-peserta').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_detail_event_add_type') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-type-peserta').html(data);
        }).fail(function() {
            $('#menu-type-peserta').html('<div class="p-3 text-center text-danger">Gagal memuat tipe peserta.</div>');
        });
    });

    $(document).on("click", "#button-add-sub-event", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-event').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_add_sub_event') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-event').html(data);
        }).fail(function() {
            $('#menu-event').html('<div class="p-3 text-center text-danger">Gagal memuat sub event.</div>');
        });
    });

    $(document).on("click", "#button-simpan-data-sub-event", function(e) {
        e.preventDefault();
        var data = $("#form-input-sub-event").serialize();
        $('#menu-add-data-sub-event').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_save_sub_event') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
            if (data == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Tolong lah Isi dengan Bener!"
                });
                $('#menu-add-data-sub-event').html('<button class="btn btn-success float-end" id="button-simpan-data-sub-event" data-code="">Simpan Data</button>');
            } else {
                $('#menu-add-data-sub-event').html(data);
                location.reload();
            }
        }).fail(function() {
            $('#menu-add-data-sub-event').html('<div class="p-2 text-danger">Gagal menyimpan sub-event</div>');
        });
    });

    $(document).on("click", "#button-form-registrasi-peserta", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-event-full').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_form_registrasi_event') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-event-full').html(data);
        }).fail(function() {
            $('#menu-event-full').html('<div class="p-3 text-center text-danger">Gagal memuat form registrasi.</div>');
        });
    });

    $(document).on("click", "#button-add-event-session", function(e) {
        e.preventDefault();
        var data = $("#form-sub-event-session").serialize();
        $('#button-save-event-session').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_detail_event_save_session') }}",
            type: "POST",
            cache: false,
            data: data,
            dataType: 'html',
        }).done(function(data) {
            if (data == 0) {
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: "Tolong lah Isi dengan Bener!"
                });
                $('#button-save-event-session').html(
                    '<button class="btn btn-falcon-default btn-sm mt-2" type="button" id="button-add-event-session"> <span class="fas fa-plus"></span> Add </button>'
                );
            } else {
                $('#data-table-event-session').html(data);
                document.getElementById('nama_session').value = "";
                $('#button-save-event-session').html(
                    '<button class="btn btn-falcon-default btn-sm mt-2" type="button" id="button-add-event-session"> <span class="fas fa-plus"></span> Add </button>'
                );
            }
        }).fail(function() {
            $('#data-table-event-session').html('<div class="p-2 text-danger">Gagal menambah sesi</div>');
        });
    });
</script>

<script>
    $(document).on("click", "#button-detail-sub-event", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-detail-seub-event').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_form_registrasi_event_detail_sub_event') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-detail-seub-event').html(data);
        }).fail(function() {
            $('#menu-detail-seub-event').html('<div class="p-3 text-center text-danger">Gagal memuat detail sub event.</div>');
        });
    });

    $(document).on("click", "#button-add-peserta-event", function(e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#show-data-event-all').html(
            '<div class="spinner-border text-primary my-3" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('menu_event_data_form_registrasi_event_detail_sub_event_add_peserta') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code
            },
            dataType: 'html',
        }).done(function(data) {
            $('#show-data-event-all').html(data);
        }).fail(function() {
            $('#show-data-event-all').html('<div class="p-3 text-center text-danger">Gagal menambah peserta event.</div>');
        });
    });
</script>

<script>
    $(document).ready(function() {
        function initParticipantSelect2() {
            $('.select2-existing-participant').select2({
                dropdownParent: $('#modal-add-peserta'),
                placeholder: '-- Cari Nama / Email / No HP --',
                allowClear: true,
                ajax: {
                    url: "{{ url('peserta/search-json') }}",
                    dataType: 'json',
                    delay: 250,
                    data: function(params) {
                        return {
                            q: params.term
                        };
                    },
                    processResults: function(data) {
                        return {
                            results: $.map(data, function(item) {
                                return {
                                    text: `${item.full_name} (${item.email} - ${item.phone_number || 'No HP -'})`,
                                    id: item.id_participant
                                }
                            })
                        };
                    },
                    cache: true
                }
            });
        }

        $('input[name="participant_mode"]').on('change', function() {
            let mode = $(this).val();
            if (mode === 'existing') {
                $('#wrapper-existing-participant').removeClass('d-none');
                $('#wrapper-new-participant').addClass('d-none');
            } else {
                $('#wrapper-existing-participant').addClass('d-none');
                $('#wrapper-new-participant').removeClass('d-none');
            }
        });

        $(document).on('click', '.btn-trigger-add-peserta', function() {
            let eventCode = $(this).data('code');
            $('.input_event_data_code').val(eventCode);
            $('.hidden_id_event_data_sub_class').val('');

            $('#mode_existing').prop('checked', true).trigger('change');
            $('#form-add-peserta-manual')[0].reset();
            $('.select2-existing-participant').val(null).trigger('change');

            initParticipantSelect2();

            $('.select-sub-class-target').html('<option value="">-- Pilih Sub Event Dahulu --</option>').prop('disabled', true);

            $.ajax({
                url: "{{ url('event/sub-events') }}/" + eventCode,
                type: "GET",
                success: function(response) {
                    let options = '<option value="">-- Pilih Sub Event --</option>';
                    $.each(response.data, function(key, val) {
                        options += `<option value="${val.event_data_sub_code}">${val.event_data_sub_name}</option>`;
                    });
                    $('.select-sub-event-target').html(options);
                },
                error: function() {
                    alert('Gagal mengambil data Sub Event.');
                }
            });
        });

        $('.select-sub-event-target').on('change', function() {
            let subCode = $(this).val();
            $('.hidden_id_event_data_sub_class').val('');

            if (!subCode) {
                $('.select-sub-class-target').html('<option value="">-- Pilih Sub Event Dahulu --</option>').prop('disabled', true);
                return;
            }

            $('.select-sub-class-target').html('<option value="">Loading...</option>').prop('disabled', true);

            $.ajax({
                url: "{{ url('event/sub-classes-by-sub') }}/" + subCode,
                type: "GET",
                success: function(response) {
                    let options = '<option value="">-- Pilih Sub Event Class --</option>';
                    $.each(response.data, function(key, val) {
                        options += `<option value="${val.id_event_data_sub_class}">${val.event_data_sub_class_name} (Rp ${parseInt(val.event_data_sub_class_price).toLocaleString('id-ID')})</option>`;
                    });
                    $('.select-sub-class-target').html(options).prop('disabled', false);
                },
                error: function() {
                    alert('Gagal mengambil data Sub Event Class.');
                    $('.select-sub-class-target').html('<option value="">-- Gagal memuat data --</option>');
                }
            });
        });

        $('.select-sub-class-target').on('change', function() {
            let selectedClassId = $(this).val();
            $('.hidden_id_event_data_sub_class').val(selectedClassId);
        });

        $('#form-add-peserta-manual').on('submit', function(e) {
            e.preventDefault();

            let subClassId = $('.hidden_id_event_data_sub_class').val();
            if (!subClassId) {
                Swal.fire('Peringatan', 'Silakan pilih Sub Event dan Sub Event Class terlebih dahulu!', 'warning');
                return;
            }

            let mode = $('input[name="participant_mode"]:checked').val();
            if (mode === 'existing' && !$('.select2-existing-participant').val()) {
                Swal.fire('Peringatan', 'Silakan pilih peserta terdaftar terlebih dahulu!', 'warning');
                return;
            }

            let btnSave = $('#btn-save-manual');
            btnSave.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

            $.ajax({
                url: "{{ route('admin.peserta.store-manual') }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(response) {
                    btnSave.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Peserta Manual');
                    if (response.status === 'success') {
                        $('#modal-add-peserta').modal('hide');
                        $('#form-add-peserta-manual')[0].reset();
                        $('.select2-existing-participant').val(null).trigger('change');
                        Swal.fire('Berhasil!', response.message, 'success');
                        if (typeof table !== 'undefined') table.ajax.reload();
                        else location.reload();
                    }
                },
                error: function(xhr) {
                    btnSave.prop('disabled', false).html('<i class="fas fa-save me-1"></i> Simpan Peserta Manual');
                    let res = xhr.responseJSON;
                    Swal.fire('Gagal Simpan', res && res.message ? res.message : 'Terjadi kesalahan sistem.', 'error');
                }
            });
        });

        $('#form-import-excel').on('submit', function(e) {
            e.preventDefault();

            let subClassId = $('.hidden_id_event_data_sub_class').val();
            if (!subClassId) {
                Swal.fire('Peringatan', 'Silakan pilih Sub Event dan Sub Event Class terlebih dahulu!', 'warning');
                return;
            }

            let formData = new FormData(this);
            let btnSave = $('#btn-save-excel');
            btnSave.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Mengimport Data...');

            $.ajax({
                url: "{{ route('admin.peserta.import-excel') }}",
                type: "POST",
                data: formData,
                contentType: false,
                processData: false,
                success: function(response) {
                    btnSave.prop('disabled', false).html('<i class="fas fa-file-upload me-1"></i> Import Peserta Excel');
                    if (response.status === 'success') {
                        $('#modal-add-peserta').modal('hide');
                        $('#form-import-excel')[0].reset();
                        Swal.fire('Berhasil!', response.message, 'success');
                        if (typeof table !== 'undefined') table.ajax.reload();
                        else location.reload();
                    }
                },
                error: function(xhr) {
                    btnSave.prop('disabled', false).html('<i class="fas fa-file-upload me-1"></i> Import Peserta Excel');
                    let res = xhr.responseJSON;
                    Swal.fire('Gagal Import', res && res.message ? res.message : 'Terjadi kesalahan sistem.', 'error');
                }
            });
        });
    });
</script>

<script>
    var currentSurveyUrl = "";
    var activeSurveyEventCode = "";

    $(document).on('click', '#button-form-survay-peserta', function(e) {
        e.preventDefault();
        activeSurveyEventCode = $(this).data('code');
        let fetchUrl = "{{ route('event.survey.manage', ':code') }}".replace(':code', activeSurveyEventCode);

        loadSurveyData(fetchUrl);
    });

    function loadSurveyData(url) {
        $.ajax({
            url: url,
            type: 'GET',
            dataType: 'json',
            success: function(res) {
                if (res.status === 'success') {
                    $('#adminSurveyModalTitle').text('Kelola Survey: ' + res.event.event_data_tittle);
                    $('#admin_id_event_data').val(res.event.id_event_data);

                    currentSurveyUrl = res.survey_url;
                    $('#labelSurveyUrl').text(res.survey_url);

                    let rows = '';
                    if (res.surveys.length > 0) {
                        $.each(res.surveys, function(i, item) {
                            rows += `<tr>
                                <td class="text-center font-mono-code">${i + 1}</td>
                                <td>${item.question}</td>
                                <td><span class="badge bg-info-subtle text-info border border-info-subtle">${item.type.toUpperCase()}</span></td>
                                <td class="text-center">
                                    <button class="btn btn-sm btn-outline-danger py-0 px-2" onclick="deleteQuestion(${item.id_event_survey}, '${url}')">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        rows = `<tr><td colspan="4" class="text-center text-muted py-3">Belum ada pertanyaan dibuat.</td></tr>`;
                    }
                    $('#surveyQuestionsList').html(rows);
                }
            }
        });
    }

    $('#formAddQuestion').on('submit', function(e) {
        e.preventDefault();
        $.ajax({
            url: "{{ route('event.survey.store_question') }}",
            type: 'POST',
            data: $(this).serialize(),
            success: function() {
                $('#formAddQuestion')[0].reset();
                loadSurveyData("{{ route('event.survey.manage', ':code') }}".replace(':code', activeSurveyEventCode));
            }
        });
    });

    function deleteQuestion(id, reloadUrl) {
        if (confirm('Hapus pertanyaan ini?')) {
            let deleteUrl = "{{ route('event.survey.delete_question', ':id') }}".replace(':id', id);
            $.ajax({
                url: deleteUrl,
                type: 'DELETE',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function() {
                    loadSurveyData(reloadUrl);
                }
            });
        }
    }

    function copySurveyLink() {
        navigator.clipboard.writeText(currentSurveyUrl);
        Swal.fire({
            icon: 'success',
            title: 'Tersalin!',
            text: 'Link survey berhasil disalin!',
            timer: 1400,
            showConfirmButton: false
        });
    }
</script>
@endsection
