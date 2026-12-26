<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>BAST Mutasi - {{ $header->inv_mutasi_no }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; color: #0f172a; background: #f1f5f9; }
        .font-mono-code { font-family: 'JetBrains Mono', monospace; }
        .bast-page { max-width: 900px; margin: 24px auto; background: #fff; padding: 36px 40px; border-radius: 12px; box-shadow: 0 10px 30px rgba(15,23,42,.08); }
        @media print {
            body { background: #fff; }
            .bast-page { margin: 0; padding: 0; box-shadow: none; border-radius: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
@php
    $totalQty   = collect($details)->sum(fn($d) => (int) ($d->qty_mutasi ?? 0));
    $totalNilai = collect($details)->sum(fn($d) => (int) ($d->qty_mutasi ?? 0) * (int) ($d->inv_data_master_harga ?? 0));
@endphp

<div class="bast-page">
    <div class="d-flex justify-content-end gap-2 mb-3 no-print">
        <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Cetak Dokumen</button>
        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
    </div>

    <div class="d-flex justify-content-between align-items-start border-bottom border-2 border-dark pb-3 mb-4">
        <div>
            <h4 class="fw-bold mb-1">BERITA ACARA SERAH TERIMA (BAST)</h4>
            <div class="small text-secondary">Dokumen Hasil {{ $header->inv_mutasi_jenis === 'DISPOSAL' ? 'Penghapusan (Disposal)' : 'Mutasi' }} Barang Inventaris</div>
        </div>
        <div class="text-end font-mono-code small">
            <div><strong>No. Order:</strong> {{ $header->inv_mutasi_no }}</div>
            <div><strong>Tanggal:</strong> {{ $header->inv_mutasi_tgl }}</div>
            <div><strong>Status:</strong> {{ $header->status_mutasi }}</div>
        </div>
    </div>

    <div class="row g-3 mb-4 small">
        <div class="col-6">
            <div class="p-3 border rounded-3 h-100">
                <div class="fw-bold text-uppercase text-secondary mb-1">Pihak / Lokasi Asal</div>
                <div><strong>Cabang:</strong> {{ $header->asal_cabang }}</div>
                <div><strong>Lokasi:</strong> {{ $header->asal_location_name ?? $header->asal_location_code }} {{ $header->asal_master_name ? '(' . $header->asal_master_name . ')' : '' }}</div>
                <div><strong>PIC:</strong> {{ $header->asal_location_pic ?? '-' }}</div>
            </div>
        </div>
        <div class="col-6">
            <div class="p-3 border rounded-3 h-100">
                <div class="fw-bold text-uppercase text-secondary mb-1">Pihak / Lokasi Tujuan</div>
                @if($header->inv_mutasi_jenis === 'DISPOSAL')
                    <div><strong>Tindakan:</strong> DISPOSAL / PENGHAPUSAN ASET</div>
                @else
                    <div><strong>Cabang:</strong> {{ $header->tujuan_cabang ?? '-' }}</div>
                    <div><strong>Lokasi:</strong> {{ $header->tujuan_location_name ?? $header->tujuan_location_code }} {{ $header->tujuan_master_name ? '(' . $header->tujuan_master_name . ')' : '' }}</div>
                    <div><strong>PIC:</strong> {{ $header->tujuan_location_pic ?? '-' }}</div>
                @endif
            </div>
        </div>
    </div>

    <div class="mb-3 small">
        <strong>Penanggung Jawab:</strong> {{ $header->penanggung_jawab ?? '-' }} &bull;
        <strong>Dibuat Oleh:</strong> {{ $header->created_by ?? '-' }}<br>
        <strong>Keterangan:</strong> {{ $header->keterangan ?? '-' }}
    </div>

    <table class="table table-bordered table-sm align-middle mb-4">
        <thead class="table-light">
            <tr>
                <th style="width: 5%;" class="text-center">No</th>
                <th style="width: 15%;">Kode Aset</th>
                <th>Nama Barang / Merk / Tipe</th>
                <th style="width: 15%;">No. Seri</th>
                <th style="width: 8%;" class="text-center">Qty</th>
                <th style="width: 12%;" class="text-center">Kondisi</th>
                <th style="width: 15%;" class="text-end">Est. Nilai</th>
            </tr>
        </thead>
        <tbody>
            @forelse($details as $i => $d)
                @php
                    $qty = (int) ($d->qty_mutasi ?? 0);
                    $sub = $qty * (int) ($d->inv_data_master_harga ?? 0);
                    $spek = collect([$d->inv_data_master_name, $d->inv_data_master_merk, $d->inv_data_master_type])->filter()->implode(' - ');
                @endphp
                <tr>
                    <td class="text-center">{{ $i + 1 }}</td>
                    <td class="font-mono-code">{{ $d->inv_data_master_code }}</td>
                    <td>{{ $spek ?: '-' }}</td>
                    <td class="font-mono-code">{{ $d->inv_data_master_seri ?? '-' }}</td>
                    <td class="text-center font-mono-code">{{ $qty }}</td>
                    <td class="text-center">{{ $d->kondisi_aset }}</td>
                    <td class="text-end font-mono-code">Rp {{ number_format($sub, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted">Tidak ada rincian barang.</td></tr>
            @endforelse
        </tbody>
        <tfoot>
            <tr class="table-light fw-bold">
                <td colspan="4" class="text-end">Total</td>
                <td class="text-center font-mono-code">{{ $totalQty }}</td>
                <td></td>
                <td class="text-end font-mono-code">Rp {{ number_format($totalNilai, 0, ',', '.') }}</td>
            </tr>
        </tfoot>
    </table>

    <div class="row text-center small mt-5 pt-3">
        <div class="col-4">
            <div class="mb-5">Yang Menyerahkan (Asal)</div>
            <div class="fw-bold border-top d-inline-block px-4 pt-1">{{ $header->asal_location_pic ?: ($header->penanggung_jawab ?: '________________') }}</div>
        </div>
        <div class="col-4">
            <div class="mb-5">Mengetahui / Approval</div>
            <div class="fw-bold border-top d-inline-block px-4 pt-1">Inventaris / GA</div>
        </div>
        <div class="col-4">
            <div class="mb-5">Yang Menerima (Tujuan)</div>
            <div class="fw-bold border-top d-inline-block px-4 pt-1">{{ $header->tujuan_location_pic ?: '________________' }}</div>
        </div>
    </div>
</div>
</body>
</html>
