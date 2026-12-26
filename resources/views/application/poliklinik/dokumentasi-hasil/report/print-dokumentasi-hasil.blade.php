<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Hasil Poliklinik - {{ $header->no_registrasi ?? '-' }}</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <style>
        body { background: #f1f5f9; padding: 24px; font-family: system-ui, -apple-system, sans-serif; }
        .sheet { max-width: 880px; margin: 0 auto; background: #fff; padding: 32px; border-radius: 12px; box-shadow: 0 8px 24px rgba(15,23,42,.08); }
        .mono { font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace; }
        @media print {
            body { background: #fff; padding: 0; }
            .sheet { box-shadow: none; padding: 0; max-width: 100%; }
            .no-print { display: none !important; }
        }
    </style>
</head>
<body>
@php
    $dok = $dokumentasi ?? null;
    $st  = $dok->status_verifikasi ?? 'BELUM_DIISI';
    $badgeMap = [
        'VERIFIED' => 'bg-success',
        'DRAFT'    => 'bg-info text-dark',
        'REVISI'   => 'bg-danger',
    ];
    $badge = isset($badgeMap[$st]) ? $badgeMap[$st] : 'bg-warning text-dark';
@endphp

<div class="sheet">
    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3 no-print">
        <span class="small text-muted mono">Akses: {{ $akses }} / {{ $code }}</span>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-primary btn-sm" onclick="window.print()">Cetak Halaman</button>
            <button type="button" class="btn btn-outline-secondary btn-sm" onclick="window.close()">Tutup</button>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <h5 class="fw-bold mb-1">RINGKASAN HASIL PEMERIKSAAN POLIKLINIK</h5>
            <div class="small text-muted">Dokumentasi Klinis &amp; Status Verifikasi</div>
        </div>
        <span class="badge {{ $badge }} px-3 py-2">{{ $st }}</span>
    </div>

    <div class="row small border rounded-3 p-3 mb-3 bg-light">
        <div class="col-md-6">
            <div><strong>No. Registrasi:</strong> <span class="mono">{{ $header->no_registrasi ?? '-' }}</span></div>
            <div><strong>Pasien:</strong> {{ $header->nama_pasien ?: '-' }} <span class="mono">({{ $header->patient_pid ?? '-' }})</span></div>
            <div><strong>Tanggal Reg:</strong> <span class="mono">{{ !empty($header->tanggal_registrasi) ? \Carbon\Carbon::parse($header->tanggal_registrasi)->format('Y-m-d H:i') : '-' }}</span></div>
        </div>
        <div class="col-md-6">
            <div><strong>Poliklinik:</strong> {{ $header->nama_poli ?? '-' }}</div>
            <div><strong>Dokter:</strong> {{ $header->nama_dokter ?? '-' }}{{ !empty($header->nama_spesialis) ? ' (' . $header->nama_spesialis . ')' : '' }}</div>
            <div><strong>Penjamin:</strong> {{ $header->nama_sub_penjamin ?? 'Mandiri / Umum' }}{{ !empty($header->nama_penjamin) ? ' — ' . $header->nama_penjamin : '' }}</div>
        </div>
    </div>

    <table class="table table-bordered small align-top mb-3">
        <tbody>
            <tr>
                <th style="width: 26%;">Diagnosa Utama &amp; ICD-10</th>
                <td>
                    {{ $dok->diagnosa_utama ?? '-' }}
                    @if(!empty($dok->kode_icd10))
                        <span class="badge bg-secondary mono ms-1">{{ $dok->kode_icd10 }}</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Subjective (Keluhan)</th>
                <td>{!! nl2br(e($dok->subjective ?? ($header->keluhan_medis ?? '-'))) !!}</td>
            </tr>
            <tr>
                <th>Objective (Pemeriksaan Fisik)</th>
                <td>{!! nl2br(e($dok->objective ?? '-')) !!}</td>
            </tr>
            <tr>
                <th>Assessment (Analisis)</th>
                <td>{!! nl2br(e($dok->assessment ?? '-')) !!}</td>
            </tr>
            <tr>
                <th>Plan (Tatalaksana / Terapi)</th>
                <td>{!! nl2br(e($dok->plan ?? '-')) !!}</td>
            </tr>
            <tr>
                <th>Anjuran Kontrol</th>
                <td>{{ $dok->anjuran_kontrol ?? '-' }}</td>
            </tr>
            <tr>
                <th>Kesimpulan Hasil</th>
                <td>{!! nl2br(e($dok->kesimpulan_hasil ?? '-')) !!}</td>
            </tr>
            <tr>
                <th>Verifikasi</th>
                <td>
                    Status: <strong>{{ $st }}</strong>
                    @if(!empty($dok->diverifikasi_oleh))
                        &bull; Oleh: <strong>{{ $dok->diverifikasi_oleh }}</strong>
                    @endif
                    @if(!empty($dok->waktu_verifikasi))
                        &bull; Waktu: <span class="mono">{{ $dok->waktu_verifikasi }}</span>
                    @endif
                    @if(!empty($dok->catatan_verifikasi))
                        <div class="text-muted mt-1">Catatan: {{ $dok->catatan_verifikasi }}</div>
                    @endif
                </td>
            </tr>
        </tbody>
    </table>
</div>
</body>
</html>
