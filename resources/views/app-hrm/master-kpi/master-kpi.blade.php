@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.14);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark,
    body.dark-mode {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
        --ent-grid-border: rgba(148, 163, 184, 0.16);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
    }

    .fs-2 { font-size: 1rem !important; line-height: 1.55; }
    .fs-1 { font-size: 1.15rem !important; line-height: 1.4; }
    .fs--1 { font-size: 0.875rem !important; line-height: 1.5; }
    .fs--2 { font-size: 0.75rem !important; line-height: 1.4; }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.25) !important;
        border-radius: 14px;
        box-shadow: 0 10px 24px -6px rgba(15, 23, 42, 0.2);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
    }

    .ent-card-header {
        background-color: rgba(79, 70, 229, 0.05) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-top-left-radius: 14px;
        border-top-right-radius: 14px;
        padding: 14px 20px;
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

    .ent-input {
        min-height: 40px;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color, var(--ent-text)) !important;
        padding: 7px 12px !important;
    }

    .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
        outline: none;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
    }

    .ent-btn:hover:not(:disabled) { transform: translateY(-1px); }
    .ent-mono { font-family: 'JetBrains Mono', monospace; }

    /* Master-detail department list */
    .dept-list-scroll {
        max-height: 620px;
        overflow-y: auto;
    }

    .dept-item-btn {
        width: 100%;
        text-align: left;
        border: 1px solid transparent;
        border-radius: 12px;
        padding: 12px 14px;
        background: transparent;
        color: var(--bs-body-color, var(--ent-text));
        transition: all 0.16s ease;
    }

    .dept-item-btn:hover {
        background-color: rgba(79, 70, 229, 0.06);
        border-color: var(--ent-grid-border);
    }

    .dept-item-btn.active {
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.14), rgba(49, 46, 129, 0.08));
        border-color: rgba(79, 70, 229, 0.45);
        box-shadow: 0 4px 12px -4px rgba(79, 70, 229, 0.25);
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.06) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        padding: 12px 14px;
        white-space: nowrap;
    }

    .table-custom tbody td {
        border-bottom: 1px solid var(--ent-grid-border) !important;
        padding: 11px 14px;
        vertical-align: middle;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.04) !important;
    }
</style>
@endsection

@section('content')
@php
    $kpiCollection = collect($data ?? []);

    $deptGroups = $kpiCollection->groupBy(function ($item) {
        return trim($item->hrm_departemen_code ?? $item->hrm_departemen_name ?? 'TANPA-DEPT');
    });

    if (isset($departemenMaster) && collect($departemenMaster)->isNotEmpty()) {
        $deptItems = collect($departemenMaster)->map(function ($dept) use ($kpiCollection) {
            $code = trim($dept->hrm_departemen_code ?? '');
            $name = trim($dept->hrm_departemen_name ?? $code);
            $rows = $kpiCollection->filter(fn ($r) => trim($r->hrm_departemen_code ?? '') === $code);
            return [
                'code'       => $code,
                'name'       => $name,
                'count'      => $rows->count(),
                'totalBobot' => (float) $rows->sum('hrm_kpi_master_bobot'),
            ];
        })->values();
    } else {
        $deptItems = $deptGroups->map(function ($rows, $code) {
            $first = $rows->first();
            return [
                'code'       => (string) $code,
                'name'       => trim($first->hrm_departemen_name ?? $code),
                'count'      => $rows->count(),
                'totalBobot' => (float) $rows->sum('hrm_kpi_master_bobot'),
            ];
        })->values();
    }

    $defaultDeptCode = $deptItems->first()['code'] ?? '';
@endphp

<!-- HERO BANNER HEADER -->
<header class="mb-3 fs-2">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
            <div class="row align-items-center justify-content-between gy-3">
                <div class="col-lg-8 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                        <img src="{{ asset('img/gl.png') }}" alt="KPI Icon" width="36" />
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge fs--2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="fas fa-bullseye"></i> {{ env('APP_LABEL', 'INNOVENTRA') }} MANAGEMENT SYSTEM
                            </span>
                            <span class="fs--2 fw-semibold" style="color: #94a3b8;">Menu: Master KPI</span>
                        </div>
                        <h4 class="fw-bold mb-0 fs-1" style="letter-spacing: -0.02em; color: #ffffff;">
                            Master Data Indikator KPI
                        </h4>
                        <p class="mb-0 fs--1" style="color: #cbd5e1;">Pilih departemen di sisi kiri untuk melihat dan mengelola detail indikator KPI di sisi kanan.</p>
                    </div>
                </div>
                <div class="col-lg-4 text-lg-end">
                    <div class="ent-glass-pill px-3 py-2 d-inline-block text-start">
                        <span class="d-block text-uppercase fs--2" style="color: #94a3b8;">Total Master KPI</span>
                        <span class="fw-bold fs-1 ent-mono" style="color: #7dd3fc;">
                            <i class="fas fa-chart-pie me-1 fs--1"></i> <span id="kpi-total-count">{{ $kpiCollection->count() }}</span> Indikator
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- MASTER-DETAIL LAYOUT: KIRI DEPARTEMEN, KANAN DETAIL KPI -->
<div class="row g-3 fs-2">
    <!-- SISI KIRI: DAFTAR DEPARTEMEN -->
    <div class="col-lg-4 col-xl-3">
        <div class="card ent-card h-100">
            <div class="ent-card-header">
                <div class="d-flex justify-content-between align-items-center mb-2">
                    <h6 class="mb-0 fw-bold fs-1">
                        <i class="fas fa-building me-2 text-primary"></i>Departemen
                    </h6>
                    <span class="badge bg-primary-subtle text-primary ent-mono">{{ $deptItems->count() }}</span>
                </div>
                <input type="text" id="search-departemen" class="form-control ent-input fs--1" placeholder="Cari departemen...">
            </div>

            <div class="card-body p-2 dept-list-scroll" id="dept-list-container">
                <button type="button"
                    class="dept-item-btn mb-1 {{ $defaultDeptCode === '' ? 'active' : '' }}"
                    data-dept-code=""
                    data-dept-name="Semua Departemen">
                    <div class="d-flex justify-content-between align-items-center">
                        <div class="fw-bold fs--1">
                            <i class="fas fa-layer-group me-2 text-primary"></i>Semua Departemen
                        </div>
                        <span class="badge bg-secondary-subtle text-secondary ent-mono">{{ $kpiCollection->count() }}</span>
                    </div>
                    <div class="fs--2 opacity-75 mt-1">Tampilkan seluruh master KPI</div>
                </button>

                @foreach($deptItems as $dept)
                <button type="button"
                    class="dept-item-btn mb-1 {{ $dept['code'] === $defaultDeptCode ? 'active' : '' }}"
                    data-dept-code="{{ $dept['code'] }}"
                    data-dept-name="{{ $dept['name'] }}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="fw-bold fs--1 dept-name-text">{{ $dept['name'] }}</div>
                            <div class="fs--2 opacity-75 ent-mono">{{ $dept['code'] }}</div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <span class="badge bg-primary-subtle text-primary ent-mono">{{ $dept['count'] }} KPI</span>
                            <div class="fs--2 ent-mono mt-1 {{ $dept['totalBobot'] == 100 ? 'text-success fw-bold' : 'text-warning' }}">
                                {{ rtrim(rtrim(number_format($dept['totalBobot'], 2), '0'), '.') }}%
                            </div>
                        </div>
                    </div>
                </button>
                @endforeach
            </div>
        </div>
    </div>

    <!-- SISI KANAN: DETAIL KPI DEPARTEMEN TERPILIH -->
    <div class="col-lg-8 col-xl-9">
        <div class="card ent-card">
            <div class="ent-card-header">
                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div>
                        <div class="d-flex align-items-center gap-2 flex-wrap">
                            <h6 class="mb-0 fw-bold fs-1" id="selected-dept-title">
                                <i class="fas fa-table me-2 text-primary"></i>Detail KPI
                            </h6>
                            <span class="ent-badge fs--2" id="selected-dept-bobot-badge" style="background: rgba(16, 185, 129, 0.14); color: #059669; border: 1px solid rgba(16, 185, 129, 0.25);">
                                Total Bobot: 0%
                            </span>
                        </div>
                        <span class="opacity-75 fs--1" id="selected-dept-subtitle">Menampilkan <strong id="kpi-visible-count">0</strong> indikator KPI.</span>
                    </div>

                    <div class="d-flex align-items-center gap-2 flex-wrap">
                        <select id="filter-tipe-kpi" class="form-select ent-input fs--1" style="width: 165px;">
                            <option value="">Semua Tipe</option>
                            <option value="manual">Manual</option>
                            <option value="kehadiran">Kehadiran</option>
                            <option value="sistem">Sistem</option>
                        </select>
                        <button type="button" class="btn ent-btn btn-light border py-2 px-3 fs--1" onclick="location.reload();" title="Refresh">
                            <span class="fas fa-sync-alt"></span>
                        </button>
                        <button class="btn ent-btn btn-primary py-2 px-3 fs--1" type="button"
                            data-bs-toggle="modal" data-bs-target="#modal-kpi" id="button-add-master-kpi">
                            <span class="fas fa-plus me-1"></span> Tambah KPI
                        </button>
                    </div>
                </div>
            </div>

            <div class="card-body p-3 p-md-4" id="hasil-pencarian-list">
                <div class="table-responsive rounded-3" style="border: 1px solid var(--ent-grid-border);">
                    <table id="example" class="table table-hover align-middle mb-0 table-custom fs-2" style="width:100%">
                        <thead>
                            <tr class="fs--2">
                                <th class="text-center" width="5%">No</th>
                                <th>Kode KPI</th>
                                <th>Nama KPI</th>
                                <th class="text-center">Bobot</th>
                                <th class="text-center">Target</th>
                                <th class="text-center">Tipe</th>
                                <th>Formula Sistem</th>
                                <th class="text-center" width="10%">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="fs--1">
                            @php $no = 1; @endphp
                            @foreach ($kpiCollection as $datas)
                            @php
                                $deptCode = trim($datas->hrm_departemen_code ?? '');
                                $deptName = trim($datas->hrm_departemen_name ?? '');
                                $type = strtolower(trim($datas->hrm_kpi_master_type ?? 'manual'));
                            @endphp
                            <tr data-dept-code="{{ $deptCode }}"
                                data-dept-name="{{ $deptName }}"
                                data-bobot="{{ (float) ($datas->hrm_kpi_master_bobot ?? 0) }}"
                                data-type="{{ $type }}">
                                <td class="text-center ent-mono fw-semibold">{{ $no++ }}</td>
                                <td class="ent-mono">
                                    <span class="ent-badge fs--2" style="background: rgba(79, 70, 229, 0.1); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.2);">
                                        {{ $datas->hrm_kpi_master_code }}
                                    </span>
                                </td>
                                <td>
                                    <div class="fw-bold">{{ $datas->hrm_kpi_master_name }}</div>
                                    <div class="fs--2 opacity-75">{{ $deptName }}</div>
                                </td>
                                <td class="text-center ent-mono">
                                    <span class="fw-bold text-success">{{ $datas->hrm_kpi_master_bobot }}%</span>
                                </td>
                                <td class="text-center ent-mono fw-semibold">{{ $datas->hrm_kpi_master_target }}</td>
                                <td class="text-center">
                                    @if($type === 'manual')
                                        <span class="ent-badge fs--2" style="background: rgba(100, 116, 139, 0.14); color: #64748b;">Manual</span>
                                    @elseif($type === 'kehadiran')
                                        <span class="ent-badge fs--2" style="background: rgba(2, 132, 199, 0.14); color: #0284c7;">Kehadiran</span>
                                    @elseif($type === 'sistem')
                                        <span class="ent-badge fs--2" style="background: rgba(245, 158, 11, 0.15); color: #d97706;">Sistem</span>
                                    @else
                                        <span class="ent-badge fs--2" style="background: rgba(100, 116, 139, 0.14); color: #64748b;">{{ ucfirst($type) }}</span>
                                    @endif
                                </td>
                                <td class="ent-mono">
                                    @if($type === 'sistem')
                                        <code class="fs--2">{{ $datas->hrm_kpi_master_formula ?? '-' }}</code>
                                    @else
                                        <span class="opacity-50 fs--2">-</span>
                                    @endif
                                </td>
                                <td class="text-center text-nowrap">
                                    <div class="btn-group btn-group-sm" role="group">
                                        <button type="button" class="btn btn-sm ent-btn btn-outline-warning btn-edit-kpi me-1" data-code="{{ $datas->hrm_kpi_master_code }}" title="Edit">
                                            <span class="fas fa-edit"></span>
                                        </button>
                                        <button type="button" class="btn btn-sm ent-btn btn-outline-danger btn-delete-kpi" data-code="{{ $datas->hrm_kpi_master_code }}" title="Hapus">
                                            <span class="fas fa-trash-alt"></span>
                                        </button>
                                    </div>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-kpi" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content ent-card border-0 fs-2">
            <div id="menu-kpi"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let kpiDataTable = null;
    let activeDeptCode = @json($defaultDeptCode);
    let activeDeptName = 'Detail KPI';

    function updateDetailHeader() {
        const activeBtn = document.querySelector(`.dept-item-btn[data-dept-code="${CSS.escape(activeDeptCode)}"]`);
        if (activeBtn) {
            activeDeptName = activeBtn.getAttribute('data-dept-name') || 'Semua Departemen';
        }

        document.getElementById('selected-dept-title').innerHTML =
            `<i class="fas fa-table me-2 text-primary"></i>${activeDeptName}`;

        let totalBobot = 0;
        let visibleCount = 0;

        if (kpiDataTable) {
            const nodes = kpiDataTable.rows({ search: 'applied' }).nodes();
            visibleCount = nodes.length;
            nodes.each(function(tr) {
                totalBobot += parseFloat(tr.getAttribute('data-bobot') || 0);
            });
        }

        document.getElementById('kpi-visible-count').textContent = visibleCount;

        const badge = document.getElementById('selected-dept-bobot-badge');
        const formattedBobot = Number.isInteger(totalBobot) ? totalBobot : totalBobot.toFixed(2);
        badge.textContent = `Total Bobot: ${formattedBobot}%`;
    }

    if ($.fn.dataTable && $.fn.dataTable.ext && $.fn.dataTable.ext.search) {
        $.fn.dataTable.ext.search.push(function(settings, data, dataIndex) {
            if (!settings.nTable || settings.nTable.id !== 'example') {
                return true;
            }

            const rowNode = settings.aoData?.[dataIndex]?.nTr;
            if (!rowNode) return true;

            const rowDept = (rowNode.getAttribute('data-dept-code') || '').trim();
            const rowType = (rowNode.getAttribute('data-type') || '').trim().toLowerCase();
            const selectedType = (document.getElementById('filter-tipe-kpi')?.value || '').trim().toLowerCase();

            if (activeDeptCode && rowDept !== activeDeptCode) {
                return false;
            }
            if (selectedType && rowType !== selectedType) {
                return false;
            }
            return true;
        });
    }

    $(document).ready(function() {
        kpiDataTable = new DataTable('#example', {
            responsive: true,
            pageLength: 15,
            language: {
                search: "Cari KPI:",
                lengthMenu: "Tampilkan _MENU_",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_",
                zeroRecords: "Tidak ada indikator KPI untuk departemen ini.",
                paginate: {
                    first: '<i class="fas fa-angle-double-left"></i>',
                    last: '<i class="fas fa-angle-double-right"></i>',
                    next: '<i class="fas fa-angle-right"></i>',
                    previous: '<i class="fas fa-angle-left"></i>'
                }
            }
        });

        kpiDataTable.on('draw', updateDetailHeader);
        kpiDataTable.draw();

        // Klik departemen di sisi kiri
        $(document).on('click', '.dept-item-btn', function() {
            $('.dept-item-btn').removeClass('active');
            $(this).addClass('active');

            activeDeptCode = ($(this).attr('data-dept-code') || '').trim();
            activeDeptName = ($(this).attr('data-dept-name') || 'Semua Departemen').trim();
            kpiDataTable.draw();
        });

        // Pencarian departemen di sisi kiri
        $('#search-departemen').on('input', function() {
            const q = $(this).val().toLowerCase().trim();
            $('#dept-list-container .dept-item-btn').each(function() {
                const code = ($(this).attr('data-dept-code') || '').toLowerCase();
                if (code === '') return; // "Semua Departemen" selalu terlihat
                const text = $(this).text().toLowerCase();
                $(this).toggle(!q || text.includes(q));
            });
        });

        // Filter tipe KPI
        $('#filter-tipe-kpi').on('change', function() {
            kpiDataTable.draw();
        });
    });

    // Modal Tambah Master KPI (otomatis bawa departemen terpilih bila ada)
    $(document).on("click", "#button-add-master-kpi", function(e) {
        e.preventDefault();
        $('#menu-kpi').html('<div class="text-center my-5"><div class="spinner-border text-primary"></div></div>');
        $.ajax({
            url: "{{ route('master_data_kpi_add') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": "{{ Auth::user()->userid }}",
                "hrm_departemen_code": activeDeptCode
            },
            dataType: 'html',
        }).done(function(data) {
            $('#menu-kpi').html(data);
        }).fail(function() {
            $('#menu-kpi').html('<div class="alert alert-danger m-3 fs--1">Gagal memuat form modal.</div>');
        });
    });

    // Simpan Master KPI
    $(document).on("click", "#button-simpan-data-master-kpi", function(e) {
        e.preventDefault();
        const form = $("#form-master-kpi");
        const defaultBtnHtml = '<button class="btn btn-success float-end" id="button-simpan-data-master-kpi" data-code="">Simpan Data</button>';
        $('#menu-add-data-master-kpi').html('<div class="spinner-border text-primary my-1 float-end"></div>');

        $.ajax({
            url: "{{ route('master_data_kpi_save') }}",
            type: "POST",
            cache: false,
            data: form.serialize(),
            dataType: 'json',
            headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
        }).done(function(response) {
            if (response.status === 'success') {
                Swal.fire({ icon: 'success', title: 'Berhasil!', text: response.message || 'Master KPI berhasil disimpan.', timer: 1400, showConfirmButton: false })
                    .then(() => location.reload());
            } else {
                Swal.fire({ icon: "error", title: "Gagal Menyimpan", text: response.message || "Terjadi kesalahan." });
                $('#menu-add-data-master-kpi').html(defaultBtnHtml);
            }
        }).fail(function(xhr) {
            let errorMsg = "Terjadi kesalahan pada server.";
            if (xhr.status === 422 && xhr.responseJSON?.errors) {
                const firstKey = Object.keys(xhr.responseJSON.errors)[0];
                errorMsg = xhr.responseJSON.errors[firstKey][0];
            } else if (xhr.responseJSON?.message) {
                errorMsg = xhr.responseJSON.message;
            }
            Swal.fire({ icon: "error", title: "Oops...", text: errorMsg });
            $('#menu-add-data-master-kpi').html(defaultBtnHtml);
        });
    });
</script>
@endsection
