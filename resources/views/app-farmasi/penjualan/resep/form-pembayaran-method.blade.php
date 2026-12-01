<style>
    .ent-resep-method-detail {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: var(--ent-text);
    }

    [data-bs-theme="dark"] .ent-resep-method-detail,
    .dark .ent-resep-method-detail {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    .ent-resep-method-detail .detail-header {
        background-color: rgba(79, 70, 229, 0.06);
        border-bottom: 1px solid var(--ent-grid-border);
        padding: 14px 20px;
    }

    .ent-resep-method-detail .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-resep-method-detail .form-floating-custom {
        position: relative;
    }

    .ent-resep-method-detail .form-floating-custom label {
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

    .ent-resep-method-detail .ent-input {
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

    .ent-resep-method-detail .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-resep-method-detail .ent-btn-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        font-size: 0.85rem;
        border-radius: 10px;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
        transition: all 0.18s ease;
    }

    .ent-resep-method-detail .ent-btn-success:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-resep-method-detail .summary-box {
        background-color: rgba(79, 70, 229, 0.05);
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 16px;
    }

    .ent-resep-method-detail .font-mono-code {
        font-family: 'JetBrains Mono', ui-monospace, SFMono-Regular, monospace;
    }
</style>

<div class="ent-resep-method-detail">
    @if ($key == 'bank')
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

    @elseif ($key == 'ewallet')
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

    @elseif ($key == 'card')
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
                        <div class="fs-4 fw-bold text-success font-mono-code mt-1">@currency($total->total)</div>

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

    @elseif ($key == 'cod')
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
                        <div class="fs-4 fw-bold text-success font-mono-code mt-1">@currency($total->total)</div>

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
    @endif
</div>
