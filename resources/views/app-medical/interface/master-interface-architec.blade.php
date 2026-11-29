@extends('layouts.layouts')
@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    /* =========================================
       MODERN ENTERPRISE HEALTHCARE UI STYLES
       (ADAPTIVE LIGHT & DARK MODE BOOTSTRAP 5)
       ========================================= */
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --ent-dropdown-bg: #ffffff;
        --ent-dropdown-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-dropdown-bg: #0f172a;
        --ent-dropdown-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }

    /* Adaptive Enterprise Card */
    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-dropdown-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-card > .card-footer {
        background-color: rgba(79, 70, 229, 0.03) !important;
        border-top: 1px solid var(--ent-grid-border) !important;
    }

    /* Hero Banner */
    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-header-banner::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -5%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    /* Modern Buttons */
    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        cursor: pointer;
        font-size: 0.82rem;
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

    /* Device Frame */
    .device-img-container {
        background: linear-gradient(145deg, rgba(79, 70, 229, 0.04) 0%, rgba(2, 132, 199, 0.06) 100%);
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        padding: 16px;
        display: flex;
        align-items: center;
        justify-content: center;
        min-height: 210px;
    }

    .device-img-container img {
        max-height: 185px;
        max-width: 100%;
        object-fit: contain;
        transition: transform 0.25s ease;
    }

    .device-img-container:hover img {
        transform: scale(1.03);
    }

    .device-spec-box {
        background-color: rgba(79, 70, 229, 0.04);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 10px 14px;
    }

    /* =========================================================
       TRANSPARENT TABLE WITH COLORED GRID BORDERS
       ========================================================= */
    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        background-color: transparent !important;
        --bs-table-bg: transparent;
        --bs-table-accent-bg: transparent;
        --bs-table-striped-bg: rgba(99, 102, 241, 0.03);
        --bs-table-hover-bg: rgba(79, 70, 229, 0.08);
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 12px 12px;
        letter-spacing: 0.04em;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 16px !important;
    }

    .table-custom tbody tr {
        background-color: transparent !important;
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 16px !important;
    }

    #tableArchitect_wrapper > .row:first-child,
    #tableArchitect_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
        background-color: transparent;
    }

    #tableArchitect_wrapper > .row:last-child,
    #tableArchitect_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 14px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
        background-color: transparent;
    }

    #tableArchitect_wrapper .dt-layout-table {
        margin: 0 !important;
    }

    #tableArchitect_wrapper .dataTables_filter input,
    #tableArchitect_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #tableArchitect_wrapper .dataTables_filter input:focus,
    #tableArchitect_wrapper .dt-search input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    #tableArchitect_wrapper .dataTables_length select,
    #tableArchitect_wrapper .dt-length select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        padding: 4px 28px 4px 10px !important;
        height: 34px !important;
        font-size: 0.82rem !important;
        background-color: var(--ent-dropdown-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .page-item.active .page-link {
        background-color: var(--ent-indigo) !important;
        border-color: var(--ent-indigo) !important;
        color: #ffffff !important;
        border-radius: 8px;
    }

    .page-link {
        color: var(--bs-body-color);
        background-color: transparent;
        border-radius: 8px;
        margin: 0 2px;
        border: 1px solid var(--ent-grid-border);
        font-weight: 600;
        font-size: 0.8rem;
    }

    /* Action & JSON Container */
    #button-pick-request,
    #button-terima-order-barang-peminjaman {
        cursor: pointer;
    }

    #button-pick-request:hover,
    #button-terima-order-barang-peminjaman:hover {
        background: rgba(79, 70, 229, 0.12);
    }

    .json-container {
        max-height: 250px;
        overflow-y: auto;
        background-color: #0f172a;
        color: #34d399;
        padding: 12px 14px;
        border-radius: 12px;
        border: 1px solid rgba(99, 102, 241, 0.35);
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.76rem;
        line-height: 1.45;
        margin-bottom: 0;
    }

    /* Modal Enterprise */
    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-dropdown-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .modal-ent-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 100%) !important;
        color: #ffffff !important;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        padding: 15px 20px;
    }
</style>
@endsection

@section('content')
<!-- HEADER HERO BANNER ENTERPRISE -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 56px; height: 56px;">
                            <i class="fas fa-microscope fs-4 text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-plug me-1"></i> RS-232 TO LAN • TCP CLIENT
                                </span>
                                <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">v2.4 Medical Suite</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Architect Lab Data System <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Penerimaan Data Otomatis</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0 font-mono-code" style="font-size: 0.84rem; color: #ffffff;">
                                <i class="fas fa-server me-2 text-info"></i> ARCHITECT cI4100
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3 mb-3">
    <!-- Panel Status Perangkat -->
    <div class="col-lg-4">
        <div class="ent-card mb-3">
            <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-uppercase" style="font-size: 0.78rem; letter-spacing: 0.04em;">
                    <i class="fas fa-network-wired me-2 text-primary"></i>Foto Perangkat Serial Server
                </h6>
                <span class="ent-badge" style="background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;">
                    <i class="fas fa-circle me-1" style="font-size: 0.45rem;"></i> ACTIVE
                </span>
            </div>
            <div class="card-body p-3 p-md-4 text-center">
                <div class="device-img-container mb-3">
                    <img id="deviceImage" src="https://sinergimsas.net/wp-content/uploads/2019/03/c4000-246x200.png" alt="ZQWL Device Image">
                </div>
                <div class="device-spec-box text-start">
                    <div class="small fw-bold font-mono-code text-primary mb-1">
                        <i class="fas fa-microchip me-1"></i> Model: ZQWL-EthRS (Serial to Ethernet)
                    </div>
                    <small class="text-secondary d-block" style="font-size: 0.75rem;">
                        Mode komunikasi TCP Client untuk transmisi data hasil &amp; query analyzer otomatis.
                    </small>
                </div>
            </div>
        </div>
    </div>

    <!-- Panel Tabel Data Database Architect cI4100 -->
    <div class="col-lg-8">
        <div class="ent-card">
            <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center gap-2 flex-wrap">
                <div>
                    <h5 class="mb-0 fw-bold" style="font-size: 0.98rem;">
                        <i class="fas fa-vial-circle-check me-2 text-primary"></i>Data Hasil Laboratorium (Architect cI4100)
                    </h5>
                </div>
                <button id="btnReloadTable" type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-2 d-flex align-items-center gap-2">
                    <i class="fas fa-sync-alt"></i>
                    <span>Refresh Data</span>
                </button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive mb-3">
                    <table id="tableArchitect" class="table table-custom w-100 align-middle">
                        <thead>
                            <tr>
                                <th width="5%" class="text-center">No</th>
                                <th width="16%">No. Lab</th>
                                <th width="16%">Tanggal</th>
                                <th width="15%">Inst. ID</th>
                                <th width="11%" class="text-center">QC</th>
                                <th width="12%" class="text-center">Query</th>
                                <th width="15%" class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <!-- Data dimuat via DataTables Server-Side / AJAX -->
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="card-footer px-3 px-md-4 py-2 text-secondary small d-flex align-items-center justify-content-between flex-wrap gap-2">
                <span><i class="fas fa-info-circle me-1 text-primary"></i> Tabel memperbarui data secara otomatis ketika ada transmisi baru.</span>
                <span class="font-mono-code" style="font-size: 0.72rem;">ASTM / LIS Bridge</span>
            </div>
        </div>
    </div>
</div>

<!-- Modal Detail Payload & Results -->
<div class="modal fade" id="modalDetailData" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header modal-ent-header">
                <h5 class="modal-title fw-bold text-white mb-0 d-flex align-items-center" id="modalDetailTitle" style="font-size: 1rem;">
                    <i class="fas fa-code me-2 text-info"></i>Detail Data Pasien
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="fw-bold text-primary mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-flask me-1"></i> Results (JSON)
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-primary py-0 px-2" style="font-size: 0.72rem;" onclick="copyJsonContent('jsonResults')">
                        <i class="far fa-copy me-1"></i> Salin
                    </button>
                </div>
                <pre id="jsonResults" class="json-container"></pre>

                <div class="d-flex justify-content-between align-items-center mt-3 mb-2">
                    <h6 class="fw-bold text-secondary mb-0" style="font-size: 0.85rem;">
                        <i class="fas fa-file-code me-1"></i> Raw Payload / ASTM (JSON)
                    </h6>
                    <button type="button" class="btn btn-sm btn-outline-secondary py-0 px-2" style="font-size: 0.72rem;" onclick="copyJsonContent('jsonRawPayload')">
                        <i class="far fa-copy me-1"></i> Salin
                    </button>
                </div>
                <pre id="jsonRawPayload" class="json-container"></pre>
            </div>
            <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn btn-outline-secondary btn-sm px-3" style="border-radius: 8px; font-weight: 600;" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let tableArchitect;

    $(document).ready(function() {
        // Inisialisasi DataTable Server-Side
        tableArchitect = $('#tableArchitect').DataTable({
            processing: true,
            serverSide: true,
            responsive: true,
            ajax: "{{ route('master_medical_interface_architec_get_data') }}",
            columns: [{
                    data: 'DT_RowIndex',
                    name: 'DT_RowIndex',
                    orderable: false,
                    searchable: false,
                    className: 'text-center font-mono-code'
                },
                {
                    data: 'nolab',
                    name: 'nolab',
                    className: 'fw-bold font-mono-code'
                },
                {
                    data: 'tanggal',
                    name: 'tanggal',
                    className: 'font-mono-code'
                },
                {
                    data: 'instrument_id',
                    name: 'instrument_id',
                    className: 'font-mono-code'
                },
                {
                    data: 'flag_qc',
                    name: 'flag_qc',
                    className: 'text-center',
                    render: function(data) {
                        return data === 'Y' ?
                            '<span class="ent-badge" style="background: rgba(245, 158, 11, 0.16); border: 1px solid rgba(245, 158, 11, 0.45); color: #b45309;">QC</span>' :
                            '<span class="ent-badge" style="background: rgba(100, 116, 139, 0.14); border: 1px solid rgba(100, 116, 139, 0.3); color: #475569;">N</span>';
                    }
                },
                {
                    data: 'flag_query',
                    name: 'flag_query',
                    className: 'text-center',
                    render: function(data) {
                        return data === 'Y' ?
                            '<span class="ent-badge" style="background: rgba(2, 132, 199, 0.14); border: 1px solid rgba(2, 132, 199, 0.35); color: #0369a1;">QUERY</span>' :
                            '<span class="ent-badge" style="background: rgba(100, 116, 139, 0.14); border: 1px solid rgba(100, 116, 139, 0.3); color: #475569;">N</span>';
                    }
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false,
                    searchable: false,
                    className: 'text-center'
                }
            ],
            order: [
                [2, 'desc']
            ],
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari No. Lab atau Instrumen...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-chevron-right'></i>",
                    previous: "<i class='fas fa-chevron-left'></i>"
                },
                processing: `
                    <div class="py-3 text-center">
                        <div class="spinner-border text-primary mb-2" style="width: 2rem; height: 2rem;" role="status"></div>
                        <span class="fw-semibold small d-block">Memuat data laboratorium...</span>
                    </div>
                `
            }
        });

        // Tombol Reload manual
        $('#btnReloadTable').on('click', function() {
            tableArchitect.ajax.reload(null, false);
        });
    });

    // Fungsi Menampilkan Modal Detail JSON (Results & Raw Payload)
    function showDetail(nolab, resultsJson, rawPayloadJson) {
        $('#modalDetailTitle').html('<i class="fas fa-code me-2 text-info"></i>Detail Data No. Lab: <span class="font-mono-code ms-1">' + nolab + '</span>');

        try {
            const parsedResults = typeof resultsJson === 'string' ? JSON.parse(resultsJson) : resultsJson;
            $('#jsonResults').text(JSON.stringify(parsedResults, null, 4));
        } catch (e) {
            $('#jsonResults').text(resultsJson || '-');
        }

        try {
            const parsedPayload = typeof rawPayloadJson === 'string' ? JSON.parse(rawPayloadJson) : rawPayloadJson;
            $('#jsonRawPayload').text(JSON.stringify(parsedPayload, null, 4));
        } catch (e) {
            $('#jsonRawPayload').text(rawPayloadJson || '-');
        }

        const modal = new bootstrap.Modal(document.getElementById('modalDetailData'));
        modal.show();
    }

    function copyJsonContent(elementId) {
        const text = document.getElementById(elementId)?.innerText || '';
        if (!text) return;

        navigator.clipboard?.writeText(text).then(() => {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    toast: true,
                    position: 'top-end',
                    icon: 'success',
                    title: 'JSON berhasil disalin',
                    showConfirmButton: false,
                    timer: 1800
                });
            }
        });
    }
</script>
@endsection
