@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .kpi-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 13px 16px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.08);
    }

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.8rem;
    }

    .ent-btn:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover:not(:disabled) {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .badge-pass {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-warn {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-fail {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-muted {
        background-color: rgba(148, 163, 184, 0.18) !important;
        color: #94a3b8 !important;
        border: 1px solid rgba(148, 163, 184, 0.35);
    }

    .rule-pill-code {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 58px;
        padding: 5px 10px;
        border-radius: 10px;
        font-family: 'JetBrains Mono', monospace;
        font-weight: 700;
        font-size: 0.82rem;
        background: rgba(79, 70, 229, 0.14);
        color: #4f46e5;
        border: 1px solid rgba(79, 70, 229, 0.35);
    }

    [data-bs-theme="dark"] .rule-pill-code,
    .dark .rule-pill-code {
        color: #a5b4fc;
    }

    .form-control,
    .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        font-size: 0.82rem !important;
        min-height: 38px;
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 11px 10px;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
        padding-right: 18px !important;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 10px 10px;
        vertical-align: middle;
        font-size: 0.8rem;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
        padding-right: 18px !important;
        white-space: nowrap;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }
</style>
@endsection

@section('content')
@php
    $labsCollection       = collect($labs ?? []);
    $rulesCollection      = collect($rules ?? []);
    $violationsCollection = collect($violations ?? []);

    $activeLabCode = $selectedLabCode ?? ($labsCollection->first()->qc_lab_code ?? '');
    $dtStart       = $startDate ?? date('Y-m-d', strtotime('-14 days'));
    $dtEnd         = $endDate ?? date('Y-m-d');

    $cntRulesActive = $rulesCollection->where('qc_rule_status', 1)->count();
    $cntRejectRules = $rulesCollection->where('qc_rule_status', 1)->where('qc_action_type', 'reject')->count();
    $cntViolations  = $violationsCollection->count();
    $cntRejectHits  = $violationsCollection->where('severity', 'reject')->count();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-scale-balanced position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-scale-balanced fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-shield-halved me-1"></i> WESTGARD MULTI-RULE QC
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $activeLabCode ?: '-' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Konfigurasi &amp; Audit Westgard Rules
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Pengaturan aturan kontrol statistik (1-2s, 1-3s, 2-2s, R-4s, 4-1s, 10-x̄) dan deteksi pelanggaran otomatis pada hasil QC lab.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalTambahWestgard">
                            <i class="fas fa-plus-circle me-1"></i> Tambah Rule
                        </button>
                        <a href="{{ url('dashboard/home') }}" class="btn btn-light btn-sm ent-btn px-3 py-2">
                            <i class="fas fa-arrow-left me-1"></i> Kembali
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. KPI RINGKASAN WESTGARD -->
<div class="row g-2 mb-3">
    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-sliders text-primary me-1"></i> Aturan Aktif
            </div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ $cntRulesActive }} <small class="fs-6 text-muted">/ {{ $rulesCollection->count() }}</small></div>
            <div class="text-muted" style="font-size: 0.72rem;">Aktif pada {{ $activeLabCode ?: 'Lab' }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-hand text-danger me-1"></i> Rejection Rules
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntRejectRules }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Kriteria tolak run otomatis</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-triangle-exclamation text-warning me-1"></i> Total Sinyal Westgard
            </div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ $cntViolations }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Periode {{ $dtStart }} s/d {{ $dtEnd }}</div>
        </div>
    </div>

    <div class="col-6 col-xl-3">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1">
                <i class="fas fa-circle-xmark text-danger me-1"></i> Pelanggaran Reject
            </div>
            <div class="fw-bold font-mono-code fs-5 text-danger">{{ $cntRejectHits }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Wajib tindakan korektif SOP</div>
        </div>
    </div>
</div>

<!-- 3. FILTER LAB & PERIODE AUDIT -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('menu_qc_westgard_rules', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Pilih Laboratorium</label>
                <select name="lab_code" class="form-select" required>
                    @forelse($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @empty
                        <option value="">-- Tidak ada lab yang diizinkan --</option>
                    @endforelse
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Mulai Audit</label>
                <input type="date" name="start_date" class="form-control font-mono-code" value="{{ $dtStart }}">
            </div>
            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tanggal Akhir</label>
                <input type="date" name="end_date" class="form-control font-mono-code" value="{{ $dtEnd }}">
            </div>
            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-magnifying-glass-chart me-1"></i> Audit Lab
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. MATRIKS KONFIGURASI WESTGARD RULES PER LAB -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-book-medical text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Konfigurasi Westgard Rules ({{ $activeLabCode ?: 'Lab' }})</h6>
        </div>
        <span class="ent-badge badge-pass">{{ $cntRulesActive }} AKTIF</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableWestgardRules" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 85px;">Rule</th>
                        <th>Nama &amp; Kriteria Statistik</th>
                        <th class="text-center">Jenis Error</th>
                        <th class="text-center">Aksi Evaluasi</th>
                        <th>Instruksi SOP Tindakan Korektif</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 90px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($rulesCollection as $r)
                        @php
                            $errLabel = ucfirst($r->qc_error_type);
                            $isReject = strtolower((string) $r->qc_action_type) === 'reject';
                        @endphp
                        <tr>
                            <td class="text-center">
                                <span class="rule-pill-code">{{ $r->qc_rule_label }}</span>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $r->qc_rule_name }}</div>
                                <small class="text-muted">{{ $r->qc_description }}</small>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $r->qc_error_type === 'random' ? 'badge-warn' : 'badge-fail' }}">
                                    {{ $errLabel }} Error
                                </span>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $isReject ? 'badge-fail' : 'badge-warn' }}">
                                    {{ $isReject ? 'Reject Run' : 'Warning' }}
                                </span>
                            </td>
                            <td>
                                <small class="text-muted">{{ $r->qc_sop_instruction ?: '-' }}</small>
                            </td>
                            <td class="text-center">
                                @if((int) $r->qc_rule_status === 1)
                                    <span class="ent-badge badge-pass">Active</span>
                                @else
                                    <span class="ent-badge badge-muted">Inactive</span>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2.5"
                                    onclick='openEditWestgardModal(@json($r))'>
                                    <i class="fas fa-pen me-1"></i> Edit
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Belum ada konfigurasi Westgard Rule untuk laboratorium ini.</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                            <td class="text-center text-muted">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- 5. HASIL AUDIT PELANGGARAN WESTGARD DARI DATA HASIL QC LAB -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-radar text-danger"></i>
            <h6 class="mb-0 fw-bold">Log Deteksi Pelanggaran Westgard ({{ $dtStart }} s/d {{ $dtEnd }})</h6>
        </div>
        <span class="ent-badge {{ $cntViolations > 0 ? 'badge-fail' : 'badge-pass' }}">
            {{ $cntViolations }} TEMUAN
        </span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableWestgardViolations" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode QC &amp; Waktu</th>
                        <th>Parameter &amp; Lot</th>
                        <th class="text-center">Hasil &amp; Z-Score</th>
                        <th class="text-center">Rule Terpicu</th>
                        <th>Keterangan Penyimpangan</th>
                        <th>Tindakan Korektif Tercatat</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($violationsCollection as $idx => $v)
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $v->qc_hasil_code }}</div>
                                <small class="text-muted font-mono-code">{{ $v->qc_tested_at }}</small>
                            </td>
                            <td>
                                <div class="fw-bold">{{ $v->qc_parameter_name }} ({{ $v->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $v->qc_lot_number }} &bull; {{ $v->qc_parameter_code }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div class="fw-bold">{{ (float) $v->qc_result_value }} {{ $v->qc_unit }}</div>
                                <small class="text-muted">Z = {{ (float) $v->qc_z_score }} SD</small>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $v->severity === 'reject' ? 'badge-fail' : 'badge-warn' }}">
                                    {{ $v->rule_label }} ({{ strtoupper($v->severity) }})
                                </span>
                            </td>
                            <td>{{ $v->detail }}</td>
                            <td>
                                @if(!empty($v->qc_corrective_action))
                                    <span class="text-success fw-semibold">{{ $v->qc_corrective_action }}</span>
                                @else
                                    <span class="text-danger small fst-italic">Belum diisi tindakan korektif</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">In-Control</td>
                            <td class="text-muted small">Tidak ada pelanggaran Westgard Rules pada periode audit yang dipilih.</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-muted small">-</td>
                            <td class="text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL TAMBAH WESTGARD RULE CUSTOM -->
<div class="modal fade" id="modalTambahWestgard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-plus-circle me-2 text-info"></i>Tambah Aturan Westgard Baru
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formTambahWestgard">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                                        {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Rule <span class="text-danger">*</span></label>
                            <input type="text" name="qc_rule_code" class="form-control font-mono-code" placeholder="Contoh: 3_1s" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Label Tampilan <span class="text-danger">*</span></label>
                            <input type="text" name="qc_rule_label" class="form-control font-mono-code" placeholder="Contoh: 3-1s" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Aturan <span class="text-danger">*</span></label>
                            <input type="text" name="qc_rule_name" class="form-control" placeholder="Contoh: 3 Consecutive Runs > ±1 SD" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Jenis Kesalahan <span class="text-danger">*</span></label>
                            <select name="qc_error_type" class="form-select" required>
                                <option value="random">Random Error</option>
                                <option value="systematic">Systematic Error</option>
                                <option value="shift">Shift / Trend</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Aksi Evaluasi <span class="text-danger">*</span></label>
                            <select name="qc_action_type" class="form-select" required>
                                <option value="warning">Warning</option>
                                <option value="reject">Reject Run</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Ambang SD <span class="text-danger">*</span></label>
                            <input type="number" step="0.1" name="qc_sd_threshold" class="form-control font-mono-code" value="1.0" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Jumlah Run Berurutan <span class="text-danger">*</span></label>
                            <input type="number" name="qc_consecutive_runs" class="form-control font-mono-code" value="3" min="1" required>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Deskripsi Kriteria <span class="text-danger">*</span></label>
                            <textarea name="qc_description" rows="2" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Instruksi SOP Tindakan Korektif</label>
                            <textarea name="qc_sop_instruction" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Aturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL EDIT WESTGARD RULE -->
<div class="modal fade" id="modalEditWestgard" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-pen-to-square me-2 text-info"></i>Edit Aturan Westgard (<span id="editRuleLabelTitle" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formEditWestgard">
                @csrf
                <input type="hidden" id="editRuleId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nama Aturan <span class="text-danger">*</span></label>
                            <input type="text" name="qc_rule_name" id="editRuleName" class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Jenis Error</label>
                            <select name="qc_error_type" id="editRuleErrorType" class="form-select">
                                <option value="random">Random</option>
                                <option value="systematic">Systematic</option>
                                <option value="shift">Shift</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Aksi</label>
                            <select name="qc_action_type" id="editRuleActionType" class="form-select">
                                <option value="warning">Warning</option>
                                <option value="reject">Reject</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Status</label>
                            <select name="qc_rule_status" id="editRuleStatus" class="form-select">
                                <option value="1">Active</option>
                                <option value="0">Inactive</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Deskripsi Kriteria <span class="text-danger">*</span></label>
                            <textarea name="qc_description" id="editRuleDescription" rows="2" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Instruksi SOP Tindakan Korektif</label>
                            <textarea name="qc_sop_instruction" id="editRuleSop" rows="2" class="form-control"></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Update Aturan
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<script>
    $(document).ready(function() {
        new DataTable('#tableWestgardRules', {
            responsive: true,
            paging: false,
            info: false,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari aturan Westgard..."
            }
        });

        new DataTable('#tableWestgardViolations', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode QC / parameter / rule...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ temuan"
            }
        });

        $('#formTambahWestgard').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('menu_qc_westgard_rule_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali data.' });
                }
            });
        });

        $('#formEditWestgard').on('submit', function(e) {
            e.preventDefault();
            const ruleId = $('#editRuleId').val();
            const updateUrl = "{{ url($akses . '/' . $code . '/menu-qc-lab/westgard-rules') }}/" + ruleId + "/update";

            $.ajax({
                url: updateUrl,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Diperbarui!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal memperbarui aturan.' });
                }
            });
        });
    });

    function openEditWestgardModal(data) {
        $('#editRuleId').val(data.id_westgard_rule);
        $('#editRuleLabelTitle').text(data.qc_rule_label || '');
        $('#editRuleName').val(data.qc_rule_name || '');
        $('#editRuleErrorType').val(data.qc_error_type || 'random');
        $('#editRuleActionType').val(data.qc_action_type || 'warning');
        $('#editRuleStatus').val(String(data.qc_rule_status ?? 1));
        $('#editRuleDescription').val(data.qc_description || '');
        $('#editRuleSop').val(data.qc_sop_instruction || '');

        const modal = new bootstrap.Modal(document.getElementById('modalEditWestgard'));
        modal.show();
    }
</script>
@endsection
