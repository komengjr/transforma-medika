@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.22);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark,
    body.dark-mode {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
        --ent-grid-border: rgba(148, 163, 184, 0.2);
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ent-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.3) !important;
        border-radius: 16px;
        box-shadow: 0 12px 26px -8px rgba(15, 23, 42, 0.24);
        color: #ffffff;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-kpi-box {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.15);
        border-radius: 12px;
        padding: 8px 14px;
        min-width: 108px;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.03em;
    }

    .badge-aktif {
        background: rgba(16, 185, 129, 0.15);
        color: #059669;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-nonaktif {
        background: rgba(100, 116, 139, 0.16);
        color: #475569;
        border: 1px solid rgba(100, 116, 139, 0.35);
    }

    .table-departemen thead th {
        background-color: rgba(79, 70, 229, 0.1) !important;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 2px solid rgba(79, 70, 229, 0.3) !important;
        white-space: nowrap;
    }

    .table-departemen td {
        vertical-align: middle;
        font-size: 0.85rem;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
    }

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ent-input,
    .ent-select {
        min-height: 42px;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        overflow: hidden;
    }
</style>
@endsection

@section('content')
@php
    $routeParam = ['akses' => $akses, 'id' => $code ?? ($id ?? '')];
    $deptCollection = collect($data ?? []);
@endphp

<header class="mb-3">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white">
            <div class="row align-items-center gy-3">
                <div class="col-lg-7 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                        <i class="bi bi-building-fill fs-3 text-info"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="bi bi-diagram-2"></i> HRM Master Data
                            </span>
                            <span class="small fw-semibold" style="color: #94a3b8;">Tabel: hrm_departemen</span>
                        </div>
                        <h4 class="fw-bold mb-0 text-white">Master Departemen</h4>
                        <p class="mb-0 small" style="color: #cbd5e1;">Kelola unit/divisi kerja, lokasi cabang/gedung, kepala departemen, dan status aktif.</p>
                    </div>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex justify-content-lg-end flex-wrap gap-2 mb-2">
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #94a3b8; font-size: 0.65rem;">TOTAL DEPT</div>
                            <div class="fw-bold ent-mono fs-2" id="kpiTotalDepartemen">{{ $deptCollection->count() }}</div>
                        </div>
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #6ee7b7; font-size: 0.65rem;">AKTIF</div>
                            <div class="fw-bold ent-mono fs-2 text-success" id="kpiAktifDepartemen">0</div>
                        </div>
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #7dd3fc; font-size: 0.65rem;">LOKASI</div>
                            <div class="fw-bold ent-mono fs-2 text-info" id="kpiLokasiDepartemen">0</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-lg-end flex-wrap gap-2">
                        <button type="button" class="btn btn-light text-primary ent-btn px-3 py-2" id="btnOpenAddDepartemen">
                            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Departemen
                        </button>
                        <button type="button" class="btn btn-outline-light ent-btn px-3 py-2" id="btnRefreshDepartemen">
                            <i class="bi bi-arrow-clockwise me-1"></i> Refresh
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 border-bottom">
        <div class="row g-2 align-items-center">
            <div class="col-md-5">
                <div class="input-group">
                    <span class="input-group-text bg-transparent"><i class="bi bi-search"></i></span>
                    <input type="text" id="filterKeywordDepartemen" class="form-control ent-input" placeholder="Cari kode, nama departemen, lokasi, atau kepala...">
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <select id="filterLokasiDepartemen" class="form-select ent-select">
                    <option value="">Semua Lokasi</option>
                    @foreach(($lokasiList ?? collect()) as $lok)
                    <option value="{{ $lok }}">{{ $lok }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <select id="filterStatusDepartemen" class="form-select ent-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" id="btnResetFilterDepartemen" class="btn btn-outline-secondary ent-btn" style="height: 42px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="tableMasterDepartemen" class="table table-bordered table-hover table-departemen w-100 mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">NO</th>
                        <th style="width: 15%;">KODE</th>
                        <th style="width: 23%;">NAMA DEPARTEMEN</th>
                        <th style="width: 16%;">LOKASI</th>
                        <th style="width: 19%;">KEPALA DEPARTEMEN</th>
                        <th class="text-center" style="width: 7%;">STAFF</th>
                        <th class="text-center" style="width: 8%;">STATUS</th>
                        <th class="text-center" style="width: 7%;">AKSI</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- Modal Tambah / Edit Departemen -->
<div class="modal fade" id="modalFormDepartemen" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalDepartemenTitle">
                        <i class="bi bi-building-fill text-primary me-2"></i>Tambah Master Departemen
                    </h5>
                    <small class="text-muted">Simpan data departemen ke tabel <code class="ent-mono">hrm_departemen</code>.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formMasterDepartemen" novalidate>
                @csrf
                <input type="hidden" name="id_hrm_departemen" id="departemenId">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Kode Departemen</label>
                            <input type="text" name="hrm_departemen_code" id="departemenCode" class="form-control ent-input ent-mono text-uppercase" placeholder="Otomatis jika dikosongkan">
                            <div class="invalid-feedback" id="err_hrm_departemen_code"></div>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Nama Departemen <span class="text-danger">*</span></label>
                            <input type="text" name="hrm_departemen_name" id="departemenName" class="form-control ent-input" placeholder="Contoh: Instalasi Farmasi" required>
                            <div class="invalid-feedback" id="err_hrm_departemen_name"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Lokasi / Cabang <span class="text-danger">*</span></label>
                            <input type="text" name="hrm_departemen_lokasi" id="departemenLokasi" class="form-control ent-input" list="lokasiSuggestions" placeholder="Contoh: Gedung A Lt. 1 / Pontianak" required>
                            <datalist id="lokasiSuggestions">
                                @foreach(($lokasiList ?? collect()) as $lok)
                                <option value="{{ $lok }}">
                                @endforeach
                                <option value="Kantor Pusat">
                                <option value="Cabang Pontianak">
                                <option value="Gedung Utama">
                            </datalist>
                            <div class="invalid-feedback" id="err_hrm_departemen_lokasi"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Kepala Departemen</label>
                            <select name="hrm_departemen_kepala" id="departemenKepala" class="form-select ent-select">
                                <option value="">-- Pilih Kepala Departemen --</option>
                                @foreach(($pegawaiList ?? collect()) as $peg)
                                <option value="{{ $peg->hrm_m_pegawai_code }}">
                                    {{ $peg->hrm_m_pegawai_name }} ({{ $peg->hrm_m_pegawai_code }})
                                </option>
                                @endforeach
                            </select>
                            <div class="invalid-feedback" id="err_hrm_departemen_kepala"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="hrm_departemen_status" id="departemenStatus" class="form-select ent-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary ent-btn px-4" id="btnSubmitDepartemen">
                        <i class="bi bi-check-lg me-1"></i> Simpan Departemen
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Departemen -->
<div class="modal fade" id="modalDetailDepartemen" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom">
                <h5 class="modal-title fw-bold mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Detail Departemen</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <dl class="row mb-0 small">
                    <dt class="col-sm-4 text-muted">Kode</dt>
                    <dd class="col-sm-8 ent-mono fw-bold" id="detDeptCode">-</dd>

                    <dt class="col-sm-4 text-muted">Nama</dt>
                    <dd class="col-sm-8 fw-bold" id="detDeptName">-</dd>

                    <dt class="col-sm-4 text-muted">Lokasi</dt>
                    <dd class="col-sm-8" id="detDeptLokasi">-</dd>

                    <dt class="col-sm-4 text-muted">Kepala Dept</dt>
                    <dd class="col-sm-8" id="detDeptKepala">-</dd>

                    <dt class="col-sm-4 text-muted">Jumlah Staff</dt>
                    <dd class="col-sm-8 ent-mono" id="detDeptStaff">0</dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8" id="detDeptStatus">-</dd>

                    <dt class="col-sm-4 text-muted">Terakhir Update</dt>
                    <dd class="col-sm-8 ent-mono mb-0" id="detDeptUpdated">-</dd>
                </dl>
            </div>
            <div class="modal-footer px-4 py-3 border-top">
                <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let departemenTable = null;
    let departemenCache = [];
    let isEditDepartemen = false;

    const urlDataDepartemen   = "{{ route('master_data_departemen_data', $routeParam) }}";
    const urlStoreDepartemen  = "{{ route('master_data_departemen_store', $routeParam) }}";
    const urlUpdateDepartemen = "{{ route('master_data_departemen_update', $routeParam) }}";
    const urlDeleteDepartemen = "{{ route('master_data_departemen_delete', $routeParam) }}";
    const csrfTokenDepartemen = "{{ csrf_token() }}";

    const modalDeptFormEl = document.getElementById('modalFormDepartemen');
    const modalDeptDetailEl = document.getElementById('modalDetailDepartemen');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function clearDeptValidationErrors() {
        $('#formMasterDepartemen .form-control, #formMasterDepartemen .form-select').removeClass('is-invalid');
        $('#formMasterDepartemen .invalid-feedback').text('');
    }

    function syncLokasiFilterOptions(rows) {
        const $sel = $('#filterLokasiDepartemen');
        const current = $sel.val();
        const locs = [...new Set(rows.map(r => String(r.lokasi || '').trim()).filter(v => v && v !== '-'))].sort();

        $sel.html('<option value="">Semua Lokasi</option>');
        locs.forEach(lok => {
            const opt = $('<option>').val(lok).text(lok);
            if (lok === current) opt.prop('selected', true);
            $sel.append(opt);
        });
    }

    function loadDepartemenData() {
        $.ajax({
            url: urlDataDepartemen,
            type: "POST",
            data: { _token: csrfTokenDepartemen },
            success: function (res) {
                const rows = Array.isArray(res.data) ? res.data : [];
                departemenCache = rows;

                const sum = res.summary || {};
                $('#kpiTotalDepartemen').text(sum.total ?? rows.length);
                $('#kpiAktifDepartemen').text(sum.aktif ?? 0);
                $('#kpiLokasiDepartemen').text(sum.lokasi ?? 0);

                syncLokasiFilterOptions(rows);
                renderDepartemenTable(rows);
            },
            error: function () {
                Swal.fire('Gagal', 'Tidak dapat memuat data master departemen.', 'error');
            }
        });
    }

    function renderDepartemenTable(rows) {
        if (!departemenTable) {
            departemenTable = $('#tableMasterDepartemen').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[2, 'asc']],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ departemen",
                    emptyTable: "Belum ada data master departemen.",
                    zeroRecords: "Tidak ada departemen yang cocok dengan filter.",
                    paginate: {
                        first: "Awal",
                        last: "Akhir",
                        next: "<i class='bi bi-chevron-right'></i>",
                        previous: "<i class='bi bi-chevron-left'></i>"
                    }
                },
                columns: [
                    { data: null, className: 'text-center ent-mono', render: (d, t, r, m) => m.row + 1 },
                    { data: 'code', className: 'ent-mono fw-bold text-primary', render: d => escapeHtml(d) },
                    { data: 'name', className: 'fw-semibold', render: d => escapeHtml(d) },
                    { data: 'lokasi', render: d => `<i class="bi bi-geo-alt me-1 text-muted"></i>${escapeHtml(d || '-')}` },
                    {
                        data: 'kepala_nama',
                        render: (d, t, r) => `
                            <div class="fw-semibold">${escapeHtml(d || '-')}</div>
                            ${r.kepala_code ? `<div class="ent-mono small text-muted">${escapeHtml(r.kepala_code)}</div>` : ''}
                        `
                    },
                    {
                        data: 'staff_count',
                        className: 'text-center ent-mono',
                        render: d => `<span class="badge bg-light text-dark border">${Number(d || 0)}</span>`
                    },
                    {
                        data: 'status',
                        className: 'text-center',
                        render: d => {
                            const aktif = String(d).toLowerCase() === 'aktif' || String(d) === '1';
                            return aktif
                                ? `<span class="ent-badge badge-aktif"><i class="bi bi-check-circle"></i>Aktif</span>`
                                : `<span class="ent-badge badge-nonaktif"><i class="bi bi-x-circle"></i>Tidak Aktif</span>`;
                        }
                    },
                    {
                        data: 'id',
                        orderable: false,
                        className: 'text-center',
                        render: (id, t, row) => `
                            <div class="btn-group btn-group-sm" role="group">
                                <button type="button" class="btn btn-outline-info btn-detail-departemen" data-id="${id}" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-edit-departemen" data-id="${id}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-delete-departemen" data-id="${id}" data-name="${escapeHtml(row.name)}" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>`
                    }
                ]
            });
        }

        departemenTable.clear();
        departemenTable.rows.add(rows);
        departemenTable.draw();
    }

    function applyDeptClientFilter() {
        const kw  = String($('#filterKeywordDepartemen').val() || '').trim().toLowerCase();
        const lok = String($('#filterLokasiDepartemen').val() || '').trim();
        const st  = String($('#filterStatusDepartemen').val() || '').trim();

        const filtered = departemenCache.filter(r => {
            const matchKw  = !kw || `${r.code} ${r.name} ${r.lokasi} ${r.kepala_nama} ${r.kepala_code}`.toLowerCase().includes(kw);
            const matchLok = !lok || r.lokasi === lok;
            const matchSt  = !st || String(r.status).toLowerCase() === st.toLowerCase();
            return matchKw && matchLok && matchSt;
        });

        renderDepartemenTable(filtered);
    }

    $(document).ready(function () {
        loadDepartemenData();

        $('#btnRefreshDepartemen').on('click', loadDepartemenData);
        $('#filterKeywordDepartemen').on('keyup', applyDeptClientFilter);
        $('#filterLokasiDepartemen, #filterStatusDepartemen').on('change', applyDeptClientFilter);

        $('#btnResetFilterDepartemen').on('click', function () {
            $('#filterKeywordDepartemen').val('');
            $('#filterLokasiDepartemen').val('');
            $('#filterStatusDepartemen').val('');
            renderDepartemenTable(departemenCache);
        });

        $('#btnOpenAddDepartemen').on('click', function () {
            isEditDepartemen = false;
            clearDeptValidationErrors();
            $('#formMasterDepartemen')[0].reset();
            $('#departemenId').val('');
            $('#departemenStatus').val('Aktif');
            $('#modalDepartemenTitle').html('<i class="bi bi-building-fill text-primary me-2"></i>Tambah Master Departemen');
            $('#btnSubmitDepartemen').html('<i class="bi bi-check-lg me-1"></i> Simpan Departemen');
            bootstrap.Modal.getOrCreateInstance(modalDeptFormEl).show();
        });

        $(document).on('click', '.btn-edit-departemen', function () {
            const id = Number($(this).data('id'));
            const row = departemenCache.find(r => Number(r.id) === id);
            if (!row) return;

            isEditDepartemen = true;
            clearDeptValidationErrors();
            $('#departemenId').val(row.id);
            $('#departemenCode').val(row.code);
            $('#departemenName').val(row.name);
            $('#departemenLokasi').val(row.lokasi === '-' ? '' : row.lokasi);
            $('#departemenKepala').val(row.kepala_code || '');
            $('#departemenStatus').val(row.status || 'Aktif');

            $('#modalDepartemenTitle').html('<i class="bi bi-pencil-square text-warning me-2"></i>Edit Master Departemen');
            $('#btnSubmitDepartemen').html('<i class="bi bi-check-lg me-1"></i> Perbarui Departemen');
            bootstrap.Modal.getOrCreateInstance(modalDeptFormEl).show();
        });

        $(document).on('click', '.btn-detail-departemen', function () {
            const id = Number($(this).data('id'));
            const row = departemenCache.find(r => Number(r.id) === id);
            if (!row) return;

            $('#detDeptCode').text(row.code || '-');
            $('#detDeptName').text(row.name || '-');
            $('#detDeptLokasi').text(row.lokasi || '-');
            $('#detDeptKepala').text(row.kepala_code ? `${row.kepala_nama} (${row.kepala_code})` : '-');
            $('#detDeptStaff').text(`${Number(row.staff_count || 0)} pegawai`);
            $('#detDeptStatus').text(row.status || 'Aktif');
            $('#detDeptUpdated').text(row.updated_at || '-');

            bootstrap.Modal.getOrCreateInstance(modalDeptDetailEl).show();
        });

        $('#formMasterDepartemen').on('submit', function (e) {
            e.preventDefault();
            clearDeptValidationErrors();

            const url = isEditDepartemen ? urlUpdateDepartemen : urlStoreDepartemen;
            const $btn = $('#btnSubmitDepartemen').prop('disabled', true);

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                success: function (res) {
                    bootstrap.Modal.getOrCreateInstance(modalDeptFormEl).hide();
                    Swal.fire('Berhasil', res.message || 'Data tersimpan.', 'success');
                    loadDepartemenData();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(field => {
                            $(`[name="${field}"]`).addClass('is-invalid');
                            $(`#err_${field}`).text(errors[field][0]);
                        });
                    } else {
                        const msg = xhr.responseJSON?.message || 'Gagal menyimpan data departemen.';
                        Swal.fire('Error', msg, 'error');
                    }
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        $(document).on('click', '.btn-delete-departemen', function () {
            const id = Number($(this).data('id'));
            const name = String($(this).data('name') || '');

            Swal.fire({
                title: 'Hapus Departemen?',
                html: `Departemen <strong>${escapeHtml(name)}</strong> akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626'
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlDeleteDepartemen,
                    type: "POST",
                    data: {
                        _token: csrfTokenDepartemen,
                        id_hrm_departemen: id
                    },
                    success: function (res) {
                        Swal.fire('Terhapus', res.message || 'Departemen dihapus.', 'success');
                        loadDepartemenData();
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON?.message || 'Tidak dapat menghapus departemen.';
                        const icon = xhr.status === 409 ? 'warning' : 'error';
                        Swal.fire('Informasi', msg, icon);
                    }
                });
            });
        });
    });
</script>
@endsection
