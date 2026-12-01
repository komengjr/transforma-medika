<style>
    .ent-order-modal-wrap {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: var(--ent-text);
    }

    [data-bs-theme="dark"] .ent-order-modal-wrap,
    .dark .ent-order-modal-wrap {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    .ent-order-modal-wrap .modal-ent-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    .ent-order-modal-wrap .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-order-modal-wrap .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-surface);
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-order-modal-wrap .ent-btn {
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.82rem;
    }

    .ent-order-modal-wrap .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-order-modal-wrap .ent-btn-success:hover {
        transform: translateY(-1px);
        color: #ffffff;
    }

    .ent-order-modal-wrap .table-custom {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
        --bs-table-bg: transparent;
        --bs-table-color: var(--ent-text);
    }

    .ent-order-modal-wrap .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09);
        color: var(--ent-text);
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border);
        border-bottom: 2px solid rgba(79, 70, 229, 0.45);
        padding: 11px 12px;
        letter-spacing: 0.04em;
    }

    .ent-order-modal-wrap .table-custom td {
        border: 1px solid var(--ent-grid-border);
        color: var(--ent-text);
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .ent-order-modal-wrap .font-mono-code {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
    }
</style>

<div class="ent-order-modal-wrap">
    <div class="modal-body p-0">
        <!-- MODAL HEADER -->
        <div class="modal-header modal-ent-header py-3 px-4 pe-5">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        <i class="fas fa-receipt me-1"></i> INVOICE &amp; PEMBAYARAN
                    </span>
                    <!-- <span style="color: #94a3b8; font-size: 0.72rem; font-weight: 600;">Support by Transforma</span> -->
                </div>
                <h5 class="modal-title fw-bold mb-0" id="staticBackdropLabel" style="color: white;">
                    Form Order Non Resep
                </h5>
            </div>
        </div>

        @if ($list->isEmpty())
            <div class="p-3 p-md-4" id="menu-add-data-pr-all">
                <div class="alert alert-warning border-0 rounded-3 d-flex align-items-center gap-3 mb-0" role="alert"
                    style="background-color: rgba(245, 158, 11, 0.14); color: inherit;">
                    <i class="fas fa-exclamation-triangle text-warning fs-4"></i>
                    <div>
                        <div class="fw-bold">Daftar Obat Masih Kosong</div>
                        <div class="small opacity-75">Silakan tambahkan item obat terlebih dahulu sebelum melanjutkan proses pembayaran.</div>
                    </div>
                </div>
            </div>
        @else
            <div class="p-3 p-md-4" id="menu-add-data-pr-all">
                <!-- BARIS AKSI & NOMOR ORDER -->
                <div class="ent-card mb-3">
                    <div class="card-body py-3 px-3 px-md-4">
                        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <span class="ent-badge bg-primary text-white">
                                    <i class="fas fa-hashtag me-1"></i> ORDER
                                </span>
                                <h5 class="mb-0 fw-bold font-mono-code">#{{ $code }}</h5>
                            </div>

                            <div id="tombol-non-resep">
                                <button class="btn ent-btn ent-btn-success btn-sm px-3 py-2 d-inline-flex align-items-center gap-2"
                                    type="button" id="button--payment-penjualan-obat" data-code="{{ $code }}">
                                    <i class="fas fa-donate"></i>
                                    <span>Payment</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU RINCIAN INVOICE / PEMBAYARAN -->
                <div class="ent-card mb-0" id="menu-data-list-obat">
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3 align-items-start mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="fas fa-clinic-medical text-primary fs-4"></i>
                                    <h5 class="fw-bold mb-0">FARMASI {{ env('APP_NAME') }}</h5>
                                </div>
                                <p class="small text-muted mb-0">
                                    Pelayanan Obat Bebas &amp; Alat Kesehatan<br>
                                    Struk Rincian Transaksi Non Resep
                                </p>
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-3 ms-md-auto"
                                    style="max-width: 340px; background-color: rgba(79, 70, 229, 0.05); border: 1px solid var(--ent-grid-border);">
                                    <table class="table table-sm table-borderless mb-0 small">
                                        <tbody>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Order Number:</th>
                                                <td class="text-end fw-bold font-mono-code text-primary py-1">{{ $code }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Invoice Date:</th>
                                                <td class="text-end fw-semibold font-mono-code py-1">{{ date('Y-m-d') }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Payment Due:</th>
                                                <td class="text-end fw-semibold py-1">Upon receipt</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- TABEL RINCIAN OBAT -->
                        <div class="table-responsive rounded-3" style="border: 1px solid var(--ent-grid-border);">
                            <table class="table table-custom align-middle mb-0">
                                <thead>
                                    <tr>
                                        <th>Nama Obat</th>
                                        <th class="text-end" style="width: 160px;">Harga Satuan</th>
                                        <th class="text-center" style="width: 110px;">Quantity</th>
                                        <th class="text-end" style="width: 170px;">Amount</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @php
                                        $total = 0;
                                    @endphp
                                    @foreach ($list as $lists)
                                        @php
                                            $subtotalItem = $lists->farm_list_log_harga * $lists->farm_list_log_qty;
                                            $total += $subtotalItem;
                                        @endphp
                                        <tr>
                                            <td class="align-middle">
                                                <div class="fw-bold">{{ $lists->farm_data_obat_name }}</div>
                                                <div class="small text-muted font-mono-code" style="font-size: 0.72rem;">
                                                    {{ $lists->farm_data_obat_code }}
                                                </div>
                                            </td>
                                            <td class="align-middle text-end font-mono-code">
                                                @currency($lists->farm_list_log_harga)
                                            </td>
                                            <td class="align-middle text-center fw-bold font-mono-code">
                                                {{ $lists->farm_list_log_qty }}
                                            </td>
                                            <td class="align-middle text-end fw-bold text-success font-mono-code">
                                                @currency($subtotalItem)
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- RINGKASAN TOTAL -->
                        <div class="row justify-content-end mt-3">
                            <div class="col-sm-8 col-md-6 col-lg-5">
                                <div class="p-3 rounded-3"
                                    style="background-color: rgba(79, 70, 229, 0.05); border: 1px solid var(--ent-grid-border);">
                                    <table class="table table-sm table-borderless mb-0 small text-end">
                                        <tbody>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Subtotal:</th>
                                                <td class="fw-semibold font-mono-code py-1">@currency($total)</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Tax (0%):</th>
                                                <td class="fw-semibold font-mono-code py-1">@currency(0)</td>
                                            </tr>
                                            <tr style="border-top: 1px solid var(--ent-grid-border);">
                                                <th class="fw-bold py-2">Total:</th>
                                                <td class="fw-bold font-mono-code py-2">@currency($total)</td>
                                            </tr>
                                            <tr style="border-top: 2px solid rgba(79, 70, 229, 0.45);">
                                                <th class="fw-bold fs-2 py-2">Amount Due:</th>
                                                <td class="fw-bold fs-2 text-success font-mono-code py-2">@currency($total)</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer py-2.5 px-3 px-md-4 small text-muted"
                        style="background-color: rgba(79, 70, 229, 0.04); border-top: 1px solid var(--ent-grid-border);">
                        <i class="fas fa-info-circle text-primary me-1"></i>
                        <strong>Notes:</strong> Terima kasih atas kepercayaan Anda. Silakan klik tombol <strong>Payment</strong> di atas untuk memproses pembayaran.
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="modal-footer px-4 py-3 d-flex justify-content-end" style="border-top: 1px solid var(--ent-grid-border);">
        <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Tutup</button>
    </div>
</div>
