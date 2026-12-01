@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/choices/choices.min.css') }}" rel="stylesheet" />
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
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
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-dropdown-bg: #ffffff;
        --ent-dropdown-text: #0f172a;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-dropdown-bg: #0f172a;
        --ent-dropdown-text: #f8fafc;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: transparent;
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
        font-size: 0.8rem;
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

    .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-btn-success:hover {
        color: #ffffff;
    }

    .form-floating-custom {
        position: relative;
    }

    .form-floating-custom label {
        position: absolute;
        top: 5px;
        left: 11px;
        font-size: 0.64rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
    }

    .ent-input,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--ent-dropdown-bg) !important;
        padding-top: 18px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.8rem !important;
        height: 44px !important;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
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

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 16px !important;
    }

    .table-custom tbody tr {
        background-color: transparent !important;
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        background-color: transparent !important;
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 16px !important;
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

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--ent-dropdown-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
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
                            style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/poli.png') }}" alt="Logo" class="img-fluid" width="38" />
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-print me-1"></i> PRINT &amp; JURNAL
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">{{ Env('APP_LABEL') }} Management System</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                Percetakan <span class="fw-normal" style="color: #cbd5e1;">Nota &amp; Posting Jurnal</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-book me-2 text-info"></i> Cetak Nota &amp; Jurnal
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER PENCARIAN NOTA -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-search text-primary"></i>
            <h6 class="fw-bold mb-0">Pencarian &amp; Cetak Cepat Nota</h6>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-white font-mono-code">
            Kode Akses: {{ $code }}
        </span>
    </div>

    <div class="card-body p-3 p-md-4">
        <form id="formFilterNota" class="row g-2 align-items-center">
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label for="inputCariNoNota">No. Registrasi / No. Nota</label>
                    <input type="text" class="form-control ent-input font-mono-code" id="inputCariNoNota"
                        placeholder="Contoh: 20261129063429">
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="inputJenisTransaksi">Jenis Transaksi</label>
                    <select class="form-select ent-input" id="inputJenisTransaksi">
                        <option value="">Semua Jenis</option>
                        <option value="NON RESEP">Non Resep</option>
                        <option value="RESEP">Dengan Resep</option>
                    </select>
                </div>
            </div>

            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label for="inputTanggalNota">Tanggal Transaksi</label>
                    <input type="date" class="form-control ent-input font-mono-code" id="inputTanggalNota">
                </div>
            </div>

            <div class="col-12 col-md-2">
                <button type="button" class="btn ent-btn ent-btn-primary w-100 d-flex align-items-center justify-content-center gap-2"
                    style="height: 44px;" id="btnCetakLangsungNota">
                    <i class="fas fa-print"></i>
                    <span>Cetak Nota</span>
                </button>
            </div>
        </form>
    </div>
</div>

<!-- DAFTAR NOTA FARMASI -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-file-invoice text-primary"></i>
            <h6 class="fw-bold mb-0">Daftar Nota Transaksi Farmasi</h6>
        </div>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="example" class="table table-custom align-middle text-center" style="width:100%">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th class="text-start">No. Nota / Registrasi</th>
                        <th>Tanggal Transaksi</th>
                        <th>Jenis Penjualan</th>
                        <th>Status Jurnal</th>
                        <th style="width: 260px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @if (!empty($orders))
                    @foreach ($orders as $index => $order)
                    @php
                    $posted = (bool) ($order->is_posted_jurnal ?? false);
                    $noJurnal = $order->no_jurnal_display ?? null;
                    $printUrl = route('penjualan_cetak_nota_print', ['code' => $order->farm_order_data_code]);
                    @endphp
                    <tr id="row-nota-{{ $order->farm_order_data_code }}">
                        <td class="mono fw-bold">{{ $index + 1 }}</td>
                        <td class="text-start font-mono-code fw-bold text-primary">
                            {{ $order->farm_order_data_code }}
                        </td>
                        <td class="font-mono-code">
                            {{ $order->farm_order_data_date ?? $order->created_at }}
                        </td>
                        <td>
                            <span class="ent-badge bg-primary bg-opacity-10 text-white">
                                {{ $order->farm_order_data_type ?? 'FARMASI' }}
                            </span>
                        </td>
                        <td id="status-jurnal-{{ $order->farm_order_data_code }}">
                            @if ($posted)
                            <span class="ent-badge bg-success bg-opacity-20 text-white">
                                <i class="fas fa-check-circle me-1"></i> Posted
                                @if (!empty($noJurnal)) &bull; {{ $noJurnal }} @endif
                            </span>
                            @else
                            <span class="ent-badge bg-warning bg-opacity-20 text-white">
                                <i class="fas fa-clock me-1"></i> Belum Posted
                            </span>
                            @endif
                        </td>
                        <td>
                            <div class="d-flex align-items-center justify-content-center gap-1 flex-wrap">
                                <button type="button"
                                    class="btn ent-btn ent-btn-success btn-sm px-2 py-1 btn-preview-nota"
                                    data-code="{{ $order->farm_order_data_code }}">
                                    <i class="fas fa-eye me-1"></i> Preview
                                </button>

                                <a href="{{ $printUrl }}" target="_blank" rel="noopener"
                                    class="btn btn-outline-info btn-sm ent-btn px-2 py-1">
                                    <i class="fas fa-print me-1"></i> Print
                                </a>

                                <span id="btn-jurnal-wrap-{{ $order->farm_order_data_code }}">
                                    @if ($posted)
                                    <button type="button" class="btn btn-outline-success btn-sm ent-btn px-2 py-1" disabled>
                                        <i class="fas fa-check me-1"></i> Posted
                                    </button>
                                    @else
                                    <button type="button"
                                        class="btn ent-btn ent-btn-primary btn-sm px-2 py-1 btn-open-post-jurnal"
                                        data-code="{{ $order->farm_order_data_code }}"
                                        data-type="{{ $order->farm_order_data_type ?? 'FARMASI' }}">
                                        <i class="fas fa-book me-1"></i> Post Jurnal
                                    </button>
                                    @endif
                                </span>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                    @endif
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<!-- MODAL PILIH AKUN & POST JURNAL -->
<div class="modal fade" id="modal-post-jurnal" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="modalPostJurnalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0 text-white" id="modalPostJurnalLabel">
                    <i class="fas fa-book me-2 text-info"></i> Pilih Akun &amp; Posting Jurnal Farmasi
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formPostJurnalModal">
                <div class="modal-body p-3 p-md-4">
                    <input type="hidden" id="jurnalOrderCode" name="code">

                    <div class="p-3 rounded-3 mb-3 d-flex flex-wrap justify-content-between align-items-center gap-2"
                        style="background: rgba(79, 70, 229, 0.06); border: 1px solid var(--ent-grid-border);">
                        <div>
                            <div class="small text-secondary">No. Nota / Referensi</div>
                            <div class="fw-bold font-mono-code text-primary" id="jurnalDisplayCode">-</div>
                        </div>
                        <div class="text-end">
                            <div class="small text-secondary">Jenis Transaksi</div>
                            <span class="ent-badge bg-primary text-white" id="jurnalDisplayType">-</span>
                        </div>
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="form-floating-custom">
                                <label for="jurnalKeterangan">Deskripsi / Keterangan Jurnal</label>
                                <input type="text" class="form-control ent-input" id="jurnalKeterangan" name="keterangan"
                                    placeholder="Deskripsi jurnal (opsional)">
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="akunDebitSelect">Akun Debit (No. COA)</label>
                                <select class="form-select ent-input" id="akunDebitSelect" name="akun_debit" required>
                                    <option value="">-- Pilih Akun Debit --</option>
                                    @foreach ($accounts ?? [] as $acc)
                                    <option value="{{ $acc->kode_akun }}" data-nama="{{ $acc->nama_akun }}">
                                        {{ $acc->kode_akun }} - {{ $acc->nama_akun }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="col-12 col-md-6">
                            <div class="form-floating-custom">
                                <label for="akunKreditSelect">Akun Kredit (No. COA)</label>
                                <select class="form-select ent-input" id="akunKreditSelect" name="akun_kredit" required>
                                    <option value="">-- Pilih Akun Kredit --</option>
                                    @foreach ($accounts ?? [] as $acc)
                                    <option value="{{ $acc->kode_akun }}" data-nama="{{ $acc->nama_akun }}">
                                        {{ $acc->kode_akun }} - {{ $acc->nama_akun }}
                                    </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        @if (empty($accounts) || count($accounts) === 0)
                        <div class="col-12">
                            <div class="alert alert-warning py-2 px-3 mb-0 small">
                                <i class="fas fa-exclamation-triangle me-1"></i>
                                Data COA detail (<code>acc_coa_data_opt = 0</code>) pada tabel <code>acc_master_coa_data</code> belum tersedia.
                            </div>
                        </div>
                        @endif
                    </div>
                </div>

                <div class="modal-footer py-3 px-4 d-flex justify-content-end gap-2" style="border-top: 1px solid var(--ent-grid-border);">
                    <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn ent-btn ent-btn-primary btn-sm px-4" id="btnSubmitPostJurnal">
                        <i class="fas fa-check-circle me-1"></i> Simpan &amp; Post ke Jurnal
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL PREVIEW NOTA -->
<div class="modal fade" id="modal-cetak-nota" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="modalCetakNotaLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title fw-bold mb-0 text-white" id="modalCetakNotaLabel">
                    <i class="fas fa-print me-2 text-info"></i> Preview Nota Farmasi
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3" id="menu-preview-nota">
                <div class="text-center text-muted py-4 small">
                    Pilih tombol <strong>Preview</strong> pada baris nota untuk memuat pratinjau dokumen.
                </div>
            </div>
            <div class="modal-footer py-2.5 px-4 d-flex justify-content-between align-items-center" style="border-top: 1px solid var(--ent-grid-border);">
                <a href="#" target="_blank" rel="noopener" class="btn btn-info btn-sm ent-btn px-3" id="btnBukaHalamanPrint">
                    <i class="fas fa-external-link-alt me-1"></i> Buka Halaman Print
                </a>
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    let notaTable = null;
    const printUrlTemplate = "{{ route('penjualan_cetak_nota_print', ['code' => '__CODE__']) }}";

    document.addEventListener('DOMContentLoaded', function() {
        notaTable = new DataTable('#example', {
            responsive: true
        });
    });

    $('#inputCariNoNota').on('keyup change', function() {
        if (notaTable) {
            notaTable.column(1).search(this.value).draw();
        }
    });

    $('#inputJenisTransaksi').on('change', function() {
        if (notaTable) {
            notaTable.column(3).search(this.value).draw();
        }
    });

    $('#inputTanggalNota').on('change', function() {
        if (notaTable) {
            notaTable.column(2).search(this.value).draw();
        }
    });

    function loadPreviewNota(code) {
        const cleanCode = String(code || '').trim();
        if (!cleanCode) return;

        $('#btnBukaHalamanPrint').attr('href', printUrlTemplate.replace('__CODE__', encodeURIComponent(cleanCode)));

        const modalEl = document.getElementById('modal-cetak-nota');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalInstance.show();

        $('#menu-preview-nota').html(
            '<div class="p-4 text-center"><div class="spinner-border text-primary" role="status"></div><div class="small text-muted mt-2">Memuat nota #' + cleanCode + '...</div></div>'
        );

        $.ajax({
            url: "{{ route('penjualan_cetak_nota_preview') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": cleanCode
            },
            dataType: 'html'
        }).done(function(response) {
            $('#menu-preview-nota').html(response);
        }).fail(function(xhr) {
            let errHtml = '<div class="alert alert-danger mb-0">Gagal memuat preview nota.</div>';
            if (xhr.responseText && xhr.responseText.trim().startsWith('<')) {
                errHtml = xhr.responseText;
            }
            $('#menu-preview-nota').html(errHtml);
        });
    }

    $(document).on('click', '.btn-open-post-jurnal', function(e) {
        e.preventDefault();
        const code = String($(this).data('code') || '').trim();
        const type = String($(this).data('type') || 'FARMASI').trim();
        if (!code) return;

        $('#jurnalOrderCode').val(code);
        $('#jurnalDisplayCode').text(code);
        $('#jurnalDisplayType').text(type);
        $('#jurnalKeterangan').val('Posting penjualan farmasi #' + code + ' (' + type + ')');

        const modalEl = document.getElementById('modal-post-jurnal');
        const modalInstance = bootstrap.Modal.getOrCreateInstance(modalEl);
        modalInstance.show();
    });

    $('#formPostJurnalModal').on('submit', function(e) {
        e.preventDefault();

        const code = String($('#jurnalOrderCode').val() || '').trim();
        const akunDebit = String($('#akunDebitSelect').val() || '').trim();
        const akunKredit = String($('#akunKreditSelect').val() || '').trim();
        const keterangan = String($('#jurnalKeterangan').val() || '').trim();

        if (!akunDebit || !akunKredit) {
            Swal.fire({
                icon: 'warning',
                title: 'Pilih Akun',
                text: 'Akun Debit dan Akun Kredit wajib dipilih.'
            });
            return;
        }

        if (akunDebit === akunKredit) {
            Swal.fire({
                icon: 'warning',
                title: 'Akun Sama',
                text: 'Akun Debit dan Akun Kredit tidak boleh sama.'
            });
            return;
        }

        const submitBtn = $('#btnSubmitPostJurnal');
        submitBtn.prop('disabled', true).html('<i class="fas fa-spinner fa-spin me-1"></i> Memproses...');

        $.ajax({
            url: "{{ route('penjualan_post_jurnal_farmasi') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code,
                "akun_debit": akunDebit,
                "akun_kredit": akunKredit,
                "keterangan": keterangan
            },
            dataType: 'json'
        }).done(function(res) {
            submitBtn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Simpan &amp; Post ke Jurnal');

            if (!res || res.status !== 'success') {
                Swal.fire({
                    icon: 'error',
                    title: 'Gagal Post Jurnal',
                    text: (res && res.message) ? res.message : 'Terjadi kesalahan saat posting jurnal.'
                });
                return;
            }

            const modalEl = document.getElementById('modal-post-jurnal');
            const modalInstance = bootstrap.Modal.getInstance(modalEl);
            if (modalInstance) modalInstance.hide();

            const noJurnal = res.no_jurnal ? ' &bull; ' + res.no_jurnal : '';
            $('#status-jurnal-' + code).html(
                '<span class="ent-badge bg-success bg-opacity-20 text-white"><i class="fas fa-check-circle me-1"></i> Posted' + noJurnal + '</span>'
            );
            $('#btn-jurnal-wrap-' + code).html(
                '<button type="button" class="btn btn-outline-success btn-sm ent-btn px-2 py-1" disabled><i class="fas fa-check me-1"></i> Posted</button>'
            );

            Swal.fire({
                icon: 'success',
                title: 'Berhasil Diposting',
                text: (res.message || 'Jurnal berhasil disimpan.') + (res.no_jurnal ? ' (' + res.no_jurnal + ')' : ''),
                timer: 2000,
                showConfirmButton: false
            });
        }).fail(function(xhr) {
            submitBtn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Simpan &amp; Post ke Jurnal');
            let msg = 'Gagal menghubungi server saat post jurnal.';
            if (xhr.responseJSON && xhr.responseJSON.message) {
                msg = xhr.responseJSON.message;
            }
            Swal.fire({
                icon: 'error',
                title: 'Gagal Post Jurnal',
                text: msg
            });
        });
    });

    $('#btnCetakLangsungNota').on('click', function() {
        const noNota = $('#inputCariNoNota').val().trim();
        if (!noNota) {
            Swal.fire({
                icon: 'warning',
                title: 'Perhatian',
                text: 'Masukkan No. Nota / Registrasi terlebih dahulu.'
            });
            return;
        }
        window.open(printUrlTemplate.replace('__CODE__', encodeURIComponent(noNota)), '_blank', 'noopener');
    });

    $(document).on('click', '.btn-preview-nota', function() {
        const code = $(this).data('code');
        loadPreviewNota(code);
    });
</script>
@endsection
