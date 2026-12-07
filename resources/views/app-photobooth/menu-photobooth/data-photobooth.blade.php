@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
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
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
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

    .ent-stat-box {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        padding: 10px 16px;
        min-width: 112px;
        text-align: center;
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
        overflow-x: hidden !important;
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

    #masterPhotoboothTable_wrapper > .row:first-child,
    #modalResultsTable_wrapper > .row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #masterPhotoboothTable_wrapper > .row:last-child,
    #modalResultsTable_wrapper > .row:last-child {
        padding: 12px 18px 16px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    .page-item.active .page-link {
        background-color: var(--ent-indigo) !important;
        border-color: var(--ent-indigo) !important;
        color: #ffffff !important;
        border-radius: 8px;
    }

    .page-link {
        color: var(--bs-body-color);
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
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
<!-- 1. BANNER HEADER & STATISTIK -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                    <div class="d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 60px; height: 60px;">
                            <i class="fas fa-camera-retro fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-database me-1"></i> PHOTOBOOTH REPOSITORY
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Monitoring &amp; Arsip Hasil Foto</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master <span class="fw-normal" style="color: #cbd5e1;">Data Photobooth</span>
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">Kelola lokasi photobooth, konfigurasi frame, dan pantau hasil pemotretan pengguna.</p>
                        </div>
                    </div>

                    <div class="d-flex gap-2 flex-wrap">
                        <div class="ent-stat-box">
                            <div class="fs-5 fw-bold font-mono-code text-white">{{ $photobooths->count() }}</div>
                            <div style="font-size: 0.7rem; color: #cbd5e1;">Total Photobooth</div>
                        </div>
                        <div class="ent-stat-box">
                            <div class="fs-5 fw-bold font-mono-code text-info">{{ $photobooths->where('is_active', true)->count() }}</div>
                            <div style="font-size: 0.7rem; color: #cbd5e1;">Status Aktif</div>
                        </div>
                        <div class="ent-stat-box">
                            <div class="fs-5 fw-bold font-mono-code text-warning">{{ $photobooths->sum('results_count') }}</div>
                            <div style="font-size: 0.7rem; color: #cbd5e1;">Total Foto Result</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. TABEL MASTER PHOTOBOOTH -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Photobooth &amp; Lampiran Hasil</h6>
        </div>
        <div class="text-muted small">
            <i class="fas fa-info-circle me-1 text-primary"></i> Klik <strong>Lampiran Data</strong> untuk melihat hasil foto per organisasi
        </div>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table id="masterPhotoboothTable" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>Kode Org</th>
                        <th>Nama Organisasi</th>
                        <th>Logo &amp; BG</th>
                        <th class="text-center">Daftar Frame</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($photobooths as $index => $item)
                    <tr>
                        <td class="text-center font-mono-code fw-semibold">{{ $index + 1 }}</td>
                        <td><span class="badge bg-dark font-mono-code">{{ $item->org_code }}</span></td>
                        <td class="fw-bold text-primary">{{ $item->org_name }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                @if($item->logo_path)
                                <img src="{{ route('photobooth.file', ['path' => $item->logo_path]) }}"
                                    title="Logo"
                                    alt="Logo {{ $item->org_name }}"
                                    class="rounded border"
                                    style="height: 36px; width: 36px; object-fit: contain;"
                                    onerror="this.onerror=null; this.src='https://via.placeholder.com/36?text=Logo';">
                                @else
                                <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle">No Logo</span>
                                @endif

                                @if($item->bg_path)
                                <img src="{{ route('photobooth.file', ['path' => $item->bg_path]) }}"
                                    title="Background"
                                    alt="Background {{ $item->org_name }}"
                                    class="rounded border"
                                    style="height: 36px; width: 36px; object-fit: cover;"
                                    onerror="this.onerror=null; this.src='https://via.placeholder.com/36?text=BG';">
                                @endif
                            </div>
                        </td>
                        <td class="text-center">
                            <span class="badge rounded-pill bg-info-subtle text-info border border-info-subtle">
                                <i class="fas fa-layer-group me-1"></i>{{ $item->frames->count() }} Frame
                            </span>
                        </td>
                        <td class="text-center">
                            @if($item->is_active)
                            <span class="badge rounded-pill bg-success-subtle text-success border border-success-subtle">Aktif</span>
                            @else
                            <span class="badge rounded-pill bg-danger-subtle text-danger border border-danger-subtle">Non-Aktif</span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button"
                                class="btn btn-sm ent-btn ent-btn-primary px-3"
                                onclick="openDetailModal('{{ $item->org_code }}')">
                                <i class="fas fa-images me-1"></i> Lampiran Data ({{ $item->results_count }})
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL DETAIL LAMPIRAN HASIL PHOTOBOOTH -->
<div class="modal fade" id="modalDetailResults" tabindex="-1" aria-labelledby="modalDetailLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <div>
                    <h6 class="modal-title fw-bold mb-0" id="modalDetailLabel">
                        <i class="fas fa-images me-2 text-info"></i>Lampiran Data Hasil Photobooth
                    </h6>
                    <small id="modalSubTitle" style="color: #cbd5e1;"></small>
                </div>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-md-4 ent-body-surface">
                <div class="ent-table-wrap">
                    <table id="modalResultsTable" class="table table-custom align-middle mb-0 w-100">
                        <thead>
                            <tr>
                                <th class="text-center">No</th>
                                <th>Kode Unik</th>
                                <th>Nama User</th>
                                <th>Kontak</th>
                                <th>Foto Strip (Merged)</th>
                                <th>Foto Satuan (Single)</th>
                                <th>Waktu Ambil</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="modalTableBody">
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="modal-footer px-4 py-3">
                <button type="button" class="btn btn-outline-secondary ent-btn px-4" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<script>
    let resultsDataTable = null;

    $(document).ready(function() {
        $('#masterPhotoboothTable').DataTable({
            autoWidth: false,
            language: {
                search: "Cari Data:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data",
                zeroRecords: "Data tidak ditemukan",
                paginate: {
                    previous: "<i class='fas fa-chevron-left'></i>",
                    next: "<i class='fas fa-chevron-right'></i>"
                }
            },
            pageLength: 10,
            order: [
                [0, 'asc']
            ]
        });
    });

    function openDetailModal(orgCode) {
        const modalElement = document.getElementById('modalDetailResults');
        const modal = new bootstrap.Modal(modalElement);
        const subTitle = document.getElementById('modalSubTitle');

        if (resultsDataTable) {
            resultsDataTable.destroy();
            resultsDataTable = null;
        }

        $('#modalTableBody').html(`
            <tr>
                <td colspan="8" class="text-center py-4 text-muted">
                    <div class="spinner-border spinner-border-sm text-primary me-2" role="status"></div> Memuat data...
                </td>
            </tr>
        `);

        subTitle.innerText = 'Memuat data...';
        modal.show();

        fetch(`/photobooth/${orgCode}/results-json`)
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    subTitle.innerText = `Organisasi: ${data.photobooth.org_name} (Kode: ${data.photobooth.org_code})`;

                    let rowsHtml = '';
                    if (data.results.length > 0) {
                        data.results.forEach((res, index) => {
                            let singleImagesHtml = '-';
                            if (res.single_images && Array.isArray(res.single_images)) {
                                singleImagesHtml = '<div class="d-flex gap-1 flex-wrap" style="max-width: 180px;">';
                                res.single_images.forEach(img => {
                                    let imgFileName = img.split('/').pop();
                                    singleImagesHtml += `
                                        <a href="/photobooth-file/${imgFileName}" target="_blank">
                                            <img src="/photobooth-file/${imgFileName}" class="rounded border" style="height: 36px; width: 36px; object-fit: cover;">
                                        </a>
                                    `;
                                });
                                singleImagesHtml += '</div>';
                            }

                            const dateObj = new Date(res.created_at);
                            const formattedDate = dateObj.toLocaleString('id-ID', {
                                day: '2-digit',
                                month: 'short',
                                year: 'numeric',
                                hour: '2-digit',
                                minute: '2-digit'
                            });

                            const resultUrl = `${window.location.origin}/photobooth/result/${res.code}`;
                            const mergedFileName = res.image_path ? res.image_path.split('/').pop() : '';

                            rowsHtml += `
                                <tr>
                                    <td class="text-center font-mono-code">${index + 1}</td>
                                    <td><span class="badge bg-dark font-mono-code">${escapeHtml(res.code)}</span></td>
                                    <td class="fw-bold">${escapeHtml(res.name)}</td>
                                    <td>
                                        <div class="small text-muted"><i class="fas fa-phone me-1"></i>${escapeHtml(res.phone)}</div>
                                        <div class="small text-muted"><i class="fas fa-envelope me-1"></i>${escapeHtml(res.email)}</div>
                                    </td>
                                    <td>
                                        ${res.image_path ? `
                                            <a href="/photobooth-file/${mergedFileName}" target="_blank">
                                                <img src="/photobooth-file/${mergedFileName}" class="rounded border" style="height: 58px; max-width: 90px; object-fit: contain;">
                                            </a>
                                        ` : '-'}
                                    </td>
                                    <td>${singleImagesHtml}</td>
                                    <td><small class="text-muted font-mono-code">${formattedDate}</small></td>
                                    <td class="text-center">
                                        <button type="button"
                                                class="btn btn-sm btn-outline-primary rounded-pill px-3"
                                                onclick="copyToClipboard('${resultUrl}', this)"
                                                title="Copy Link Result">
                                            <i class="fas fa-copy me-1"></i> Copy Link
                                        </button>
                                    </td>
                                </tr>
                            `;
                        });
                    }

                    $('#modalTableBody').html(rowsHtml);

                    resultsDataTable = $('#modalResultsTable').DataTable({
                        autoWidth: false,
                        language: {
                            search: "Cari Nama / Email / Kode:",
                            lengthMenu: "Tampilkan _MENU_ data",
                            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ foto",
                            zeroRecords: "Data hasil foto tidak ditemukan",
                            paginate: {
                                previous: "<i class='fa-solid fa-chevron-left'></i>",
                                next: "<i class='fa-solid fa-chevron-right'></i>"
                            }
                        },
                        pageLength: 5,
                        destroy: true
                    });
                }
            })
            .catch(() => {
                $('#modalTableBody').html(`
                    <tr>
                        <td colspan="8" class="text-center py-4 text-danger">Gagal memuat data lampiran.</td>
                    </tr>
                `);
            });
    }

    function copyToClipboard(text, btnElement) {
        navigator.clipboard.writeText(text).then(() => {
            const originalHtml = btnElement.innerHTML;

            btnElement.classList.remove('btn-outline-primary');
            btnElement.classList.add('btn-success', 'text-white');
            btnElement.innerHTML = `<i class="fas fa-check me-1"></i> Tersalin!`;

            setTimeout(() => {
                btnElement.classList.remove('btn-success', 'text-white');
                btnElement.classList.add('btn-outline-primary');
                btnElement.innerHTML = originalHtml;
            }, 2000);
        }).catch(err => {
            alert('Gagal menyalin link: ' + err);
        });
    }

    function escapeHtml(text) {
        if (!text) return '';
        return String(text).replace(/&/g, "&amp;").replace(/</g, "&lt;").replace(/>/g, "&gt;").replace(/"/g, "&quot;").replace(/'/g, "&#039;");
    }
</script>
@endsection
