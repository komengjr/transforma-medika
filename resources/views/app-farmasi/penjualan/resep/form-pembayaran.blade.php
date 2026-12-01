<style>
    .ent-resep-payment-picker {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
        font-family: 'Plus Jakarta Sans', system-ui, -apple-system, sans-serif;
        color: var(--ent-text);
    }

    [data-bs-theme="dark"] .ent-resep-payment-picker,
    .dark .ent-resep-payment-picker {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
    }

    .ent-resep-payment-picker .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .ent-resep-payment-picker .methods-list {
        display: flex;
        flex-direction: column;
        gap: 10px;
    }

    .ent-resep-payment-picker .method-card {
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
    }

    .ent-resep-payment-picker .method-card:hover {
        transform: translateY(-1px);
        border-color: var(--ent-indigo);
        background-color: rgba(79, 70, 229, 0.05);
        box-shadow: 0 8px 20px -6px rgba(79, 70, 229, 0.18);
    }

    .ent-resep-payment-picker .method-card.active {
        border-color: var(--ent-indigo);
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.14) 0%, rgba(67, 56, 202, 0.08) 100%);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.16);
    }

    .ent-resep-payment-picker .method-left {
        display: flex;
        align-items: center;
        gap: 10px;
    }

    .ent-resep-payment-picker .method-indicator {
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

    .ent-resep-payment-picker .method-card.active .method-indicator {
        border-color: var(--ent-indigo);
        background-color: var(--ent-indigo);
    }

    .ent-resep-payment-picker .method-card.active .method-indicator::after {
        content: '';
        width: 6px;
        height: 6px;
        border-radius: 999px;
        background-color: #ffffff;
    }

    .ent-resep-payment-picker .method-label {
        font-weight: 700;
        font-size: 0.84rem;
    }

    .ent-resep-payment-picker .method-icons {
        display: flex;
        gap: 6px;
        align-items: center;
        flex-wrap: wrap;
        justify-content: flex-end;
    }

    .ent-resep-payment-picker .icon-wrap {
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

    .ent-resep-payment-picker .method-icons svg {
        width: 28px;
        height: 16px;
    }

    .ent-resep-payment-picker .method-detail-panel {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--ent-surface);
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.08);
        min-height: 220px;
        overflow: hidden;
    }

    @media (max-width: 520px) {
        .ent-resep-payment-picker .icon-wrap {
            width: 34px;
            height: 22px;
        }

        .ent-resep-payment-picker .method-icons svg {
            width: 22px;
            height: 14px;
        }
    }
</style>

<div class="ent-resep-payment-picker p-3 p-md-4">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-2 mb-3">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-credit-card text-primary"></i>
            <h6 class="fw-bold mb-0">Pilih Metode Pembayaran</h6>
        </div>
        <span class="ent-badge bg-primary bg-opacity-10 text-primary">
            <i class="fas fa-prescription me-1"></i> Checkout Resep
        </span>
    </div>

    <div class="row g-3 align-items-start">
        <div class="col-lg-5">
            <div class="methods-list">
                <label class="method-card" data-key="cod" id="button-pilih-method" tabindex="0">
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
                </label>

                <label class="method-card" data-key="bank" id="button-pilih-method" tabindex="0">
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
                </label>

                <label class="method-card" data-key="ewallet" id="button-pilih-method" tabindex="0">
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
                </label>

                <label class="method-card" data-key="card" id="button-pilih-method" tabindex="0">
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
                </label>
            </div>
        </div>

        <div class="col-lg-7">
            <div class="method-detail-panel" id="menu-payment-method">
                <div class="p-4 text-center text-muted py-5">
                    <i class="fas fa-hand-pointer text-primary fs-4 mb-2 d-block"></i>
                    <div class="fw-semibold small">Pilih salah satu metode pembayaran di samping untuk menampilkan rincian form.</div>
                </div>
            </div>
        </div>
    </div>
</div>

@php
    $no = mt_rand(1000, 9999);
@endphp
<script>
    (function () {
        const labels = document.querySelectorAll('.ent-resep-payment-picker .method-card');
        let selectedKey = null;

        function setActive(el) {
            labels.forEach(l => l.classList.remove('active'));
            el.classList.add('active');
            selectedKey = el.dataset.key;
        }

        labels.forEach(l => {
            l.addEventListener('click', () => setActive(l));
            l.addEventListener('keydown', e => {
                if (e.key === 'Enter' || e.key === ' ') {
                    e.preventDefault();
                    setActive(l);
                    l.click();
                }
            });
        });
    })();
</script>
