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
    .form-control,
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
    .form-control:focus,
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
                            <i class="fas fa-history text-info fs-4"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                                    <i class="fas fa-database me-1"></i> MANAJEMEN FARMASI
                                </span>
                                <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">{{ Env('APP_LABEL') }} Management System</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="letter-spacing: -0.02em; color: #ffffff;">
                                History <span class="fw-normal" style="color: #cbd5e1;">Penjualan Obat</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <h6 class="fw-bold mb-0" style="font-size: 0.88rem; color: #ffffff;">
                                <i class="fas fa-file-invoice-dollar me-2 text-info"></i> Riwayat Transaksi
                            </h6>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- FILTER RANGE TANGGAL & PENCARIAN NO NOTA -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center gap-2">
        <i class="fas fa-filter text-primary"></i>
        <h6 class="fw-bold mb-0">Filter Riwayat Penjualan</h6>
    </div>

    <div class="card-body p-3 p-md-4">
        <form method="GET" action="">
            <div class="row g-2 align-items-center">
                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="startDate">Dari Tanggal</label>
                        <input id="startDate" class="form-control ent-input font-mono-code datetimepicker"
                            type="text" name="start_date" value="{{ $startDate ?? date('Y-m-01') }}"
                            data-options='{"dateFormat":"Y-m-d"}'>
                    </div>
                </div>

                <div class="col-12 col-md-3">
                    <div class="form-floating-custom">
                        <label for="endDate">Sampai Tanggal</label>
                        <input id="endDate" class="form-control ent-input font-mono-code datetimepicker"
                            type="text" name="end_date" value="{{ $endDate ?? date('Y-m-d') }}"
                            data-options='{"dateFormat":"Y-m-d"}'>
                    </div>
                </div>

                <div class="col-12 col-md-4">
                    <div class="form-floating-custom">
                        <label for="keywordNota">Cari No. Order / Pasien / Obat</label>
                        <input id="keywordNota" class="form-control ent-input font-mono-code"
                            type="text" name="keyword" value="{{ $keyword ?? '' }}" placeholder="Masukkan No Nota, Pasien, atau Obat...">
                    </div>
                </div>

                <div class="col-12 col-md-2">
                    <button type="submit" class="btn ent-btn ent-btn-primary w-100 d-flex align-items-center justify-content-center gap-2"
                        style="height: 44px;">
                        <i class="fas fa-search"></i>
                        <span>Filter</span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- MAIN TABLE -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list-alt text-primary"></i>
            <h6 class="fw-bold mb-0">Data Riwayat Penjualan</h6>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-white font-mono-code">
            {{ count($data ?? []) }} Transaksi
        </span>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="example" class="table table-custom align-middle w-100 mb-0">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 55px;">No</th>
                        <th>No Order / Nota</th>
                        <th>Tanggal Order</th>
                        <th>Type Order</th>
                        <th>List Obat &amp; Racikan</th>
                        <th class="text-end">Total Pembayaran</th>
                        <th class="text-center">Status Pembayaran</th>
                        <th class="text-center" style="width: 110px;">Action</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                        $no = 1;
                    @endphp
                    @foreach ($data as $datas)
                        @php
                            $pasien = $datas->pasien ?? DB::table('farm_order_data_pasien')->where('farm_order_data_code', $datas->farm_order_data_code)->first();
                            $items = $datas->detail_items ?? DB::table('farm_order_data_list')
                                ->leftJoin('farm_data_obat', 'farm_data_obat.farm_data_obat_code', '=', 'farm_order_data_list.farm_data_obat_code')
                                ->where('farm_order_data_list.farm_order_data_code', $datas->farm_order_data_code)
                                ->select(
                                    'farm_order_data_list.*',
                                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_name, farm_data_obat.farm_data_obat_name, "-") as nama_item'),
                                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_type, "NON_RACIK") as tipe_item'),
                                    DB::raw('COALESCE(farm_order_data_list.farm_order_data_list_jasa, 0) as biaya_jasa')
                                )
                                ->get();
                            $total = isset($datas->total_pembayaran)
                                ? (float) $datas->total_pembayaran
                                : (float) collect($items)->sum(fn($r) => ((float) ($r->farm_order_data_list_price ?? 0) * (int) ($r->farm_order_data_list_qty ?? 0)) + (float) ($r->biaya_jasa ?? 0));
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $no++ }}</td>
                            <td>
                                <span class="fw-bold text-primary font-mono-code">{{ $datas->farm_order_data_code }}</span>
                            </td>
                            <td class="font-mono-code">{{ $datas->farm_order_data_date }}</td>
                            <td>
                                @if ($datas->farm_order_data_type == 'NON RESEP')
                                    <span class="ent-badge bg-warning bg-opacity-20 text-white">NON RESEP</span>
                                @else
                                    <span class="ent-badge bg-primary bg-opacity-15 text-white">RESEP</span>
                                    @if ($pasien)
                                        <div class="fw-bold small mt-1">{{ $pasien->farm_order_data_pasien_name }}</div>
                                    @endif
                                @endif
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0">
                                    @foreach ($items as $lists)
                                        @php
                                            $isRacikan = strtoupper((string) ($lists->tipe_item ?? 'NON_RACIK')) === 'RACIKAN';
                                            $qtyItem = (int) ($lists->farm_order_data_list_qty ?? 1);
                                            $hargaItem = (float) ($lists->farm_order_data_list_price ?? 0);
                                            $jasaItem = (float) ($lists->biaya_jasa ?? 0);
                                        @endphp
                                        <li class="mb-1.5">
                                            <span class="fw-bold">&bull; {{ $lists->nama_item }}</span>
                                            @if ($isRacikan)
                                                <span class="badge bg-info text-dark ms-1" style="font-size: 0.62rem;">RACIKAN</span>
                                            @endif
                                            <br>
                                            <small class="text-muted font-mono-code">
                                                @currency($hargaItem) &times; {{ $qtyItem }}
                                                @if ($isRacikan && $jasaItem > 0)
                                                    <span class="text-info">(incl. jasa @currency($jasaItem))</span>
                                                @endif
                                            </small>
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="text-end fw-bold text-success font-mono-code">@currency($total)</td>
                            <td class="text-center">
                                <span class="ent-badge bg-warning bg-opacity-20 text-white">Pending</span>
                            </td>
                            <td class="text-center">
                                <div class="dropdown">
                                    <button class="btn ent-btn ent-btn-primary btn-sm dropdown-toggle py-1.5 px-2.5" id="btnAction"
                                        type="button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                        <i class="fas fa-bars me-1"></i> Aksi
                                    </button>
                                    <div class="dropdown-menu shadow-sm" aria-labelledby="btnAction">
                                        <button class="dropdown-item fw-semibold" data-bs-toggle="modal" data-bs-target="#modal-riwayat"
                                            id="button-data-riwayat-penjualan" data-code="{{ $datas->farm_order_data_code }}">
                                            <i class="fas fa-eye me-2 text-primary"></i> Show Data
                                        </button>
                                    </div>
                                </div>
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
<div class="modal fade" id="modal-riwayat-full" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered" role="document" style="max-width: 95%;">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close shadow-sm rounded-circle p-2"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-riwayat-full"></div>
        </div>
    </div>
</div>

<div class="modal fade" id="modal-riwayat" data-bs-keyboard="false" data-bs-backdrop="static" tabindex="-1"
    aria-labelledby="staticBackdropLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-xl" role="document">
        <div class="modal-content modal-ent-content">
            <div class="position-absolute top-0 end-0 mt-3 me-3" style="z-index: 10;">
                <button class="btn-close shadow-sm rounded-circle p-2"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div id="menu-riwayat"></div>
        </div>
    </div>
</div>

<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="{{ asset('vendors/choices/choices.min.js') }}"></script>
<script src="{{ asset('asset/js/flatpickr.js') }}"></script>
<script>
    new DataTable('#example', {
        responsive: true
    });
</script>
<script>
    $(document).on("click", "#button-data-riwayat-penjualan", function (e) {
        e.preventDefault();
        var code = $(this).data("code");
        $('#menu-riwayat').html(
            '<div class="spinner-border text-primary my-4" style="display: block; margin-left: auto; margin-right: auto;" role="status"><span class="visually-hidden">Loading...</span></div>'
        );
        $.ajax({
            url: "{{ route('penjualan_history_penjualan_detail') }}",
            type: "POST",
            cache: false,
            data: {
                "_token": "{{ csrf_token() }}",
                "code": code,
            },
            dataType: 'html',
        }).done(function (data) {
            $('#menu-riwayat').html(data);
        }).fail(function () {
            $('#menu-riwayat').html('<div class="alert alert-danger m-3">Gagal memuat detail riwayat penjualan.</div>');
        });
    });
</script>
@endsection
