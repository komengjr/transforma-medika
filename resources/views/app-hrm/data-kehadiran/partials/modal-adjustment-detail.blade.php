<div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%); color: #fff;">
    <div>
        <h5 class="modal-title fw-bold mb-0">Detail Adjustment {{ $row->hrm_adjustment_code ?? ('ADJ-' . $row->id_hrm_adjustment_absensi) }}</h5>
        <small class="opacity-75">Status: {{ strtoupper($row->status ?? 'pending') }} • Kode Absensi: {{ $row->hrm_absensi_code ?? '-' }}</small>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<div class="modal-body p-4 fs--1">
    <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background: rgba(79,70,229,.05); border: 1px solid rgba(79,70,229,.16);">
        @if(!empty($foto_url))
        <img src="{{ $foto_url }}" width="54" height="54" class="rounded-circle" style="object-fit:cover;object-position:center top;" onerror="this.style.display='none'">
        @endif
        <div>
            <div class="fw-bold fs-5">{{ $row->hrm_m_pegawai_name ?? '-' }}</div>
            <div class="text-muted small">{{ $row->hrm_m_pegawai_code ?? '-' }} • {{ $row->hrm_master_position_name ?? '-' }}</div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="p-3 rounded-3 border h-100">
                <div class="text-muted text-uppercase small fw-bold mb-1">Data Sebelumnya</div>
                <div class="font-monospace small">Masuk: {{ $row->old_in ?? '-' }}</div>
                <div class="font-monospace small">Pulang: {{ $row->old_out ?? '-' }}</div>
                <div class="small mt-1">Status: <strong>{{ strtoupper($row->old_status ?? 'belum ada') }}</strong></div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="p-3 rounded-3 border h-100" style="background: rgba(16,185,129,.04);">
                <div class="text-success text-uppercase small fw-bold mb-1">Perubahan Diajukan</div>
                <div class="font-monospace small">Masuk: {{ $row->new_in ?? '-' }}</div>
                <div class="font-monospace small">Pulang: {{ $row->new_out ?? '-' }}</div>
                <div class="small mt-1">Status: <strong>{{ strtoupper($row->new_status ?? '-') }}</strong> • Kerja: <strong>{{ $row->work_hours ?? 0 }}h</strong></div>
            </div>
        </div>
    </div>

    <div class="p-3 rounded-3 border mb-3">
        <div class="text-muted text-uppercase small fw-bold mb-1">Alasan Adjustment</div>
        <div>{{ $row->alasan ?? '-' }}</div>
    </div>

    @if(!empty($row->lampiran_path))
    <a href="{{ asset('storage/' . ltrim($row->lampiran_path, '/')) }}" target="_blank" class="btn btn-sm btn-outline-primary mb-3">
        <i class="bi bi-paperclip me-1"></i> Lihat Lampiran
    </a>
    @endif

    @if(!empty($row->approved_by))
    <div class="small text-muted">
        Diproses oleh <strong>{{ $row->approved_by }}</strong> pada <span class="font-monospace">{{ $row->approved_at }}</span>.
        @if(!empty($row->catatan_approver))
        <div class="mt-1">Catatan: <em>{{ $row->catatan_approver }}</em></div>
        @endif
    </div>
    @endif
</div>
<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>
