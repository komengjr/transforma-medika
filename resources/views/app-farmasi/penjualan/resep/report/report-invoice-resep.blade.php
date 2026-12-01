<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <title>Nota Penjualan Resep - {{ $no_reg }}</title>
    <style>
        @page {
            size: a6 portrait;
            margin: 6mm;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: Helvetica, Arial, sans-serif;
            font-size: 8px;
            line-height: 1.35;
            color: #1e293b;
            background-color: #ffffff;
        }

        .page-wrap {
            width: 100%;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        /* Header */
        .header-tbl {
            border-bottom: 1px solid #0f172a;
            margin-bottom: 6px;
        }

        .header-tbl td {
            padding: 0 0 5px 0;
            vertical-align: middle;
        }

        .brand-logo {
            height: 22px;
            width: auto;
            margin-bottom: 2px;
        }

        .brand-title {
            margin: 0;
            font-size: 11px;
            font-weight: 800;
            color: #0284c7;
        }

        .brand-sub {
            margin: 1px 0 0 0;
            font-size: 7px;
            color: #475569;
        }

        .doc-label {
            font-size: 8px;
            font-weight: 800;
            color: #0f172a;
            text-transform: uppercase;
        }

        .status-txt {
            font-size: 7px;
            color: #059669;
            font-weight: 700;
            margin-top: 2px;
        }

        /* Info Transaksi & Resep */
        .meta-tbl {
            margin-bottom: 7px;
        }

        .meta-tbl td {
            padding: 1.5px 0;
            vertical-align: top;
            font-size: 7.5px;
        }

        .meta-key {
            font-weight: 700;
            color: #334155;
            white-space: nowrap;
            width: 1%;
            padding-right: 4px;
        }

        .meta-colon {
            width: 1%;
            padding-right: 4px;
            font-weight: 700;
        }

        .barcode-row td {
            padding-top: 6px;
            padding-bottom: 4px;
            text-align: center;
        }

        .mono {
            font-family: "Courier New", Courier, monospace;
            font-weight: 700;
            white-space: nowrap;
        }

        /* Tabel Obat */
        .items-tbl {
            margin-bottom: 7px;
        }

        .items-tbl th {
            background-color: #0284c7;
            color: #ffffff;
            font-size: 7px;
            font-weight: 700;
            text-transform: uppercase;
            padding: 4px 3px;
            white-space: nowrap;
        }

        .items-tbl td {
            padding: 4px 3px;
            border-bottom: 1px solid #e2e8f0;
            font-size: 7.5px;
            vertical-align: middle;
        }

        .text-left {
            text-align: left;
        }

        .text-center {
            text-align: center;
        }

        .text-right {
            text-align: right;
        }

        /* Ringkasan */
        .sum-tbl {
            margin-bottom: 7px;
        }

        .sum-tbl td {
            padding: 2px 3px;
            font-size: 7.5px;
        }

        .sum-tbl tr.total-row td {
            border-top: 1px solid #0f172a;
            border-bottom: 1px solid #0f172a;
            font-size: 8.5px;
            font-weight: 800;
            color: #0f172a;
            padding: 4px 3px;
        }

        /* Catatan & Footer */
        .notes-txt {
            font-size: 6.8px;
            color: #475569;
            margin-bottom: 6px;
        }

        .footer-txt {
            border-top: 1px solid #e2e8f0;
            padding-top: 4px;
            text-align: center;
            font-size: 6.5px;
            color: #64748b;
        }
    </style>
</head>

<body>
    @php
        $total = 0;
        $totalQty = 0;
        $pasienMeta = $pasien ?? null;
        $noResepVal = $noResep ?? ($pasienMeta->farm_order_data_pasien_no ?? '-');
        $namaPasienVal = $namaPasien ?? ($pasienMeta->farm_order_data_pasien_name ?? '-');
        $namaDokterVal = $namaDokter ?? ($pasienMeta->farm_order_data_pasien_doctor ?? '-');
        $tglResepVal = $tglResep ?? ($pasienMeta->farm_order_data_pasien_date ?? date('Y-m-d'));
        $keteranganResepVal = $keteranganResep ?? ($pasienMeta->farm_order_data_pasien_desc ?? '');
        $metodeBayarVal = strtoupper((string) ($method_payment ?? 'COD'));
    @endphp

    <div class="page-wrap">
        <table class="header-tbl">
            <tr>
                <td class="text-left">
                    @if (!empty($image))
                        <img src="data:image/png;base64,{{ $image }}" alt="Logo" class="brand-logo"><br>
                    @endif
                    <h3 class="brand-title">INNOVENTRA FARMA</h3>
                    <p class="brand-sub">Pelayanan Kefarmasian &amp; Obat Resep</p>
                </td>
                <td class="text-right">
                    <div class="doc-label">Nota Resep</div>
                    <div class="status-txt">Lunas / Terproses ({{ $metodeBayarVal }})</div>
                </td>
            </tr>
        </table>

        <table class="meta-tbl">
            <tr>
                <td class="meta-key">No. Nota</td>
                <td class="meta-colon">:</td>
                <td class="text-left"><span class="mono">{{ $no_reg }}</span></td>
            </tr>
            <tr>
                <td class="meta-key">No. Resep</td>
                <td class="meta-colon">:</td>
                <td class="text-left"><span class="mono">{{ $noResepVal ?: '-' }}</span></td>
            </tr>
            <tr>
                <td class="meta-key">Tgl. Resep</td>
                <td class="meta-colon">:</td>
                <td class="text-left"><span class="mono">{{ $tglResepVal ?: '-' }}</span></td>
            </tr>
            <tr>
                <td class="meta-key">Pasien</td>
                <td class="meta-colon">:</td>
                <td class="text-left">{{ $namaPasienVal ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-key">Dokter</td>
                <td class="meta-colon">:</td>
                <td class="text-left">{{ $namaDokterVal ?: '-' }}</td>
            </tr>
            <tr>
                <td class="meta-key">Tgl. Cetak</td>
                <td class="meta-colon">:</td>
                <td class="text-left"><span class="mono">{{ date('d-m-Y H:i:s') }}</span></td>
            </tr>
            <tr>
                <td class="meta-key">Jenis</td>
                <td class="meta-colon">:</td>
                <td class="text-left">Penjualan Dengan Resep</td>
            </tr>
            <tr class="barcode-row">
                <td colspan="3">
                    <img src="data:image/png;base64,{{ DNS1D::getBarcodePNG($no_reg, 'C39', 1, 20) }}"
                        alt="Barcode {{ $no_reg }}" style="height: 20px; width: auto;">
                    <div class="mono" style="font-size: 7px; color: #334155; margin-top: 2px;">{{ $no_reg }}</div>
                </td>
            </tr>
        </table>

        <table class="items-tbl">
            <thead>
                <tr>
                    <th class="text-center">No</th>
                    <th class="text-left">Nama Obat</th>
                    <th class="text-right">Harga</th>
                    <th class="text-center">Qty</th>
                    <th class="text-right">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($list as $index => $lists)
                    @php
                        $qty = (int) ($lists->farm_list_log_qty ?? $lists->farm_order_data_list_qty ?? 0);
                        $harga = (float) ($lists->farm_list_log_harga ?? $lists->farm_order_data_list_price ?? 0);
                        $subtotal = $qty * $harga;
                        $total += $subtotal;
                        $totalQty += $qty;
                    @endphp
                    <tr>
                        <td class="text-center mono">{{ $index + 1 }}</td>
                        <td class="text-left" style="font-weight: 700;">{{ $lists->farm_data_obat_name }}</td>
                        <td class="text-right mono">@currency($harga)</td>
                        <td class="text-center mono">{{ $qty }}</td>
                        <td class="text-right mono">@currency($subtotal)</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center" style="padding: 8px; color: #64748b;">
                            Tidak ada item obat resep pada nota ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <table class="sum-tbl">
            <tr>
                <td class="text-left">Total Item / Qty</td>
                <td class="text-right mono">{{ count($list) }} item ({{ $totalQty }} pcs)</td>
            </tr>
            <tr>
                <td class="text-left">Subtotal</td>
                <td class="text-right mono">@currency($total)</td>
            </tr>
            <tr>
                <td class="text-left">Pajak (0%)</td>
                <td class="text-right mono">@currency(0)</td>
            </tr>
            <tr class="total-row">
                <td class="text-left">Total Pembayaran</td>
                <td class="text-right mono">@currency($total)</td>
            </tr>
        </table>

        <div class="notes-txt">
            @if (!empty($keteranganResepVal))
                <div style="margin-bottom: 3px;"><strong>Keterangan Resep:</strong> {{ $keteranganResepVal }}</div>
            @endif
            <strong>Catatan Farmasi:</strong> Gunakan obat sesuai aturan pakai dokter, simpan di tempat sejuk dan kering, serta jauhkan dari jangkauan anak-anak.
        </div>

        <div class="footer-txt">
            Dicetak otomatis oleh <strong>INNOVENTRA FARMA</strong> &bull; {{ date('Y') }}
        </div>
    </div>
</body>

</html>
