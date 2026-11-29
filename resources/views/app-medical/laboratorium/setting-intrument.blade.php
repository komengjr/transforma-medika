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
        --ent-surface-bg: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface-bg: #0f172a;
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

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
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
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        --bs-table-bg: transparent;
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
        padding: 11px 12px;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.06) !important;
    }
</style>
@endsection

@section('content')
<!-- HEADER BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 56px; height: 56px;">
                            <i class="fas fa-microchip fs-4 text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-plug me-1"></i> INSTRUMENT INTERFACE
                                </span>
                                <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">Auto-Sync Parameter Alat</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #ffffff;">
                                Setting Instrumen Alat ke Pemeriksaan <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Parameter Mapping</span>
                            </h4>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="fw-bold font-mono-code small">
                                <i class="fas fa-server me-2 text-info"></i> {{ count($mappings) }} PARAMETER TERIKAT
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FORM MAPPING INSTRUMEN -> PEMERIKSAAN -> PARAMETER -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4">
        <h5 class="mb-0 fw-bold" style="font-size: 0.96rem;">
            <i class="fas fa-sliders-h me-2 text-primary"></i> Atur Pengiriman Data Alat ke Parameter Pemeriksaan
        </h5>
    </div>
    <div class="card-body p-3 p-md-4">
        <form id="form-mapping-alat" action="{{ route('master_alat_pemeriksaan_save') }}" method="POST">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-5">
                    <label class="form-label fw-bold small">Pilih Instrumen / Alat Lab <span class="text-danger">*</span></label>
                    <select name="instrument_id" id="select-alat" class="form-select ent-input" required>
                        <option value="">-- Pilih Alat --</option>
                        @foreach($alatList as $alat)
                        <option value="{{ $alat->instrument_id }}"
                            data-koneksi="{{ $alat->tipe_koneksi ?? '-' }}"
                            data-lokasi="{{ $alat->lokasi_ruangan ?? '-' }}"
                            data-status="{{ $alat->status }}">
                            [{{ $alat->kode_alat }}] {{ $alat->nama_alat }} ({{ $alat->lokasi_ruangan ?? 'Lab' }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-5">
                    <label class="form-label fw-bold small">Pilih Pemeriksaan <span class="text-danger">*</span></label>
                    <select name="master_pemeriksaan_id" id="select-pemeriksaan" class="form-select ent-input" required>
                        <option value="">-- Pilih Pemeriksaan --</option>
                        @foreach($pemeriksaanList as $pem)
                        <option value="{{ $pem->id }}">
                            [{{ $pem->kode_layanan }}] {{ strtoupper($pem->nama_layanan) }}
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="button" id="btn-load-parameter" class="btn ent-btn btn-outline-primary w-100 py-2">
                        <i class="fas fa-sync me-1"></i> Muat Param
                    </button>
                </div>
            </div>

            <div id="info-alat-bar" class="alert alert-light border mb-4 d-none" style="border-color: var(--ent-grid-border) !important; border-radius: 12px;">
                <div class="row g-2 small fw-semibold">
                    <div class="col-md-4">Koneksi: <span id="info-koneksi" class="font-mono-code text-primary">-</span></div>
                    <div class="col-md-4">Lokasi: <span id="info-lokasi" class="text-dark">-</span></div>
                    <div class="col-md-4">Status Alat: <span id="info-status" class="text-uppercase">-</span></div>
                </div>
            </div>

            <!-- TABEL PARAMETER DINAMIS -->
            <div class="table-responsive">
                <table class="table table-custom align-middle" id="table-parameter-mapping">
                    <thead>
                        <tr>
                            <th class="text-center" style="width: 55px;">Pilih</th>
                            <th>Parameter Pemeriksaan</th>
                            <th style="width: 20%;">Kode dari Alat <span class="text-danger">*</span></th>
                            <th style="width: 14%;">Faktor Kali</th>
                            <th class="text-center" style="width: 13%;">Auto-Sync</th>
                            <th style="width: 15%;">Status</th>
                        </tr>
                    </thead>
                    <tbody id="parameter-rows">
                        <tr>
                            <td colspan="6" class="text-center py-4 text-muted small">
                                Pilih <strong>Instrumen / Alat</strong> dan <strong>Pemeriksaan</strong> terlebih dahulu untuk menampilkan daftar parameter.
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 d-flex justify-content-end gap-2">
                <button type="submit" id="btn-simpan-mapping" class="btn ent-btn ent-btn-primary px-4 py-2">
                    <i class="fas fa-save me-1"></i> Simpan Pengaturan Alat
                </button>
            </div>
        </form>
    </div>
</div>

<!-- DAFTAR MAPPING AKTIF -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
        <h5 class="mb-0 fw-bold" style="font-size: 0.96rem;">
            <i class="fas fa-link me-2 text-primary"></i> Daftar Pengikatan Parameter Alat Aktif
        </h5>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive mb-3">
            <table id="tableMappingList" class="table table-custom dt-responsive nowrap w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 50px;">No</th>
                        <th>Alat / Instrumen</th>
                        <th>Pemeriksaan</th>
                        <th>Parameter</th>
                        <th>Kode Alat</th>
                        <th class="text-center">Faktor</th>
                        <th class="text-center">Auto-Sync</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 80px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($mappings as $idx => $m)
                    <tr id="row-mapping-{{ $m->id }}">
                        <td class="text-center font-mono-code">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $m->nama_alat }}</div>
                            <small class="text-muted font-mono-code">{{ $m->kode_alat }} • {{ $m->lokasi_ruangan ?? '-' }}</small>
                        </td>
                        <td class="fw-semibold text-uppercase">{{ $m->nama_layanan }}</td>
                        <td>
                            <div class="fw-bold">{{ $m->label_parameter ?: $m->nama_parameter }}</div>
                            <small class="text-muted font-mono-code">Ref: {{ $m->nama_parameter }} ({{ $m->satuan ?? '-' }})</small>
                        </td>
                        <td>
                            <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.3); color: #4338ca;">
                                {{ $m->kode_parameter_alat }}
                            </span>
                        </td>
                        <td class="text-center font-mono-code">{{ rtrim(rtrim(number_format((float) $m->faktor_kali, 4, '.', ''), '0'), '.') ?: '1' }}x</td>
                        <td class="text-center">
                            @if($m->is_auto_sync)
                            <span class="ent-badge" style="background: rgba(2, 132, 199, 0.14); border: 1px solid rgba(2, 132, 199, 0.35); color: #0369a1;">
                                <i class="fas fa-bolt me-1"></i> AUTO
                            </span>
                            @else
                            <span class="ent-badge" style="background: rgba(100, 116, 139, 0.14); border: 1px solid rgba(100, 116, 139, 0.35); color: #475569;">
                                MANUAL
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            @if($m->status === 'aktif')
                            <span class="ent-badge" style="background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;">
                                AKTIF
                            </span>
                            @else
                            <span class="ent-badge" style="background: rgba(225, 29, 72, 0.12); border: 1px solid rgba(225, 29, 72, 0.32); color: #be123c;">
                                NONAKTIF
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <button type="button" class="btn btn-sm btn-outline-danger btn-delete-mapping" data-id="{{ $m->id }}" style="border-radius: 8px;">
                                <i class="fas fa-trash-alt"></i>
                            </button>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function () {
        $('#tableMappingList').DataTable({
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari alat, pemeriksaan, kode parameter...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
                paginate: {
                    first: "Awal",
                    last: "Akhir",
                    next: "<i class='fas fa-chevron-right'></i>",
                    previous: "<i class='fas fa-chevron-left'></i>"
                }
            }
        });

        $('#select-alat').on('change', function () {
            const opt = $(this).find(':selected');
            if ($(this).val()) {
                $('#info-koneksi').text(opt.data('koneksi'));
                $('#info-lokasi').text(opt.data('lokasi'));
                $('#info-status').text(opt.data('status'));
                $('#info-alat-bar').removeClass('d-none');
            } else {
                $('#info-alat-bar').addClass('d-none');
            }
        });

        function loadParameters() {
            const pemeriksaanId = $('#select-pemeriksaan').val();
            if (!pemeriksaanId) {
                $('#parameter-rows').html('<tr><td colspan="6" class="text-center py-4 text-muted small">Silakan pilih pemeriksaan terlebih dahulu.</td></tr>');
                return;
            }

            $('#parameter-rows').html('<tr><td colspan="6" class="text-center py-4"><div class="spinner-border spinner-border-sm text-primary me-2"></div> Memuat parameter...</td></tr>');

            $.get("{{ url('master-data/master-alat-pemeriksaan/parameters') }}/" + pemeriksaanId, function (res) {
                if (res.status !== 'success' || !res.data.length) {
                    $('#parameter-rows').html('<tr><td colspan="6" class="text-center py-4 text-muted small">Belum ada parameter pada pemeriksaan ini.</td></tr>');
                    return;
                }

                let html = '';
                res.data.forEach(function (param, idx) {
                    const labelTampil = param.label ? param.label : param.nama_parameter;
                    const defaultKodeAlat = param.nama_parameter;
                    html += `
                        <tr>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input param-check" name="items[${idx}][checked]" value="1" checked>
                                <input type="hidden" name="items[${idx}][master_parameter_id]" value="${param.id}">
                            </td>
                            <td>
                                <div class="fw-bold">${labelTampil}</div>
                                <small class="text-muted font-mono-code">System Code: ${param.nama_parameter} ${param.satuan ? '(' + param.satuan + ')' : ''}</small>
                            </td>
                            <td>
                                <input type="text" class="form-control form-control-sm ent-input font-mono-code"
                                    name="items[${idx}][kode_parameter_alat]" value="${defaultKodeAlat}" required>
                            </td>
                            <td>
                                <input type="number" step="0.0001" min="0.0001" class="form-control form-control-sm ent-input font-mono-code text-center"
                                    name="items[${idx}][faktor_kali]" value="1">
                            </td>
                            <td class="text-center">
                                <input type="checkbox" class="form-check-input" name="items[${idx}][is_auto_sync]" value="1" checked>
                            </td>
                            <td>
                                <select class="form-select form-select-sm ent-input" name="items[${idx}][status]">
                                    <option value="aktif" selected>AKTIF</option>
                                    <option value="nonaktif">NONAKTIF</option>
                                </select>
                            </td>
                        </tr>
                    `;
                });

                $('#parameter-rows').html(html);
            });
        }

        $('#select-pemeriksaan, #btn-load-parameter').on('change click', function (e) {
            if (e.type === 'click') e.preventDefault();
            loadParameters();
        });

        $('#form-mapping-alat').on('submit', function (e) {
            e.preventDefault();

            const selectedItems = [];
            $('#parameter-rows tr').each(function () {
                const chk = $(this).find('.param-check');
                if (chk.length && chk.is(':checked')) {
                    const paramId = $(this).find('input[name$="[master_parameter_id]"]').val();
                    const kodeAlat = $(this).find('input[name$="[kode_parameter_alat]"]').val();
                    const faktor = $(this).find('input[name$="[faktor_kali]"]').val();
                    const autoSync = $(this).find('input[name$="[is_auto_sync]"]').is(':checked') ? 1 : 0;
                    const status = $(this).find('select[name$="[status]"]').val();

                    selectedItems.push({
                        master_parameter_id: paramId,
                        kode_parameter_alat: kodeAlat,
                        faktor_kali: faktor,
                        is_auto_sync: autoSync,
                        status: status
                    });
                }
            });

            if (selectedItems.length === 0) {
                Swal.fire('Perhatian', 'Centang minimal satu parameter untuk disimpan.', 'warning');
                return;
            }

            const btn = $('#btn-simpan-mapping');
            const origText = btn.html();
            btn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Menyimpan...');

            $.ajax({
                url: $(this).attr('action'),
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}",
                    instrument_id: $('#select-alat').val(),
                    master_pemeriksaan_id: $('#select-pemeriksaan').val(),
                    items: selectedItems
                },
                success: function (res) {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil',
                        text: res.message,
                        timer: 1800,
                        showConfirmButton: false
                    }).then(function () {
                        location.reload();
                    });
                },
                error: function (xhr) {
                    const msg = xhr.responseJSON?.message || 'Gagal menyimpan pengaturan.';
                    Swal.fire('Error', msg, 'error');
                },
                complete: function () {
                    btn.prop('disabled', false).html(origText);
                }
            });
        });

        $(document).on('click', '.btn-delete-mapping', function () {
            const id = $(this).data('id');
            Swal.fire({
                title: 'Hapus Pengikatan?',
                text: 'Parameter ini tidak akan lagi otomatis terhubung ke alat tersebut.',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Ya, Hapus',
                cancelButtonText: 'Batal'
            }).then(function (result) {
                if (result.isConfirmed) {
                    $.post("{{ url('/master-alat-pemeriksaan/delete') }}/" + id, {
                        _token: "{{ csrf_token() }}"
                    }, function (res) {
                        $('#row-mapping-' + id).fadeOut(250, function () {
                            $(this).remove();
                        });
                        Swal.fire('Terhapus', res.message, 'success');
                    });
                }
            });
        });
    });
</script>
@endsection
