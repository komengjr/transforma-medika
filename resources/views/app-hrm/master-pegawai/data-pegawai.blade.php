@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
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

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
        font-size: 1rem;
    }

    .fs-2 {
        font-size: 1rem !important;
        line-height: 1.55;
    }

    .fs-1 {
        font-size: 1.125rem !important;
        line-height: 1.4;
    }

    .fs--1 {
        font-size: 0.875rem !important;
        line-height: 1.5;
    }

    .fs--2 {
        font-size: 0.75rem !important;
        line-height: 1.4;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 16px;
        box-shadow: 0 12px 26px -8px rgba(15, 23, 42, 0.24);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-kpi-pill {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 8px 14px;
        min-width: 105px;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
    }

    .card-pegawai {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
        transition: all 0.22s ease;
        overflow: hidden;
    }

    .card-pegawai:hover {
        transform: translateY(-3px);
        border-color: rgba(79, 70, 229, 0.38) !important;
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.14);
    }

    .card-img-wrapper {
        position: relative;
        height: 175px;
        overflow: hidden;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.08), rgba(56, 189, 248, 0.08));
        border-bottom: 1px solid var(--ent-grid-border);
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .card-img-top {
        width: 100%;
        height: 100%;
        object-fit: cover;
        object-position: center top;
    }

    .default-avatar-icon {
        width: 80px;
        height: 80px;
        border-radius: 50%;
        background: rgba(79, 70, 229, 0.12);
        border: 1px solid rgba(79, 70, 229, 0.25);
        color: #6366f1;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .table-avatar {
        width: 40px;
        height: 40px;
        border-radius: 10px;
        object-fit: cover;
        object-position: center top;
        border: 1px solid var(--ent-grid-border);
        flex-shrink: 0;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.03em;
    }

    .status-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        z-index: 2;
    }

    .ent-input {
        min-height: 42px;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color, var(--ent-text)) !important;
        padding: 8px 12px !important;
    }

    .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.12) !important;
        outline: none;
    }

    .search-input-wrap {
        position: relative;
    }

    .search-input-wrap .search-icon {
        position: absolute;
        top: 50%;
        left: 14px;
        transform: translateY(-50%);
        opacity: 0.65;
        z-index: 3;
        pointer-events: none;
    }

    .search-input-wrap .form-control {
        padding-left: 38px !important;
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
    }

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .btn-action-group .btn {
        padding: 0.38rem 0.6rem;
        border-radius: 9px;
    }

    .pagination .page-link {
        border-radius: 9px;
        margin: 0 3px;
        border: 1px solid var(--ent-grid-border);
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color, var(--ent-text));
        font-weight: 600;
    }

    .pagination .page-item.active .page-link {
        background-color: #4f46e5;
        border-color: #4f46e5;
        color: #ffffff;
    }

    .ent-mono {
        font-family: 'JetBrains Mono', monospace;
    }
</style>
@endsection

@section('content')
@php
$hasRouteParams = isset($akses) && (isset($code) || isset($id));
$routeParams = $hasRouteParams ? ['akses' => $akses, 'id' => $code ?? $id] : [];

$resolveRoute = function (string $name, string $fallback) use ($hasRouteParams, $routeParams) {
if (!Route::has($name)) {
return url($fallback);
}
return $hasRouteParams ? route($name, $routeParams) : route($name);
};

$urlDataPegawai = $resolveRoute('master_data_pegawai_data', 'hrm/master-pegawai/data');
$urlAddPegawai = $resolveRoute('master_data_pegawai_add', 'hrm/master-pegawai/add');
$urlUpdPegawai = $resolveRoute('master_data_pegawai_update', 'hrm/master-pegawai/update');
$urlDetPegawai = $resolveRoute('master_data_pegawai_detail', 'hrm/master-pegawai/detail');
$urlLoginPegawai = $resolveRoute('master_data_pegawai_create_login', 'hrm/master-pegawai/create-login');
@endphp

<header class="mb-3 fs-2">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
            <div class="row align-items-center justify-content-between gy-3">
                <div class="col-lg-7 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                        <img src="{{ asset('img/app.png') }}" alt="App Logo" width="36" onerror="this.style.display='none'" />
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge fs--2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="bi bi-people-fill"></i> HRM Module
                            </span>
                            <span class="fs--2 fw-semibold" style="color: #94a3b8;">Master Data Pegawai</span>
                        </div>
                        <h4 class="fw-bold mb-0 fs-1" style="letter-spacing: -0.02em; color: #ffffff;">
                            Master Data Pegawai
                        </h4>
                        <p class="mb-0 fs--1" style="color: #cbd5e1;">Kelola profil, status kepegawaian, departemen, jabatan, dan akses login.</p>
                    </div>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex justify-content-lg-end flex-wrap gap-2 mb-2">
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2" style="color: #94a3b8; font-weight: 700;">TOTAL</div>
                            <div class="fw-bold ent-mono fs-2" id="kpiTotalPegawai">0</div>
                        </div>
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2" style="color: #6ee7b7; font-weight: 700;">AKTIF</div>
                            <div class="fw-bold ent-mono fs-2 text-success" id="kpiAktifPegawai">0</div>
                        </div>
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2" style="color: #cbd5e1; font-weight: 700;">NONAKTIF</div>
                            <div class="fw-bold ent-mono fs-2 text-warning" id="kpiNonaktifPegawai">0</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-lg-end flex-wrap gap-2">
                        <div class="btn-group" role="group" aria-label="Mode Tampilan">
                            <button type="button" class="btn btn-outline-light btn-sm ent-btn active" id="btnViewGrid" title="Tampilan Grid">
                                <i class="bi bi-grid-3x3-gap-fill"></i>
                            </button>
                            <button type="button" class="btn btn-outline-light btn-sm ent-btn" id="btnViewTable" title="Tampilan Tabel">
                                <i class="bi bi-table"></i>
                            </button>
                        </div>
                        <button class="btn ent-btn btn-light text-primary fw-bold px-3 py-2 fs--1"
                            id="button-add-data-pegawai"
                            data-bs-toggle="modal"
                            data-bs-target="#modal-pegawai-xl">
                            <i class="bi bi-person-plus-fill me-1"></i> Tambah Pegawai
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<div class="pegawait fs-2">
    <!-- Filter Bar -->
    <div class="card ent-card mb-3">
        <div class="card-body p-3 p-md-4">
            <div class="row g-2 g-md-3 align-items-center">
                <div class="col-md-4">
                    <div class="search-input-wrap">
                        <i class="bi bi-search search-icon"></i>
                        <input type="text" id="searchInput" class="form-control ent-input fs--1" placeholder="Cari nama, kode, email, atau HP...">
                    </div>
                </div>
                <div class="col-sm-6 col-md-2">
                    <select id="filterJabatan" class="form-select ent-input fs--1">
                        <option value="">Semua Jabatan</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-3">
                    <select id="filterDivisi" class="form-select ent-input fs--1">
                        <option value="">Semua Divisi</option>
                        @foreach ($divisi as $div)
                        <option value="{{ $div->hrm_departemen_code }}" data-name="{{ $div->hrm_departemen_name }}">
                            {{ $div->hrm_departemen_name }}
                        </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-sm-6 col-md-2">
                    <select id="filterStatus" class="form-select ent-input fs--1">
                        <option value="">Semua Status</option>
                        <option value="Aktif">Aktif</option>
                        <option value="Tidak Aktif">Tidak Aktif</option>
                    </select>
                </div>
                <div class="col-sm-6 col-md-1 d-grid">
                    <button type="button" id="btnResetFilter" class="btn btn-outline-secondary ent-input d-flex align-items-center justify-content-center" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Grid View -->
    <div id="gridViewWrapper">
        <div class="row g-3" id="pegawaiContainer"></div>
        <nav>
            <ul class="pagination mt-4 justify-content-center justify-content-md-start fs--1" id="pagination"></ul>
        </nav>
    </div>

    <!-- Table View -->
    <div id="tableViewWrapper" class="d-none">
        <div class="card ent-card">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table id="tableMasterPegawai" class="table table-hover align-middle mb-0 w-100">
                        <thead class="table-light">
                            <tr>
                                <th class="text-center" style="width: 5%;">NO</th>
                                <th>PEGAWAI</th>
                                <th>JABATAN</th>
                                <th>DIVISI</th>
                                <th>KONTAK</th>
                                <th class="text-center">STATUS</th>
                                <th class="text-center" style="width: 18%;">AKSI</th>
                            </tr>
                        </thead>
                        <tbody id="tablePegawaiBody"></tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-pegawai-xl" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl modal-dialog-scrollable">
        <div class="modal-content ent-card border-0 shadow-lg fs-2">
            <div class="modal-body p-0" id="menu-pegawai-xl"></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script>
    let dataPegawai = [];
    let filteredPegawai = [];
    let currentPage = 1;
    let viewMode = 'grid';
    const itemsPerPage = 8;

    const urlDataPegawai = @json($urlDataPegawai);
    const urlAddPegawai = @json($urlAddPegawai);
    const urlUpdPegawai = @json($urlUpdPegawai);
    const urlDetPegawai = @json($urlDetPegawai);
    const urlLoginPegawai = @json($urlLoginPegawai);
    const csrfToken = "{{ csrf_token() }}";

    const profileBaseUrl = "{{ rtrim(asset('storage/pegawai/profile/PA'), '/') }}";
    const storageBaseUrl = "{{ rtrim(asset('storage'), '/') }}";
    const defaultAvatarUrl = "{{ asset('img/default-avatar.png') }}";

    const pegawait = document.getElementById("pegawaiContainer");
    const tableBody = document.getElementById("tablePegawaiBody");
    const pagination = document.getElementById("pagination");
    const searchInput = document.getElementById("searchInput");
    const filterJabatan = document.getElementById("filterJabatan");
    const filterDivisi = document.getElementById("filterDivisi");
    const filterStatus = document.getElementById("filterStatus");

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function normalizeFotoUrl(foto) {
        const raw = String(foto ?? '').trim();
        if (!raw) return '';
        if (/^https?:\/\//i.test(raw)) return raw;

        const clean = raw.replace(/\\/g, '/').replace(/^\/+/, '');
        if (clean.startsWith('storage/pegawai/profile/PA/')) {
            return `${window.location.origin}/${clean}`;
        }

        const fileName = clean.split('/').pop();
        if (!fileName) return '';

        return `${profileBaseUrl}/${encodeURI(fileName)}`;
    }

    window.renderDefaultAvatarHtml = function(isTable = false) {
        const style = isTable ? 'style="width:40px;height:40px;"' : '';
        const iconCls = isTable ? 'fs-5' : 'fs-2';
        return `<div class="default-avatar-icon" ${style}><i class="bi bi-person-fill ${iconCls}"></i></div>`;
    };

    window.handleAvatarError = function(imgEl, isTable = false) {
        if (!imgEl) return;
        if (!imgEl.dataset.triedDefault && defaultAvatarUrl && imgEl.src !== defaultAvatarUrl) {
            imgEl.dataset.triedDefault = '1';
            imgEl.src = defaultAvatarUrl;
            return;
        }
        imgEl.outerHTML = window.renderDefaultAvatarHtml(isTable);
    };

    function isPegawaiAktif(status) {
        if (status === true || status === 1 || status === '1') return true;
        const s = String(status ?? '').trim().toLowerCase();
        return s === 'aktif' || s === 'active' || s === 'true';
    }

    function updateKpi(list) {
        const total = list.length;
        const aktif = list.filter(p => isPegawaiAktif(p.status)).length;
        const nonaktif = Math.max(0, total - aktif);
        document.getElementById('kpiTotalPegawai').textContent = total;
        document.getElementById('kpiAktifPegawai').textContent = aktif;
        document.getElementById('kpiNonaktifPegawai').textContent = nonaktif;
    }

    function populateJabatanFilter(list) {
        const currentVal = filterJabatan.value;
        const uniq = [...new Set(list.map(p => String(p.jabatan || '').trim()).filter(Boolean))].sort();
        filterJabatan.innerHTML = '<option value="">Semua Jabatan</option>';
        uniq.forEach(jab => {
            const opt = document.createElement('option');
            opt.value = jab;
            opt.textContent = jab;
            if (jab === currentVal) opt.selected = true;
            filterJabatan.appendChild(opt);
        });
    }

    function loadDataPegawai() {
        pegawait.innerHTML = `
            <div class='col-12 text-center py-5'>
                <div class="spinner-border text-primary" role="status"></div>
                <div class="mt-2 fs--1 opacity-75">Memuat data pegawai...</div>
            </div>`;

        fetch(urlDataPegawai, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => {
                if (!response.ok) throw new Error(`HTTP ${response.status}`);
                return response.json();
            })
            .then(res => {
                dataPegawai = Array.isArray(res) ? res : (res.data || []);
                populateJabatanFilter(dataPegawai);
                filterPegawai();
            })
            .catch(error => {
                console.error("Error:", error);
                pegawait.innerHTML = `<div class='col-12 text-center text-danger py-5 fs-2'><i class="bi bi-exclamation-triangle me-1"></i> Gagal memuat data pegawai.</div>`;
            });
    }

    function actionButtonsHtml(code) {
        const safeCode = escapeHtml(code);
        return `
            <div class="btn-action-group">
                <div class="row g-1 mb-1">
                    <div class="col-6">
                        <button class="btn btn-outline-info w-100 fs--2 btn-show-detail" data-code="${safeCode}" data-bs-toggle="modal" data-bs-target="#modal-pegawai-xl">
                            <i class="bi bi-eye"></i> Detail
                        </button>
                    </div>
                    <div class="col-6">
                        <button class="btn btn-outline-warning w-100 fs--2 btn-update" data-code="${safeCode}" data-bs-toggle="modal" data-bs-target="#modal-pegawai-xl">
                            <i class="bi bi-pencil"></i> Edit
                        </button>
                    </div>
                </div>
                <button class="btn btn-outline-danger w-100 fs--2 btn-create-login" data-code="${safeCode}" data-bs-toggle="modal" data-bs-target="#modal-pegawai-xl">
                    <i class="bi bi-key-fill me-1"></i> Akses Login
                </button>
            </div>`;
    }

    function renderPegawai(list) {
        updateKpi(list);

        if (viewMode === 'table') {
            renderTablePegawai(list);
            return;
        }

        pegawait.innerHTML = "";
        if (list.length === 0) {
            pegawait.innerHTML = `
                <div class='col-12'>
                    <div class="card ent-card">
                        <div class="card-body text-center py-5 opacity-75">
                            <i class="bi bi-person-exclamation fs-1 d-block mb-2 text-primary"></i>
                            <div class="fs-2">Tidak ada pegawai ditemukan.</div>
                        </div>
                    </div>
                </div>`;
            pagination.innerHTML = "";
            return;
        }

        const start = (currentPage - 1) * itemsPerPage;
        const pageItems = list.slice(start, start + itemsPerPage);

        pageItems.forEach(p => {
            const aktif = isPegawaiAktif(p.status);
            const statusBadge = aktif ?
                `<span class="ent-badge fs--2 status-badge" style="background: rgba(16, 185, 129, 0.92); color: #ffffff;"><i class="bi bi-check-circle"></i>Aktif</span>` :
                `<span class="ent-badge fs--2 status-badge" style="background: rgba(100, 116, 139, 0.92); color: #ffffff;"><i class="bi bi-x-circle"></i>Tidak Aktif</span>`;

            const fotoUrl = normalizeFotoUrl(p.foto);
            const avatarContent = fotoUrl ?
                `<img src="${escapeHtml(fotoUrl)}" class="card-img-top" alt="${escapeHtml(p.nama || 'Foto Pegawai')}" onerror="window.handleAvatarError(this, false)">` :
                window.renderDefaultAvatarHtml(false);

            pegawait.innerHTML += `
                <div class="col-sm-6 col-md-4 col-lg-3">
                    <div class="card card-pegawai text-center h-100">
                        <div class="card-img-wrapper">
                            ${avatarContent}
                            ${statusBadge}
                        </div>
                        <div class="card-body d-flex flex-column p-3">
                            <div class="ent-mono fs--2 text-muted mb-1">${escapeHtml(p.code || '-')}</div>
                            <div class="fw-bold fs-1 mb-1">${escapeHtml(p.nama || '-')}</div>
                            <div class="text-primary fw-semibold fs--1 mb-1">${escapeHtml(p.jabatan || '-')}</div>
                            <span class="ent-badge fs--2 mb-2 align-self-center" style="background: rgba(79, 70, 229, 0.1); color: #6366f1; border: 1px solid rgba(79, 70, 229, 0.2);">
                                ${escapeHtml(p.divisi || '-')}
                            </span>
                            <div class="fs--2 text-muted mb-3">
                                <div><i class="bi bi-telephone me-1"></i>${escapeHtml(p.kontak || '-')}</div>
                                <div class="text-truncate">${escapeHtml(p.email || '-')}</div>
                            </div>
                            <div class="mt-auto pt-2" style="border-top: 1px solid var(--ent-grid-border);">
                                ${actionButtonsHtml(p.code)}
                            </div>
                        </div>
                    </div>
                </div>`;
        });

        renderPagination(list);
    }

    function renderTablePegawai(list) {
        if (list.length === 0) {
            tableBody.innerHTML = `<tr><td colspan="7" class="text-center py-5 text-muted">Tidak ada pegawai ditemukan.</td></tr>`;
            return;
        }

        tableBody.innerHTML = list.map((p, idx) => {
            const aktif = isPegawaiAktif(p.status);
            const badge = aktif ?
                `<span class="ent-badge fs--2" style="background: rgba(16, 185, 129, 0.15); color: #059669;"><i class="bi bi-check-circle"></i>Aktif</span>` :
                `<span class="ent-badge fs--2" style="background: rgba(100, 116, 139, 0.18); color: #475569;"><i class="bi bi-x-circle"></i>Tidak Aktif</span>`;

            const fotoUrl = normalizeFotoUrl(p.foto);
            const imgTag = fotoUrl ?
                `<img src="${escapeHtml(fotoUrl)}" class="table-avatar" alt="${escapeHtml(p.nama || 'Foto Pegawai')}" onerror="window.handleAvatarError(this, true)">` :
                window.renderDefaultAvatarHtml(true);

            return `
                <tr>
                    <td class="text-center ent-mono fs--1">${idx + 1}</td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            ${imgTag}
                            <div>
                                <div class="fw-bold fs--1">${escapeHtml(p.nama || '-')}</div>
                                <div class="ent-mono fs--2 text-muted">${escapeHtml(p.code || '-')}</div>
                            </div>
                        </div>
                    </td>
                    <td class="fs--1">${escapeHtml(p.jabatan || '-')}</td>
                    <td class="fs--1">${escapeHtml(p.divisi || '-')}</td>
                    <td class="fs--2">
                        <div>${escapeHtml(p.kontak || '-')}</div>
                        <div class="text-muted">${escapeHtml(p.email || '-')}</div>
                    </td>
                    <td class="text-center">${badge}</td>
                    <td>${actionButtonsHtml(p.code)}</td>
                </tr>`;
        }).join('');
    }

    function renderPagination(list) {
        const totalPages = Math.ceil(list.length / itemsPerPage);
        pagination.innerHTML = "";
        if (totalPages <= 1) return;

        const prevDisabled = currentPage === 1 ? "disabled" : "";
        const nextDisabled = currentPage === totalPages ? "disabled" : "";

        pagination.innerHTML += `<li class="page-item ${prevDisabled}"><a class="page-link" href="javascript:void(0)" onclick="changePage(${currentPage - 1})">Sebelumnya</a></li>`;
        for (let i = 1; i <= totalPages; i++) {
            const active = i === currentPage ? "active" : "";
            pagination.innerHTML += `<li class="page-item ${active}"><a class="page-link ent-mono" href="javascript:void(0)" onclick="changePage(${i})">${i}</a></li>`;
        }
        pagination.innerHTML += `<li class="page-item ${nextDisabled}"><a class="page-link" href="javascript:void(0)" onclick="changePage(${currentPage + 1})">Berikutnya</a></li>`;
    }

    function changePage(page) {
        const totalPages = Math.ceil(filteredPegawai.length / itemsPerPage);
        if (page < 1 || page > totalPages) return;
        currentPage = page;
        renderPegawai(filteredPegawai);
    }

    function filterPegawai() {
        const cari = searchInput.value.trim().toLowerCase();
        const jab = filterJabatan.value;
        const div = filterDivisi.value;
        const stat = filterStatus.value;

        filteredPegawai = dataPegawai.filter(p => {
            const hay = `${p.nama || ''} ${p.code || ''} ${p.email || ''} ${p.kontak || ''}`.toLowerCase();
            const matchCari = cari === "" || hay.includes(cari);
            const matchJabatan = jab === "" || p.jabatan === jab;
            const matchDivisi = div === "" || p.divisi_code === div || p.divisi === div;

            let matchStatus = true;
            if (stat !== "") {
                const aktif = isPegawaiAktif(p.status);
                matchStatus = (stat === 'Aktif' && aktif) || (stat === 'Tidak Aktif' && !aktif);
            }

            return matchCari && matchJabatan && matchDivisi && matchStatus;
        });

        currentPage = 1;
        renderPegawai(filteredPegawai);
    }

    searchInput.addEventListener("keyup", filterPegawai);
    filterJabatan.addEventListener("change", filterPegawai);
    filterDivisi.addEventListener("change", filterPegawai);
    filterStatus.addEventListener("change", filterPegawai);

    document.getElementById("btnResetFilter").addEventListener("click", () => {
        searchInput.value = "";
        filterJabatan.value = "";
        filterDivisi.value = "";
        filterStatus.value = "";
        filterPegawai();
    });

    document.getElementById("btnViewGrid").addEventListener("click", () => {
        viewMode = 'grid';
        document.getElementById("btnViewGrid").classList.add("active");
        document.getElementById("btnViewTable").classList.remove("active");
        document.getElementById("gridViewWrapper").classList.remove("d-none");
        document.getElementById("tableViewWrapper").classList.add("d-none");
        renderPegawai(filteredPegawai);
    });

    document.getElementById("btnViewTable").addEventListener("click", () => {
        viewMode = 'table';
        document.getElementById("btnViewTable").classList.add("active");
        document.getElementById("btnViewGrid").classList.remove("active");
        document.getElementById("tableViewWrapper").classList.remove("d-none");
        document.getElementById("gridViewWrapper").classList.add("d-none");
        renderPegawai(filteredPegawai);
    });

    loadDataPegawai();

    $(document).on("pegawaiDataUpdated", loadDataPegawai);

    const spinner = `<div class="text-center py-5"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>`;

    function loadModalContent(url, extraData = {}) {
        $('#menu-pegawai-xl').html(spinner);
        $.ajax({
                url: url,
                type: "POST",
                data: Object.assign({
                    "_token": csrfToken
                }, extraData),
                dataType: 'html'
            })
            .done(data => $('#menu-pegawai-xl').html(data))
            .fail(() => $('#menu-pegawai-xl').html('<div class="alert alert-danger m-3 fs--1">Gagal memuat konten form.</div>'));
    }

    $(document).on("click", "#button-add-data-pegawai", function(e) {
        e.preventDefault();
        loadModalContent(urlAddPegawai, {
            "code": "{{ Auth::user()->userid ?? '' }}"
        });
    });

    $(document).on("click", ".btn-update", function(e) {
        e.preventDefault();
        loadModalContent(urlUpdPegawai, {
            "code": $(this).data("code")
        });
    });

    $(document).on("click", ".btn-show-detail", function(e) {
        e.preventDefault();
        loadModalContent(urlDetPegawai, {
            "code": $(this).data("code")
        });
    });

    $(document).on("click", ".btn-create-login", function(e) {
        e.preventDefault();
        loadModalContent(urlLoginPegawai, {
            "code": $(this).data("code")
        });
    });
</script>
@endsection
