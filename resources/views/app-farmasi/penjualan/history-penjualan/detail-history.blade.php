<style>
    .detail-ent-wrap {
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--bs-body-color);
    }

    .detail-ent-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .detail-ent-banner::before {
        content: '';
        position: absolute;
        top: -55%;
        right: -5%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.22) 0%, transparent 70%);
        pointer-events: none;
    }

    .detail-ent-glass {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .detail-ent-card {
        border: 1px solid rgba(99, 102, 241, 0.28);
        border-radius: 14px;
        background-color: var(--ent-card-surface, var(--bs-body-bg));
        box-shadow: 0 4px 18px -4px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .detail-ent-card-header {
        background-color: rgba(79, 70, 229, 0.07);
        border-bottom: 1px solid rgba(99, 102, 241, 0.24);
    }

    .detail-ent-summary {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #1d4ed8 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 14px;
        color: #ffffff;
    }

    .detail-ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .detail-font-mono {
        font-family: 'JetBrains Mono', monospace;
    }

    @media print {
        .no-print-detail {
            display: none !important;
        }
        .detail-ent-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
</style>

<div class="modal-body p-0 detail-ent-wrap">
    <!-- HEADER BANNER ENTERPRISE -->
    <div class="detail-ent-banner py-3 px-4 pe-5">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 position-relative" style="z-index: 2;">
            <div class="d-flex align-items-center gap-3">
                <div class="detail-ent-glass d-flex align-items-center justify-content-center flex-shrink-0" style="width: 48px; height: 48px;">
                    <i class="fas fa-file-invoice-dollar text-info fs-3"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="detail-ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                            <i class="fas fa-receipt me-1"></i> INVOICE FARMASI
                        </span>
                        <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">{{ Env('APP_LABEL') }} Management System</span>
                    </div>
                    <h5 class="mb-0 fw-bold text-white" id="staticBackdropLabel" style="letter-spacing: -0.01em;">
                        Detail Invoice <span class="fw-normal" style="color: #cbd5e1;">/ Nota Penjualan</span>
                    </h5>
                </div>
            </div>

            <div class="d-flex flex-wrap align-items-center gap-2 no-print-detail me-4">
                @if ($isPostedJurnal ?? false)
                    <span class="detail-ent-badge" style="background: rgba(16, 185, 129, 0.22); border: 1px solid rgba(16, 185, 129, 0.45); color: #6ee7b7;">
                        <i class="fas fa-check-circle me-1"></i> POSTED JURNAL
                        @if (!empty($noJurnal)) &bull; {{ $noJurnal }} @endif
                    </span>
                @else
                    <span class="detail-ent-badge" style="background: rgba(244, 63, 94, 0.22); border: 1px solid rgba(244, 63, 94, 0.45); color: #fda4af;">
                        <i class="fas fa-clock me-1"></i> BELUM POSTED JURNAL
                    </span>
                @endif
            </div>
        </div>
    </div>

    <div class="p-3 p-md-4">
        <!-- TOP ACTION BAR -->
        <div class="detail-ent-card mb-3">
            <div class="card-body p-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-hashtag text-primary"></i>
                    <span class="fw-semibold text-secondary small">No. Nota / Order:</span>
                    <span class="fw-bold text-primary detail-font-mono fs-2">{{ $order->farm_order_data_code ?? $code }}</span>
                </div>

                <div class="d-flex flex-wrap align-items-center gap-2 no-print-detail">
                    @if ($isPostedJurnal ?? false)
                        <span class="detail-ent-badge bg-success bg-opacity-15 text-success border border-success border-opacity-25">
                            <i class="fas fa-book me-1"></i> Jurnal: Posted
                            @if (!empty($noJurnal)) ({{ $noJurnal }}) @endif
                        </span>
                    @else
                        <span class="detail-ent-badge bg-danger bg-opacity-15 text-white border border-danger border-opacity-25">
                            <i class="fas fa-exclamation-circle me-1"></i> Jurnal: Unposted
                        </span>
                    @endif

                    <button class="btn ent-btn ent-btn-primary btn-sm px-3 py-1.5" type="button" onclick="window.print()">
                        <i class="fas fa-print me-1"></i> Print Nota
                    </button>
                </div>
            </div>
        </div>

        <!-- INVOICE MAIN CARD -->
        <div class="detail-ent-card">
            <div class="detail-ent-card-header p-3 p-md-4">
                <div class="row align-items-center gy-3">
                    <div class="col-sm-6 d-flex align-items-center gap-3">
                        <div class="rounded-3 p-2 d-flex align-items-center justify-content-center" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(99, 102, 241, 0.25); width: 54px; height: 54px;">
                            <img src="{{ asset('img/favicon.png') }}" alt="logo" width="36">
                        </div>
                        <div>
                            <h6 class="fw-bold mb-0">{{ Env('APP_LABEL', 'Sistem Farmasi') }}</h6>
                            <small class="text-secondary">Layanan Kesehatan &amp; Farmasi Terpadu</small>
                        </div>
                    </div>

                    <div class="col-sm-6 text-sm-end">
                        <h4 class="mb-1 text-uppercase fw-bolder text-primary detail-font-mono" style="letter-spacing: 0.04em;">INVOICE</h4>
                        <span class="detail-ent-badge bg-white bg-opacity-15 text-success">
                            <i class="fas fa-check-circle me-1"></i> LUNAS / SELESAI
                        </span>
                    </div>
                </div>
            </div>

            <div class="card-body p-3 p-md-4">
                <!-- INFORMASI PASIEN & METADATA TRANSAKSI -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: rgba(79, 70, 229, 0.04); border: 1px solid rgba(99, 102, 241, 0.22);">
                            <div class="text-uppercase fw-bold text-secondary mb-2" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                <i class="fas fa-user-injured text-primary me-1"></i> Informasi Pembeli / Pasien
                            </div>
                            @if ($pasien)
                                <h6 class="fw-bold mb-1">{{ $pasien->farm_order_data_pasien_name }}</h6>
                                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                                    <span class="detail-ent-badge bg-primary text-white">RESEP DOKTER</span>
                                    @if (!empty($pasien->farm_order_data_pasien_no))
                                        <span class="small fw-semibold detail-font-mono text-secondary">No. Resep: {{ $pasien->farm_order_data_pasien_no }}</span>
                                    @endif
                                </div>
                                @if (!empty($pasien->farm_order_data_pasien_desc))
                                    <small class="text-secondary d-block mt-1">Ket: {{ $pasien->farm_order_data_pasien_desc }}</small>
                                @endif
                            @else
                                <h6 class="fw-bold mb-1">Umum / Non-Resep</h6>
                                <span class="detail-ent-badge bg-warning text-dark">NON RESEP (BEBAS)</span>
                            @endif
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="p-3 rounded-3 h-100" style="background: rgba(79, 70, 229, 0.04); border: 1px solid rgba(99, 102, 241, 0.22);">
                            <div class="text-uppercase fw-bold text-secondary mb-2" style="font-size: 0.68rem; letter-spacing: 0.04em;">
                                <i class="fas fa-info-circle text-primary me-1"></i> Detail Transaksi &amp; Akuntansi
                            </div>
                            <table class="table table-sm table-borderless mb-0" style="font-size: 0.8rem;">
                                <tbody>
                                    <tr>
                                        <td class="text-secondary py-1 ps-0" style="width: 155px;">No. Order / Nota</td>
                                        <td class="fw-bold detail-font-mono py-1">: {{ $order->farm_order_data_code ?? $code }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary py-1 ps-0">Tanggal Transaksi</td>
                                        <td class="fw-bold detail-font-mono py-1">: {{ $order->farm_order_data_date ?? date('Y-m-d H:i:s') }}</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary py-1 ps-0">Metode Pembayaran</td>
                                        <td class="fw-bold py-1">: Tunai / Kasir</td>
                                    </tr>
                                    <tr>
                                        <td class="text-secondary py-1 ps-0">Posting Jurnal</td>
                                        <td class="fw-bold py-1">
                                            :
                                            @if ($isPostedJurnal ?? false)
                                                <span class="text-success">
                                                    <i class="fas fa-check-circle me-1"></i>Sudah Diposting
                                                    @if (!empty($noJurnal)) <span class="detail-font-mono">({{ $noJurnal }})</span> @endif
                                                    @if (!empty($tglJurnal)) &bull; <small class="detail-font-mono">{{ $tglJurnal }}</small> @endif
                                                </span>
                                            @else
                                                <span class="text-danger">
                                                    <i class="fas fa-times-circle me-1"></i>Belum Diposting ke Jurnal
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>

                <!-- TABEL RINCIAN OBAT & RACIKAN -->
                <div class="table-responsive rounded-3 mb-4" style="border: 1px solid rgba(99, 102, 241, 0.28);">
                    <table class="table table-custom align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="text-center" style="width: 50px;">No</th>
                                <th class="text-start">Nama Produk / Obat &amp; Racikan</th>
                                <th class="text-center" style="width: 85px;">Qty</th>
                                <th class="text-end" style="width: 145px;">Harga Satuan</th>
                                <th class="text-end" style="width: 155px;">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody>
                            @php
                                $subtotalTotal = 0;
                                $totalJasaTotal = 0;
                                $grandTotal = 0;
                            @endphp

                            @if($listObat->count() > 0)
                                @foreach ($listObat as $idx => $item)
                                    @php
                                        $isRacikan = strtoupper((string) ($item->tipe_item ?? 'NON_RACIK')) === 'RACIKAN';
                                        $qty = (int) ($item->farm_order_data_list_qty ?? 1);
                                        $harga = (float) ($item->farm_order_data_list_price ?? 0);
                                        $jasa = (float) ($item->biaya_jasa ?? 0);
                                        $sub = ($harga * $qty) + $jasa;

                                        $subtotalTotal += ($harga * $qty);
                                        $totalJasaTotal += $jasa;
                                        $grandTotal += $sub;

                                        $bahanList = isset($racikanDetails)
                                            ? $racikanDetails->get($item->farm_order_data_list_code, collect())
                                            : collect();
                                    @endphp
                                    <tr>
                                        <td class="text-center detail-font-mono fw-bold">{{ $idx + 1 }}</td>
                                        <td class="text-start">
                                            <div class="d-flex align-items-center flex-wrap gap-2">
                                                <span class="fw-bold">{{ $item->nama_item }}</span>
                                                @if ($isRacikan)
                                                    <span class="detail-ent-badge bg-info text-dark">
                                                        <i class="fas fa-mortar-pestle me-1"></i> RACIKAN
                                                    </span>
                                                @endif
                                            </div>

                                            @if ($isRacikan)
                                                @if ($jasa > 0)
                                                    <small class="text-primary d-block fw-semibold mt-0.5">
                                                        Termasuk Kemasan &amp; Jasa Racik: @currency($jasa)
                                                    </small>
                                                @endif
                                                @if ($bahanList->count() > 0)
                                                    <ul class="list-unstyled mb-0 mt-1 ps-2 border-start border-2 border-info">
                                                        @foreach ($bahanList as $b)
                                                            <li class="text-secondary small detail-font-mono">
                                                                &bull; {{ $b->nama_bahan }} ({{ $b->qty_total }} &times; @currency($b->harga_satuan))
                                                            </li>
                                                        @endforeach
                                                    </ul>
                                                @endif
                                            @else
                                                <small class="text-secondary detail-font-mono">Kode: {{ $item->farm_data_obat_code ?? '-' }}</small>
                                            @endif
                                        </td>
                                        <td class="text-center detail-font-mono fw-bold">{{ $qty }}</td>
                                        <td class="text-end detail-font-mono">@currency($harga)</td>
                                        <td class="text-end detail-font-mono fw-bold text-primary">@currency($sub)</td>
                                    </tr>
                                @endforeach
                            @else
                                <tr>
                                    <td colspan="5" class="text-center py-4 text-secondary fw-semibold">
                                        <i class="fas fa-info-circle me-1"></i> Tidak ada rincian obat pada order ini.
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>

                <!-- RINGKASAN TOTAL PEMBAYARAN -->
                <div class="row justify-content-end">
                    <div class="col-md-6 col-lg-5">
                        <div class="detail-ent-summary p-3">
                            <div class="d-flex justify-content-between align-items-center small text-white-50 mb-1">
                                <span>Subtotal Item</span>
                                <span class="detail-font-mono fw-semibold text-white">@currency($subtotalTotal)</span>
                            </div>
                            @if ($totalJasaTotal > 0)
                            <div class="d-flex justify-content-between align-items-center small text-white-50 mb-1">
                                <span>Jasa &amp; Kemasan Racik</span>
                                <span class="detail-font-mono fw-semibold text-white">@currency($totalJasaTotal)</span>
                            </div>
                            @endif
                            <div class="d-flex justify-content-between align-items-center small text-white-50 pb-2 mb-2" style="border-bottom: 1px solid rgba(255, 255, 255, 0.16);">
                                <span>Diskon / PPN</span>
                                <span class="detail-font-mono fw-semibold text-white">Rp 0</span>
                            </div>
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-uppercase" style="font-size: 0.78rem; letter-spacing: 0.03em;">Total Pembayaran</span>
                                <span class="detail-font-mono fw-bold fs-3" style="color: #93c5fd;">@currency($grandTotal)</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- FOOTER CATATAN -->
            <div class="card-footer py-3 px-4" style="background: rgba(79, 70, 229, 0.05); border-top: 1px solid rgba(99, 102, 241, 0.24);">
                <small class="text-secondary">
                    <strong>Catatan:</strong> Terima kasih atas kunjungan dan pembelian Anda di unit farmasi kami. Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.
                </small>
            </div>
        </div>
    </div>
</div>

<div class="modal-footer px-4 py-3 no-print-detail" style="border-top: 1px solid rgba(99, 102, 241, 0.24);">
    <button type="button" class="btn btn-outline-secondary ent-btn px-4" data-bs-dismiss="modal">
        <i class="fas fa-times me-1"></i> Tutup
    </button>
</div>
