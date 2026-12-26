@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/3.2.4/css/buttons.dataTables.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.16);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark,
    body.dark-mode {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
        --ent-grid-border: rgba(148, 163, 184, 0.18);
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; }
    .fs-2 { font-size: 1rem !important; line-height: 1.55; }
    .fs-1 { font-size: 1.15rem !important; line-height: 1.4; }
    .fs--1 { font-size: 0.875rem !important; line-height: 1.5; }
    .fs--2 { font-size: 0.75rem !important; line-height: 1.4; }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 16px;
        box-shadow: 0 12px 26px -8px rgba(15, 23, 42, 0.24);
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
        background: radial-gradient(circle, rgba(56, 189, 248, 0.24) 0%, transparent 70%);
        pointer-events: none;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
        overflow: visible;
    }

    .ent-card-header {
        background-color: rgba(79, 70, 229, 0.05) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px 14px 0 0;
        padding: 14px 20px;
    }

    .ent-sub-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.04), rgba(56, 189, 248, 0.04));
    }

    .ent-kpi-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 16px;
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 5px;
        letter-spacing: 0.03em;
    }

    .ent-label { font-weight: 700; margin-bottom: 6px; display: inline-block; }
    .ent-btn { font-weight: 600 !important; border-radius: 10px; transition: all 0.18s ease; cursor: pointer; }
    .ent-btn:hover:not(:disabled) { transform: translateY(-1px); }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.24);
    }

    .choices { margin-bottom: 0 !important; }
    .choices__inner {
        min-height: 42px !important;
        padding: 5px 10px !important;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color, var(--ent-text)) !important;
        display: flex;
        align-items: center;
        flex-wrap: wrap;
        font-size: 1rem !important;
    }
    .choices__input { background-color: transparent !important; color: inherit !important; font-size: 0.875rem !important; margin-bottom: 0 !important; }
    .choices__list--dropdown, .choices__list[aria-expanded] {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        z-index: 1060 !important;
    }

    .ent-select-input {
        min-height: 42px;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        padding: 7px 12px !important;
    }

    .ent-mono { font-family: 'JetBrains Mono', monospace; }
    .table-custom thead th { font-weight: 700; letter-spacing: 0.03em; background-color: rgba(79, 70, 229, 0.04); }
</style>
@endsection

@section('content')
<header class="mb-3 fs-2">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
            <div class="row align-items-center gy-3">
                <div class="col-lg-8 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                        <img src="{{ asset('img/app.png') }}" alt="Absensi Icon" width="36" onerror="this.style.display='none'" />
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge fs--2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="fas fa-fingerprint"></i> {{ env('APP_LABEL', 'INNOVENTRA') }} HRM
                            </span>
                            <span class="fs--2 fw-semibold" style="color: #94a3b8;">Rekapitulasi Kehadiran</span>
                        </div>
                        <h4 class="fw-bold mb-0 fs-1" style="letter-spacing: -0.02em; color: #ffffff;">
                            Rekapitulasi Kehadiran &amp; Presensi Staff
                        </h4>
                        <p class="mb-0 fs--1" style="color: #cbd5e1;">Pantau presensi harian, keterlambatan dinamis, shift khusus, dan lembur approved per periode.</p>
                    </div>
                </div>

                <div class="col-lg-4 text-lg-end">
                    <div class="ent-glass-pill px-3 py-2 d-inline-block text-start">
                        <span class="d-block text-uppercase fs--2" style="color: #94a3b8;">Total Staff Terdaftar</span>
                        <span class="fw-bold fs-1 ent-mono" style="color: #7dd3fc;">
                            <i class="fas fa-users me-1 fs--1"></i> {{ isset($staffs) ? count($staffs) : 0 }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="card ent-card mb-3 fs-2">
    <div class="ent-card-header">
        <div class="d-flex align-items-center justify-content-between flex-wrap gap-2">
            <div>
                <h6 class="mb-0 fw-bold fs-1">
                    <i class="fas fa-sliders-h me-2 text-primary"></i>Filter Pencarian Data Absensi
                </h6>
                <span class="opacity-75 fs--1">Pilih Nama Staff (opsional), Bulan, dan Tahun lalu klik Cari.</span>
            </div>
            <button type="button" class="btn btn-sm btn-outline-secondary ent-btn fs--2" id="button-reset-filter">
                <i class="fas fa-undo me-1"></i> Reset Filter
            </button>
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <form class="row g-3 align-items-end needs-validation" novalidate id="form-absensi-filter">
            <div class="col-md-6 col-xl-4">
                <label for="data_nama" class="ent-label fs--1">Nama Staff</label>
                <select class="form-select js-searchable-select fs-2" id="data_nama" name="data_nama">
                    <option value="">Semua Staff...</option>
                    @foreach(($staffs ?? []) as $staff)
                        <option value="{{ $staff->id }}">{{ $staff->name }}{{ !empty($staff->code) ? ' (' . $staff->code . ')' : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 col-xl-3">
                <label for="data_bulan" class="ent-label fs--1">Bulan</label>
                @php
                    $bulanList = [
                        '01' => 'Januari', '02' => 'Februari', '03' => 'Maret',
                        '04' => 'April', '05' => 'Mei', '06' => 'Juni',
                        '07' => 'Juli', '08' => 'Agustus', '09' => 'September',
                        '10' => 'Oktober', '11' => 'November', '12' => 'Desember',
                    ];
                    $currentMonth = date('m');
                @endphp
                <select class="form-select ent-select-input fs-2" id="data_bulan" name="data_bulan">
                    @foreach($bulanList as $key => $val)
                        <option value="{{ $key }}" {{ $key == $currentMonth ? 'selected' : '' }}>{{ $val }}</option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-6 col-xl-3">
                <label for="data_tahun" class="ent-label fs--1">Tahun</label>
                @php $currentYear = (int) date('Y'); @endphp
                <select class="form-select ent-select-input ent-mono fs-2" id="data_tahun" name="data_tahun">
                    @for($y = $currentYear + 1; $y >= $currentYear - 4; $y--)
                        <option value="{{ $y }}" {{ $y == $currentYear ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>

            <div class="col-md-6 col-xl-2 d-grid">
                <button class="btn ent-btn ent-btn-primary py-2 fs-2" type="button" id="button-search-data">
                    <i class="fas fa-search me-1"></i> Cari Data
                </button>
            </div>
        </form>
    </div>
</div>

<div id="menu-general-ledger"></div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let staffChoicesInstance = null;

    document.addEventListener("DOMContentLoaded", function() {
        const staffSelect = document.getElementById("data_nama");
        if (staffSelect && typeof Choices !== "undefined") {
            staffChoicesInstance = new Choices(staffSelect, {
                searchEnabled: true,
                shouldSort: false,
                removeItemButton: true,
                placeholder: true,
                placeholderValue: "Semua Staff...",
                searchPlaceholderValue: "Ketik nama atau kode staff...",
                noResultsText: "Nama staff tidak ditemukan",
                itemSelectText: "Tekan untuk pilih"
            });
        }
    });

    function fetchAbsensiData() {
        const nama  = document.getElementById("data_nama").value;
        const bulan = document.getElementById("data_bulan").value;
        const tahun = document.getElementById("data_tahun").value;

        if (!bulan || !tahun) {
            Swal.fire({
                icon: "warning",
                title: "Periode Belum Lengkap",
                text: "Silakan pilih Bulan dan Tahun terlebih dahulu.",
                confirmButtonColor: "#4f46e5"
            });
            return;
        }

        $('#menu-general-ledger').html(
            '<div class="card ent-card py-5 text-center">' +
            '<div class="spinner-border text-primary mx-auto mb-2" role="status"></div>' +
            '<div class="fs--1 fw-semibold opacity-75">Memuat rekap kehadiran...</div>' +
            '</div>'
        );

        $.ajax({
            url: "{{ route('data_kehadiran_search') }}",
            type: "POST",
            cache: false,
            data: { _token: "{{ csrf_token() }}", nama, bulan, tahun },
            dataType: "html"
        }).done(function(html) {
            $('#menu-general-ledger').html(html);
        }).fail(function() {
            $('#menu-general-ledger').html(
                '<div class="card ent-card p-4 text-center text-danger fw-bold">' +
                '<i class="fas fa-exclamation-triangle me-1"></i> Gagal memuat data kehadiran.' +
                '</div>'
            );
        });
    }

    $(document).on("click", "#button-search-data", function(e) {
        e.preventDefault();
        fetchAbsensiData();
    });

    $(document).on("click", "#button-reset-filter", function() {
        if (staffChoicesInstance) {
            staffChoicesInstance.removeActiveItems();
        } else {
            document.getElementById("data_nama").value = "";
        }
        document.getElementById("data_bulan").value = "{{ date('m') }}";
        document.getElementById("data_tahun").value = "{{ date('Y') }}";
        $('#menu-general-ledger').html('');
    });

    $(document).on("click", "#btn-export-absensi-excel", function() {
        const table = document.getElementById("data-absen");
        if (!table) return;

        const rows = Array.from(table.querySelectorAll("tr")).map(tr =>
            Array.from(tr.querySelectorAll("th, td")).map(cell => {
                const txt = (cell.innerText || "").trim().replace(/\s+/g, " ");
                return '"' + txt.replace(/"/g, '""') + '"';
            }).join(",")
        );

        const blob = new Blob(["\uFEFF" + rows.join("\n")], { type: "text/csv;charset=utf-8;" });
        const url = URL.createObjectURL(blob);
        const a = document.createElement("a");
        a.href = url;
        a.download = `rekap-kehadiran-${document.getElementById("data_tahun").value}-${document.getElementById("data_bulan").value}.csv`;
        a.click();
        URL.revokeObjectURL(url);
    });
</script>
@endsection
