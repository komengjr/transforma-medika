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

    .table-jabatan thead th {
        background-color: rgba(79, 70, 229, 0.1) !important;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 2px solid rgba(79, 70, 229, 0.3) !important;
        white-space: nowrap;
    }

    .table-jabatan td {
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
@endphp

<header class="mb-3">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white">
            <div class="row align-items-center gy-3">
                <div class="col-lg-7 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 58px; height: 58px;">
                        <i class="bi bi-briefcase-fill fs-3 text-info"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="bi bi-diagram-3"></i> HRM Master Data
                            </span>
                            <span class="small fw-semibold" style="color: #94a3b8;">Tabel: hrm_jabatan</span>
                        </div>
                        <h4 class="fw-bold mb-0 text-white">Master Jabatan</h4>
                        <p class="mb-0 small" style="color: #cbd5e1;">Kelola kode, nama, level/jenjang, deskripsi tugas, dan status jabatan pegawai.</p>
                    </div>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex justify-content-lg-end flex-wrap gap-2 mb-2">
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #94a3b8; font-size: 0.65rem;">TOTAL JABATAN</div>
                            <div class="fw-bold ent-mono fs-3" id="kpiTotalJabatan">{{ $totalCount ?? 0 }}</div>
                        </div>
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #6ee7b7; font-size: 0.65rem;">AKTIF</div>
                            <div class="fw-bold ent-mono fs-3 text-success" id="kpiAktifJabatan">0</div>
                        </div>
                        <div class="ent-kpi-box text-start">
                            <div class="small fw-bold" style="color: #fcd34d; font-size: 0.65rem;">DIPAKAI PEGAWAI</div>
                            <div class="fw-bold ent-mono fs-3 text-warning" id="kpiDipakaiJabatan">0</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-lg-end flex-wrap gap-2">
                        <button type="button" class="btn btn-light text-primary ent-btn px-3 py-2" id="btnOpenAddJabatan">
                            <i class="bi bi-plus-circle-fill me-1"></i> Tambah Jabatan
                        </button>
                        <button type="button" class="btn btn-outline-light ent-btn px-3 py-2" id="btnRefreshJabatan">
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
                    <input type="text" id="filterKeywordJabatan" class="form-control ent-input" placeholder="Cari kode, nama jabatan, atau deskripsi...">
                </div>
            </div>
            <div class="col-sm-6 col-md-3">
                <select id="filterLevelJabatan" class="form-select ent-select">
                    <option value="">Semua Level</option>
                    @foreach(($levels ?? collect()) as $lvl)
                    <option value="{{ $lvl }}">{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <select id="filterStatusJabatan" class="form-select ent-select">
                    <option value="">Semua Status</option>
                    <option value="Aktif">Aktif</option>
                    <option value="Tidak Aktif">Tidak Aktif</option>
                </select>
            </div>
            <div class="col-md-2 d-grid">
                <button type="button" id="btnResetFilterJabatan" class="btn btn-outline-secondary ent-btn" style="height: 42px;">
                    <i class="bi bi-arrow-counterclockwise me-1"></i> Reset
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="tableMasterJabatan" class="table table-bordered table-hover table-jabatan w-100 mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">NO</th>
                        <th style="width: 15%;">KODE</th>
                        <th style="width: 22%;">NAMA JABATAN</th>
                        <th style="width: 13%;">LEVEL</th>
                        <th style="width: 22%;">DESKRIPSI</th>
                        <th class="text-center" style="width: 9%;">PEGAWAI</th>
                        <th class="text-center" style="width: 9%;">STATUS</th>
                        <th class="text-center" style="width: 9%;">AKSI</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- Modal Tambah / Edit Jabatan -->
<div class="modal fade" id="modalFormJabatan" data-bs-backdrop="static" data-bs-keyboard="false" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom">
                <div>
                    <h5 class="modal-title fw-bold mb-0" id="modalJabatanTitle">
                        <i class="bi bi-briefcase-fill text-primary me-2"></i>Tambah Master Jabatan
                    </h5>
                    <small class="text-muted">Simpan data jabatan ke tabel <code class="ent-mono">hrm_jabatan</code>.</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formMasterJabatan" novalidate>
                @csrf
                <input type="hidden" name="id_hrm_jabatan" id="jabatanId">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-bold">Kode Jabatan</label>
                            <input type="text" name="hrm_jabatan_code" id="jabatanCode" class="form-control ent-input ent-mono text-uppercase" placeholder="Otomatis jika dikosongkan">
                            <div class="invalid-feedback" id="err_hrm_jabatan_code"></div>
                        </div>

                        <div class="col-md-7">
                            <label class="form-label small fw-bold">Nama Jabatan <span class="text-danger">*</span></label>
                            <input type="text" name="hrm_jabatan_name" id="jabatanName" class="form-control ent-input" placeholder="Contoh: Apoteker Penanggung Jawab" required>
                            <div class="invalid-feedback" id="err_hrm_jabatan_name"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Level / Jenjang <span class="text-danger">*</span></label>
                            <input type="text" name="hrm_jabatan_level" id="jabatanLevel" class="form-control ent-input" list="levelSuggestions" placeholder="Contoh: Staff, Supervisor, Manager" required>
                            <datalist id="levelSuggestions">
                                <option value="Staff">
                                <option value="Senior Staff">
                                <option value="Supervisor">
                                <option value="Assistant Manager">
                                <option value="Manager">
                                <option value="Kepala Unit">
                                <option value="Direktur">
                            </datalist>
                            <div class="invalid-feedback" id="err_hrm_jabatan_level"></div>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold">Status</label>
                            <select name="hrm_jabatan_status" id="jabatanStatus" class="form-select ent-select">
                                <option value="Aktif">Aktif</option>
                                <option value="Tidak Aktif">Tidak Aktif</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold">Deskripsi Tugas &amp; Tanggung Jawab</label>
                            <textarea name="hrm_jabatan_desc" id="jabatanDesc" rows="3" class="form-control" style="border-radius: 10px;" placeholder="Ringkasan tugas, kualifikasi, atau wewenang jabatan..."></textarea>
                            <div class="invalid-feedback" id="err_hrm_jabatan_desc"></div>
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3 border-top">
                    <button type="button" class="btn btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary ent-btn px-4" id="btnSubmitJabatan">
                        <i class="bi bi-check-lg me-1"></i> Simpan Jabatan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail Jabatan -->
<div class="modal fade" id="modalDetailJabatan" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-md">
        <div class="modal-content modal-ent-content">
            <div class="modal-header px-4 py-3 border-bottom">
                <h5 class="modal-title fw-bold mb-0"><i class="bi bi-info-circle text-primary me-2"></i>Detail Jabatan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <dl class="row mb-0 small">
                    <dt class="col-sm-4 text-muted">Kode</dt>
                    <dd class="col-sm-8 ent-mono fw-bold" id="detCode">-</dd>

                    <dt class="col-sm-4 text-muted">Nama Jabatan</dt>
                    <dd class="col-sm-8 fw-bold" id="detName">-</dd>

                    <dt class="col-sm-4 text-muted">Level</dt>
                    <dd class="col-sm-8" id="detLevel">-</dd>

                    <dt class="col-sm-4 text-muted">Status</dt>
                    <dd class="col-sm-8" id="detStatus">-</dd>

                    <dt class="col-sm-4 text-muted">Dipakai Pegawai</dt>
                    <dd class="col-sm-8 ent-mono" id="detUsed">0</dd>

                    <dt class="col-sm-4 text-muted">Terakhir Update</dt>
                    <dd class="col-sm-8 ent-mono" id="detUpdated">-</dd>

                    <dt class="col-sm-4 text-muted">Deskripsi</dt>
                    <dd class="col-sm-8 mb-0" id="detDesc" style="white-space: pre-line;">-</dd>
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
    let jabatanTable = null;
    let jabatanCache = [];
    let isEditMode = false;

    const urlDataJabatan   = "{{ route('master_data_jabatan_data', $routeParam) }}";
    const urlStoreJabatan  = "{{ route('master_data_jabatan_store', $routeParam) }}";
    const urlUpdateJabatan = "{{ route('master_data_jabatan_update', $routeParam) }}";
    const urlDeleteJabatan = "{{ route('master_data_jabatan_delete', $routeParam) }}";
    const csrfTokenJabatan = "{{ csrf_token() }}";

    const modalFormEl = document.getElementById('modalFormJabatan');
    const modalDetailEl = document.getElementById('modalDetailJabatan');

    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function clearValidationErrors() {
        $('#formMasterJabatan .form-control, #formMasterJabatan .form-select').removeClass('is-invalid');
        $('#formMasterJabatan .invalid-feedback').text('');
    }

    function syncLevelFilterOptions(rows) {
        const $sel = $('#filterLevelJabatan');
        const current = $sel.val();
        const levels = [...new Set(rows.map(r => String(r.level || '').trim()).filter(Boolean))].sort();

        $sel.html('<option value="">Semua Level</option>');
        levels.forEach(lvl => {
            const opt = $('<option>').val(lvl).text(lvl);
            if (lvl === current) opt.prop('selected', true);
            $sel.append(opt);
        });
    }

    function loadJabatanData() {
        $.ajax({
            url: urlDataJabatan,
            type: "POST",
            data: { _token: csrfTokenJabatan },
            success: function (res) {
                const rows = Array.isArray(res.data) ? res.data : [];
                jabatanCache = rows;

                const sum = res.summary || {};
                $('#kpiTotalJabatan').text(sum.total ?? rows.length);
                $('#kpiAktifJabatan').text(sum.aktif ?? 0);
                $('#kpiDipakaiJabatan').text(sum.dipakai ?? 0);

                syncLevelFilterOptions(rows);
                renderJabatanTable(rows);
            },
            error: function () {
                Swal.fire('Gagal', 'Tidak dapat memuat data master jabatan.', 'error');
            }
        });
    }

    function renderJabatanTable(rows) {
        if (!jabatanTable) {
            jabatanTable = $('#tableMasterJabatan').DataTable({
                responsive: true,
                pageLength: 10,
                order: [[2, 'asc']],
                language: {
                    search: "Cari:",
                    lengthMenu: "Tampilkan _MENU_ data",
                    info: "Menampilkan _START_ - _END_ dari _TOTAL_ jabatan",
                    emptyTable: "Belum ada data master jabatan.",
                    zeroRecords: "Tidak ada jabatan yang cocok dengan filter.",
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
                    {
                        data: 'level',
                        render: d => `<span class="ent-badge" style="background: rgba(79,70,229,0.12); color:#4f46e5;">${escapeHtml(d || '-')}</span>`
                    },
                    {
                        data: 'desc',
                        render: d => `<span class="text-muted small d-inline-block text-truncate" style="max-width:260px;" title="${escapeHtml(d)}">${escapeHtml(d || '-')}</span>`
                    },
                    {
                        data: 'used_count',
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
                                <button type="button" class="btn btn-outline-info btn-detail-jabatan" data-id="${id}" title="Detail">
                                    <i class="bi bi-eye"></i>
                                </button>
                                <button type="button" class="btn btn-outline-warning btn-edit-jabatan" data-id="${id}" title="Edit">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <button type="button" class="btn btn-outline-danger btn-delete-jabatan" data-id="${id}" data-name="${escapeHtml(row.name)}" title="Hapus">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>`
                    }
                ]
            });
        }

        jabatanTable.clear();
        jabatanTable.rows.add(rows);
        jabatanTable.draw();
    }

    function applyClientFilter() {
        const kw = String($('#filterKeywordJabatan').val() || '').trim().toLowerCase();
        const lvl = String($('#filterLevelJabatan').val() || '').trim();
        const st = String($('#filterStatusJabatan').val() || '').trim();

        const filtered = jabatanCache.filter(r => {
            const matchKw = !kw || `${r.code} ${r.name} ${r.level} ${r.desc}`.toLowerCase().includes(kw);
            const matchLvl = !lvl || r.level === lvl;
            const matchSt = !st || String(r.status).toLowerCase() === st.toLowerCase();
            return matchKw && matchLvl && matchSt;
        });

        renderJabatanTable(filtered);
    }

    $(document).ready(function () {
        loadJabatanData();

        $('#btnRefreshJabatan').on('click', loadJabatanData);
        $('#filterKeywordJabatan').on('keyup', applyClientFilter);
        $('#filterLevelJabatan, #filterStatusJabatan').on('change', applyClientFilter);

        $('#btnResetFilterJabatan').on('click', function () {
            $('#filterKeywordJabatan').val('');
            $('#filterLevelJabatan').val('');
            $('#filterStatusJabatan').val('');
            renderJabatanTable(jabatanCache);
        });

        $('#btnOpenAddJabatan').on('click', function () {
            isEditMode = false;
            clearValidationErrors();
            $('#formMasterJabatan')[0].reset();
            $('#jabatanId').val('');
            $('#jabatanStatus').val('Aktif');
            $('#modalJabatanTitle').html('<i class="bi bi-briefcase-fill text-primary me-2"></i>Tambah Master Jabatan');
            $('#btnSubmitJabatan').html('<i class="bi bi-check-lg me-1"></i> Simpan Jabatan');
            bootstrap.Modal.getOrCreateInstance(modalFormEl).show();
        });

        $(document).on('click', '.btn-edit-jabatan', function () {
            const id = Number($(this).data('id'));
            const row = jabatanCache.find(r => Number(r.id) === id);
            if (!row) return;

            isEditMode = true;
            clearValidationErrors();
            $('#jabatanId').val(row.id);
            $('#jabatanCode').val(row.code);
            $('#jabatanName').val(row.name);
            $('#jabatanLevel').val(row.level);
            $('#jabatanStatus').val(row.status || 'Aktif');
            $('#jabatanDesc').val(row.desc === '-' ? '' : row.desc);

            $('#modalJabatanTitle').html('<i class="bi bi-pencil-square text-warning me-2"></i>Edit Master Jabatan');
            $('#btnSubmitJabatan').html('<i class="bi bi-check-lg me-1"></i> Perbarui Jabatan');
            bootstrap.Modal.getOrCreateInstance(modalFormEl).show();
        });

        $(document).on('click', '.btn-detail-jabatan', function () {
            const id = Number($(this).data('id'));
            const row = jabatanCache.find(r => Number(r.id) === id);
            if (!row) return;

            $('#detCode').text(row.code || '-');
            $('#detName').text(row.name || '-');
            $('#detLevel').text(row.level || '-');
            $('#detStatus').text(row.status || 'Aktif');
            $('#detUsed').text(`${Number(row.used_count || 0)} pegawai`);
            $('#detUpdated').text(row.updated_at || '-');
            $('#detDesc').text(row.desc || '-');

            bootstrap.Modal.getOrCreateInstance(modalDetailEl).show();
        });

        $('#formMasterJabatan').on('submit', function (e) {
            e.preventDefault();
            clearValidationErrors();

            const url = isEditMode ? urlUpdateJabatan : urlStoreJabatan;
            const $btn = $('#btnSubmitJabatan').prop('disabled', true);

            $.ajax({
                url: url,
                type: "POST",
                data: $(this).serialize(),
                success: function (res) {
                    bootstrap.Modal.getOrCreateInstance(modalFormEl).hide();
                    Swal.fire('Berhasil', res.message || 'Data tersimpan.', 'success');
                    loadJabatanData();
                },
                error: function (xhr) {
                    if (xhr.status === 422 && xhr.responseJSON && xhr.responseJSON.errors) {
                        const errors = xhr.responseJSON.errors;
                        Object.keys(errors).forEach(field => {
                            $(`[name="${field}"]`).addClass('is-invalid');
                            $(`#err_${field}`).text(errors[field][0]);
                        });
                    } else {
                        const msg = xhr.responseJSON?.message || 'Gagal menyimpan data jabatan.';
                        Swal.fire('Error', msg, 'error');
                    }
                },
                complete: function () {
                    $btn.prop('disabled', false);
                }
            });
        });

        $(document).on('click', '.btn-delete-jabatan', function () {
            const id = Number($(this).data('id'));
            const name = String($(this).data('name') || '');

            Swal.fire({
                title: 'Hapus Jabatan?',
                html: `Jabatan <strong>${escapeHtml(name)}</strong> akan dihapus permanen.`,
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal',
                confirmButtonColor: '#dc2626'
            }).then(result => {
                if (!result.isConfirmed) return;

                $.ajax({
                    url: urlDeleteJabatan,
                    type: "POST",
                    data: {
                        _token: csrfTokenJabatan,
                        id_hrm_jabatan: id
                    },
                    success: function (res) {
                        Swal.fire('Terhapus', res.message || 'Jabatan dihapus.', 'success');
                        loadJabatanData();
                    },
                    error: function (xhr) {
                        const msg = xhr.responseJSON?.message || 'Tidak dapat menghapus jabatan.';
                        const icon = xhr.status === 409 ? 'warning' : 'error';
                        Swal.fire('Informasi', msg, icon);
                    }
                });
            });
        });
    });
</script>
@endsection
