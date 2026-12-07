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

    .badge-open {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
    }

    .badge-progress {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-verify {
        background-color: rgba(56, 189, 248, 0.15) !important;
        color: #0284c7 !important;
        border: 1px solid rgba(56, 189, 248, 0.35);
    }

    .badge-closed {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .sop-step-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        padding: 12px 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        height: 100%;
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
    $labsCollection    = collect($labs ?? []);
    $invCollection     = collect($investigations ?? []);
    $flaggedCollection = collect($flaggedResults ?? []);

    $activeLabCode = $selectedLabCode ?? ($labsCollection->first()->qc_lab_code ?? '');
    $cntTotal      = $invCollection->count();
    $cntOpen       = $invCollection->where('qc_inv_status', 'open')->count();
    $cntProgress   = $invCollection->whereIn('qc_inv_status', ['in_progress', 'pending_verification'])->count();
    $cntClosed     = $invCollection->where('qc_inv_status', 'closed')->count();
@endphp

<!-- 1. BANNER HEADER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative" style="z-index: 2;">
                <i class="fas fa-magnifying-glass-plus position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-magnifying-glass-plus fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-clipboard-check me-1"></i> QC INVESTIGATION &amp; CAPA
                                </span>
                                <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }} &bull; Lab: {{ $activeLabCode ?: '-' }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Investigasi Penyimpangan Quality Control Lab
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Penelusuran akar masalah (RCA), tindakan korektif &amp; preventif (CAPA), verifikasi kontrol ulang, dan penutupan kasus.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <button type="button" class="btn ent-btn ent-btn-primary px-3 py-2"
                            data-bs-toggle="modal" data-bs-target="#modalBukaInvestigasi">
                            <i class="fas fa-plus-circle me-1"></i> Buka Investigasi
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

<!-- 2. RINGKASAN PROSEDUR 4 TAHAP -->
<div class="row g-2 mb-3">
    <div class="col-6 col-md-3">
        <div class="sop-step-card">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="ent-badge badge-open">Tahap 1 &bull; Open</span>
                <span class="font-mono-code fw-bold text-danger">{{ $cntOpen }}</span>
            </div>
            <div class="fw-bold small">Identifikasi Penyimpangan</div>
            <div class="text-muted" style="font-size: 0.72rem;">Tarik hasil Out of Range / pelanggaran Westgard atau buka tiket baru.</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="sop-step-card">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="ent-badge badge-progress">Tahap 2 &bull; RCA</span>
                <span class="font-mono-code fw-bold text-warning">{{ $cntProgress }}</span>
            </div>
            <div class="fw-bold small">Analisis Akar Masalah</div>
            <div class="text-muted" style="font-size: 0.72rem;">Evaluasi reagen, lot kontrol, kalibrasi, alat, suhu, atau teknik.</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="sop-step-card">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="ent-badge badge-verify">Tahap 3 &bull; CAPA</span>
                <span class="font-mono-code fw-bold text-primary">{{ $cntTotal }}</span>
            </div>
            <div class="fw-bold small">Tindakan &amp; Retest</div>
            <div class="text-muted" style="font-size: 0.72rem;">Catat tindakan korektif/preventif dan hasil kontrol ulang (retest).</div>
        </div>
    </div>

    <div class="col-6 col-md-3">
        <div class="sop-step-card">
            <div class="d-flex align-items-center justify-content-between mb-1">
                <span class="ent-badge badge-closed">Tahap 4 &bull; Closed</span>
                <span class="font-mono-code fw-bold text-success">{{ $cntClosed }}</span>
            </div>
            <div class="fw-bold small">Verifikasi &amp; Penutupan</div>
            <div class="text-muted" style="font-size: 0.72rem;">Disetujui setelah RCA &amp; tindakan korektif lengkap terdokumentasi.</div>
        </div>
    </div>
</div>

<!-- 3. FILTER INVESTIGASI -->
<div class="ent-card mb-3">
    <div class="card-body p-3 p-md-4 ent-body-surface">
        <form method="GET" action="{{ route('investigations_lab', ['akses' => $akses, 'id' => $code]) }}" class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Laboratorium</label>
                <select name="lab_code" class="form-select">
                    @forelse($labsCollection as $lab)
                        <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                            {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                        </option>
                    @empty
                        <option value="">-- Tidak ada lab --</option>
                    @endforelse
                </select>
            </div>

            <div class="col-md-3">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Status Prosedur</label>
                <select name="status_filter" class="form-select">
                    <option value="">-- Semua Status --</option>
                    <option value="open" {{ $statusFilter == 'open' ? 'selected' : '' }}>Open</option>
                    <option value="in_progress" {{ $statusFilter == 'in_progress' ? 'selected' : '' }}>In Progress</option>
                    <option value="pending_verification" {{ $statusFilter == 'pending_verification' ? 'selected' : '' }}>Pending Verification</option>
                    <option value="closed" {{ $statusFilter == 'closed' ? 'selected' : '' }}>Closed</option>
                </select>
            </div>

            <div class="col-md-2">
                <label class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.68rem;">Tingkat Risiko</label>
                <select name="severity_filter" class="form-select">
                    <option value="">-- Semua --</option>
                    <option value="medium" {{ $severityFilter == 'medium' ? 'selected' : '' }}>Medium</option>
                    <option value="high" {{ $severityFilter == 'high' ? 'selected' : '' }}>High</option>
                    <option value="critical" {{ $severityFilter == 'critical' ? 'selected' : '' }}>Critical</option>
                </select>
            </div>

            <div class="col-md-2">
                <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2">
                    <i class="fas fa-filter me-1"></i> Filter Data
                </button>
            </div>
        </form>
    </div>
</div>

<!-- 4. TABEL DAFTAR INVESTIGASI QC -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex flex-wrap align-items-center justify-content-between gap-2 ent-body-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-table text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Kasus Investigasi QC ({{ $activeLabCode ?: 'Semua Lab' }})</h6>
        </div>
        <span class="ent-badge badge-verify">{{ $cntTotal }} KASUS</span>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="table-responsive pb-3">
            <table id="tableInvestigations" class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Kode &amp; Pemicu</th>
                        <th>Parameter &amp; Lot</th>
                        <th class="text-center">Hasil Awal / Retest</th>
                        <th>Root Cause &amp; CAPA</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 105px;">Proses</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($invCollection as $idx => $inv)
                        @php
                            if ($inv->qc_inv_status === 'closed') {
                                $stBadge = 'badge-closed';
                                $stLabel = 'Closed';
                            } elseif ($inv->qc_inv_status === 'pending_verification') {
                                $stBadge = 'badge-verify';
                                $stLabel = 'Pending Verify';
                            } elseif ($inv->qc_inv_status === 'in_progress') {
                                $stBadge = 'badge-progress';
                                $stLabel = 'In Progress';
                            } else {
                                $stBadge = 'badge-open';
                                $stLabel = 'Open';
                            }
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">{{ $inv->qc_inv_code }}</div>
                                <small class="text-danger fw-semibold">{{ $inv->qc_triggered_rule ?: 'Out of Range' }}</small>
                                @if(!empty($inv->qc_hasil_code))
                                    <div class="text-muted font-mono-code" style="font-size: 0.7rem;">Ref: {{ $inv->qc_hasil_code }}</div>
                                @endif
                            </td>
                            <td>
                                <div class="fw-bold">{{ $inv->qc_parameter_name }} ({{ $inv->qc_level }})</div>
                                <small class="text-muted font-mono-code">Lot: {{ $inv->qc_lot_number ?: '-' }} &bull; {{ $inv->qc_instrument_name ?: '-' }}</small>
                            </td>
                            <td class="text-center font-mono-code">
                                <div>Awal: <strong>{{ !is_null($inv->qc_result_value) ? (float) $inv->qc_result_value : '-' }}</strong> {{ $inv->qc_unit }}</div>
                                <small class="text-success">
                                    Retest: {{ !is_null($inv->qc_retest_result) ? (float) $inv->qc_retest_result : '-' }}
                                    {{ $inv->qc_retest_status ? '(' . strtoupper($inv->qc_retest_status) . ')' : '' }}
                                </small>
                            </td>
                            <td>
                                <div class="small fw-semibold">
                                    RCA: <span class="text-primary">{{ $inv->qc_root_cause_category ?: 'Belum diisi' }}</span>
                                </div>
                                <small class="text-muted d-block">{{ \Illuminate\Support\Str::limit($inv->qc_corrective_action ?: 'Menunggu tindakan korektif', 85) }}</small>
                            </td>
                            <td class="text-center">
                                <span class="ent-badge {{ $stBadge }}">{{ $stLabel }}</span>
                                @if($inv->qc_closed_at)
                                    <div class="text-muted font-mono-code mt-1" style="font-size: 0.68rem;">{{ substr($inv->qc_closed_at, 0, 10) }}</div>
                                @endif
                            </td>
                            <td class="text-center">
                                <button type="button" class="btn btn-sm btn-outline-primary ent-btn py-1 px-2.5"
                                    onclick='openProsesInvestigasi(@json($inv))'>
                                    <i class="fas fa-clipboard-check me-1"></i> Proses
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td class="text-center text-muted">-</td>
                            <td class="text-muted small">Kosong</td>
                            <td class="text-muted small">Belum ada kasus investigasi QC untuk filter yang dipilih.</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                            <td class="text-center text-muted small">-</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- MODAL BUKA INVESTIGASI BARU -->
<div class="modal fade" id="modalBukaInvestigasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-plus-circle me-2 text-info"></i>Buka Kasus Investigasi QC
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formBukaInvestigasi">
                @csrf
                <div class="modal-body p-4 ent-body-surface">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Laboratorium <span class="text-danger">*</span></label>
                            <select name="qc_lab_code" class="form-select" required>
                                @foreach($labsCollection as $lab)
                                    <option value="{{ $lab->qc_lab_code }}" {{ $activeLabCode == $lab->qc_lab_code ? 'selected' : '' }}>
                                        {{ $lab->qc_lab_name }} ({{ $lab->qc_lab_code }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Ambil dari Hasil QC Bermasalah</label>
                            <select id="selectFlaggedHasil" class="form-select">
                                <option value="">-- Isi Manual / Pilih Hasil QC Out of Range --</option>
                                @foreach($flaggedCollection as $fr)
                                    <option value="{{ $fr->qc_hasil_code }}"
                                        data-pcode="{{ $fr->qc_parameter_code }}"
                                        data-pname="{{ $fr->qc_parameter_name }}"
                                        data-level="{{ $fr->qc_level }}"
                                        data-lot="{{ $fr->qc_lot_number }}"
                                        data-instrument="{{ $fr->qc_instrument_name }}"
                                        data-val="{{ $fr->qc_result_value }}"
                                        data-unit="{{ $fr->qc_unit }}"
                                        data-rule="{{ strtoupper($fr->qc_status) }}">
                                        {{ $fr->qc_hasil_code }} — {{ $fr->qc_parameter_name }} ({{ $fr->qc_result_value }} {{ $fr->qc_unit }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Hasil QC Ref</label>
                            <input type="text" name="qc_hasil_code" id="invHasilCode" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Aturan / Pemicu <span class="text-danger">*</span></label>
                            <input type="text" name="qc_triggered_rule" id="invTriggeredRule" class="form-control" value="Out of Range" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Tingkat Risiko <span class="text-danger">*</span></label>
                            <select name="qc_severity" class="form-select" required>
                                <option value="medium">Medium</option>
                                <option value="high" selected>High</option>
                                <option value="critical">Critical</option>
                            </select>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Kode Parameter <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_code" id="invParamCode" class="form-control font-mono-code" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Nama Parameter <span class="text-danger">*</span></label>
                            <input type="text" name="qc_parameter_name" id="invParamName" class="form-control" required>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Level <span class="text-danger">*</span></label>
                            <select name="qc_level" id="invLevel" class="form-select" required>
                                <option value="Level 1">Level 1</option>
                                <option value="Level 2">Level 2</option>
                                <option value="Level 3">Level 3</option>
                            </select>
                        </div>

                        <div class="col-md-2">
                            <label class="form-label small fw-bold mb-1">Satuan</label>
                            <input type="text" name="qc_unit" id="invUnit" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nomor Lot Kontrol</label>
                            <input type="text" name="qc_lot_number" id="invLotNumber" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Alat / Analyzer</label>
                            <input type="text" name="qc_instrument_name" id="invInstrument" class="form-control">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Nilai Hasil Awal</label>
                            <input type="number" step="0.0001" name="qc_result_value" id="invResultVal" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Kategori Akar Masalah (RCA)</label>
                            <select name="qc_root_cause_category" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="reagent_lot">Reagen / Lot Reagen</option>
                                <option value="calibration">Kalibrasi Alat</option>
                                <option value="instrument_hardware">Hardware / Analyzer</option>
                                <option value="control_sample">Sampel Kontrol / Lot</option>
                                <option value="environment_temp">Suhu / Penyimpanan</option>
                                <option value="operator_technique">Teknik / Operasional</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Tindakan Korektif Awal</label>
                            <input type="text" name="qc_corrective_action" class="form-control" placeholder="Kalibrasi ulang / ganti kontrol...">
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Uraian Temuan &amp; Analisis Awal</label>
                            <textarea name="qc_root_cause_detail" rows="2" class="form-control" placeholder="Deskripsikan temuan penyimpangan..."></textarea>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Tiket Investigasi
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- MODAL PROSES RCA, CAPA & VERIFIKASI -->
<div class="modal fade" id="modalProsesInvestigasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white">
                    <i class="fas fa-clipboard-check me-2 text-info"></i>Proses Prosedur Investigasi (<span id="procInvCodeLabel" class="font-mono-code"></span>)
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form id="formProsesInvestigasi">
                @csrf
                <input type="hidden" id="procInvId">
                <div class="modal-body p-4 ent-body-surface">
                    <div class="p-3 rounded-3 mb-3 small" style="background: rgba(79, 70, 229, 0.08); border: 1px solid var(--ent-grid-border);">
                        <div class="fw-bold" id="procParamSummary">-</div>
                        <div class="text-muted font-mono-code" id="procTriggerSummary">-</div>
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Kategori Akar Masalah (RCA)</label>
                            <select name="qc_root_cause_category" id="procRcaCategory" class="form-select">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="reagent_lot">Reagen / Lot Reagen</option>
                                <option value="calibration">Kalibrasi Alat</option>
                                <option value="instrument_hardware">Hardware / Analyzer</option>
                                <option value="control_sample">Sampel Kontrol / Lot</option>
                                <option value="environment_temp">Suhu / Penyimpanan</option>
                                <option value="operator_technique">Teknik / Operasional</option>
                            </select>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Status Prosedur <span class="text-danger">*</span></label>
                            <select name="qc_inv_status" id="procInvStatus" class="form-select" required>
                                <option value="open">Open</option>
                                <option value="in_progress">In Progress (RCA &amp; CAPA)</option>
                                <option value="pending_verification">Pending Verification</option>
                                <option value="closed">Closed (Terverifikasi)</option>
                            </select>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Detail Analisis Akar Masalah (RCA)</label>
                            <textarea name="qc_root_cause_detail" id="procRcaDetail" rows="2" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Tindakan Korektif (Corrective Action)</label>
                            <textarea name="qc_corrective_action" id="procCorrective" rows="2" class="form-control" required></textarea>
                        </div>

                        <div class="col-12">
                            <label class="form-label small fw-bold mb-1">Tindakan Preventif (Preventive Action)</label>
                            <textarea name="qc_preventive_action" id="procPreventive" rows="2" class="form-control" placeholder="Langkah pencegahan agar tidak terulang..."></textarea>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Nilai Hasil Kontrol Ulang (Retest)</label>
                            <input type="number" step="0.0001" name="qc_retest_result" id="procRetestResult" class="form-control font-mono-code">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Status Kontrol Ulang (Retest)</label>
                            <select name="qc_retest_status" id="procRetestStatus" class="form-select">
                                <option value="">-- Belum Retest --</option>
                                <option value="pass">Pass (In-Control)</option>
                                <option value="warning">Warning</option>
                                <option value="out_of_range">Out of Range</option>
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-sm btn-outline-secondary ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-check-circle me-1"></i> Simpan Proses Investigasi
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
        new DataTable('#tableInvestigations', {
            responsive: true,
            language: {
                search: "_INPUT_",
                searchPlaceholder: "Cari kode / parameter / RCA...",
                lengthMenu: "Tampilkan _MENU_ data",
                info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ kasus"
            }
        });

        $('#selectFlaggedHasil').on('change', function() {
            const opt = $(this).find(':selected');
            if (!opt.val()) return;

            $('#invHasilCode').val(opt.val());
            $('#invParamCode').val(opt.data('pcode') || '');
            $('#invParamName').val(opt.data('pname') || '');
            $('#invLevel').val(opt.data('level') || 'Level 1');
            $('#invLotNumber').val(opt.data('lot') || '');
            $('#invInstrument').val(opt.data('instrument') || '');
            $('#invResultVal').val(opt.data('val') ?? '');
            $('#invUnit').val(opt.data('unit') || '');
            $('#invTriggeredRule').val(opt.data('rule') || 'Out of Range');
        });

        $('#formBukaInvestigasi').on('submit', function(e) {
            e.preventDefault();
            $.ajax({
                url: "{{ route('qc_investigation_store', ['akses' => $akses, 'id' => $code]) }}",
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Berhasil!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Periksa kembali inputan.' });
                }
            });
        });

        $('#formProsesInvestigasi').on('submit', function(e) {
            e.preventDefault();
            const invId = $('#procInvId').val();
            const urlUpdate = "{{ url($akses . '/' . $code . '/investigation/lab') }}/" + invId + "/update";

            $.ajax({
                url: urlUpdate,
                type: "POST",
                data: $(this).serialize(),
                success: function(res) {
                    Swal.fire({ icon: 'success', title: 'Tersimpan!', text: res.message, timer: 1500, showConfirmButton: false })
                        .then(() => location.reload());
                },
                error: function(xhr) {
                    Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal memperbarui investigasi.' });
                }
            });
        });
    });

    function openProsesInvestigasi(data) {
        $('#procInvId').val(data.id_qc_investigation);
        $('#procInvCodeLabel').text(data.qc_inv_code || '');
        $('#procParamSummary').text((data.qc_parameter_name || '') + ' (' + (data.qc_level || '') + ') — Lot: ' + (data.qc_lot_number || '-'));
        $('#procTriggerSummary').text('Pemicu: ' + (data.qc_triggered_rule || 'Out of Range') + ' | Hasil Awal: ' + (data.qc_result_value ?? '-') + ' ' + (data.qc_unit || ''));

        $('#procRcaCategory').val(data.qc_root_cause_category || '');
        $('#procInvStatus').val(data.qc_inv_status || 'open');
        $('#procRcaDetail').val(data.qc_root_cause_detail || '');
        $('#procCorrective').val(data.qc_corrective_action || '');
        $('#procPreventive').val(data.qc_preventive_action || '');
        $('#procRetestResult').val(data.qc_retest_result ?? '');
        $('#procRetestStatus').val(data.qc_retest_status || '');

        const modal = new bootstrap.Modal(document.getElementById('modalProsesInvestigasi'));
        modal.show();
    }
</script>
@endsection
