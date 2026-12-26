@php
    $header      = $header ?? null;
    $dokumentasi = $dokumentasi ?? null;
    $tindakan    = collect($tindakan ?? []);
    $curSt       = $dokumentasi->status_verifikasi ?? 'DRAFT';
@endphp

<div class="modal-header border-bottom px-4 py-3 flex-shrink-0">
    <div>
        <h6 class="modal-title fw-bold mb-0">
            Dokumentasi Hasil Poliklinik —
            <span class="font-mono-code text-primary">{{ $header->no_registrasi ?? '-' }}</span>
        </h6>
        <div class="small text-muted">
            {{ $header->nama_pasien ?: '-' }}
            <span class="font-mono-code">(PID: {{ $header->patient_pid ?? '-' }})</span>
            &bull; {{ $header->nama_poli ?? '-' }}
            &bull; {{ $header->nama_dokter ?? '-' }}
            @if(!empty($header->nama_spesialis))
                <span class="text-secondary">({{ $header->nama_spesialis }})</span>
            @endif
        </div>
    </div>
    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4 small" style="overflow-y: auto; flex: 1 1 auto; min-height: 0;">
    @if(!$header)
        <div class="alert alert-danger mb-0">Data registrasi tidak ditemukan.</div>
    @else
        <!-- Form Simpan SOAP & Diagnosa -->
        <form id="formSimpanDokumentasiPoli" class="border rounded-3 p-3 mb-4">
            @csrf
            <input type="hidden" name="registrasi_id" value="{{ $header->id }}">

            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                <span class="fw-bold text-uppercase text-primary">
                    <i class="fas fa-notes-medical me-1"></i> Catatan Klinis (SOAP) &amp; Diagnosa
                </span>
                <span class="badge bg-secondary font-mono-code">Status: {{ $curSt }}</span>
            </div>

            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Subjective (Keluhan)</label>
                    <textarea name="subjective" rows="2" class="form-control">{{ $dokumentasi->subjective ?? ($header->keluhan_medis ?? '') }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Objective (Pemeriksaan Fisik / TTV)</label>
                    <textarea name="objective" rows="2" class="form-control">{{ $dokumentasi->objective ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Assessment (Analisis)</label>
                    <textarea name="assessment" rows="2" class="form-control">{{ $dokumentasi->assessment ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Plan (Tatalaksana / Terapi)</label>
                    <textarea name="plan" rows="2" class="form-control">{{ $dokumentasi->plan ?? '' }}</textarea>
                </div>
                <div class="col-md-6">
                    <label class="form-label fw-semibold">Diagnosa Utama</label>
                    <input type="text" name="diagnosa_utama" class="form-control" value="{{ $dokumentasi->diagnosa_utama ?? '' }}">
                </div>
                <div class="col-md-2">
                    <label class="form-label fw-semibold">Kode ICD-10</label>
                    <input type="text" name="kode_icd10" class="form-control font-mono-code" value="{{ $dokumentasi->kode_icd10 ?? '' }}">
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Anjuran Kontrol</label>
                    <input type="text" name="anjuran_kontrol" class="form-control" value="{{ $dokumentasi->anjuran_kontrol ?? '' }}">
                </div>
                <div class="col-12">
                    <label class="form-label fw-semibold">Kesimpulan Hasil</label>
                    <textarea name="kesimpulan_hasil" rows="2" class="form-control">{{ $dokumentasi->kesimpulan_hasil ?? '' }}</textarea>
                </div>
            </div>

            <div class="text-end mt-3">
                <button type="submit" class="btn btn-primary px-4">
                    <i class="fas fa-save me-1"></i> Simpan Dokumentasi
                </button>
            </div>
        </form>

        <!-- Form Verifikasi Hasil -->
        <form id="formVerifikasiDokumentasiPoli" class="border rounded-3 p-3 mb-4">
            @csrf
            <input type="hidden" name="registrasi_id" value="{{ $header->id }}">

            <div class="fw-bold text-uppercase text-success mb-2">
                <i class="fas fa-check-double me-1"></i> Verifikasi Hasil Poliklinik
            </div>
            <div class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label class="form-label fw-semibold">Status Verifikasi</label>
                    <select name="status_verifikasi" class="form-select">
                        @foreach(['DRAFT', 'REVISI', 'VERIFIED'] as $stOpt)
                            <option value="{{ $stOpt }}" {{ $curSt === $stOpt ? 'selected' : '' }}>{{ $stOpt }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold">Catatan Verifikasi</label>
                    <input type="text" name="catatan_verifikasi" class="form-control" value="{{ $dokumentasi->catatan_verifikasi ?? '' }}">
                </div>
                <div class="col-md-3 d-grid">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check-circle me-1"></i> Update Status
                    </button>
                </div>
            </div>
        </form>

        <!-- Rincian Tindakan / Transaksi -->
        <h6 class="fw-bold text-uppercase text-primary mb-2">
            Rincian Tindakan / Layanan ({{ $tindakan->count() }})
        </h6>
        <div class="table-responsive">
            <table class="table table-bordered table-sm align-middle mb-0">
                <thead class="table-light">
                    <tr>
                        <th>Jenis</th>
                        <th>Nama Item</th>
                        <th class="text-center">Qty</th>
                        <th class="text-end">Harga Akhir</th>
                        <th class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($tindakan as $t)
                        <tr>
                            <td class="font-mono-code">{{ $t->jenis_item ?? '-' }}</td>
                            <td>{{ $t->nama_item ?? '-' }}</td>
                            <td class="text-center font-mono-code">{{ (int) ($t->qty ?? 1) }}</td>
                            <td class="text-end font-mono-code">Rp {{ number_format((float) ($t->harga_akhir ?? 0), 0, ',', '.') }}</td>
                            <td class="text-center">
                                <span class="badge bg-light text-dark border">{{ $t->status_pemeriksaan ?? '-' }}</span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center text-muted py-3">Belum ada rincian tindakan/layanan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    @endif
</div>
