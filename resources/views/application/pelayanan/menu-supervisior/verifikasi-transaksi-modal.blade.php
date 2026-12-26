@php
    $header      = $header ?? null;
    $details     = collect($details ?? []);
    $pembayaran  = collect($pembayaran ?? []);
    $retur       = collect($retur ?? []);
    $piutang     = collect($pelunasanPiutang ?? []);
    $timeline    = $timeline ?? [];
    $layananMeta = $layananMeta ?? ['code' => 'RAJAL', 'label' => 'Poliklinik / Rajal', 'badge' => 'bg-info text-dark'];

    $totalTagihan    = (float) ($header->total_tagihan ?? 0);
    $tPasien         = (float) ($header->tanggungan_pasien ?? 0);
    $tPerusahaan     = (float) ($header->tanggungan_perusahaan ?? 0);
    $totalBayar      = (float) ($header->total_bayar ?? 0);
    $totalRefund     = (float) ($header->total_refund ?? 0);
    $sisaTagihan     = (float) ($header->sisa_tagihan ?? max(0, ($totalTagihan - $totalRefund) - $totalBayar));
    $statusBayar     = $header->status_pembayaran ?? 'BELUM LUNAS';

    $statusBadgeMap = [
        'LUNAS'       => 'bg-success',
        'SEBAGIAN'    => 'bg-info text-dark',
        'REFUND'      => 'bg-secondary',
        'BATAL'       => 'bg-dark',
        'BELUM LUNAS' => 'bg-warning text-dark',
    ];
    $statusBadge = isset($statusBadgeMap[$statusBayar]) ? $statusBadgeMap[$statusBayar] : 'bg-warning text-dark';
@endphp

<div class="modal-header border-bottom px-4 py-3">
    <div>
        <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
            <h6 class="modal-title fw-bold mb-0">
                Verifikasi &amp; Status Pasien —
                <span class="font-mono-code text-primary">{{ $header->no_registrasi ?? '-' }}</span>
            </h6>
            <span class="badge rounded-pill {{ $layananMeta['badge'] ?? 'bg-info text-dark' }}">
                {{ $layananMeta['label'] ?? ($header->jenis_layanan ?? 'RAJAL') }}
            </span>
            <span class="badge rounded-pill {{ $statusBadge }}">
                {{ $statusBayar }}
            </span>
        </div>
        <div class="small text-muted">
            <strong>{{ $header->nama_pasien ?: '-' }}</strong>
            <span class="font-mono-code">(PID: {{ $header->no_rm ?? '-' }})</span>
            &bull; {{ $header->nama_sub_penjamin ?? 'Mandiri / Umum' }}
            @if(!empty($header->nama_penjamin))
                ({{ $header->nama_penjamin }})
            @endif
            @if(!empty($header->nomor_asuransi))
                &bull; Polis/ID: <span class="font-mono-code">{{ $header->nomor_asuransi }}</span>
            @endif
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4 small">
    @if(!$header)
        <div class="alert alert-danger mb-0">Data registrasi tidak ditemukan.</div>
    @else
        <!-- Panel Progres Status / Alur Pasien -->
        <div class="card border mb-4" id="panelAlurPasien">
            <div class="card-header py-2 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2" style="background-color: rgba(79, 70, 229, 0.06);">
                <span class="fw-bold small text-uppercase">
                    <i class="fas fa-route me-1 text-info"></i> Progres Status Layanan Pasien
                </span>
                <div class="d-flex align-items-center gap-2">
                    <span class="badge bg-primary font-mono-code">{{ $layananMeta['code'] ?? 'RAJAL' }}</span>
                    <span class="badge bg-dark font-mono-code">{{ $header->status_kunjungan ?? 'AKTIF' }}</span>
                </div>
            </div>
            <div class="card-body p-3">
                @if(!empty($timeline))
                    <div class="row g-2">
                        @foreach($timeline as $idx => $step)
                            @php
                                $stepStatus = strtoupper((string) ($step['status'] ?? ''));
                                $stepBadge  = 'bg-secondary';
                                if (in_array($stepStatus, ['SELESAI', 'LUNAS', 'AKTIF'], true)) {
                                    $stepBadge = 'bg-success';
                                } elseif (strpos($stepStatus, 'ITEM') !== false || $stepStatus === 'SEBAGIAN' || $stepStatus === 'PROSES') {
                                    $stepBadge = 'bg-info text-dark';
                                } elseif ($stepStatus === 'BATAL' || $stepStatus === 'REFUND') {
                                    $stepBadge = 'bg-danger';
                                } elseif ($stepStatus === 'BELUM LUNAS' || $stepStatus === 'MENUNGGU') {
                                    $stepBadge = 'bg-warning text-dark';
                                }
                            @endphp
                            <div class="col-12 col-sm-6 col-lg-3">
                                <div class="border rounded-3 p-2 h-100 position-relative">
                                    <div class="d-flex justify-content-between align-items-start gap-1 mb-1">
                                        <span class="fw-bold text-primary font-mono-code">0{{ $idx + 1 }}. {{ $step['step'] ?? '-' }}</span>
                                        <span class="badge rounded-pill {{ $stepBadge }}">{{ $step['status'] ?? '-' }}</span>
                                    </div>
                                    <div class="fw-semibold mb-1">{{ $step['ket'] ?? '-' }}</div>
                                    <div class="text-muted font-mono-code" style="font-size: 0.72rem;">
                                        <i class="far fa-clock me-1"></i>{{ $step['waktu'] ?? '-' }}
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-muted">
                        Unit: <strong>{{ $layananMeta['label'] }}</strong> &bull; Status Kunjungan: <strong>{{ $header->status_kunjungan ?? 'AKTIF' }}</strong>
                    </div>
                @endif

                @if(!empty($header->pola_tanggungan) || !empty($header->no_ref))
                    <div class="mt-3 pt-2 border-top d-flex flex-wrap gap-3 text-muted" style="font-size: 0.76rem;">
                        <span>Pola Tanggungan: <strong class="font-mono-code">{{ $header->pola_tanggungan ?? 'FULL_PASIEN' }}</strong></span>
                        @if(!empty($header->no_ref))
                            <span>No. Kontrak/SPK: <strong class="font-mono-code">{{ $header->no_ref }}</strong></span>
                        @endif
                        @if(!empty($header->wajib_surat_garansi))
                            <span class="text-danger fw-semibold"><i class="fas fa-file-shield me-1"></i> Wajib Surat Garansi / LoG</span>
                        @endif
                    </div>
                @endif
            </div>
        </div>

        @if(empty($header->transaksi_id))
            <div class="alert alert-warning mb-0">
                <i class="fas fa-exclamation-triangle me-1"></i>
                Belum ada record di <code>medical_transaksi</code> untuk registrasi ini.
            </div>
        @else
            <!-- Ringkasan Keuangan -->
            <div class="row g-2 mb-3 font-mono-code">
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded-3">
                        <div class="text-muted" style="font-size: 0.7rem;">Total Tagihan</div>
                        <div class="fw-bold">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded-3 text-primary">
                        <div class="text-muted" style="font-size: 0.7rem;">Total Bayar</div>
                        <div class="fw-bold">Rp {{ number_format($totalBayar, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded-3 text-secondary">
                        <div class="text-muted" style="font-size: 0.7rem;">Total Refund</div>
                        <div class="fw-bold">Rp {{ number_format($totalRefund, 0, ',', '.') }}</div>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="p-2 border rounded-3 text-danger">
                        <div class="text-muted" style="font-size: 0.7rem;">Sisa / Piutang</div>
                        <div class="fw-bold">Rp {{ number_format($sisaTagihan, 0, ',', '.') }}</div>
                    </div>
                </div>
            </div>

            <!-- Form Verifikasi Split Billing -->
            <form id="formSimpanVerifikasi" class="border rounded-3 p-3 mb-4">
                @csrf
                <input type="hidden" name="transaksi_id" value="{{ $header->transaksi_id }}">
                <input type="hidden" id="verif_total_tagihan" value="{{ $totalTagihan }}">

                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <span class="fw-bold text-uppercase text-primary">
                        <i class="fas fa-sliders-h me-1"></i> Koreksi Split Billing &amp; Status Verifikasi
                    </span>
                    <button type="button" class="btn btn-sm btn-outline-secondary" id="btnAutoSplitFullPenjamin">
                        Auto-Isi Full Penjamin
                    </button>
                </div>

                <div class="row g-3">
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggungan Pasien</label>
                        <input type="number" step="0.01" min="0" name="tanggungan_pasien" id="verif_t_pasien"
                            class="form-control font-mono-code" value="{{ $tPasien }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Tanggungan Perusahaan</label>
                        <input type="number" step="0.01" min="0" name="tanggungan_perusahaan" id="verif_t_perusahaan"
                            class="form-control font-mono-code" value="{{ $tPerusahaan }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Status Pembayaran</label>
                        <select name="status_pembayaran" class="form-select" required>
                            @foreach(['BELUM LUNAS', 'SEBAGIAN', 'LUNAS', 'REFUND', 'BATAL'] as $stOpt)
                                <option value="{{ $stOpt }}" {{ $statusBayar === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">No. Referensi / LoG</label>
                        <input type="text" name="no_referensi" class="form-control font-mono-code"
                            value="{{ $header->no_referensi ?? '' }}" placeholder="Opsional">
                    </div>
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Catatan Verifikasi</label>
                        <input type="text" name="catatan_verifikasi" class="form-control"
                            placeholder="Catatan supervisor / penjamin (opsional)">
                    </div>
                    <div class="col-md-4 d-flex align-items-end justify-content-md-end">
                        <button type="submit" class="btn btn-primary w-100" id="btnSimpanVerifikasi">
                            <i class="fas fa-save me-1"></i> Simpan Verifikasi
                        </button>
                    </div>
                </div>
            </form>

            <!-- Rincian Item Transaksi -->
            <h6 class="fw-bold text-uppercase text-primary mb-2">
                Rincian Item Pemeriksaan / Transaksi ({{ $details->count() }})
            </h6>
            <div class="table-responsive mb-4">
                <table class="table table-bordered table-sm align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th>Jenis</th>
                            <th>Nama Item</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga Akhir</th>
                            <th class="text-end">Penjamin</th>
                            <th class="text-end">Pasien</th>
                            <th class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($details as $d)
                            <tr>
                                <td class="font-mono-code">{{ $d->jenis_item ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $d->nama_item ?? '-' }}</div>
                                    @if(!empty($d->no_pemeriksaan))
                                        <div class="text-muted font-mono-code" style="font-size: 0.72rem;">No: {{ $d->no_pemeriksaan }}</div>
                                    @endif
                                </td>
                                <td class="text-center font-mono-code">{{ (int) ($d->qty ?? 1) }}</td>
                                <td class="text-end font-mono-code">Rp {{ number_format((float) ($d->harga_akhir ?? 0), 0, ',', '.') }}</td>
                                <td class="text-end font-mono-code">Rp {{ number_format((float) ($d->tanggungan_perusahaan ?? 0), 0, ',', '.') }}</td>
                                <td class="text-end font-mono-code">Rp {{ number_format((float) ($d->tanggungan_pasien ?? 0), 0, ',', '.') }}</td>
                                <td class="text-center">
                                    <span class="badge bg-light text-dark border">{{ $d->status_pemeriksaan ?? '-' }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted py-3">Tidak ada rincian item transaksi.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Riwayat Pembayaran, Pelunasan Piutang & Retur -->
            <div class="row g-3">
                <div class="col-md-6">
                    <h6 class="fw-bold text-uppercase mb-2">Pembayaran Kasir ({{ $pembayaran->count() }})</h6>
                    <ul class="list-group">
                        @forelse($pembayaran as $pb)
                            <li class="list-group-item d-flex justify-content-between align-items-center font-mono-code">
                                <div>
                                    <div class="fw-semibold">{{ $pb->metode_bayar ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">
                                        {{ $pb->no_referensi ? 'Ref: ' . $pb->no_referensi . ' • ' : '' }}{{ $pb->waktu_bayar ?? '' }}
                                    </div>
                                </div>
                                <strong>Rp {{ number_format((float) ($pb->nominal_bayar ?? 0), 0, ',', '.') }}</strong>
                            </li>
                        @empty
                            <li class="list-group-item text-muted">Belum ada pembayaran kasir.</li>
                        @endforelse
                    </ul>
                </div>
                <div class="col-md-6">
                    <h6 class="fw-bold text-uppercase mb-2">Pelunasan Piutang &amp; Retur ({{ $piutang->count() + $retur->count() }})</h6>
                    <ul class="list-group">
                        @foreach($piutang as $pp)
                            <li class="list-group-item d-flex justify-content-between align-items-center font-mono-code">
                                <div>
                                    <div class="fw-semibold text-success">PIU: {{ $pp->no_pelunasan ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $pp->metode_pembayaran ?? '' }} &bull; {{ $pp->tanggal_pelunasan ?? '' }}</div>
                                </div>
                                <strong class="text-success">Rp {{ number_format((float) ($pp->nominal_bayar ?? 0), 0, ',', '.') }}</strong>
                            </li>
                        @endforeach
                        @foreach($retur as $rt)
                            <li class="list-group-item d-flex justify-content-between align-items-center font-mono-code">
                                <div>
                                    <div class="fw-semibold text-danger">RET: {{ $rt->no_retur ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $rt->alasan_retur ?? '' }}</div>
                                </div>
                                <strong class="text-danger">-Rp {{ number_format((float) ($rt->nominal_retur ?? 0), 0, ',', '.') }}</strong>
                            </li>
                        @endforeach
                        @if($piutang->isEmpty() && $retur->isEmpty())
                            <li class="list-group-item text-muted">Tidak ada pelunasan piutang atau retur.</li>
                        @endif
                    </ul>
                </div>
            </div>
        @endif
    @endif
</div>

<script>
(function () {
    const btnAuto = document.getElementById('btnAutoSplitFullPenjamin');
    if (btnAuto) {
        btnAuto.addEventListener('click', function () {
            const total = parseFloat(document.getElementById('verif_total_tagihan')?.value || '0') || 0;
            const elPerusahaan = document.getElementById('verif_t_perusahaan');
            const elPasien = document.getElementById('verif_t_pasien');
            if (elPerusahaan) elPerusahaan.value = total.toFixed(2);
            if (elPasien) elPasien.value = '0.00';
        });
    }
})();
</script>
