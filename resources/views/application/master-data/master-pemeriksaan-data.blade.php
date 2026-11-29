@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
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
        --ent-surface-bg: #ffffff;
        --ent-surface-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface-bg: #0f172a;
        --ent-surface-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-surface-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-card > .card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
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

    .ent-btn-glass {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        color: #ffffff;
    }

    .ent-btn-glass:hover {
        background: rgba(255, 255, 255, 0.24);
        color: #ffffff;
    }

    .ent-btn-amber {
        background: rgba(217, 119, 6, 0.14);
        border: 1px solid rgba(217, 119, 6, 0.35);
        color: #b45309;
    }

    .ent-btn-amber:hover {
        background: #d97706;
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

    .ent-input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px;
        font-weight: 600;
        font-size: 0.84rem;
        background-color: var(--ent-surface-bg);
        color: var(--bs-body-color);
    }

    .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    /* Table Styling */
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

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    #example_wrapper > .row:first-child,
    #example_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #example_wrapper > .row:last-child,
    #example_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 14px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #example_wrapper .dataTables_filter input,
    #example_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--ent-surface-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #example_wrapper .dataTables_filter input:focus,
    #example_wrapper .dt-search input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    #example_wrapper .dataTables_length select,
    #example_wrapper .dt-length select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 8px !important;
        padding: 4px 28px 4px 10px !important;
        height: 34px !important;
        font-size: 0.82rem !important;
        background-color: var(--ent-surface-bg) !important;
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

    .ent-modal-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-surface-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
<!-- HEADER BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-7 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 56px; height: 56px;">
                            <img src="{{ asset('img/kategori.png') }}" alt="" width="34"
                                onerror="this.style.display='none'; this.nextElementSibling.style.display='inline-block';" />
                            <i class="fas fa-microscope fs-4 text-info" style="display: none;"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-stethoscope me-1"></i> MANAJEMEN MEDIS
                                </span>
                                <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">Katalog Layanan &amp; Tarif</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Master Pemeriksaan <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Layanan Medis</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-5 d-flex justify-content-lg-end align-items-center gap-2 flex-wrap">
                        <button class="btn btn-sm ent-btn ent-btn-glass px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-history" id="button-data-history">
                            <i class="fas fa-history me-1"></i> History
                        </button>
                        <button class="btn btn-sm ent-btn ent-btn-primary px-3 py-2" data-bs-toggle="modal" data-bs-target="#modal-pemeriksaan" id="button-add-data-pemeriksaan" data-code="{{ $code }}">
                            <i class="fas fa-plus me-1"></i> Tambah Data
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER DATA CARD -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4">
        <div class="row align-items-end g-3">
            <div class="col-md-5">
                <label class="form-label fw-bold small mb-1">
                    <i class="fas fa-filter me-1 text-primary"></i> Filter Tipe Layanan
                </label>
                <select id="filter-tipe" class="form-select ent-input">
                    <option value="">-- Semua Tipe Layanan --</option>
                    @foreach($tipe_layanan as $tl)
                    <option value="{{ $tl->nama_tipe }}">{{ strtoupper($tl->nama_tipe) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small mb-1">
                    <i class="fas fa-box-open me-1 text-primary"></i> Jenis Pemeriksaan
                </label>
                <select id="filter-jenis" class="form-select ent-input">
                    <option value="">-- Semua Jenis --</option>
                    <option value="PAKET">Khusus Paket</option>
                    <option value="SATUAN">Satuan (Non-Paket)</option>
                </select>
            </div>
            <div class="col-md-3">
                <button type="button" class="btn ent-btn btn-outline-secondary w-100 py-2" id="btn-reset-filter" style="border-color: var(--ent-grid-border);">
                    <i class="fas fa-sync-alt me-1"></i> Reset Filter
                </button>
            </div>
        </div>
    </div>
</div>

<!-- CONTAINER TABEL -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold d-flex align-items-center" style="font-size: 0.96rem;">
            <i class="fas fa-microscope me-2 text-primary"></i> Data Layanan Pemeriksaan
        </h5>
        <span class="ent-badge" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.3); color: #4338ca;">
            Total: {{ count($data) }} Item
        </span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive mb-3">
            <table id="example" class="table table-custom align-middle nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th>Kode</th>
                        <th>Tipe Layanan</th>
                        <th class="text-center">Jenis</th>
                        <th>Nama Pemeriksaan</th>
                        <th class="text-end">Tarif Dasar</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @php $no = 1; @endphp
                    @foreach ($data as $item)
                    <tr>
                        <td class="text-center font-mono-code">{{ $no++ }}</td>
                        <td>
                            <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.1); border: 1px solid rgba(79, 70, 229, 0.28); color: #4338ca;">
                                {{ $item->kode_layanan }}
                            </span>
                        </td>
                        <td class="text-uppercase fw-semibold">{{ $item->nama_tipe }}</td>
                        <td class="text-center">
                            @if($item->is_paket)
                            <span class="ent-badge" style="background: rgba(147, 51, 234, 0.12); border: 1px solid rgba(147, 51, 234, 0.32); color: #7e22ce;">
                                <i class="fas fa-cubes me-1"></i> PAKET
                            </span>
                            @else
                            <span class="ent-badge" style="background: rgba(2, 132, 199, 0.12); border: 1px solid rgba(2, 132, 199, 0.32); color: #0369a1;">
                                SATUAN
                            </span>
                            @endif
                        </td>
                        <td class="text-uppercase fw-bold">{{ $item->nama_layanan }}</td>
                        <td class="text-end font-mono-code fw-bold text-success">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </td>
                        <td class="text-center">
                            @if($item->is_active)
                            <span class="ent-badge" style="background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;">
                                <i class="fas fa-check-circle me-1"></i> AKTIF
                            </span>
                            @else
                            <span class="ent-badge" style="background: rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.32); color: #be123c;">
                                <i class="fas fa-times-circle me-1"></i> NON-AKTIF
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button class="btn btn-sm ent-btn ent-btn-amber px-3 py-1.5" id="button-edit-pemeriksaan" data-code="{{ $item->kode_layanan }}" data-bs-toggle="modal" data-bs-target="#modal-pemeriksaan">
                                <i class="far fa-edit me-1"></i> Edit
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH/EDIT PEMERIKSAAN -->
<div class="modal fade" id="modal-pemeriksaan" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ent-modal-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <!-- <button type="button" class="btn-close btn btn-sm btn-circle d-flex flex-center" data-bs-dismiss="modal" aria-label="Close"></button> -->
            </div>
            <!-- Konten modal akan diload via AJAX di dalam div ini -->
            <div id="menu-pemeriksaan"></div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>

<script>
    $(document).ready(function() {
        // --- 1. INIT DATATABLES ---
        var table = $('#example').DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode, nama pemeriksaan...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ pemeriksaan",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-chevron-right'></i>",
                    previous: "<i class='fas fa-chevron-left'></i>"
                }
            }
        });

        // --- 2. LOGIKA CUSTOM FILTER DATATABLES ---
        $.fn.dataTable.ext.search.push(
            function(settings, data, dataIndex) {
                var filterTipe = $('#filter-tipe').val().toUpperCase();
                var filterJenis = $('#filter-jenis').val().toUpperCase();

                var rowTipe = data[2].toUpperCase();
                var rowJenis = data[3].toUpperCase();

                if (filterTipe && rowTipe.indexOf(filterTipe) === -1) {
                    return false;
                }

                if (filterJenis && rowJenis.indexOf(filterJenis) === -1) {
                    return false;
                }

                return true;
            }
        );

        $('#filter-tipe, #filter-jenis').on('change', function() {
            table.draw();
        });

        $('#btn-reset-filter').on('click', function() {
            $('#filter-tipe').val('');
            $('#filter-jenis').val('');
            table.draw();
        });

        // --- 3. AJAX LOAD MODAL TAMBAH ---
        $(document).on("click", "#button-add-data-pemeriksaan", function(e) {
            e.preventDefault();
            var code = $(this).data("code");
            $('#menu-pemeriksaan').html(
                '<div class="text-center p-5"><div class="spinner-border text-primary" style="width: 2.5rem; height: 2.5rem;" role="status"></div><p class="mt-3 fw-semibold small text-secondary">Memuat form...</p></div>'
            );
            $.ajax({
                url: "{{ route('master_pemeriksaan_data_add') }}",
                type: "POST",
                cache: false,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "code": code
                },
                dataType: 'html',
            }).done(function(data) {
                $('#menu-pemeriksaan').html(data);
            }).fail(function() {
                $('#menu-pemeriksaan').html('<div class="alert alert-danger m-4 fw-semibold">Gagal memuat data dari server.</div>');
            });
        });

        // --- 4. AJAX LOAD MODAL EDIT ---
        $(document).on("click", "#button-edit-pemeriksaan", function(e) {
            e.preventDefault();
            var code = $(this).data("code");
            $('#menu-pemeriksaan').html(
                '<div class="text-center p-5"><div class="spinner-border text-primary" style="width: 2.5rem; height: 2.5rem;" role="status"></div><p class="mt-3 fw-semibold small text-secondary">Memuat data...</p></div>'
            );
            $.ajax({
                url: "{{ route('master_pemeriksaan_update') }}",
                type: "POST",
                cache: false,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "code": code
                },
                dataType: 'html',
            }).done(function(data) {
                $('#menu-pemeriksaan').html(data);
            }).fail(function() {
                $('#menu-pemeriksaan').html('<div class="alert alert-danger m-4 fw-semibold">Gagal memuat data dari server.</div>');
            });
        });

        // --- 5. AJAX SUBMIT FORM TAMBAH (TANPA REFRESH) ---
        $(document).on('submit', '#form-add-pemeriksaan', function(e) {
            e.preventDefault();

            var form = $(this);
            var btnSave = $('#btn-save-pemeriksaan');
            var originalText = btnSave.html();

            btnSave.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Menyimpan...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        $('#modal-pemeriksaan').modal('hide');

                        var formattedHarga = new Intl.NumberFormat('id-ID').format(res.data.harga);
                        var badgeJenis = res.data.is_paket == 1 ?
                            `<span class="ent-badge" style="background: rgba(147, 51, 234, 0.12); border: 1px solid rgba(147, 51, 234, 0.32); color: #7e22ce;"><i class="fas fa-cubes me-1"></i> PAKET</span>` :
                            `<span class="ent-badge" style="background: rgba(2, 132, 199, 0.12); border: 1px solid rgba(2, 132, 199, 0.32); color: #0369a1;">SATUAN</span>`;

                        var newRow = [
                            '<div class="text-center"><i class="fas fa-star text-warning"></i></div>',
                            `<span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.1); border: 1px solid rgba(79, 70, 229, 0.28); color: #4338ca;">${res.data.kode_layanan}</span>`,
                            `<span class="text-uppercase fw-semibold">${res.data.nama_tipe}</span>`,
                            `<div class="text-center">${badgeJenis}</div>`,
                            `<span class="text-uppercase fw-bold">${res.data.nama_layanan}</span>`,
                            `<div class="text-end font-mono-code fw-bold text-success">Rp ${formattedHarga}</div>`,
                            `<div class="text-center"><span class="ent-badge" style="background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;"><i class="fas fa-check-circle me-1"></i> AKTIF</span></div>`,
                            `<div class="text-center"><button class="btn btn-sm ent-btn ent-btn-amber px-3 py-1.5" id="button-edit-pemeriksaan" data-code="${res.data.kode_layanan}" data-bs-toggle="modal" data-bs-target="#modal-pemeriksaan"><i class="far fa-edit me-1"></i> Edit</button></div>`
                        ];

                        table.row.add(newRow).draw(false);

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            alert('Berhasil: ' + res.message);
                        }
                    }
                },
                error: function(xhr) {
                    btnSave.prop('disabled', false).html(originalText);

                    var errorMsg = 'Terjadi Kesalahan pada Server.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }
                    alert('Gagal: ' + errorMsg);
                }
            });
        });

        // --- 6. AJAX SUBMIT FORM UPDATE ---
        $(document).on('submit', '#form-update-pemeriksaan', function(e) {
            e.preventDefault();

            var form = $(this);
            var btnSave = form.find('button[type="submit"]');
            var originalText = btnSave.html();

            btnSave.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Memproses...');

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: form.serialize(),
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        $('#modal-pemeriksaan').modal('hide');

                        if (typeof Swal !== 'undefined') {
                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil',
                                text: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });
                        } else {
                            alert('Berhasil: ' + res.message);
                        }

                        if (typeof table !== 'undefined') {
                            var formattedHarga = new Intl.NumberFormat('id-ID').format(res.data.harga);
                            var badgeJenis = res.data.is_paket == 1 ?
                                `<span class="ent-badge" style="background: rgba(147, 51, 234, 0.12); border: 1px solid rgba(147, 51, 234, 0.32); color: #7e22ce;"><i class="fas fa-cubes me-1"></i> PAKET</span>` :
                                `<span class="ent-badge" style="background: rgba(2, 132, 199, 0.12); border: 1px solid rgba(2, 132, 199, 0.32); color: #0369a1;">SATUAN</span>`;
                            var badgeStatus = res.data.is_active == 1 ?
                                `<span class="ent-badge" style="background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;"><i class="fas fa-check-circle me-1"></i> AKTIF</span>` :
                                `<span class="ent-badge" style="background: rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.32); color: #be123c;"><i class="fas fa-times-circle me-1"></i> NON-AKTIF</span>`;

                            table.rows().every(function(rowIdx) {
                                var rowData = this.data();
                                if (rowData[1].includes(res.data.kode_layanan)) {
                                    rowData[2] = `<span class="text-uppercase fw-semibold">${res.data.nama_tipe}</span>`;
                                    rowData[3] = `<div class="text-center">${badgeJenis}</div>`;
                                    rowData[4] = `<span class="text-uppercase fw-bold">${res.data.nama_layanan}</span>`;
                                    rowData[5] = `<div class="text-end font-mono-code fw-bold text-success">Rp ${formattedHarga}</div>`;
                                    rowData[6] = `<div class="text-center">${badgeStatus}</div>`;

                                    table.row(rowIdx).data(rowData).invalidate();
                                }
                            });

                            table.draw(false);
                        }
                    }
                },
                error: function(xhr) {
                    btnSave.prop('disabled', false).html(originalText);

                    var errorMsg = 'Terjadi Kesalahan pada Server.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    alert('Gagal: ' + errorMsg);
                }
            });
        });

        // --- 7. AJAX SUBMIT IMPORT EXCEL (TANPA REFRESH) ---
        $(document).on('submit', '#form-import-pemeriksaan', function(e) {
            e.preventDefault();

            var form = $(this);
            var btnSave = form.find('button[type="submit"]');
            var originalText = btnSave.html();

            btnSave.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-2"></i> Mengupload...');

            var formData = new FormData(this);

            $.ajax({
                url: form.attr('action'),
                type: 'POST',
                data: formData,
                contentType: false,
                processData: false,
                dataType: 'json',
                success: function(res) {
                    if (res.status === 'success') {
                        $('#modal-pemeriksaan').modal('hide');
                        alert('Berhasil: ' + res.message);
                        location.reload();
                    }
                },
                error: function(xhr) {
                    btnSave.prop('disabled', false).html(originalText);

                    var errorMsg = 'Gagal mengupload file.';
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errorMsg = xhr.responseJSON.message;
                    }

                    alert('Error: ' + errorMsg);
                }
            });
        });
    });
</script>
@endsection
