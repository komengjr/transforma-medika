@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/choices.js/public/assets/styles/choices.min.css" />
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.16);
        --ent-surface: #ffffff;
        --ent-text: #0f172a;
    }
    [data-bs-theme="dark"], .dark, body.dark-mode {
        --ent-surface: #0f172a;
        --ent-text: #f8fafc;
        --ent-grid-border: rgba(148, 163, 184, 0.18);
    }
    body { font-family: 'Plus Jakarta Sans', sans-serif; font-size: 1rem; }
    .fs-2 { font-size: 1rem !important; line-height: 1.55; }
    .fs-1 { font-size: 1.15rem !important; line-height: 1.4; }
    .fs--1 { font-size: 0.875rem !important; line-height: 1.5; }
    .fs--2 { font-size: 0.75rem !important; line-height: 1.4; }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 16px;
        box-shadow: 0 12px 26px -8px rgba(15, 23, 42, 0.24);
        color: #ffffff;
    }
    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }
    .ent-kpi-pill {
        background: rgba(255, 255, 255, 0.08);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 12px;
        padding: 8px 14px;
        min-width: 108px;
    }
    .ent-card {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 2px 12px -2px rgba(15, 23, 42, 0.05);
    }
    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 4px;
        letter-spacing: 0.03em;
    }
    .ent-input {
        min-height: 42px;
        border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        padding: 8px 12px !important;
    }
    .ent-btn { font-weight: 600 !important; border-radius: 10px; transition: all 0.18s ease; }
    .ent-btn:hover:not(:disabled) { transform: translateY(-1px); }
    .ent-mono { font-family: 'JetBrains Mono', monospace; }
    .avatar-sm-circle {
        width: 40px; height: 40px; border-radius: 10px;
        object-fit: cover; object-position: center top;
        border: 1px solid var(--ent-grid-border);
    }
    .avatar-sm-fallback {
        width: 40px; height: 40px; border-radius: 10px;
        background: rgba(79, 70, 229, 0.12); color: #6366f1;
        display: inline-flex; align-items: center; justify-content: center;
    }
    .choices__inner {
        min-height: 42px !important; border-radius: 10px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
    }
</style>
@endsection

@section('content')
@php
    $routeParams = ['akses' => $akses, 'id' => $code ?? request()->route('id')];
    $urlData     = route('hrm_lembur_data', $routeParams);
    $urlStore    = route('hrm_lembur_store', $routeParams);
    $urlDetail   = route('hrm_lembur_detail', $routeParams);
    $urlApprove  = route('hrm_lembur_approve', $routeParams);
    $urlCancel   = route('hrm_lembur_cancel', $routeParams);
@endphp

<header class="mb-3 fs-2">
    <div class="card ent-header-banner p-1">
        <div class="card-body p-3 p-md-4 text-white">
            <div class="row align-items-center justify-content-between gy-3">
                <div class="col-lg-7 d-flex align-items-center">
                    <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 56px; height: 56px;">
                        <i class="bi bi-clock-history fs-1 text-white"></i>
                    </div>
                    <div>
                        <div class="d-flex align-items-center flex-wrap gap-2 mb-1">
                            <span class="ent-badge fs--2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc;">
                                <i class="bi bi-stopwatch"></i> HRM Overtime
                            </span>
                            <span class="fs--2 fw-semibold" style="color: #94a3b8;">Periode {{ $bulan }}/{{ $tahun }}</span>
                        </div>
                        <h4 class="fw-bold mb-0 fs-1" style="letter-spacing: -0.02em; color: #ffffff;">
                            Manajemen Lembur Pegawai
                        </h4>
                        <p class="mb-0 fs--1" style="color: #cbd5e1;">Pengajuan lembur, kalkulasi jam otomatis (termasuk lintas hari), approval, dan sinkronisasi absensi.</p>
                    </div>
                </div>

                <div class="col-lg-5 text-lg-end">
                    <div class="d-flex justify-content-lg-end flex-wrap gap-2 mb-2">
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2 fw-bold text-info">JAM APPROVED</div>
                            <div class="fw-bold ent-mono fs-2" id="kpiJamApproved">{{ number_format((float)($total_jam_approved ?? 0), 1) }}h</div>
                        </div>
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2 fw-bold text-warning">PENDING</div>
                            <div class="fw-bold ent-mono fs-2" id="kpiPending">{{ $summary['pending'] ?? 0 }}</div>
                        </div>
                        <div class="ent-kpi-pill text-start">
                            <div class="fs--2 fw-bold text-danger">REJECTED</div>
                            <div class="fw-bold ent-mono fs-2" id="kpiRejected">{{ $summary['rejected'] ?? 0 }}</div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn btn-outline-light px-3 py-2 fs--1" id="btnExportLemburCsv">
                            <i class="bi bi-file-earmark-spreadsheet me-1"></i> Export CSV
                        </button>
                        <button type="button" class="btn ent-btn btn-light text-primary fw-bold px-3 py-2 fs--1"
                            data-bs-toggle="modal" data-bs-target="#modalAjukanLembur">
                            <i class="bi bi-plus-circle-fill me-1"></i> Ajukan Lembur
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>

<!-- Filter -->
<div class="card ent-card mb-3 fs-2">
    <div class="card-body p-3 p-md-4">
        <div class="row g-2 g-md-3 align-items-end">
            <div class="col-md-4 col-xl-4">
                <label class="form-label fs--1 fw-bold mb-1">Pegawai</label>
                <select id="filterPegawai" class="form-select ent-input fs--1">
                    <option value="">Semua Pegawai</option>
                    @foreach($list_pegawai as $p)
                        <option value="{{ $p->hrm_m_pegawai_code }}" {{ ($pegawai_code ?? '') == $p->hrm_m_pegawai_code ? 'selected' : '' }}>
                            {{ $p->hrm_m_pegawai_name }} ({{ $p->hrm_m_pegawai_code }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label fs--1 fw-bold mb-1">Status</label>
                <select id="filterStatus" class="form-select ent-input fs--1">
                    <option value="">Semua Status</option>
                    <option value="pending">Pending</option>
                    <option value="approved">Approved</option>
                    <option value="rejected">Rejected</option>
                    <option value="cancelled">Cancelled</option>
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label fs--1 fw-bold mb-1">Bulan</label>
                <select id="filterBulan" class="form-select ent-input fs--1">
                    @for($m = 1; $m <= 12; $m++)
                        @php $mm = sprintf('%02d', $m); @endphp
                        <option value="{{ $mm }}" {{ $mm == $bulan ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-sm-6 col-md-2">
                <label class="form-label fs--1 fw-bold mb-1">Tahun</label>
                <select id="filterTahun" class="form-select ent-input ent-mono fs--1">
                    @for($y = date('Y') + 1; $y >= date('Y') - 3; $y--)
                        <option value="{{ $y }}" {{ $y == $tahun ? 'selected' : '' }}>{{ $y }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-sm-6 col-md-2 d-flex gap-1">
                <button type="button" id="btnFilter" class="btn btn-primary ent-input flex-fill"><i class="bi bi-search"></i></button>
                <button type="button" id="btnReset" class="btn btn-outline-secondary ent-input"><i class="bi bi-arrow-counterclockwise"></i></button>
            </div>
        </div>
    </div>
</div>

<!-- Table -->
<div class="card ent-card fs-2">
    <div class="card-body p-0">
        <div class="table-responsive">
            <table id="tableLembur" class="table table-hover align-middle mb-0 w-100">
                <thead class="table-light">
                    <tr class="fs--2">
                        <th class="text-center" style="width: 4%;">NO</th>
                        <th>PEGAWAI</th>
                        <th>KODE &amp; TANGGAL</th>
                        <th class="text-center">WAKTU</th>
                        <th class="text-center">TOTAL JAM</th>
                        <th>KETERANGAN</th>
                        <th class="text-center">STATUS</th>
                        <th class="text-center" style="width: 17%;">AKSI</th>
                    </tr>
                </thead>
                <tbody id="tbodyLembur" class="fs--1"></tbody>
            </table>
        </div>
    </div>
</div>

<!-- Modal Ajukan Lembur -->
<div class="modal fade" id="modalAjukanLembur" tabindex="-1" data-bs-backdrop="static" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content ent-card border-0 shadow-lg">
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold fs-1"><i class="bi bi-clock-fill me-2 text-primary"></i>Form Pengajuan Lembur</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form id="formAjukanLembur" enctype="multipart/form-data">
                @csrf
                <div class="modal-body p-3 p-md-4">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-bold fs--1">Pegawai <span class="text-danger">*</span></label>
                            <select name="hrm_m_pegawai_code" id="inputPegawai" class="form-select ent-input fs--1" required>
                                <option value="">Pilih Pegawai...</option>
                                @foreach($list_pegawai as $p)
                                    <option value="{{ $p->hrm_m_pegawai_code }}">{{ $p->hrm_m_pegawai_name }} ({{ $p->hrm_m_pegawai_code }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold fs--1">Tanggal Lembur <span class="text-danger">*</span></label>
                            <input type="date" name="hrm_lembur_date" id="inputTanggal" class="form-control ent-input ent-mono fs--1" value="{{ date('Y-m-d') }}" required>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-bold fs--1">Jenis Hari</label>
                            <select name="hrm_lembur_day_type" class="form-select ent-input fs--1">
                                <option value="hari_kerja">Hari Kerja</option>
                                <option value="akhir_pekan">Akhir Pekan</option>
                                <option value="libur_nasional">Libur Nasional</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs--1">Jam Mulai <span class="text-danger">*</span></label>
                            <input type="time" name="hrm_lembur_start" id="inputStart" class="form-control ent-input ent-mono fs--1" value="17:00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs--1">Jam Selesai <span class="text-danger">*</span></label>
                            <input type="time" name="hrm_lembur_end" id="inputEnd" class="form-control ent-input ent-mono fs--1" value="20:00" required>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-bold fs--1">Estimasi Durasi</label>
                            <div class="ent-input d-flex align-items-center fw-bold text-primary ent-mono" id="previewDurasi">3.00 Jam</div>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--1">Uraian Pekerjaan / Keterangan <span class="text-danger">*</span></label>
                            <textarea name="hrm_lembur_keterangan" rows="3" class="form-control ent-input fs--1" placeholder="Jelaskan tugas lembur yang dikerjakan..." required></textarea>
                        </div>
                        <div class="col-12">
                            <label class="form-label fw-bold fs--1">Lampiran Bukti (opsional, PDF/JPG/PNG, maks 3MB)</label>
                            <input type="file" name="lampiran" class="form-control ent-input fs--1" accept=".pdf,.jpg,.jpeg,.png">
                        </div>
                    </div>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-outline-secondary ent-btn" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary ent-btn px-4" id="btnSubmitLembur">
                        <i class="bi bi-send-fill me-1"></i> Kirim Pengajuan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetailLembur" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg modal-dialog-scrollable">
        <div class="modal-content ent-card border-0 shadow-lg">
            <div class="modal-body p-0" id="detailLemburBody"></div>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/choices.js/public/assets/scripts/choices.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    const URL_DATA    = @json($urlData);
    const URL_STORE   = @json($urlStore);
    const URL_DETAIL  = @json($urlDetail);
    const URL_APPROVE = @json($urlApprove);
    const URL_CANCEL  = @json($urlCancel);
    const CSRF_TOKEN  = "{{ csrf_token() }}";

    let dtLembur = null;
    const choicesMap = {};

    function esc(v) {
        return String(v ?? '').replace(/[&<>"']/g, m => ({ '&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#039;' }[m]));
    }

    function statusBadge(s) {
        const map = {
            pending:   ['Pending', 'rgba(245,158,11,.16)', '#d97706'],
            approved:  ['Approved', 'rgba(16,185,129,.15)', '#059669'],
            rejected:  ['Rejected', 'rgba(225,29,72,.15)', '#e11d48'],
            cancelled: ['Cancelled', 'rgba(100,116,139,.16)', '#475569'],
        };
        const [label, bg, color] = map[s] || [s, 'rgba(100,116,139,.14)', '#64748b'];
        return `<span class="ent-badge fs--2" style="background:${bg};color:${color};">${esc(label)}</span>`;
    }

    function hitungPreviewDurasi() {
        const s = $('#inputStart').val();
        const e = $('#inputEnd').val();
        if (!s || !e) return;
        const [sh, sm] = s.split(':').map(Number);
        const [eh, em] = e.split(':').map(Number);
        let diff = (eh * 60 + em) - (sh * 60 + sm);
        if (diff <= 0) diff += 24 * 60;
        $('#previewDurasi').text((diff / 60).toFixed(2) + ' Jam');
    }

    function loadLembur() {
        const params = new URLSearchParams({
            pegawai_code: $('#filterPegawai').val() || '',
            status:       $('#filterStatus').val() || '',
            bulan:        $('#filterBulan').val() || '',
            tahun:        $('#filterTahun').val() || '',
        });

        fetch(`${URL_DATA}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
            .then(r => r.json())
            .then(res => {
                const rows = res.data || [];
                if (res.stats) {
                    $('#kpiJamApproved').text((res.stats.jam_approved ?? 0) + 'h');
                    $('#kpiPending').text(res.stats.pending ?? 0);
                    $('#kpiRejected').text(res.stats.rejected ?? 0);
                }

                if (dtLembur) dtLembur.destroy();

                const html = rows.map((r, i) => {
                    const avatar = r.foto_url
                        ? `<img src="${esc(r.foto_url)}" class="avatar-sm-circle" onerror="this.outerHTML='<div class=\\'avatar-sm-fallback\\'><i class=\\'bi bi-person-fill\\'></i></div>'">`
                        : `<div class="avatar-sm-fallback"><i class="bi bi-person-fill"></i></div>`;

                    const actions = `
                        <div class="d-flex justify-content-center gap-1 flex-wrap">
                            <button class="btn btn-sm btn-outline-info btn-detail" data-id="${r.id}" title="Detail"><i class="bi bi-eye"></i></button>
                            ${r.status === 'pending' ? `
                                <button class="btn btn-sm btn-outline-success btn-decide" data-id="${r.id}" data-action="approve" title="Setujui"><i class="bi bi-check-lg"></i></button>
                                <button class="btn btn-sm btn-outline-danger btn-decide" data-id="${r.id}" data-action="reject" title="Tolak"><i class="bi bi-x-lg"></i></button>
                                <button class="btn btn-sm btn-outline-secondary btn-cancel" data-id="${r.id}" title="Batalkan"><i class="bi bi-slash-circle"></i></button>
                            ` : ''}
                        </div>`;

                    return `
                        <tr>
                            <td class="text-center ent-mono">${i + 1}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2">
                                    ${avatar}
                                    <div>
                                        <div class="fw-bold">${esc(r.pegawai_name)}</div>
                                        <div class="fs--2 text-muted">${esc(r.jabatan)} • ${esc(r.divisi)}</div>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="ent-mono fs--2 fw-bold">${esc(r.kode_lembur)}</div>
                                <div class="ent-mono fs--2 text-muted">${esc(r.tanggal)}</div>
                            </td>
                            <td class="text-center ent-mono fs--2 text-nowrap">${esc(r.jam_mulai)} - ${esc(r.jam_selesai)}</td>
                            <td class="text-center ent-mono fw-bold text-primary">${r.total_jam} Jam</td>
                            <td class="fs--2">${esc(r.keterangan)}</td>
                            <td class="text-center">${statusBadge(r.status)}</td>
                            <td class="text-center">${actions}</td>
                        </tr>`;
                }).join('');

                $('#tbodyLembur').html(html);
                dtLembur = new DataTable('#tableLembur', {
                    responsive: true,
                    pageLength: 15,
                    language: { search: "_INPUT_", searchPlaceholder: "Cari lembur..." }
                });
            });
    }

    document.addEventListener('DOMContentLoaded', () => {
        ['filterPegawai', 'inputPegawai'].forEach(id => {
            const el = document.getElementById(id);
            if (el && typeof Choices !== 'undefined') {
                choicesMap[id] = new Choices(el, { searchEnabled: true, shouldSort: false, removeItemButton: true });
            }
        });
        hitungPreviewDurasi();
        loadLembur();
    });

    $('#inputStart, #inputEnd').on('change input', hitungPreviewDurasi);
    $('#btnFilter').on('click', loadLembur);
    $('#btnReset').on('click', () => {
        if (choicesMap.filterPegawai) choicesMap.filterPegawai.removeActiveItems();
        $('#filterStatus').val('');
        $('#filterBulan').val("{{ date('m') }}");
        $('#filterTahun').val("{{ date('Y') }}");
        loadLembur();
    });

    $('#formAjukanLembur').on('submit', function(e) {
        e.preventDefault();
        const fd = new FormData(this);
        $('#btnSubmitLembur').prop('disabled', true);

        fetch(URL_STORE, {
            method: 'POST',
            headers: { 'X-CSRF-TOKEN': CSRF_TOKEN, 'X-Requested-With': 'XMLHttpRequest' },
            body: fd
        })
        .then(async r => ({ ok: r.ok, data: await r.json() }))
        .then(({ ok, data }) => {
            if (!ok || !data.success) throw new Error(data.message || 'Gagal menyimpan lembur.');
            bootstrap.Modal.getInstance(document.getElementById('modalAjukanLembur')).hide();
            this.reset();
            if (choicesMap.inputPegawai) choicesMap.inputPegawai.removeActiveItems();
            hitungPreviewDurasi();
            Swal.fire({ icon: 'success', title: 'Berhasil', text: data.message, confirmButtonColor: '#4f46e5' });
            loadLembur();
        })
        .catch(err => Swal.fire({ icon: 'error', title: 'Gagal', text: err.message, confirmButtonColor: '#4f46e5' }))
        .finally(() => $('#btnSubmitLembur').prop('disabled', false));
    });

    $(document).on('click', '.btn-detail', function() {
        const id = $(this).data('id');
        $('#detailLemburBody').html('<div class="p-5 text-center"><div class="spinner-border text-primary"></div></div>');
        new bootstrap.Modal(document.getElementById('modalDetailLembur')).show();
        $.post(URL_DETAIL, { _token: CSRF_TOKEN, id })
            .done(html => $('#detailLemburBody').html(html))
            .fail(() => $('#detailLemburBody').html('<div class="p-4 text-danger">Gagal memuat detail.</div>'));
    });

    $(document).on('click', '.btn-decide', function() {
        const id = $(this).data('id');
        const action = $(this).data('action');
        const isApprove = action === 'approve';
        Swal.fire({
            title: isApprove ? 'Setujui Lembur?' : 'Tolak Lembur?',
            input: 'textarea',
            inputLabel: 'Catatan Approver (opsional)',
            showCancelButton: true,
            confirmButtonText: isApprove ? 'Ya, Setujui' : 'Ya, Tolak',
            confirmButtonColor: isApprove ? '#059669' : '#e11d48',
        }).then(res => {
            if (!res.isConfirmed) return;
            $.post(URL_APPROVE, { _token: CSRF_TOKEN, id, action, catatan_approver: res.value || '' })
                .done(r => { Swal.fire({ icon: 'success', title: 'Selesai', text: r.message }); loadLembur(); })
                .fail(xhr => Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Error' }));
        });
    });

    $(document).on('click', '.btn-cancel', function() {
        const id = $(this).data('id');
        Swal.fire({ title: 'Batalkan Lembur?', icon: 'warning', showCancelButton: true, confirmButtonText: 'Ya' })
            .then(res => {
                if (!res.isConfirmed) return;
                $.post(URL_CANCEL, { _token: CSRF_TOKEN, id })
                    .done(r => { Swal.fire({ icon: 'success', title: 'Dibatalkan', text: r.message }); loadLembur(); });
            });
    });

    $('#btnExportLemburCsv').on('click', function() {
        const table = document.getElementById('tableLembur');
        if (!table) return;
        const rows = Array.from(table.querySelectorAll('tr')).map(tr =>
            Array.from(tr.querySelectorAll('th, td')).map(td => '"' + (td.innerText || '').trim().replace(/\s+/g, ' ').replace(/"/g, '""') + '"').join(',')
        );
        const blob = new Blob(["\uFEFF" + rows.join('\n')], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `rekap-lembur-${$('#filterTahun').val()}-${$('#filterBulan').val()}.csv`;
        a.click();
    });
</script>
@endsection
