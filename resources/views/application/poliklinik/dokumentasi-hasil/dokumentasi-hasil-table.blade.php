@php
    $rowsCol  = collect($rows ?? []);
    $rekapCol = collect($rekapPoli ?? []);
@endphp

<!-- Rekapan Hasil per Poliklinik -->
<h6 class="fw-bold text-uppercase text-primary mb-2">Rekapan Hasil Poliklinik</h6>
<div class="table-responsive mb-4">
    <table class="table table-bordered table-sm align-middle mb-0">
        <thead class="table-light small text-uppercase">
            <tr>
                <th>Poliklinik</th>
                <th class="text-center">Total Kunjungan</th>
                <th class="text-center">Verified</th>
                <th class="text-center">Draft</th>
                <th class="text-center">Revisi</th>
                <th class="text-center">Belum Diisi</th>
            </tr>
        </thead>
        <tbody class="small font-mono-code">
            @forelse($rekapCol as $rp)
                <tr>
                    <td class="fw-semibold">{{ $rp->nama_poli }}</td>
                    <td class="text-center">{{ $rp->total }}</td>
                    <td class="text-center text-success fw-bold">{{ $rp->verified }}</td>
                    <td class="text-center text-info fw-bold">{{ $rp->draft }}</td>
                    <td class="text-center text-danger fw-bold">{{ $rp->revisi }}</td>
                    <td class="text-center text-warning fw-bold">{{ $rp->belum }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-muted">Belum ada rekapan poli.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<!-- Daftar Dokumentasi Hasil Pasien -->
<h6 class="fw-bold text-uppercase text-primary mb-2">Rincian Dokumentasi Hasil Pasien</h6>
<div class="table-responsive">
    <table class="table table-hover table-bordered align-middle mb-0" id="table_dokumentasi_poli">
        <thead class="table-light small text-uppercase">
            <tr>
                <th>No. Registrasi</th>
                <th>Tanggal</th>
                <th>Pasien / PID</th>
                <th>Poli &amp; Dokter</th>
                <th>Diagnosa Utama</th>
                <th class="text-center">Status Hasil</th>
                <th class="text-end no-print">Aksi</th>
            </tr>
        </thead>
        <tbody class="small">
            @foreach($rowsCol as $r)
                @php
                    $st = $r->status_verifikasi ?? 'BELUM_DIISI';
                    $badgeMap = [
                        'VERIFIED' => 'bg-success',
                        'DRAFT'    => 'bg-info text-dark',
                        'REVISI'   => 'bg-danger',
                    ];
                    $badge = isset($badgeMap[$st]) ? $badgeMap[$st] : 'bg-warning text-dark';
                    $urlPrint = route('verifikasi_poliklinik_dokumentasi_hasil_print', [
                        'akses'        => $akses,
                        'id'           => $code,
                        'registrasiId' => $r->registrasi_id,
                    ]);
                @endphp
                <tr>
                    <td class="font-mono-code fw-bold text-primary">{{ $r->no_registrasi }}</td>
                    <td class="font-mono-code">{{ !empty($r->tanggal_registrasi) ? \Carbon\Carbon::parse($r->tanggal_registrasi)->format('Y-m-d H:i') : '-' }}</td>
                    <td>
                        <div class="fw-semibold">{{ $r->nama_pasien ?: '-' }}</div>
                        <div class="text-muted font-mono-code">PID: {{ $r->patient_pid ?? '-' }}</div>
                    </td>
                    <td>
                        <div class="fw-semibold">{{ $r->nama_poli ?? '-' }}</div>
                        <div class="text-muted">
                            {{ $r->nama_dokter ?? '-' }}
                            @if(!empty($r->nama_spesialis))
                                <span class="text-secondary">({{ $r->nama_spesialis }})</span>
                            @endif
                        </div>
                    </td>
                    <td>{{ $r->diagnosa_utama ?: ($r->keluhan_medis ?: '-') }}</td>
                    <td class="text-center">
                        <span class="badge rounded-pill {{ $badge }}">{{ $st }}</span>
                        @if(!empty($r->diverifikasi_oleh))
                            <div class="text-muted mt-1" style="font-size:0.7rem;">{{ $r->diverifikasi_oleh }}</div>
                        @endif
                    </td>
                    <td class="text-end text-nowrap no-print">
                        <button type="button" class="btn btn-sm btn-primary btn-buka-dokumentasi" data-reg-id="{{ $r->registrasi_id }}">
                            <i class="fas fa-edit me-1"></i> Dokumentasi
                        </button>
                        <a href="{{ $urlPrint }}" target="_blank" class="btn btn-sm btn-outline-secondary" title="Cetak Hasil">
                            <i class="fas fa-print"></i>
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
