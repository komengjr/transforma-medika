@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link href="{{ asset('vendors/flatpickr/flatpickr.min.css') }}" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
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

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 18px;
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
        background: radial-gradient(circle, rgba(245, 158, 11, 0.22) 0%, transparent 70%);
        pointer-events: none;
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
        z-index: 5 !important;
        background: transparent !important;
    }

    .form-floating-custom .form-control,
    .form-floating-custom .form-select {
        padding-top: 18px;
        padding-bottom: 5px;
        padding-left: 11px;
        font-size: 0.8rem;
        font-weight: 600;
        height: 44px;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg, var(--ent-solid-bg)) !important;
        color: var(--bs-body-color, var(--ent-solid-text)) !important;
        transition: all 0.2s ease;
    }

    .form-floating-custom .form-control:focus,
    .form-floating-custom .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .form-floating-custom .select2-container--bootstrap-5 {
        width: 100% !important;
    }

    .form-floating-custom .select2-container--bootstrap-5 .select2-selection {
        height: 44px !important;
        padding-top: 16px !important;
        padding-bottom: 4px !important;
        padding-left: 8px !important;
        padding-right: 28px !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg, var(--ent-solid-bg)) !important;
        border: 1px solid var(--ent-grid-border) !important;
        display: flex !important;
        align-items: center !important;
        box-shadow: none !important;
    }

    .form-floating-custom .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .form-floating-custom .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
    }

    .form-floating-custom .select2-container--bootstrap-5 .select2-selection--single .select2-selection__rendered {
        font-size: 0.8rem !important;
        font-weight: 600 !important;
        color: var(--bs-body-color, var(--ent-solid-text)) !important;
        padding-left: 3px !important;
        line-height: 1.4 !important;
    }

    .select2-container--bootstrap-5 .select2-dropdown {
        background-color: var(--bs-body-bg, var(--ent-solid-bg)) !important;
        color: var(--bs-body-color, var(--ent-solid-text)) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 12px !important;
        z-index: 1080 !important;
        font-size: 0.8rem;
        box-shadow: 0 14px 28px -6px rgba(15, 23, 42, 0.24) !important;
        overflow: hidden;
    }

    .select2-container--bootstrap-5 .select2-results__option--highlighted[aria-selected] {
        background-color: var(--ent-indigo) !important;
        color: #ffffff !important;
    }

    .btn-search-modern {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        border-radius: 10px;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.82rem;
        height: 44px;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        transition: all 0.18s ease;
    }

    .btn-search-modern:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-empty-icon {
        width: 76px;
        height: 76px;
        border-radius: 50%;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.14), rgba(14, 165, 233, 0.14));
        border: 1px solid var(--ent-grid-border);
        color: #6366f1;
        display: inline-flex;
        align-items: center;
        justify-content: center;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        color: var(--bs-body-color);
        max-height: calc(100vh - 2rem);
        display: flex;
        flex-direction: column;
        overflow: hidden;
    }

    #modal-supervisior #menu-supervisior {
        display: flex;
        flex-direction: column;
        flex: 1 1 auto;
        min-height: 0;
        overflow: hidden;
    }

    #modal-supervisior .modal-header {
        flex: 0 0 auto;
    }

    #modal-supervisior .modal-body {
        flex: 1 1 auto;
        overflow-y: auto !important;
        overflow-x: hidden;
        max-height: calc(100vh - 9.5rem);
        -webkit-overflow-scrolling: touch;
    }
</style>
@endsection

@section('content')
@php
$urlFind = route('menu_pelayanan_supervisior_registrasi_find', ['akses' => $akses, 'id' => $code]);
$urlDetail = route('menu_pelayanan_supervisior_registrasi_detail', ['akses' => $akses, 'id' => $code]);
$urlVerify = route('menu_pelayanan_supervisior_registrasi_verify', ['akses' => $akses, 'id' => $code]);
@endphp

<!-- Header Banner -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-lg-4 text-white position-relative" style="z-index: 2;">
                <div class="row align-items-center gy-3">
                    <div class="col-md-7 d-flex align-items-center gap-3">
                        <div class="ent-glass-pill p-2 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <img src="{{ asset('img/super.png') }}" alt="Icon" width="42" height="42" class="object-fit-contain" />
                        </div>
                        <div>
                            <span class="ent-badge mb-1" style="background: rgba(245, 158, 11, 0.2); border: 1px solid rgba(245, 158, 11, 0.45); color: #fcd34d;">
                                <i class="fas fa-shield-alt me-1"></i> Akses Khusus
                            </span>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: white;">
                                {{ env('APP_LABEL') }} <span class="fw-normal" style="color: #cbd5e1;">Management System</span>
                            </h4>
                        </div>
                    </div>
                    <div class="col-md-5 text-md-end">
                        <div class="ent-glass-pill px-3 py-2 d-inline-block text-start text-md-end">
                            <span class="fw-semibold text-uppercase d-block" style="font-size: 0.68rem; color: #94a3b8;">Modul Layanan</span>
                            <h6 class="fw-bold mb-0 mt-1" style="color: white;">
                                Supervisor <span class="ent-badge ms-1" style="background: rgba(245, 158, 11, 0.22); border: 1px solid rgba(245, 158, 11, 0.45); color: #fcd34d;">Verifikasi &amp; Koreksi</span>
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Filter Utama: 1. Penjamin | 2. No. Registrasi / Nama (Opsional) | 3. Range Tanggal | Tampilkan -->
<div class="card ent-card mb-4">
    <div class="card-body p-3 p-lg-4">
        <div class="row g-2.5 align-items-end mb-3">
            <!-- 1. Filter Penjamin -->
            <div class="col-12 col-md-4">
                <div class="form-floating-custom">
                    <label>1. Penjamin / Sub-Penjamin</label>
                    <select class="form-select select2-filter-supervisor" id="filter_penjamin" data-placeholder="Semua Penjamin">
                        <option value="">Semua Penjamin</option>
                        @if(!empty($penjaminList) && count($penjaminList))
                        <optgroup label="Kelompok Penjamin">
                            @foreach($penjaminList as $p)
                            <option value="p:{{ $p->id }}">{{ $p->nama_penjamin }} {{ $p->jenis_kategori ? '(' . $p->jenis_kategori . ')' : '' }}</option>
                            @endforeach
                        </optgroup>
                        @endif
                        @if(!empty($kategori) && count($kategori))
                        <optgroup label="Sub-Penjamin / Kontrak">
                            @foreach($kategori as $cat)
                            <option value="sp:{{ $cat->id }}">{{ $cat->nama_sub_penjamin }} {{ !empty($cat->nama_penjamin) ? '— ' . $cat->nama_penjamin : '' }}</option>
                            @endforeach
                        </optgroup>
                        @endif
                    </select>
                </div>
            </div>

            <!-- 2. No. Registrasi / Nama Pasien (Opsional) -->
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label>2. No. Reg / Nama (Opsional)</label>
                    <input type="text" class="form-control" id="filter_keyword" placeholder="Kosong = Semua Pasien">
                </div>
            </div>

            <!-- 3. Range Tanggal -->
            <div class="col-12 col-md-3">
                <div class="form-floating-custom">
                    <label>3. Rentang Tanggal Registrasi</label>
                    <input class="form-control datetimepicker" id="rentang_tanggal" type="text"
                        value="{{ date('Y-m-d') }} to {{ date('Y-m-d') }}"
                        placeholder="YYYY-MM-DD to YYYY-MM-DD"
                        data-options='{"mode":"range","dateFormat":"Y-m-d","disableMobile":true,"locale":"id"}' />
                </div>
            </div>

            <!-- Tombol Tampilkan -->
            <div class="col-12 col-md-2 d-grid">
                <button type="button" class="btn btn-search-modern d-flex align-items-center justify-content-center gap-2" id="button-pencarian-data-pasien">
                    <i class="fas fa-search"></i> Tampilkan
                </button>
            </div>
        </div>

        <!-- Filter Tambahan (Jenis Layanan & Status Pembayaran) -->
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 pb-3" style="border-bottom: 1px solid var(--ent-grid-border);">
            <div class="d-flex flex-wrap align-items-center gap-2">
                <select id="filter_layanan" class="form-select form-select-sm py-1" style="width: 210px; height: 34px; padding-top: 4px !important;">
                    <option value="all">Semua Layanan (All)</option>
                    @foreach($layanan ?? [] as $lay)
                    <option value="{{ $lay->id }}">{{ $lay->nama_layanan ?? ($lay->nama_pemeriksaan ?? $lay->id) }}</option>
                    @endforeach
                </select>

                <select id="filter_status_bayar" class="form-select form-select-sm py-1" style="width: 175px; height: 34px; padding-top: 4px !important;">
                    <option value="">Semua Status Bayar</option>
                    <option value="BELUM LUNAS">BELUM LUNAS</option>
                    <option value="SEBAGIAN">SEBAGIAN</option>
                    <option value="LUNAS">LUNAS</option>
                    <option value="REFUND">REFUND</option>
                    <option value="BATAL">BATAL</option>
                </select>

                <button type="button" class="btn btn-sm btn-outline-secondary rounded-3" id="button-reset-supervisor">
                    <i class="fas fa-undo me-1"></i> Reset
                </button>
            </div>
            <span class="small text-muted font-mono-code">Kosongkan No. Reg/Nama untuk semua pasien sesuai penjamin &amp; tanggal</span>
        </div>

        <!-- Area Hasil Pencarian (Dynamic Ajax Content) -->
        <div class="pt-4 mt-2" id="menu-pencarian-data-pasien">
            <div class="text-center py-5">
                <div class="ent-empty-icon mb-3">
                    <i class="fas fa-clipboard-list fs-2"></i>
                </div>
                <h6 class="fw-bold mb-1">Pusat Koreksi &amp; Verifikasi Registrasi</h6>
                <p class="opacity-75 mb-0 small" style="max-width: 480px; margin: 0 auto;">
                    Pilih <strong>Penjamin</strong> dan <strong>Rentang Tanggal</strong> (kosongkan No. Reg/Nama untuk menampilkan seluruh pasien), lalu klik <strong>Tampilkan</strong>.
                </p>
            </div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<div class="modal fade" id="modal-supervisior" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-dialog-scrollable modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div id="menu-supervisior"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>

<script>
    (function() {
        const URL_FIND = "{{ $urlFind }}";
        const URL_DETAIL = "{{ $urlDetail }}";
        const URL_VERIFY = "{{ $urlVerify }}";
        const CSRF_TOKEN = "{{ csrf_token() }}";

        function initSelect2Supervisor(selector) {
            if (!(window.jQuery && $.fn.select2)) return;
            $(selector).each(function() {
                const $el = $(this);
                if ($el.hasClass('select2-hidden-accessible')) {
                    $el.select2('destroy');
                }
                $el.select2({
                    theme: 'bootstrap-5',
                    width: '100%',
                    placeholder: $el.data('placeholder') || 'Semua Penjamin',
                    allowClear: true,
                    language: {
                        noResults: () => 'Data tidak ditemukan',
                        searching: () => 'Mencari...'
                    }
                });
            });
        }

        $(document).ready(function() {
            initSelect2Supervisor('.select2-filter-supervisor');
        });

        function muatDataSupervisor() {
            const penjamin = $('#filter_penjamin').val();
            const keyword = ($('#filter_keyword').val() || '').trim();
            const layanan = $('#filter_layanan').val();
            const status = $('#filter_status_bayar').val();
            const tanggal = ($('#rentang_tanggal').val() || '').trim();

            // Keyword opsional: boleh kosong asalkan rentang tanggal terisi
            if (!tanggal && !keyword) {
                Swal.fire({
                    title: 'Rentang Tanggal Belum Dipilih',
                    text: 'Pilih rentang tanggal terlebih dahulu untuk menampilkan semua pasien sesuai penjamin.',
                    icon: 'warning',
                    confirmButtonColor: '#4f46e5'
                });
                return;
            }

            $('#menu-pencarian-data-pasien').html(
                '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 opacity-75 small fw-semibold">Memuat Data Registrasi...</p></div>'
            );

            $.ajax({
                url: URL_FIND,
                type: 'POST',
                cache: false,
                data: {
                    _token: CSRF_TOKEN,
                    penjamin: penjamin,
                    keyword: keyword,
                    layanan: layanan,
                    status_pembayaran: status,
                    tanggal: tanggal
                },
                dataType: 'html'
            }).done(function(html) {
                $('#menu-pencarian-data-pasien').html(html);

                const tableId = $('#table_verifikasi_transaksi').length ? '#table_verifikasi_transaksi' : '#table_hasil_supervisor';
                if ($.fn.DataTable.isDataTable(tableId)) {
                    $(tableId).DataTable().destroy();
                }
                if ($(tableId).length) {
                    $(tableId).DataTable({
                        responsive: true,
                        pageLength: 25
                    });
                }

                Swal.mixin({
                    toast: true,
                    position: 'bottom-end',
                    showConfirmButton: false,
                    timer: 2000
                }).fire({
                    icon: 'success',
                    title: 'Data Ditemukan'
                });
            }).fail(function() {
                Swal.fire({
                    title: 'Gagal',
                    text: 'Gagal mengambil data dari server, silakan coba lagi.',
                    icon: 'error',
                    confirmButtonColor: '#4f46e5'
                });
                $('#menu-pencarian-data-pasien').html(
                    '<div class="p-4 text-center text-danger fw-semibold"><i class="fas fa-exclamation-triangle me-1"></i> Terjadi kesalahan memuat data.</div>'
                );
            });
        }

        $(document).on('click', '#button-pencarian-data-pasien', function(e) {
            e.preventDefault();
            muatDataSupervisor();
        });

        $('#filter_keyword').on('keypress', function(e) {
            if (e.which === 13) {
                e.preventDefault();
                muatDataSupervisor();
            }
        });

        $(document).on('click', '#button-reset-supervisor', function() {
            $('#filter_penjamin').val('').trigger('change');
            $('#filter_keyword').val('');
            $('#filter_layanan').val('all');
            $('#filter_status_bayar').val('');
            $('#rentang_tanggal').val("{{ date('Y-m-d') }} to {{ date('Y-m-d') }}");
        });

        $(document).on('click', '.btn-detail-verifikasi, .button-data-detail-pasien', function(e) {
            e.preventDefault();
            const regId = $(this).data('reg-id') || $(this).data('code');

            $('#menu-supervisior').html(
                '<div class="text-center py-5"><div class="spinner-border text-primary" role="status"></div><p class="mt-2 opacity-75 small fw-semibold">Membuka Panel Verifikasi...</p></div>'
            );

            const modalEl = document.getElementById('modal-supervisior');
            const modalSup = bootstrap.Modal.getOrCreateInstance(modalEl);
            modalSup.show();

            $.ajax({
                url: URL_DETAIL,
                type: 'POST',
                cache: false,
                data: {
                    _token: CSRF_TOKEN,
                    registrasi_id: regId,
                    code: regId
                },
                dataType: 'html'
            }).done(function(html) {
                $('#menu-supervisior').html(html);
            }).fail(function() {
                $('#menu-supervisior').html(
                    '<div class="p-4 text-center text-danger fw-semibold"><i class="fas fa-exclamation-circle fs-3 mb-2"></i><br>Gagal memuat panel verifikasi registrasi.</div>'
                );
            });
        });

        $(document).on('submit', '#formSimpanVerifikasi', function(e) {
            e.preventDefault();
            const $btn = $('#btnSimpanVerifikasi').prop('disabled', true);

            $.post(URL_VERIFY, $(this).serialize())
                .done(function(res) {
                    Swal.fire({
                            icon: 'success',
                            title: 'Tersimpan',
                            text: res.message,
                            timer: 1300,
                            showConfirmButton: false
                        })
                        .then(() => {
                            bootstrap.Modal.getInstance(document.getElementById('modal-supervisior'))?.hide();
                            muatDataSupervisor();
                        });
                })
                .fail(function(xhr) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal',
                        text: xhr.responseJSON?.message || 'Gagal menyimpan verifikasi.'
                    });
                })
                .always(() => $btn.prop('disabled', false));
        });
    })();
</script>
@endsection
