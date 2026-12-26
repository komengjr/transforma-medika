@php
$col = collect($rows ?? []);
$sumTagihan = $col->sum(function ($r) { return (float) ($r->total_tagihan ?? 0); });
$sumPerusahaan = $col->sum(function ($r) { return (float) ($r->tanggungan_perusahaan ?? 0); });
$sumPasien = $col->sum(function ($r) { return (float) ($r->tanggungan_pasien ?? 0); });
$sumSisa = $col->sum(function ($r) { return (float) ($r->sisa_tagihan ?? 0); });
@endphp

<div class="row g-2 mb-3 small font-mono-code">
    <div class="col-6 col-md-3">
        <div class="p-2 border rounded-3">Tagihan: <strong>Rp {{ number_format($sumTagihan, 0, ',', '.') }}</strong></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 border rounded-3 text-primary">Penjamin: <strong>Rp {{ number_format($sumPerusahaan, 0, ',', '.') }}</strong></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 border rounded-3 text-success">Pasien: <strong>Rp {{ number_format($sumPasien, 0, ',', '.') }}</strong></div>
    </div>
    <div class="col-6 col-md-3">
        <div class="p-2 border rounded-3 text-danger">Sisa/Piutang: <strong>Rp {{ number_format($sumSisa, 0, ',', '.') }}</strong></div>
    </div>
</div>

<div class="table-responsive">
    <table class="table table-hover table-bordered align-middle mb-0" id="table_verifikasi_transaksi">
        <thead class="table-light small text-uppercase">
            <tr>
                <th>No. Registrasi</th>
                <th>Tanggal</th>
                <th>Pasien / PID</th>
                <th>Penjamin &amp; Polis</th>
                <th class="text-end">Total Tagihan</th>
                <th class="text-end">Penjamin</th>
                <th class="text-end">Sisa</th>
                <th class="text-center">Status</th>
                <th class="text-end">Aksi</th>
            </tr>
        </thead>
        <tbody class="small">
            @foreach($col as $r)
            @php
            $st = $r->status_pembayaran ?? 'BELUM LUNAS';
            $badgeMap = [
            'LUNAS' => 'bg-success',
            'SEBAGIAN' => 'bg-info text-dark',
            'REFUND' => 'bg-secondary',
            'BATAL' => 'bg-dark',
            ];
            $badge = $badgeMap[$st] ?? 'bg-warning text-dark';
            @endphp
            <tr>
                <td class="font-mono-code fw-bold text-primary">{{ $r->no_registrasi ?? '-' }}</td>
                <td class="font-mono-code">{{ !empty($r->tanggal_registrasi) ? \Carbon\Carbon::parse($r->tanggal_registrasi)->format('Y-m-d H:i') : '-' }}</td>
                <td>
                    <div class="fw-semibold">{{ $r->nama_pasien ?: '-' }}</div>
                    <div class="text-muted font-mono-code">PID: {{ $r->no_rm ?? '-' }}</div>
                </td>
                <td>
                    <div class="fw-semibold">{{ $r->nama_sub_penjamin ?? 'Mandiri / Umum' }}</div>
                    <div class="text-muted">{{ $r->nama_penjamin ?? '-' }} {{ $r->nomor_asuransi ? '• ' . $r->nomor_asuransi : '' }}</div>
                </td>
                <td class="text-end font-mono-code">Rp {{ number_format((float) ($r->total_tagihan ?? 0), 0, ',', '.') }}</td>
                <td class="text-end font-mono-code text-primary">Rp {{ number_format((float) ($r->tanggungan_perusahaan ?? 0), 0, ',', '.') }}</td>
                <td class="text-end font-mono-code text-danger">Rp {{ number_format((float) ($r->sisa_tagihan ?? 0), 0, ',', '.') }}</td>
                <td class="text-center"><span class="badge rounded-pill {{ $badge }}">{{ $st }}</span></td>
                <td class="text-end text-nowrap">
                    <button type="button" class="btn btn-sm btn-primary btn-detail-verifikasi" data-reg-id="{{ $r->registrasi_id }}">
                        <i class="fas fa-check-circle me-1"></i> Verifikasi
                    </button>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
