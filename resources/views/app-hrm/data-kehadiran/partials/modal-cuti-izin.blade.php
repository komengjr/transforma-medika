@php
    $rawImg = trim((string) ($row->hrm_m_pegawai_img ?? ''));
    $avatarUrl = $foto_url ?? null;

    if (!$avatarUrl && $rawImg !== '') {
        if (preg_match('#^https?://#i', $rawImg)) {
            $avatarUrl = $rawImg;
        } else {
            $clean = ltrim(str_replace('\\', '/', $rawImg), '/');
            if (strpos($clean, 'public/storage/') === 0) {
                $rel = substr($clean, strlen('public/storage/'));
            } elseif (strpos($clean, 'storage/') === 0) {
                $rel = substr($clean, strlen('storage/'));
            } elseif (strpos($clean, 'pegawai/') === 0) {
                $rel = $clean;
            } else {
                $rel = 'pegawai/profile/PA/' . basename($clean);
            }
            $avatarUrl = asset('storage/' . $rel);
        }
    }

    $status = strtolower((string) ($row->status ?? 'pending'));
    $statusColors = [
        'pending'   => ['#d97706', 'rgba(245, 158, 11, 0.16)'],
        'approved'  => ['#059669', 'rgba(16, 185, 129, 0.16)'],
        'rejected'  => ['#e11d48', 'rgba(225, 29, 72, 0.16)'],
        'cancelled' => ['#475569', 'rgba(100, 116, 139, 0.16)'],
    ];
    [$statusColor, $statusBg] = $statusColors[$status] ?? ['#475569', 'rgba(100, 116, 139, 0.16)'];
@endphp

<div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%); color: #ffffff;">
    <div>
        <h5 class="modal-title fw-bold mb-0 text-white">
            Detail Pengajuan {{ $row->kode_pengajuan ?? ('CTI-' . $row->id) }}
        </h5>
        <span class="badge rounded-pill mt-1" style="background: {{ $statusBg }}; color: {{ $statusColor }};">
            {{ strtoupper($status) }}
        </span>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<div class="modal-body p-4 fs--1">
    <div class="d-flex align-items-center gap-3 p-3 rounded-3 mb-3" style="background: rgba(79, 70, 229, 0.05); border: 1px solid rgba(79, 70, 229, 0.16);">
        @if($avatarUrl)
            <img src="{{ $avatarUrl }}" alt="{{ $row->hrm_m_pegawai_name ?? 'Pegawai' }}"
                width="56" height="56" class="rounded-circle flex-shrink-0"
                style="object-fit: cover; object-position: center top;"
                onerror="this.style.display='none'">
        @else
            <div class="rounded-circle d-flex align-items-center justify-content-center flex-shrink-0"
                style="width: 56px; height: 56px; background: rgba(79, 70, 229, 0.14); color: #4f46e5;">
                <i class="bi bi-person-fill fs-4"></i>
            </div>
        @endif
        <div>
            <div class="fw-bold fs-5">{{ $row->hrm_m_pegawai_name ?? '-' }}</div>
            <div class="text-muted small">
                <span class="font-monospace">{{ $row->hrm_m_pegawai_code ?? '-' }}</span>
                @if(!empty($row->hrm_master_position_name))
                    • {{ $row->hrm_master_position_name }}
                @endif
            </div>
        </div>
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="text-muted text-uppercase small fw-bold">Jenis &amp; Kategori</div>
            <div class="fw-semibold text-uppercase">{{ $row->jenis_pengajuan ?? '-' }}</div>
            <div class="text-muted small">{{ $row->kategori_cuti ?? '-' }}</div>
        </div>
        <div class="col-md-6">
            <div class="text-muted text-uppercase small fw-bold">Periode &amp; Durasi</div>
            <div class="font-monospace fw-semibold">
                {{ $row->tanggal_mulai }} s/d {{ $row->tanggal_selesai }}
            </div>
            <div class="text-muted small">{{ $row->jumlah_hari ?? 1 }} Hari</div>
        </div>
    </div>

    <div class="p-3 rounded-3 mb-3 border">
        <div class="text-muted text-uppercase small fw-bold mb-1">Alasan Pengajuan</div>
        <div>{{ $row->alasan ?? '-' }}</div>
    </div>

    @if(!empty($row->lampiran_path))
        <div class="mb-3">
            <a href="{{ asset('storage/' . ltrim(str_replace('\\', '/', $row->lampiran_path), '/')) }}"
                target="_blank" rel="noopener" class="btn btn-sm btn-outline-primary">
                <i class="bi bi-paperclip me-1"></i> Lihat Lampiran
            </a>
        </div>
    @endif

    @if(!empty($row->approved_by))
        <div class="p-3 rounded-3 bg-light border small text-muted">
            Diproses oleh <strong>{{ $row->approved_by }}</strong>
            @if(!empty($row->approved_at))
                pada <span class="font-monospace">{{ $row->approved_at }}</span>
            @endif
            @if(!empty($row->catatan_approver))
                <div class="mt-1 text-dark">Catatan: <em>{{ $row->catatan_approver }}</em></div>
            @endif
        </div>
    @endif
</div>

<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
</div>
