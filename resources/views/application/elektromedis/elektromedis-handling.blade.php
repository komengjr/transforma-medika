@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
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

    .ent-card>.card-header {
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

    .form-control,
    .form-select {
        border-color: var(--ent-grid-border);
        border-radius: 10px;
        font-size: 0.84rem;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.15);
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

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    #tableHandling_wrapper>.row:first-child,
    #tableHandling_wrapper .dt-layout-row:first-child {
        padding: 14px 18px 10px 18px;
        margin: 0 !important;
    }

    #tableHandling_wrapper>.row:last-child,
    #tableHandling_wrapper .dt-layout-row:last-child {
        padding: 12px 18px 14px 18px;
        margin: 0 !important;
        border-top: 1px solid var(--ent-grid-border);
    }

    #tableHandling_wrapper .dataTables_filter input,
    #tableHandling_wrapper .dt-search input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        padding: 6px 12px !important;
        font-size: 0.82rem !important;
        height: 36px !important;
        background-color: var(--ent-surface-bg) !important;
        color: var(--bs-body-color) !important;
    }

    #tableHandling_wrapper .dataTables_length select,
    #tableHandling_wrapper .dt-length select {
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
                            <i class="fas fa-stethoscope fs-4 text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-heartbeat me-1"></i> ELEKTROMEDIS
                                </span>
                                <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">Handling Proses Pemeriksaan</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                {{ env('APP_LABEL') }} <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Pemeriksaan Elektromedis</span>
                            </h4>
                            <small class="d-block mt-1" style="color: #cbd5e1;">
                                Pilih rentang tanggal dan jenis pemeriksaan terlebih dahulu untuk menampilkan data antrean.
                            </small>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0 font-mono-code" style="font-size: 0.82rem; color: #ffffff;">
                                <i class="fas fa-notes-medical me-2 text-info"></i> HANDLING ELEKTROMEDIS
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
    <i class="fas fa-check-circle me-1"></i> {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- Card Filter Option -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4">
        <h5 class="mb-0 fw-bold d-flex align-items-center" style="font-size: 0.96rem;">
            <i class="fas fa-filter me-2 text-primary"></i> Filter Data Pemeriksaan
        </h5>
    </div>
    <div class="card-body p-3 p-md-4">
        <form action="{{ route('menu_elektromedis_handling', [$akses, $code]) }}" method="GET">
            <div class="row align-items-end g-3">
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Dari Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control font-mono-code" value="{{ $startDate ?? date('Y-m-d') }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-bold small">Sampai Tanggal <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control font-mono-code" value="{{ $endDate ?? date('Y-m-d') }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-bold small">Pilih Pemeriksaan <span class="text-danger">*</span></label>
                    <select name="examination_type" class="form-select" required>
                        <option value="">-- Pilih Jenis Pemeriksaan --</option>
                        <option value="ALL" {{ (isset($selectedExam) && $selectedExam == 'ALL') ? 'selected' : '' }}>-- Tampilkan Semua Jenis Pemeriksaan --</option>
                        @foreach($examinationTypes as $key => $label)
                        <option value="{{ $key }}" {{ (isset($selectedExam) && $selectedExam == $key) ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                        <i class="fas fa-search me-1"></i> Tampilkan
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Tampilkan Tabel Data Hanya Jika Filter Sudah Dijalankan -->
@if(isset($registrations))
<div class="ent-card">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold d-flex align-items-center" style="font-size: 0.96rem;">
            <i class="fas fa-list me-2 text-primary"></i> Data Antrean Pemeriksaan
            @if($selectedExam)
            <span class="ent-badge ms-2" style="background: rgba(2, 132, 199, 0.14); border: 1px solid rgba(2, 132, 199, 0.35); color: #0369a1;">
                Filter: {{ $selectedExam == 'ALL' ? 'Semua Pemeriksaan' : $selectedExam }}
            </span>
            @endif
        </h5>
    </div>
    <div class="card-body p-0">
        @if($registrations->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="fas fa-info-circle fa-2x mb-2 opacity-75"></i>
            <p class="mb-0 fw-semibold small">Tidak ada data pendaftaran ditemukan pada rentang tanggal dan jenis pemeriksaan tersebut.</p>
        </div>
        @else
        <div class="table-responsive">
            <table id="tableHandling" class="table table-custom dt-responsive nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-center">No</th>
                        <th>No. Reg</th>
                        <th>No. RM</th>
                        <th>Nama Pasien</th>
                        <th>Unit Asal</th>
                        <th class="text-center">Pemeriksaan</th>
                        <th>Jadwal</th>
                        <th class="text-center">Status</th>
                        <th class="text-center">Aksi Handling</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($registrations as $index => $row)
                    <tr>
                        <td class="text-center font-mono-code">{{ $index + 1 }}</td>
                        <td><span class="fw-bold font-mono-code text-primary">{{ $row->registration_number }}</span></td>
                        <td class="font-mono-code">{{ $row->medical_record_number }}</td>
                        <td class="fw-semibold">{{ $row->patient_name }}</td>
                        <td>{{ $row->origin_unit }}</td>
                        <td class="text-center">
                            <span class="ent-badge" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.3); color: #4338ca;">
                                {{ $row->examination_type }}
                            </span>
                        </td>
                        <td class="font-mono-code">{{ date('d/m/Y H:i', strtotime($row->scheduled_at)) }}</td>
                        <td class="text-center">
                            <span class="ent-badge" style="background: rgba(217, 119, 6, 0.14); border: 1px solid rgba(217, 119, 6, 0.35); color: #b45309;">
                                {{ $row->status }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($row->examination_type == 'ECG')
                            <button type="button" class="btn btn-sm ent-btn ent-btn-primary btn-open-ecg-modal px-3 py-1.5"
                                data-reg-number="{{ $row->registration_number }}"
                                data-patient-name="{{ $row->patient_name }}"
                                data-rm="{{ $row->medical_record_number }}">
                                <i class="fas fa-notes-medical me-1"></i> Form ECG
                            </button>
                            @else
                            <button type="button" class="btn btn-sm btn-secondary ent-btn px-3 py-1.5" disabled>
                                <i class="fas fa-clock me-1"></i> Segera Hadir
                            </button>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @endif
    </div>
</div>
@endif

@endsection

@section('base.js')
<!-- Modal Form Pemeriksaan ECG -->
<div class="modal fade" id="ecgModal" tabindex="-1" aria-labelledby="ecgModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-fullscreen modal-dialog-scrollable">
        <div class="modal-content border-0">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h5 class="modal-title fw-bold text-white mb-0" id="ecgModalLabel">
                    <i class="fas fa-heartbeat text-info me-2"></i> Form Pemeriksaan ECG
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body" id="ecgModalBody">
                <div class="text-center py-5">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                    <p class="text-muted mt-2">Memuat data pasien...</p>
                </div>
            </div>
        </div>
    </div>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>

<script>
    $(document).ready(function() {
        if ($('#tableHandling').length) {
            if ($.fn.DataTable.isDataTable('#tableHandling')) {
                $('#tableHandling').DataTable().destroy();
            }

            $('#tableHandling').DataTable({
                responsive: true,
                language: {
                    processing: "Sedang memproses...",
                    search: "_INPUT_",
                    searchPlaceholder: "Cari no. reg, RM, pasien...",
                    lengthMenu: "Tampilkan _MENU_ entri",
                    info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ entri",
                    infoEmpty: "Menampilkan 0 sampai 0 dari 0 entri",
                    infoFiltered: "(disaring dari _MAX_ entri keseluruhan)",
                    loadingRecords: "Sedang memuat...",
                    zeroRecords: "Tidak ditemukan data yang sesuai",
                    emptyTable: "Tidak ada data yang tersedia pada tabel ini",
                    paginate: {
                        first: "Pertama",
                        previous: "<i class='fas fa-chevron-left'></i>",
                        next: "<i class='fas fa-chevron-right'></i>",
                        last: "Terakhir"
                    },
                    aria: {
                        sortAscending: ": aktifkan untuk mengurutkan kolom ke atas",
                        sortDescending: ": aktifkan untuk mengurutkan kolom ke bawah"
                    }
                }
            });
        }
    });
</script>
<script>
    $(document).on('click', '.btn-open-ecg-modal', function() {
        var regNumber = $(this).data('reg-number');

        $('#ecgModal').modal('show');

        $('#ecgModalBody').html(`
            <div class="text-center py-5">
                <div class="spinner-border text-primary" role="status">
                    <span class="visually-hidden">Loading...</span>
                </div>
                <p class="text-muted mt-2">Memuat form pemeriksaan...</p>
            </div>
        `);

        $.get('/elektromedis/ecg-form/' + regNumber, function(htmlContent) {
            $('#ecgModalBody').html(htmlContent);
        }).fail(function() {
            $('#ecgModalBody').html('<div class="alert alert-danger m-3">Gagal memuat data pemeriksaan pasien.</div>');
        });
    });

    $(document).on('submit', '#formEcgModal', function(e) {
        e.preventDefault();

        var $form = $(this);
        var url = $form.attr('action');
        var formData = $form.serialize();
        var $submitBtn = $form.find('button[type="submit"]');
        var originalBtnText = $submitBtn.html();

        $submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

        $.ajax({
            url: url,
            type: 'POST',
            data: formData,
            success: function(response) {
                $('#ecgModal').modal('hide');

                if (typeof Swal !== 'undefined') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: response.message || 'Data pemeriksaan ECG berhasil disimpan.',
                        timer: 2000,
                        showConfirmButton: false
                    });
                } else {
                    alert('Data pemeriksaan ECG berhasil disimpan.');
                }
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).html(originalBtnText);

                if (xhr.status === 422) {
                    let errors = xhr.responseJSON.errors;
                    let errorString = '';
                    $.each(errors, function(key, value) {
                        errorString += value[0] + '\n';
                    });
                    alert('Validasi Gagal:\n' + errorString);
                } else {
                    alert('Terjadi kesalahan saat menyimpan data. Silakan coba lagi.');
                }
            }
        });
    });
</script>
@endsection
