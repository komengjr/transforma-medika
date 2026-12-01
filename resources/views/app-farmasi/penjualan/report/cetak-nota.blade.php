<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cetak Nota Farmasi - {{ $order->farm_order_data_code }}</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f8fafc;
            color: #0f172a;
        }
        .font-mono-code {
            font-family: 'JetBrains Mono', monospace;
        }
        .nota-paper {
            max-width: 820px;
            margin: 24px auto;
            background: #ffffff;
            border: 1px solid #e2e8f0;
            border-radius: 14px;
            padding: 24px;
            box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.08);
        }
        .summary-box {
            background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 60%, #1d4ed8 100%);
            color: #ffffff;
            border-radius: 12px;
            padding: 16px;
        }
        @media print {
            body {
                background: #ffffff !important;
            }
            .no-print {
                display: none !important;
            }
            .nota-paper {
                margin: 0 !important;
                max-width: 100% !important;
                border: none !important;
                box-shadow: none !important;
                padding: 8px !important;
            }
        }
    </style>
</head>
<body>
    <div class="nota-paper">
        <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 pb-3 mb-3 border-bottom">
            <div class="d-flex align-items-center gap-3">
                <img src="{{ asset('img/favicon.png') }}" alt="Logo" width="40">
                <div>
                    <h5 class="fw-bold mb-0">{{ Env('APP_LABEL', 'Unit Farmasi') }}</h5>
                    <div class="small text-muted font-mono-code">No. Nota: <strong>{{ $order->farm_order_data_code }}</strong></div>
                </div>
            </div>

            <div class="d-flex align-items-center gap-2 no-print">
                <button type="button" class="btn btn-primary btn-sm fw-semibold" onclick="window.print()">
                    <i class="fas fa-print me-1"></i> Cetak Sekarang
                </button>
                <button type="button" class="btn btn-outline-secondary btn-sm fw-semibold" onclick="window.close()">
                    <i class="fas fa-times me-1"></i> Tutup
                </button>
            </div>
        </div>

        <div class="row g-3 mb-3 small">
            <div class="col-6">
                <div class="p-3 rounded-3 border bg-light-subtle h-100">
                    <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">Pembeli / Pasien</div>
                    @if ($pasien)
                        <div class="fw-bold fs-6">{{ $pasien->farm_order_data_pasien_name }}</div>
                        <div class="text-muted">Tipe: <strong>RESEP</strong> @if(!empty($pasien->farm_order_data_pasien_no)) ({{ $pasien->farm_order_data_pasien_no }}) @endif</div>
                    @else
                        <div class="fw-bold fs-6">Umum / Non-Resep</div>
                        <div class="text-muted">Tipe: <strong>NON RESEP</strong></div>
                    @endif
                </div>
            </div>
            <div class="col-6">
                <div class="p-3 rounded-3 border bg-light-subtle h-100">
                    <div class="text-uppercase text-muted fw-bold mb-1" style="font-size: 0.7rem;">Informasi Transaksi</div>
                    <div>Tanggal: <strong class="font-mono-code">{{ $order->farm_order_data_date ?? $order->created_at }}</strong></div>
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

        <div class="table-responsive border rounded-3 mb-3">
            <table class="table table-bordered align-middle mb-0 small">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>Nama Obat / Racikan</th>
                        <th class="text-center" style="width: 75px;">Qty</th>
                        <th class="text-end" style="width: 135px;">Harga</th>
                        <th class="text-end" style="width: 145px;">Subtotal</th>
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
                            <td>
                                <div class="fw-bold">
                                    {{ $item->nama_item }}
                                    @if ($isRacikan)
                                        <span class="badge bg-info text-dark ms-1">RACIKAN</span>
                                    @endif
                                </div>
                                @if ($isRacikan)
                                    @if ($jasa > 0)
                                        <small class="text-primary d-block">Jasa &amp; Kemasan Racik: @currency($jasa)</small>
                                    @endif
                                    @if ($bahanList->count() > 0)
                                        <ul class="list-unstyled mb-0 mt-1 ps-2 border-start border-2 border-info">
                                            @foreach ($bahanList as $b)
                                                <li class="text-muted small font-mono-code">
                                                    &bull; {{ $b->nama_bahan }} ({{ $b->qty_total }} &times; @currency($b->harga_satuan))
                                                </li>
                                            @endforeach
                                        </ul>
                                    @endif
                                @else
                                    <small class="text-muted font-mono-code">Kode: {{ $item->farm_data_obat_code ?? '-' }}</small>
                                @endif
                            </td>
                            <td class="text-center font-mono-code fw-bold">{{ $qty }}</td>
                            <td class="text-end font-mono-code">@currency($harga)</td>
                            <td class="text-end font-mono-code fw-bold">@currency($sub)</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-3 text-muted">Tidak ada item pada nota ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="d-flex justify-content-end">
            <div class="summary-box" style="min-width: 280px;">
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
                <div class="d-flex justify-content-between align-items-center pt-2 mt-2 border-top border-light border-opacity-25">
                    <span class="fw-bold small text-uppercase">Total Bayar</span>
                    <span class="font-mono-code fw-bold fs-5 text-info">@currency($grandTotal)</span>
                </div>
            </div>
        </div>
    </div>

    @if (!empty($autoPrint))
    <script>
        window.addEventListener('load', function () {
            setTimeout(function () {
                window.print();
            }, 250);
        });
    </script>
    @endif
</body>
</html>
