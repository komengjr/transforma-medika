<style>
    .ent-resep-modal-wrap {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: var(--ent-text);
    }

    [data-bs-theme="dark"] .ent-resep-modal-wrap,
    .dark .ent-resep-modal-wrap {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    .ent-resep-modal-wrap .modal-ent-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        border-bottom: 1px solid rgba(255, 255, 255, 0.12);
    }

    .ent-resep-modal-wrap .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-resep-modal-wrap .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-surface);
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-resep-modal-wrap .ent-btn {
        font-weight: 600;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.82rem;
    }

    .ent-resep-modal-wrap .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-resep-modal-wrap .ent-btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-resep-modal-wrap .table-custom {
        width: 100%;
        border-collapse: collapse;
        margin-bottom: 0;
        --bs-table-bg: transparent;
        --bs-table-color: var(--ent-text);
    }

    .ent-resep-modal-wrap .table-custom thead th {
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

    .ent-resep-modal-wrap .table-custom td {
        border: 1px solid var(--ent-grid-border);
        color: var(--ent-text);
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .ent-resep-modal-wrap .font-mono-code {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
    }

    /* Payment Picker */
    .ent-resep-modal-wrap .methods-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ent-resep-modal-wrap .method-card {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-radius: 12px;
        padding: 12px 14px;
        border: 1px solid var(--ent-grid-border);
        cursor: pointer;
        transition: all 0.18s ease;
        background-color: var(--ent-surface);
        color: var(--ent-text);
        user-select: none;
        margin-bottom: 0;
    }

    .ent-resep-modal-wrap .method-card:hover {
        transform: translateY(-1px);
        border-color: var(--ent-indigo);
        background-color: rgba(79, 70, 229, 0.05);
        box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.18);
    }

    .ent-resep-modal-wrap .method-card.active {
        border-color: var(--ent-indigo);
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.14) 0%, rgba(67, 56, 202, 0.08) 100%);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16);
    }

    .ent-resep-modal-wrap .method-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ent-resep-modal-wrap .method-indicator {
        width: 16px;
        height: 16px;
        border-radius: 999px;
        border: 2px solid var(--ent-grid-border);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        transition: all 0.15s ease;
    }

    .ent-resep-modal-wrap .method-card.active .method-indicator {
        border-color: var(--ent-indigo);
        background-color: var(--ent-indigo);
    }

    .ent-resep-modal-wrap .method-card.active .method-indicator::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background-color: #ffffff;
    }

    .ent-resep-modal-wrap .method-label {
        font-weight: 700;
        font-size: 0.84rem;
    }

    .ent-resep-modal-wrap .method-icons {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .ent-resep-modal-wrap .icon-wrap {
        width: 42px;
        height: 26px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(79, 70, 229, 0.06);
        border: 1px solid var(--ent-grid-border);
        padding: 3px;
    }

    .ent-resep-modal-wrap .method-icons svg {
        width: 28px;
        height: 16px;
    }

    .ent-resep-modal-wrap .method-detail-panel {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-surface);
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.08);
        min-height: 220px;
        overflow: hidden;
    }

    /* Method Detail Form */
    .ent-resep-modal-wrap .detail-header {
        background-color: rgba(79, 70, 229, 0.06);
        border-bottom: 1px solid var(--ent-grid-border);
        padding: 14px 20px;
    }

    .ent-resep-modal-wrap .form-floating-custom {
        position: relative;
    }

    .ent-resep-modal-wrap .form-floating-custom label {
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

    .ent-resep-modal-wrap .ent-input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--ent-text) !important;
        background-color: var(--ent-surface) !important;
        padding-top: 18px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.82rem !important;
        height: 44px !important;
        transition: all 0.2s ease;
    }

    .ent-resep-modal-wrap .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-resep-modal-wrap .summary-box {
        background-color: rgba(79, 70, 229, 0.05);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 16px;
    }

    @media (max-width: 520px) {
        .ent-resep-modal-wrap .icon-wrap {
            width: 34px;
            height: 22px;
        }

        .ent-resep-modal-wrap .method-icons svg {
            width: 22px;
            height: 14px;
        }
    }
</style>

@php
    $grandTotal = 0;
    foreach ($list as $itemRow) {
        $grandTotal += (float) ($itemRow->subtotal ?? (($itemRow->farm_list_log_harga ?? 0) * ($itemRow->farm_list_log_qty ?? 0)));
    }
@endphp

<div class="ent-resep-modal-wrap">
    <div class="modal-body p-0">
        <!-- MODAL HEADER -->
        <div class="modal-header modal-ent-header py-3 px-4 pe-5">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                        <i class="fas fa-file-prescription me-1"></i> INVOICE RESEP DOKTER
                    </span>
                    <span style="color: #94a3b8; font-size: 0.72rem; font-weight: 600;">Support by Transforma</span>
                </div>
                <h5 class="modal-title fw-bold mb-0 text-white" id="staticBackdropLabel">
                    Form Order Dengan Resep
                </h5>
            </div>
        </div>

        @if ($list->isEmpty())
            <div class="p-3 p-md-4" id="menu-add-data-pr-all">
                <div class="alert alert-warning border-0 rounded-3 d-flex align-items-center gap-3 mb-0" role="alert"
                    style="background-color: rgba(245, 158, 11, 0.14); color: inherit;">
                    <i class="fas fa-exclamation-triangle text-warning fs-4"></i>
                    <div>
                        <div class="fw-bold">Daftar Obat Resep Masih Kosong</div>
                        <div class="small opacity-75">Silakan tambahkan item obat dari resep terlebih dahulu sebelum melanjutkan proses pembayaran.</div>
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
                                    type="button" id="btn-toggle-checkout-resep">
                                    <i class="fas fa-donate"></i>
                                    <span>Payment</span>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- KARTU RINCIAN INVOICE & CHECKOUT DALAM SATU HALAMAN -->
                <div class="ent-card mb-0" id="menu-data-list-obat">
                    <div class="card-body p-3 p-md-4">
                        <div class="row g-3 align-items-start mb-4">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center gap-2 mb-1">
                                    <i class="fas fa-clinic-medical text-primary fs-4"></i>
                                    <h5 class="fw-bold mb-0">{{ env('APP_NAME') }} FARMA</h5>
                                </div>
                                <p class="small text-muted mb-2">
                                    Pelayanan Kefarmasian &amp; Penjualan Obat Resep<br>
                                    Struk Rincian Transaksi Resep Dokter
                                </p>
                                @if (!empty($keteranganResep))
                                    <div class="p-2.5 rounded-3 small" style="background-color: rgba(79, 70, 229, 0.05); border: 1px dashed var(--ent-grid-border);">
                                        <span class="fw-bold text-primary d-block" style="font-size: 0.72rem; text-transform: uppercase;">
                                            <i class="fas fa-sticky-note me-1"></i> Keterangan Resep
                                        </span>
                                        <span>{{ $keteranganResep }}</span>
                                    </div>
                                @endif
                            </div>

                            <div class="col-md-6">
                                <div class="p-3 rounded-3 ms-md-auto"
                                    style="max-width: 390px; background-color: rgba(79, 70, 229, 0.05); border: 1px solid var(--ent-grid-border);">
                                    <table class="table table-sm table-borderless mb-0 small">
                                        <tbody>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Order Number:</th>
                                                <td class="text-end fw-bold font-mono-code text-primary py-1">{{ $code }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Tanggal Resep:</th>
                                                <td class="text-end fw-semibold font-mono-code py-1">{{ $tglResep ?: date('Y-m-d') }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">No. Resep:</th>
                                                <td class="text-end fw-bold font-mono-code py-1">{{ $noResep }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Nama Pasien:</th>
                                                <td class="text-end fw-semibold py-1">{{ $namaPasien }}</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Nama Dokter:</th>
                                                <td class="text-end fw-semibold py-1">{{ $namaDokterLabel ?? $namaDokter }}</td>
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
                                    @foreach ($list as $lists)
                                        @php
                                            $subtotalItem = (float) ($lists->subtotal ?? ($lists->farm_list_log_harga * $lists->farm_list_log_qty));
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
                                                <td class="fw-semibold font-mono-code py-1">@currency($grandTotal)</td>
                                            </tr>
                                            <tr>
                                                <th class="text-muted fw-semibold py-1">Tax (0%):</th>
                                                <td class="fw-semibold font-mono-code py-1">@currency(0)</td>
                                            </tr>
                                            <tr style="border-top: 1px solid var(--ent-grid-border);">
                                                <th class="fw-bold py-2">Total:</th>
                                                <td class="fw-bold font-mono-code py-2">@currency($grandTotal)</td>
                                            </tr>
                                            <tr style="border-top: 2px solid rgba(79, 70, 229, 0.45);">
                                                <th class="fw-bold fs-2 py-2">Amount Due:</th>
                                                <td class="fw-bold fs-2 text-success font-mono-code py-2">@currency($grandTotal)</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>

                        <!-- BAGIAN PILIH METODE PEMBAYARAN & FORM PROSES (MUNCUL DI HALAMAN YANG SAMA) -->
                        <div id="resep-checkout-section" class="mt-4 pt-4" style="display: none; border-top: 2px dashed var(--ent-grid-border);">
                            <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
                                <div class="d-flex align-items-center gap-2">
                                    <i class="fas fa-credit-card text-primary"></i>
                                    <h6 class="fw-bold mb-0">Pilih Metode Pembayaran &amp; Proses</h6>
                                </div>
                                <span class="ent-badge bg-primary bg-opacity-10 text-primary">
                                    <i class="fas fa-prescription me-1"></i> Checkout Resep
                                </span>
                            </div>

                            <div class="row g-3 align-items-start">
                                <div class="col-lg-5">
                                    <div class="methods-list">
                                        <div class="method-card" data-key="cod" tabindex="0">
                                            <div class="method-left">
                                                <span class="method-indicator"></span>
                                                <span class="method-label">Bayar di Tempat (COD)</span>
                                            </div>
                                            <div class="method-icons">
                                                <div class="icon-wrap" title="Tunai">
                                                    <svg viewBox="0 0 24 18" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="24" height="18" rx="3" fill="#f3f9f6" />
                                                        <path d="M6 5h12v8H6z" fill="#bbf7d0" />
                                                        <circle cx="12" cy="9" r="2" fill="#10b981" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="method-card" data-key="bank" tabindex="0">
                                            <div class="method-left">
                                                <span class="method-indicator"></span>
                                                <span class="method-label">Transfer Bank (VA)</span>
                                            </div>
                                            <div class="method-icons">
                                                <div class="icon-wrap" title="BCA">
                                                    <svg viewBox="0 0 24 8" xmlns="http://www.w3.org/2000/svg" aria-hidden="true">
                                                        <rect width="24" height="8" rx="1" fill="#012169" />
                                                        <text x="4" y="5.9" font-size="4" fill="#fff" font-family="Arial" font-weight="700">BCA</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="BNI">
                                                    <svg viewBox="0 0 24 8" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="24" height="8" rx="1" fill="#e60012" />
                                                        <text x="3" y="5.7" font-size="4" fill="#fff" font-family="Arial" font-weight="700">BNI</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="BRI">
                                                    <svg viewBox="0 0 24 8" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="24" height="8" rx="1" fill="#0033a0" />
                                                        <text x="3" y="5.7" font-size="4" fill="#fff" font-family="Arial" font-weight="700">BRI</text>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="method-card" data-key="ewallet" tabindex="0">
                                            <div class="method-left">
                                                <span class="method-indicator"></span>
                                                <span class="method-label">E‑Wallet</span>
                                            </div>
                                            <div class="method-icons">
                                                <div class="icon-wrap" title="Gopay">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#1e86ff" />
                                                        <text x="10" y="16" font-size="10" fill="#fff" font-family="Arial" font-weight="700">GP</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="OVO">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#5b2b9f" />
                                                        <text x="11" y="16" font-size="10" fill="#fff" font-family="Arial" font-weight="700">OVO</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="DANA">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#1b5fff" />
                                                        <text x="10" y="16" font-size="10" fill="#fff" font-family="Arial" font-weight="700">DANA</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="ShopeePay">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#ff6f3c" />
                                                        <text x="7" y="16" font-size="10" fill="#fff" font-family="Arial" font-weight="700">SP</text>
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>

                                        <div class="method-card" data-key="card" tabindex="0">
                                            <div class="method-left">
                                                <span class="method-indicator"></span>
                                                <span class="method-label">Kartu Kredit / Debit</span>
                                            </div>
                                            <div class="method-icons">
                                                <div class="icon-wrap" title="Visa">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#142787" />
                                                        <text x="8" y="16" font-size="10" fill="#fff" font-family="Arial" font-weight="700">VISA</text>
                                                    </svg>
                                                </div>
                                                <div class="icon-wrap" title="Mastercard">
                                                    <svg viewBox="0 0 36 24" xmlns="http://www.w3.org/2000/svg">
                                                        <rect width="36" height="24" rx="4" fill="#fff" />
                                                        <circle cx="14" cy="12" r="7" fill="#ff5f00" />
                                                        <circle cx="22" cy="12" r="7" fill="#eb001b" opacity="0.92" />
                                                    </svg>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-lg-7">
                                    <div class="method-detail-panel ent-resep-method-detail" id="menu-payment-method">
                                        <div class="p-4 text-center text-muted py-5">
                                            <i class="fas fa-hand-pointer text-primary fs-4 mb-2 d-block"></i>
                                            <div class="fw-semibold small">Pilih salah satu metode pembayaran di samping untuk menampilkan form proses.</div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="card-footer py-2.5 px-3 px-md-4 small text-muted"
                        style="background-color: rgba(79, 70, 229, 0.04); border-top: 1px solid var(--ent-grid-border);">
                        <i class="fas fa-info-circle text-primary me-1"></i>
                        <strong>Notes:</strong> Data resep &amp; obat baru disimpan ke database setelah metode pembayaran dipilih dan tombol <strong>Confirm &amp; Pay</strong> diproses.
                    </div>
                </div>
            </div>
        @endif
    </div>

    <div class="modal-footer px-4 py-3 d-flex justify-content-end" style="border-top: 1px solid var(--ent-grid-border);">
        <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold px-3" data-bs-dismiss="modal">Tutup</button>
    </div>
</div>

<!-- TEMPLATE FORM DETAIL PER METODE PEMBAYARAN -->
<template id="tpl-method-bank">
    <div class="detail-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-university text-primary"></i>
            <h6 class="fw-bold mb-0">Transfer Bank (Virtual Account)</h6>
        </div>
        <span class="ent-badge bg-warning bg-opacity-20 text-warning">Soon</span>
    </div>
    <div class="p-4 text-center py-5">
        <i class="fas fa-clock text-muted fs-2 mb-2 d-block"></i>
        <div class="fw-bold">Layanan Transfer Bank Segera Hadir</div>
        <div class="small text-muted mt-1">Silakan pilih metode pembayaran lain yang tersedia di sebelah kiri.</div>
    </div>
</template>

<template id="tpl-method-ewallet">
    <div class="detail-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-wallet text-primary"></i>
            <h6 class="fw-bold mb-0">E - Wallet / QRIS</h6>
        </div>
        <span class="ent-badge bg-warning bg-opacity-20 text-warning">Soon</span>
    </div>
    <div class="p-4 text-center py-5">
        <i class="fas fa-mobile-alt text-muted fs-2 mb-2 d-block"></i>
        <div class="fw-bold">Layanan E-Wallet Segera Hadir</div>
        <div class="small text-muted mt-1">Silakan pilih metode pembayaran lain yang tersedia di sebelah kiri.</div>
    </div>
</template>

<template id="tpl-method-card">
    <div class="detail-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-credit-card text-primary"></i>
            <h6 class="fw-bold mb-0">Kartu Kredit &amp; Debit</h6>
        </div>
        <span class="ent-badge bg-primary bg-opacity-10 text-primary">Card Payment</span>
    </div>
    <div class="p-3 p-md-4">
        <form class="row g-3 align-items-center" id="form-pembayaran-obat">
            @csrf
            <input type="hidden" name="no_reg" value="{{ $code }}">
            <input type="hidden" name="method_payment" value="card">
            <input type="hidden" name="noResep" value="{{ $noResep }}">
            <input type="hidden" name="namaPasien" value="{{ $namaPasien }}">
            <input type="hidden" name="namaDokter" value="{{ $namaDokter }}">
            <input type="hidden" name="tglResep" value="{{ $tglResep }}">
            <input type="hidden" name="keteranganResep" value="{{ $keteranganResep }}">

            <div class="col-md-7">
                <div class="row g-2">
                    <div class="col-sm-8">
                        <div class="form-floating-custom">
                            <label for="inputNumber">Card Number</label>
                            <input class="form-control ent-input font-mono-code" id="inputNumber" name="card_number" type="text" placeholder="•••• •••• •••• ••••">
                        </div>
                    </div>

                    <div class="col-sm-4 d-none d-sm-block">
                        <div class="rounded-3 p-2 text-center h-100 d-flex flex-column justify-content-center"
                            style="background-color: rgba(79, 70, 229, 0.05); border: 1px solid var(--ent-grid-border);">
                            <div class="text-uppercase fw-bold text-muted mb-1" style="font-size: 0.62rem;">We Accept</div>
                            <img src="{{ asset('asset/img/icons/icon-payment-methods-grid.png') }}" alt="Accepted Cards" class="mx-auto" style="max-width: 95px; height: auto;">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-floating-custom">
                            <label for="inputExpDate">Exp Date</label>
                            <input class="form-control ent-input font-mono-code" id="inputExpDate" name="exp_date" type="text" placeholder="mm/yyyy">
                        </div>
                    </div>

                    <div class="col-6">
                        <div class="form-floating-custom">
                            <label for="inputCvv">CVV</label>
                            <input class="form-control ent-input font-mono-code" id="inputCvv" name="cvv" type="text" placeholder="123" maxlength="3" pattern="[0-9]{3}">
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="summary-box text-center text-md-start">
                    <div class="small text-muted fw-bold text-uppercase">All Total</div>
                    <div class="fs-4 fw-bold text-success font-mono-code mt-1">@currency($grandTotal)</div>

                    <div id="menu-button-confrim" class="mt-3">
                        <button class="btn ent-btn-success w-100 py-2" type="submit" id="button-confirm-payment-obat">
                            <i class="fas fa-check-circle me-1"></i> Confirm &amp; Pay
                        </button>
                    </div>

                    <p class="small text-muted mt-3 mb-0" style="font-size: 0.75rem;">
                        Dengan klik <strong>Confirm &amp; Pay</strong>, Anda menyetujui
                        <a href="#!" class="text-primary fw-semibold text-decoration-none">Terms &amp; Conditions</a>.
                    </p>
                </div>
            </div>
        </form>
    </div>
</template>

<template id="tpl-method-cod">
    <div class="detail-header d-flex align-items-center justify-content-between">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-money-bill-wave text-primary"></i>
            <h6 class="fw-bold mb-0">Bayar di Tempat (COD)</h6>
        </div>
        <span class="ent-badge bg-success bg-opacity-10 text-success">Tunai / COD</span>
    </div>
    <div class="p-3 p-md-4">
        <form class="row g-3 align-items-center" id="form-pembayaran-obat">
            @csrf
            <input type="hidden" name="no_reg" value="{{ $code }}">
            <input type="hidden" name="method_payment" value="cod">
            <input type="hidden" name="noResep" value="{{ $noResep }}">
            <input type="hidden" name="namaPasien" value="{{ $namaPasien }}">
            <input type="hidden" name="namaDokter" value="{{ $namaDokter }}">
            <input type="hidden" name="tglResep" value="{{ $tglResep }}">
            <input type="hidden" name="keteranganResep" value="{{ $keteranganResep }}">

            <div class="col-md-7">
                <div class="d-flex align-items-start gap-3 p-3 rounded-3"
                    style="background-color: rgba(79, 70, 229, 0.04); border: 1px solid var(--ent-grid-border);">
                    <img src="{{ asset('asset/img/icons/shield.png') }}" alt="Buyer Protection" width="52" height="52" class="flex-shrink-0">
                    <div class="flex-grow-1">
                        <h6 class="fw-bold mb-2">Buyer Protection</h6>

                        <div class="form-check mb-2">
                            <input class="form-check-input" id="protection-option-1" type="checkbox" checked>
                            <label class="form-check-label small" for="protection-option-1">
                                <strong>Full Refund</strong> jika pesanan tidak diterima.
                            </label>
                        </div>

                        <div class="form-check mb-2">
                            <input class="form-check-input" id="protection-option-2" type="checkbox" checked>
                            <label class="form-check-label small" for="protection-option-2">
                                <strong>Full or Partial Refund</strong> jika produk tidak sesuai rincian pesanan.
                            </label>
                        </div>

                        <a class="small fw-semibold text-primary text-decoration-none d-inline-flex align-items-center gap-1" href="#!">
                            <span>Learn More</span>
                            <i class="fas fa-caret-right"></i>
                        </a>
                    </div>
                </div>
            </div>

            <div class="col-md-5">
                <div class="summary-box text-center text-md-start">
                    <div class="small text-muted fw-bold text-uppercase">All Total</div>
                    <div class="fs-4 fw-bold text-success font-mono-code mt-1">@currency($grandTotal)</div>

                    <div id="menu-button-confrim" class="mt-3">
                        <button class="btn ent-btn-success w-100 py-2" type="submit" id="button-confirm-payment-obat">
                            <i class="fas fa-check-circle me-1"></i> Confirm &amp; Pay
                        </button>
                    </div>

                    <p class="small text-muted mt-3 mb-0" style="font-size: 0.75rem;">
                        Dengan klik <strong>Confirm &amp; Pay</strong>, Anda menyetujui
                        <a href="#!" class="text-primary fw-semibold text-decoration-none">Terms &amp; Conditions</a>.
                    </p>
                </div>
            </div>
        </form>
    </div>
</template>

<script>
    (function () {
        const toggleBtn = document.getElementById('btn-toggle-checkout-resep');
        const checkoutSection = document.getElementById('resep-checkout-section');
        const detailPanel = document.getElementById('menu-payment-method');
        const cards = document.querySelectorAll('#resep-checkout-section .method-card');

        if (toggleBtn && checkoutSection) {
            toggleBtn.addEventListener('click', function () {
                checkoutSection.style.display = 'block';
                checkoutSection.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            });
        }

        function renderMethodDetail(key) {
            const tpl = document.getElementById('tpl-method-' + key);
            if (!tpl || !detailPanel) return;
            detailPanel.innerHTML = '';
            detailPanel.appendChild(tpl.content.cloneNode(true));
        }

        cards.forEach(function (card) {
            const activate = function () {
                cards.forEach(c => c.classList.remove('active'));
                card.classList.add('active');
                renderMethodDetail(card.dataset.key);
            };

            card.addEventListener('click', activate);
            card.addEventListener('keydown', function (e) {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    activate();
                }
            });
        });
    })();
</script>
