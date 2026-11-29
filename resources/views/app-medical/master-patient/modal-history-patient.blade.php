@php
    $namaLengkap = trim(
        ($patient->awalan ? $patient->awalan . ' ' : '') .
        ($patient->nama ?? '') .
        ($patient->akhiran ? ' ' . $patient->akhiran : '') .
        ($patient->title ? ', ' . $patient->title : '')
    );
@endphp

<div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
    <div>
        <span class="badge rounded-pill mb-1" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
            <i class="fas fa-history me-1"></i> RIWAYAT REGISTRASI &amp; TRANSAKSI
        </span>
        <h5 class="modal-title fw-bold text-white mb-0">
            {{ $namaLengkap }} — <span class="font-mono-code text-info">{{ $patient->pid }}</span>
        </h5>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4" style="max-height: 75vh; overflow-y: auto;">
    <!-- Profil Ringkas Pasien -->
    <div class="p-3 rounded-3 mb-3" style="background: rgba(79, 70, 229, 0.06); border: 1px solid rgba(99, 102, 241, 0.28);">
        <div class="row g-2 small">
            <div class="col-md-3"><strong>PID:</strong> <span class="font-mono-code">{{ $patient->pid }}</span></div>
            <div class="col-md-4"><strong>No. ID:</strong> <span class="font-mono-code">{{ $patient->no_id ?? '-' }}</span></div>
            <div class="col-md-2"><strong>JK:</strong> <span class="font-mono-code">{{ $patient->jk }}</span></div>
            <div class="col-md-3"><strong>No. HP:</strong> <span class="font-mono-code">{{ $patient->no_hp }}</span></div>
        </div>
    </div>

    @if($histories->count() > 0)
        @foreach($histories as $idx => $h)
            @php
                $items = $h->transaksi_id ? ($detailsByTransaksi[$h->transaksi_id] ?? collect()) : collect();
            @endphp
            <div class="card mb-3 border shadow-sm" style="border-radius: 12px; border-color: rgba(99, 102, 241, 0.25) !important;">
                <div class="card-header bg-light d-flex justify-content-between align-items-center flex-wrap gap-2 py-2 px-3">
                    <div>
                        <span class="fw-bold font-mono-code text-primary">#{{ $idx + 1 }} • {{ $h->no_registrasi }}</span>
                        <span class="badge bg-secondary ms-1">{{ $h->jenis_layanan }}</span>
                        @if(!empty($h->is_cito))
                            <span class="badge bg-danger ms-1">CITO</span>
                        @endif
                        @if(!empty($h->nama_poli))
                            <span class="text-secondary small ms-1"><i class="fas fa-clinic-medical me-1"></i>{{ $h->nama_poli }}</span>
                        @endif
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="small font-mono-code text-muted">{{ $h->tanggal_registrasi }}</span>
                        <span class="badge bg-primary">{{ $h->status_kunjungan }}</span>
                    </div>
                </div>

                <div class="card-body p-3 small">
                    <div class="row g-2 mb-2">
                        <div class="col-md-6">
                            <strong>Dokter Pemeriksa:</strong> {{ $h->dokter_pemeriksa ?? '-' }}
                            @if(!empty($h->nama_spesialis))
                                <span class="text-muted">({{ $h->nama_spesialis }})</span>
                            @endif
                        </div>
                        <div class="col-md-6">
                            <strong>Penjamin:</strong> {{ $h->nama_sub_penjamin ?? 'Umum / Mandiri' }}
                            @if(!empty($h->nomor_asuransi))
                                <span class="font-mono-code text-muted ms-1">[{{ $h->nomor_asuransi }}]</span>
                            @endif
                        </div>
                        @if(!empty($h->keluhan_medis))
                            <div class="col-12"><strong>Keluhan Medis:</strong> {{ $h->keluhan_medis }}</div>
                        @endif
                    </div>

                    <!-- Ringkasan Transaksi -->
                    <div class="p-2 rounded-3 mb-2" style="background: rgba(15, 23, 42, 0.03); border: 1px dashed rgba(99, 102, 241, 0.3);">
                        <div class="row g-2 align-items-center">
                            <div class="col-md-3">
                                <span class="text-muted d-block">Total Tagihan</span>
                                <strong class="font-mono-code">Rp {{ number_format((float) ($h->total_tagihan ?? 0), 0, ',', '.') }}</strong>
                                <div class="text-muted" style="font-size: 0.7rem;">
                                    Pasien: Rp {{ number_format((float) ($h->tanggungan_pasien ?? 0), 0, ',', '.') }} |
                                    Penjamin: Rp {{ number_format((float) ($h->tanggungan_perusahaan ?? 0), 0, ',', '.') }}
                                </div>
                            </div>
                            <div class="col-md-3">
                                <span class="text-muted d-block">Total Bayar</span>
                                <strong class="font-mono-code text-success">Rp {{ number_format((float) ($h->total_bayar ?? 0), 0, ',', '.') }}</strong>
                            </div>
                            <div class="col-md-3">
                                <span class="text-muted d-block">Sisa Tagihan</span>
                                <strong class="font-mono-code text-danger">Rp {{ number_format((float) ($h->sisa_tagihan ?? 0), 0, ',', '.') }}</strong>
                            </div>
                            <div class="col-md-3 text-md-end">
                                <span class="badge {{ ($h->status_pembayaran ?? '') === 'LUNAS' ? 'bg-success' : 'bg-warning text-dark' }}">
                                    {{ $h->status_pembayaran ?? 'BELUM ADA TRANSAKSI' }}
                                </span>
                                @if(!empty($h->metode_bayar))
                                    <div class="text-muted font-mono-code mt-1" style="font-size: 0.72rem;">{{ $h->metode_bayar }}</div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <!-- Rincian Item Transaksi -->
                    @if($items->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-sm table-bordered mb-0">
                                <thead class="table-light">
                                    <tr>
                                        <th>Jenis</th>
                                        <th>Nama Item</th>
                                        <th class="text-center">Qty</th>
                                        <th class="text-end">Harga Akhir</th>
                                        <th class="text-center">Bayar</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($items as $det)
                                        <tr>
                                            <td class="font-mono-code">{{ $det->jenis_item }}</td>
                                            <td>{{ $det->nama_item }}</td>
                                            <td class="text-center font-mono-code">{{ $det->qty }}</td>
                                            <td class="text-end font-mono-code">Rp {{ number_format((float) $det->harga_akhir, 0, ',', '.') }}</td>
                                            <td class="text-center">
                                                <span class="badge {{ $det->status_pembayaran === 'LUNAS' ? 'bg-success' : 'bg-secondary' }}">
                                                    {{ $det->status_pembayaran }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @endif
                </div>
            </div>
        @endforeach
    @else
        <div class="text-center text-secondary py-4">
            <i class="fas fa-folder-open fs-3 mb-2 d-block opacity-50"></i>
            <span class="small fw-semibold">Belum ada riwayat registrasi atau transaksi untuk pasien ini.</span>
        </div>
    @endif
</div>

<div class="modal-footer px-4 py-3" style="border-top: 1px solid rgba(99, 102, 241, 0.28);">
    <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">Tutup</button>
</div>
