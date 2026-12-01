<style>
    @media print {
        body * {
            visibility: hidden !important;
        }
        #areaCetakNotaFarmasi,
        #areaCetakNotaFarmasi * {
            visibility: visible !important;
        }
        #areaCetakNotaFarmasi {
            position: fixed;
            left: 0;
            top: 0;
            width: 100%;
            background: #ffffff !important;
            color: #000000 !important;
            padding: 16px;
        }
        .no-print-nota {
            display: none !important;
        }
    }
</style>

<div id="areaCetakNotaFarmasi" class="p-2">
    <!-- BAR AKSI & STATUS -->
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 p-3 rounded-3 mb-3"
        style="background: rgba(79, 70, 229, 0.06); border: 1px solid rgba(99, 102, 241, 0.28);">
        <div class="d-flex align-items-center gap-2">
            <img src="{{ asset('img/favicon.png') }}" alt="Logo" width="32">
            <div>
                <div class="fw-bold">{{ Env('APP_LABEL', 'Unit Farmasi') }}</div>
                <div class="small text-secondary font-mono-code">No. Nota: {{ $order->farm_order_data_code }}</div>
            </div>
        </div>

        <div class="d-flex align-items-center gap-2 no-print-nota">
            @if ($isPostedJurnal)
                <span class="ent-badge bg-success text-white">
                    <i class="fas fa-check-circle me-1"></i> Posted Jurnal
                    @if (!empty($noJurnal)) &bull; {{ $noJurnal }} @endif
                </span>
            @else
                <span class="ent-badge bg-warning text-dark">
                    <i class="fas fa-clock me-1"></i> Belum Posted
                </span>
            @endif

            <button type="button" class="btn ent-btn ent-btn-primary btn-sm px-3 py-1.5" onclick="window.print()">
                <i class="fas fa-print me-1"></i> Cetak Sekarang
            </button>
        </div>
    </div>

    <!-- INFO PASIEN & TRANSAKSI -->
    <div class="row g-2 mb-3 small">
        <div class="col-md-6">
            <div class="p-2.5 rounded-3 h-100" style="border: 1px solid rgba(99, 102, 241, 0.22);">
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.66rem;">Pembeli / Pasien</div>
                @if ($pasien)
                    <div class="fw-bold mt-1">{{ $pasien->farm_order_data_pasien_name }}</div>
                    <div class="text-secondary">
                        Tipe: <span class="fw-semibold text-primary">RESEP</span>
                        @if (!empty($pasien->farm_order_data_pasien_no))
                            (No. Resep: {{ $pasien->farm_order_data_pasien_no }})
                        @endif
                    </div>
                @else
                    <div class="fw-bold mt-1">Umum / Non-Resep</div>
                    <div class="text-secondary">Tipe: <span class="fw-semibold">NON RESEP</span></div>
                @endif
            </div>
        </div>

        <div class="col-md-6">
            <div class="p-2.5 rounded-3 h-100" style="border: 1px solid rgba(99, 102, 241, 0.22);">
                <div class="text-secondary fw-bold text-uppercase" style="font-size: 0.66rem;">Metadata Nota</div>
                <div class="mt-1">Tanggal: <strong class="font-mono-code">{{ $order->farm_order_data_date ?? $order->created_at }}</strong></div>
                <div>Jenis: <strong>{{ $order->farm_order_data_type ?? 'FARMASI' }}</strong></div>
                <div>Jurnal:
                    @if ($isPostedJurnal)
                        <strong class="text-success">Posted {{ $noJurnal ? '(' . $noJurnal . ')' : '' }}</strong>
                    @else
                        <strong class="text-danger">Belum Posted</strong>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- TABEL RINCIAN ITEM OBAT & RACIKAN -->
    <div class="table-responsive rounded-3 mb-3" style="border: 1px solid rgba(99, 102, 241, 0.28);">
        <table class="table table-custom align-middle mb-0">
            <thead>
                <tr>
                    <th class="text-center" style="width: 45px;">No</th>
                    <th class="text-start">Nama Obat / Racikan</th>
                    <th class="text-center" style="width: 70px;">Qty</th>
                    <th class="text-end" style="width: 130px;">Harga</th>
                    <th class="text-end" style="width: 140px;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @php
                    $subtotalItem = 0;
                    $totalJasa = 0;
                    $grandTotal = 0;
                @endphp

                @forelse ($listObat as $idx => $item)
                    @php
                        $isRacikan = strtoupper((string) ($item->tipe_item ?? 'NON_RACIK')) === 'RACIKAN';
                        $qty = (int) ($item->farm_order_data_list_qty ?? 1);
                        $harga = (float) ($item->farm_order_data_list_price ?? 0);
                        $jasa = (float) ($item->biaya_jasa ?? 0);
                        $sub = ($harga * $qty) + $jasa;

                        $subtotalItem += ($harga * $qty);
                        $totalJasa += $jasa;
                        $grandTotal += $sub;

                        $bahanList = isset($racikanDetails)
                            ? $racikanDetails->get($item->farm_order_data_list_code, collect())
                            : collect();
                    @endphp
                    <tr>
                        <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                        <td class="text-start">
                            <div class="fw-bold">
                                {{ $item->nama_item }}
                                @if ($isRacikan)
                                    <span class="ent-badge bg-info text-dark ms-1">RACIKAN</span>
                                @endif
                            </div>

                            @if ($isRacikan)
                                @if ($jasa > 0)
                                    <small class="text-primary d-block">Jasa &amp; Kemasan Racik: @currency($jasa)</small>
                                @endif
                                @if ($bahanList->count() > 0)
                                    <ul class="list-unstyled mb-0 mt-1 ps-2 border-start border-2 border-info">
                                        @foreach ($bahanList as $b)
                                            <li class="text-secondary small font-mono-code">
                                                &bull; {{ $b->nama_bahan }} ({{ $b->qty_total }} &times; @currency($b->harga_satuan))
                                            </li>
                                        @endforeach
                                    </ul>
                                @endif
                            @else
                                <small class="text-secondary font-mono-code">Kode: {{ $item->farm_data_obat_code ?? '-' }}</small>
                            @endif
                        </td>
                        <td class="text-center font-mono-code fw-bold">{{ $qty }}</td>
                        <td class="text-end font-mono-code">@currency($harga)</td>
                        <td class="text-end font-mono-code fw-bold text-primary">@currency($sub)</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-3 text-secondary">Tidak ada item pada nota ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- TOTAL PEMBAYARAN -->
    <div class="d-flex justify-content-end">
        <div class="p-3 rounded-3" style="min-width: 270px; background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #1d4ed8 100%); color: #ffffff;">
            <div class="d-flex justify-content-between small text-white-50 mb-1">
                <span>Subtotal Item</span>
                <span class="font-mono-code text-white">@currency($subtotalItem)</span>
            </div>
            @if ($totalJasa > 0)
                <div class="d-flex justify-content-between small text-white-50 mb-1">
                    <span>Jasa &amp; Kemasan Racik</span>
                    <span class="font-mono-code text-white">@currency($totalJasa)</span>
                </div>
            @endif
            <div class="d-flex justify-content-between align-items-center pt-2 mt-2" style="border-top: 1px solid rgba(255,255,255,0.2);">
                <span class="fw-bold small text-uppercase">Total Bayar</span>
                <span class="font-mono-code fw-bold fs-6" style="color: #93c5fd;">@currency($grandTotal)</span>
            </div>
        </div>
    </div>
</div>
