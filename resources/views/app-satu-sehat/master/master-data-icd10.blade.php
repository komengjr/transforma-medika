@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-solid-bg: #ffffff;
        --ent-solid-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-solid-bg: #0f172a;
        --ent-solid-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card>.card-header,
    .ent-card-header {
        background-color: rgba(79, 70, 229, 0.07) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        padding: 14px 18px;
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

    .code-chip {
        font-family: 'JetBrains Mono', monospace;
        background-color: rgba(79, 70, 229, 0.1);
        color: #4338ca;
        border: 1px solid rgba(79, 70, 229, 0.25);
        padding: 3px 9px;
        border-radius: 7px;
        font-weight: 700;
        font-size: 0.75rem;
        display: inline-block;
    }

    [data-bs-theme="dark"] .code-chip,
    .dark .code-chip {
        background-color: rgba(129, 140, 248, 0.16);
        color: #a5b4fc;
        border-color: rgba(129, 140, 248, 0.32);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.82rem;
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover {
        color: #ffffff;
        transform: translateY(-1px);
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        font-size: 0.82rem;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 12px;
        letter-spacing: 0.04em;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.06) !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        background-color: var(--bs-body-bg, var(--ent-solid-bg)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-modal-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }
</style>
@endsection

@section('content')
@php
$routeParams = ['akses' => $akses, 'id' => $code];
@endphp

<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-notes-medical text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-hospital-user me-1"></i> SATUSEHAT MASTER
                                </span>
                                <span class="code-chip" style="font-size: 0.7rem;">Tabel: {{ $table_name ?? 'medical_master_icd10' }}</span>
                            </div>
                            <h4 class="fw-bold mb-0 text-white" style="letter-spacing: -0.02em;">
                                Master Data ICD-10
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Daftarkan &amp; kelola kode diagnosis ICD-10 ke daftar sistem agar siap dikirim menyesuaikan standar SATUSEHAT.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end align-items-center gap-2">
                        <span class="ent-glass-pill px-3 py-2 small fw-semibold">
                            Aktif: <strong id="count-active-icd10">{{ $active_icd10 ?? 0 }}</strong> / <span id="count-total-icd10">{{ $total_icd10 ?? 0 }}</span>
                        </span>
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2" id="btn-tambah-icd10">
                            <i class="fas fa-plus me-1"></i> Daftarkan ICD-10
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4">
        <div class="row g-2 align-items-center">
            <div class="col-sm-6 col-md-4">
                <label class="form-label small fw-bold mb-1">Filter Status</label>
                <select id="filter_status_icd10" class="form-select form-select-sm">
                    <option value="">Semua Status</option>
                    <option value="active" selected>Aktif</option>
                    <option value="inactive">Nonaktif</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-5">
                <label class="form-label small fw-bold mb-1">Pencarian Cepat</label>
                <input type="text" id="filter_search_icd10" class="form-control form-control-sm" placeholder="Cari kode ICD-10 atau deskripsi...">
            </div>
            <div class="col-md-3 text-md-end align-self-end">
                <button type="button" class="btn btn-sm btn-outline-secondary ent-btn w-100 w-md-auto" id="btn-reload-icd10">
                    <i class="fas fa-sync-alt me-1"></i> Muat Ulang
                </button>
            </div>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive p-3">
            <table id="table-icd10" class="table table-custom align-middle w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 5%;">No</th>
                        <th style="width: 14%;">Kode ICD-10</th>
                        <th style="width: 34%;">Deskripsi Resmi (SATUSEHAT)</th>
                        <th style="width: 22%;">Keterangan / Bahasa ID</th>
                        <th style="width: 11%;">Kategori</th>
                        <th class="text-center" style="width: 14%;">Status &amp; Aksi</th>
                    </tr>
                </thead>
                <tbody></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Tambah / Edit ICD-10 -->
<div class="modal fade" id="modal-form-icd10" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="ent-modal-header py-3 px-4 d-flex justify-content-between align-items-center">
                <h5 class="modal-title fw-bold text-white mb-0" id="modal-icd10-title">
                    <i class="fas fa-notes-medical me-2 text-info"></i> Daftarkan Kode ICD-10
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Tutup"></button>
            </div>

            <form id="form-icd10" method="POST">
                @csrf
                <input type="hidden" name="id" id="icd10_id">

                <div class="modal-body p-4">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label for="icd10_code" class="form-label fw-bold small">Kode ICD-10 <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="icd10_code" name="code"
                                style="font-family: 'JetBrains Mono', monospace; text-transform: uppercase;"
                                placeholder="cth: J06.9 / E11.9" required>
                            <small class="text-muted">Otomatis dikapitalisasi sesuai format ICD-10.</small>
                        </div>

                        <div class="col-md-4">
                            <label for="icd10_category" class="form-label fw-bold small">Kategori / Kelompok</label>
                            <input type="text" class="form-control" id="icd10_category" name="category"
                                placeholder="cth: Rawat Jalan, IGD, Lab">
                        </div>

                        <div class="col-md-4 d-flex align-items-end">
                            <div class="form-check form-switch mb-2">
                                <input class="form-check-input" type="checkbox" role="switch" id="icd10_is_active" name="is_active" value="1" checked>
                                <label class="form-check-label fw-semibold small" for="icd10_is_active">Aktif di Sistem</label>
                            </div>
                        </div>

                        <div class="col-12">
                            <label for="icd10_display" class="form-label fw-bold small">Deskripsi Resmi ICD-10 (SATUSEHAT) <span class="text-danger">*</span></label>
                            <input type="text" class="form-control" id="icd10_display" name="display"
                                placeholder="cth: Acute upper respiratory infection, unspecified" required>
                        </div>

                        <div class="col-12">
                            <label for="icd10_display_id" class="form-label fw-bold small">Deskripsi Bahasa Indonesia / Catatan Internal</label>
                            <input type="text" class="form-control" id="icd10_display_id" name="display_id"
                                placeholder="cth: Infeksi saluran pernapasan atas akut (ISPA)">
                        </div>
                    </div>
                </div>

                <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--ent-grid-border);">
                    <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary px-4" id="btn-simpan-icd10">
                        <i class="fas fa-save me-1"></i> Simpan ke Sistem
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/swetalert.js') }}"></script>

<script>
    let icd10Dt;
    let modalIcd10Instance;

    const icd10Urls = {
        list: "{{ route('master_satu_sehat_icd10_list', $routeParams) }}",
        store: "{{ route('master_satu_sehat_icd10_store', $routeParams) }}",
        toggle: "{{ route('master_satu_sehat_icd10_toggle', $routeParams) }}",
        destroy: "{{ route('master_satu_sehat_icd10_destroy', $routeParams) }}"
    };

    function loadIcd10Table() {
        const statusFilter = $('#filter_status_icd10').val();

        $.ajax({
            url: icd10Urls.list,
            type: "GET",
            dataType: "json",
            data: {
                status: statusFilter
            },
            success: function(res) {
                const rows = res.data || [];
                icd10Dt.clear();

                let activeCount = 0;
                rows.forEach((r, idx) => {
                    if (Number(r.is_active) === 1) activeCount++;

                    const badgeHtml = Number(r.is_active) === 1 ?
                        `<span class="ent-badge mb-1" style="background: rgba(16,185,129,0.14); color:#059669; border:1px solid rgba(16,185,129,0.35);">Aktif</span>` :
                        `<span class="ent-badge mb-1" style="background: rgba(225,29,72,0.14); color:#e11d48; border:1px solid rgba(225,29,72,0.35);">Nonaktif</span>`;

                    const actionHtml = `
                        <div class="d-flex flex-column align-items-center gap-1">
                            ${badgeHtml}
                            <div class="btn-group btn-group-sm">
                                <button type="button" class="btn btn-outline-primary btn-edit-icd10"
                                    data-id="${r.id}"
                                    data-code="${encodeURIComponent(r.code)}"
                                    data-display="${encodeURIComponent(r.display)}"
                                    data-display_id="${encodeURIComponent(r.display_id)}"
                                    data-category="${encodeURIComponent(r.category)}"
                                    data-is_active="${r.is_active}"
                                    title="Edit"><i class="fas fa-edit"></i></button>
                                <button type="button" class="btn btn-outline-warning btn-toggle-icd10"
                                    data-id="${r.id}" title="Ubah Status"><i class="fas fa-power-off"></i></button>
                                <button type="button" class="btn btn-outline-danger btn-delete-icd10"
                                    data-id="${r.id}" data-code="${encodeURIComponent(r.code)}"
                                    title="Hapus"><i class="fas fa-trash"></i></button>
                            </div>
                        </div>
                    `;

                    icd10Dt.row.add([
                        `<div class="text-center fw-semibold">${idx + 1}</div>`,
                        `<span class="code-chip">${$('<div>').text(r.code || '-').html()}</span>`,
                        `<div class="fw-semibold">${$('<div>').text(r.display || '-').html()}</div>`,
                        `<div class="small">${$('<div>').text((r.display_id && r.display_id.trim() !== '') ? r.display_id : '-').html()}</div>`,
                        `<div class="small"><span class="badge bg-light text-dark border">${$('<div>').text((r.category && r.category.trim() !== '') ? r.category : '-').html()}</span></div>`,
                        actionHtml
                    ]);
                });

                icd10Dt.draw();
                $('#count-total-icd10').text(rows.length);
                $('#count-active-icd10').text(activeCount);
            }
        });
    }

    $(document).ready(function() {
        const modalEl = document.getElementById('modal-form-icd10');
        if (modalEl && window.bootstrap) {
            modalIcd10Instance = new bootstrap.Modal(modalEl);
        }

        icd10Dt = $('#table-icd10').DataTable({
            responsive: true,
            pageLength: 15,
            language: {
                search: "Cari:",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    next: "<i class='fas fa-angle-right'></i>",
                    previous: "<i class='fas fa-angle-left'></i>"
                }
            }
        });

        loadIcd10Table();

        $('#filter_status_icd10, #btn-reload-icd10').on('change click', function() {
            loadIcd10Table();
        });

        $('#filter_search_icd10').on('keyup', function() {
            icd10Dt.search(this.value).draw();
        });

        $('#btn-tambah-icd10').on('click', function() {
            $('#form-icd10')[0].reset();
            $('#icd10_id').val('');
            $('#icd10_is_active').prop('checked', true);
            $('#modal-icd10-title').html('<i class="fas fa-notes-medical me-2 text-info"></i> Daftarkan Kode ICD-10');
            if (modalIcd10Instance) modalIcd10Instance.show();
        });

        $(document).on('click', '.btn-edit-icd10', function() {
            const $b = $(this);
            $('#icd10_id').val($b.data('id'));
            $('#icd10_code').val(decodeURIComponent($b.data('code') || ''));
            $('#icd10_display').val(decodeURIComponent($b.data('display') || ''));
            $('#icd10_display_id').val(decodeURIComponent($b.data('display_id') || ''));
            $('#icd10_category').val(decodeURIComponent($b.data('category') || ''));
            $('#icd10_is_active').prop('checked', Number($b.data('is_active')) === 1);
            $('#modal-icd10-title').html('<i class="fas fa-edit me-2 text-info"></i> Edit Kode ICD-10');
            if (modalIcd10Instance) modalIcd10Instance.show();
        });

        $('#form-icd10').on('submit', function(e) {
            e.preventDefault();
            const $btn = $('#btn-simpan-icd10');
            const origHtml = $btn.html();
            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: icd10Urls.store,
                type: "POST",
                dataType: "json",
                data: $(this).serialize(),
                success: function(res) {
                    if (modalIcd10Instance) modalIcd10Instance.hide();
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    loadIcd10Table();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                        xhr.responseJSON.message :
                        'Gagal menyimpan data ICD-10.';
                    Swal.fire("Gagal", msg, "error");
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        $(document).on('click', '.btn-toggle-icd10', function() {
            const id = $(this).data('id');
            $.ajax({
                url: icd10Urls.toggle,
                type: "POST",
                dataType: "json",
                data: {
                    "_token": "{{ csrf_token() }}",
                    "id": id
                },
                success: function(res) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Status diperbarui',
                        showConfirmButton: false,
                        timer: 1500
                    });
                    loadIcd10Table();
                }
            });
        });

        $(document).on('click', '.btn-delete-icd10', function() {
            const id = $(this).data('id');
            const code = decodeURIComponent($(this).data('code') || '');

            Swal.fire({
                title: "Hapus Kode ICD-10?",
                text: `Kode "${code}" akan dihapus dari daftar sistem.`,
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#e11d48",
                cancelButtonColor: "#64748b",
                confirmButtonText: "Ya, Hapus",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: icd10Urls.destroy,
                        type: "POST",
                        dataType: "json",
                        data: {
                            "_token": "{{ csrf_token() }}",
                            "id": id
                        },
                        success: function(res) {
                            Swal.fire("Terhapus!", res.message || "Data dihapus.", "success");
                            loadIcd10Table();
                        }
                    });
                }
            });
        });
    });
</script>
@endsection
