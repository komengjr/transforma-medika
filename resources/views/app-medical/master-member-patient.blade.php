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

        .fs--1 {
            font-size: 0.875rem !important;
        }

        .fs--2 {
            font-size: 0.75rem !important;
        }

        .ent-card {
            border: 1px solid var(--ent-grid-border);
            border-radius: 16px;
            box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
            background-color: var(--ent-dropdown-bg);
            color: var(--bs-body-color);
            overflow: visible;
        }

        .ent-card > .card-header {
            background-color: transparent !important;
            border-bottom: 1px solid var(--ent-grid-border) !important;
            border-top-left-radius: 16px;
            border-top-right-radius: 16px;
        }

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

        .tier-platinum {
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.92) 0%, rgba(79, 70, 229, 0.92) 100%);
            color: #fde68a;
            border: 1px solid rgba(253, 230, 138, 0.55);
            box-shadow: 0 2px 8px rgba(79, 70, 229, 0.25);
        }

        .tier-silver {
            background: rgba(100, 116, 139, 0.14);
            color: #334155;
            border: 1px solid rgba(100, 116, 139, 0.38);
        }

        .patient-avatar-img {
            width: 46px;
            height: 46px;
            object-fit: cover;
            border-radius: 12px;
            border: 1px solid var(--ent-grid-border);
            background-color: rgba(79, 70, 229, 0.06);
        }

        .ent-dropdown-menu {
            background-color: var(--ent-dropdown-bg) !important;
            color: var(--ent-dropdown-text) !important;
            border: 1px solid var(--ent-grid-border) !important;
            border-radius: 12px !important;
            box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.18) !important;
            padding: 6px !important;
            min-width: 210px;
            z-index: 1050;
        }

        .ent-dropdown-menu .dropdown-item {
            color: var(--ent-dropdown-text) !important;
            border-radius: 8px;
            padding: 7px 11px;
            font-size: 0.8rem;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .ent-dropdown-menu .dropdown-item:hover {
            background-color: var(--ent-indigo-soft) !important;
            color: var(--ent-indigo) !important;
        }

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

        #tableMember_wrapper > .row:first-child,
        #tableMember_wrapper .dt-layout-row:first-child {
            padding: 14px 18px 10px 18px;
            margin: 0 !important;
            background-color: transparent;
        }

        #tableMember_wrapper > .row:last-child,
        #tableMember_wrapper .dt-layout-row:last-child {
            padding: 12px 18px 14px 18px;
            margin: 0 !important;
            border-top: 1px solid var(--ent-grid-border);
            background-color: transparent;
        }

        #tableMember_wrapper .dataTables_filter input,
        #tableMember_wrapper .dt-search input {
            border: 1px solid var(--ent-grid-border) !important;
            border-radius: 10px !important;
            padding: 6px 12px !important;
            font-size: 0.82rem !important;
            height: 36px !important;
            background-color: var(--ent-dropdown-bg) !important;
            color: var(--bs-body-color) !important;
        }

        #tableMember_wrapper .dataTables_length select,
        #tableMember_wrapper .dt-length select {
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

        .modal-ent-content {
            border: 1px solid var(--ent-grid-border) !important;
            border-radius: 18px !important;
            box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
            background-color: var(--ent-dropdown-bg);
            color: var(--bs-body-color);
            overflow: hidden;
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
                                <img src="{{ asset('img/member.png') }}" alt="" width="34"
                                    onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';" />
                                <i class="fas fa-crown fs-4 text-warning" style="display: none;"></i>
                            </div>
                            <div>
                                <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                    <span class="ent-badge" style="background: rgba(253, 230, 138, 0.18); border: 1px solid rgba(253, 230, 138, 0.45); color: #fde68a;">
                                        <i class="fas fa-award me-1"></i> LOYALTY TIER • PLATINUM &amp; SILVER
                                    </span>
                                    <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">v2.4 Medical Suite</span>
                                </div>
                                <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                    {{ env('APP_LABEL') }} <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Member Pasien</span>
                                </h4>
                            </div>
                        </div>

                        <div class="col-lg-4 text-lg-end">
                            <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                                <h6 class="fw-bold mb-0 font-mono-code" style="font-size: 0.84rem; color: #ffffff;">
                                    <i class="fas fa-id-badge me-2 text-warning"></i> MEMBER PASIEN
                                </h6>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- RINGKASAN TIER MEMBER -->
    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="ent-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Total Pasien Terdaftar</span>
                        <h3 class="fw-bold font-mono-code mb-0 mt-1">{{ $totalPasien ?? 0 }}</h3>
                    </div>
                    <div class="rounded-3 p-3" style="background: rgba(79, 70, 229, 0.1); color: var(--ent-indigo);">
                        <i class="fas fa-users fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ent-card p-3 h-100" style="border-color: rgba(217, 119, 6, 0.45);">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Kartu Member Platinum</span>
                        <h3 class="fw-bold font-mono-code mb-0 mt-1 text-primary">{{ $platinumCount ?? 0 }}</h3>
                        <small class="text-secondary" style="font-size: 0.72rem;">
                            ≥ {{ $platinumMinKunjungan ?? 5 }}x kunjungan atau ≥ Rp {{ number_format((float) ($platinumMinTagihan ?? 5000000), 0, ',', '.') }}
                        </small>
                    </div>
                    <div class="rounded-3 p-3 tier-platinum">
                        <i class="fas fa-crown fs-4"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="ent-card p-3 h-100">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <span class="text-secondary small fw-bold text-uppercase">Kartu Member Silver</span>
                        <h3 class="fw-bold font-mono-code mb-0 mt-1 text-secondary">{{ $silverCount ?? 0 }}</h3>
                        <small class="text-secondary" style="font-size: 0.72rem;">
                            Member reguler di bawah batas Platinum
                        </small>
                    </div>
                    <div class="rounded-3 p-3" style="background: rgba(100, 116, 139, 0.14); color: #475569;">
                        <i class="fas fa-medal fs-4"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL MEMBER PASIEN -->
    <div class="ent-card mb-3">
        <div class="card-header py-3 px-3 px-md-4">
            <div class="row align-items-center gy-2">
                <div class="col-md-5">
                    <h5 class="m-0 fw-bold d-flex align-items-center" style="font-size: 0.98rem;">
                        <i class="fas fa-layer-group me-2 text-primary"></i>Daftar Member Pasien
                    </h5>
                </div>
                <div class="col-md-7 d-flex justify-content-md-end align-items-center gap-2 flex-wrap">
                    <select id="filterTier" class="form-select form-select-sm" style="width: auto; border-radius: 10px; border-color: var(--ent-grid-border); font-weight: 600;">
                        <option value="ALL">Semua Kartu (Platinum &amp; Silver)</option>
                        <option value="PLATINUM">Kartu Platinum</option>
                        <option value="SILVER">Kartu Silver</option>
                    </select>
                    <button type="button" id="btnReloadMemberTable" class="btn btn-sm ent-btn ent-btn-primary px-3 py-2">
                        <i class="fas fa-sync-alt me-1"></i> Refresh
                    </button>
                </div>
            </div>
        </div>

        <div class="card-body p-0">
            <div class="table-responsive">
                <table id="tableMember" class="table table-custom nowrap w-100">
                    <thead>
                        <tr>
                            <th width="5%" class="text-center">No</th>
                            <th width="8%" class="text-center">Foto</th>
                            <th width="11%">PID</th>
                            <th width="22%">Nama Pasien</th>
                            <th width="13%" class="text-center">Kartu Member</th>
                            <th width="10%" class="text-center">Kunjungan</th>
                            <th width="15%" class="text-end">Total Transaksi</th>
                            <th width="11%" class="text-center">JK</th>
                            <th width="5%" class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="fs--1 list"></tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@section('base.js')
    <div class="modal fade" id="modal-cabang" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content modal-ent-content border-0">
                <div id="menu-cabang"></div>
            </div>
        </div>
    </div>

    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
    <script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
    <script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        let tableMember;

        $(document).ready(function () {
            tableMember = $('#tableMember').DataTable({
                processing: true,
                serverSide: true,
                responsive: true,
                ajax: {
                    url: "{{ route('master_member_patient_get_data') }}",
                    data: function (d) {
                        d.tier = $('#filterTier').val();
                    }
                },
                columns: [
                    { data: 'DT_RowIndex', name: 'DT_RowIndex', orderable: false, searchable: false, className: 'text-center font-mono-code' },
                    { data: 'foto', name: 'foto', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'pid', name: 'mp.pid' },
                    { data: 'nama', name: 'mp.nama' },
                    { data: 'tier', name: 'tier', orderable: false, searchable: false, className: 'text-center' },
                    { data: 'kunjungan', name: 'kunjungan', searchable: false, className: 'text-center' },
                    { data: 'total_belanja', name: 'total_belanja', searchable: false, className: 'text-end' },
                    { data: 'jk', name: 'mp.jk', className: 'text-center' },
                    { data: 'action', name: 'action', orderable: false, searchable: false, className: 'text-center' }
                ],
                language: {
                    search: "_INPUT_",
                    searchPlaceholder: "Cari PID, nama, NIK/ID, No. HP...",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ member",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "<i class='fas fa-chevron-right'></i>",
                        previous: "<i class='fas fa-chevron-left'></i>"
                    },
                    processing: `
                        <div class="py-3 text-center">
                            <div class="spinner-border text-primary mb-2" style="width: 2rem; height: 2rem;" role="status"></div>
                            <span class="fw-semibold small d-block">Memuat data member pasien...</span>
                        </div>
                    `
                }
            });

            $('#filterTier').on('change', function () {
                tableMember.ajax.reload();
            });

            $('#btnReloadMemberTable').on('click', function () {
                tableMember.ajax.reload(null, false);
            });

            $(document).on("click", ".button-history-patient", function (e) {
                e.preventDefault();
                var pid = $(this).data("code");
                $('#menu-cabang').html(
                    '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
                );
                $.ajax({
                    url: "{{ route('master_medical_patient_history') }}",
                    type: "POST",
                    cache: false,
                    data: {
                        "_token": "{{ csrf_token() }}",
                        "code": pid
                    },
                    dataType: 'html',
                }).done(function (data) {
                    $('#menu-cabang').html(data);
                }).fail(function () {
                    $('#menu-cabang').html('<div class="alert alert-danger m-3">Gagal memuat riwayat pasien.</div>');
                });
            });
        });
    </script>
@endsection
