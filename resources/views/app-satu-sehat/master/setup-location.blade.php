@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdn.datatables.net/2.2.2/css/dataTables.bootstrap5.css">
<link rel="stylesheet" href="https://cdn.datatables.net/responsive/3.0.4/css/responsive.bootstrap5.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-border: rgba(13, 148, 136, 0.28);
        --ss-surface: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ss-surface: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ss-banner {
        background: linear-gradient(135deg, #042f2e 0%, #115e59 55%, #0d9488 100%);
        border: 1px solid rgba(45, 212, 191, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(4, 47, 46, 0.25);
        color: #ffffff;
        position: relative;
        overflow: hidden;
    }

    .ss-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        color: #ffffff;
    }

    .ss-card {
        border: 1px solid var(--ss-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.07);
        overflow: hidden;
    }

    .ss-card>.card-header {
        border-bottom: 1px solid var(--ss-border) !important;
    }

    .ss-surface {
        background-color: var(--bs-body-bg, var(--ss-surface));
    }

    .kpi-tile {
        border: 1px solid var(--ss-border);
        border-radius: 14px;
        padding: 13px 16px;
        height: 100%;
        background-color: var(--bs-body-bg, var(--ss-surface));
    }

    .ss-badge {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
    }

    .badge-ok {
        background-color: rgba(16, 185, 129, 0.15) !important;
        color: #10b981 !important;
        border: 1px solid rgba(16, 185, 129, 0.35);
    }

    .badge-wait {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .ss-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
        transition: all 0.18s ease;
    }

    .ss-btn-primary {
        background: linear-gradient(135deg, #0d9488 0%, #0f766e 100%);
        border: none;
        color: #ffffff;
    }

    .ss-btn-primary:hover {
        color: #ffffff;
        filter: brightness(1.06);
    }

    .form-control,
    .form-select {
        border: 1px solid var(--ss-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        min-height: 38px;
    }

    .table-ss {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-ss thead th {
        background-color: rgba(13, 148, 136, 0.11) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.7rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ss-border) !important;
        border-bottom: 2px solid rgba(13, 148, 136, 0.45) !important;
        padding: 10px;
    }

    .table-ss td {
        border: 1px solid var(--ss-border) !important;
        padding: 9px 10px;
        vertical-align: middle;
        font-size: 0.8rem;
    }

    .json-box {
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.72rem;
        background: rgba(15, 23, 42, 0.05);
        border: 1px solid var(--ss-border);
        border-radius: 10px;
        padding: 10px;
        max-height: 200px;
        overflow: auto;
        white-space: pre-wrap;
        word-break: break-word;
    }
</style>
@endsection

@section('content')
@php
$configsCollection = collect($configs ?? []);
$locationsCollection = collect($locations ?? []);
$logsCollection = collect($recentLogs ?? []);
$faskesVal =$selectedFaskes ?? '';
$defaultOrgId = $editLocation->managing_org_ihs_id ?? ($activeConfig->ss_organization_id ?? '');
@endphp

<!-- 1. BANNER LOCATION -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-location-dot position-absolute text-white" style="font-size: 8.5rem; right: -12px; bottom: -24px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-map-location-dot fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    <i class="fas fa-building me-1"></i> FHIR RESOURCE: LOCATION
                                </span>
                                <span class="font-mono-code" style="color: #ccfbf1; font-size: 0.75rem;">
                                    Akses: {{ $akses }} &bull; Kode: {{$code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">
                                Setting &amp; Daftarkan <span class="fw-normal" style="color: #ccfbf1;">Location SATUSEHAT</span>
                            </h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Atur ruangan/poli (<code>ss_location</code>) dan kirim ke <code>POST</code>/<code>PUT /Location</code> agar mendapat UUID <code>ihs_location_id</code> yang valid.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end">
                        @if($activeConfig)
                        <div class="font-mono-code small" style="color: #ccfbf1;">
                            Env: <strong>{{ strtoupper($activeConfig->ss_environment ?? 'staging') }}</strong>
                        </div>
                        <div class="font-mono-code small" style="color: #99f6e4;">
                            Org: {{ $activeConfig->ss_organization_id ?? '-' }}
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3" role="alert">
    <i class="fas fa-circle-check me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-3" role="alert">
    <i class="fas fa-triangle-exclamation me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger rounded-3">
    <ul class="mb-0 small">
        @foreach($errors->all() as$err)
        <li>{{ $err }}</li>
        @endforeach
    </ul>
</div>
@endif

<!-- 2. KPI LOCATION -->
<div class="row g-2 mb-3">
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-door-open text-primary me-1"></i> Total Lokasi</div>
            <div class="fw-bold font-mono-code fs-5 text-primary">{{ number_format($cntTotal ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Terdaftar di <code>ss_location</code></div>
        </div>
    </div>
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-circle-check text-success me-1"></i> Terdaftar di SATUSEHAT</div>
            <div class="fw-bold font-mono-code fs-5 text-success">{{ number_format($cntSynced ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Memiliki UUID <code>ihs_location_id</code></div>
        </div>
    </div>
    <div class="col-4">
        <div class="kpi-tile">
            <div class="text-muted small fw-semibold mb-1"><i class="fas fa-clock text-warning me-1"></i> Belum Didaftarkan</div>
            <div class="fw-bold font-mono-code fs-5 text-warning">{{ number_format($cntDraft ?? 0) }}</div>
            <div class="text-muted" style="font-size: 0.72rem;">Perlu kirim <code>POST /Location</code></div>
        </div>
    </div>
</div>

<!-- 3. FORM SETTING & PENDAFTARAN LOCATION -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-sliders text-primary"></i>
            <h6 class="mb-0 fw-bold">
                {{ !empty($editLocation) ? 'Edit Setting Location #' . ($editLocation->id_ss_location ?? '') : 'Form Setting & Daftarkan Location Baru' }}
            </h6>
        </div>
        @if(!empty($editLocation))
        <a href="{{ route('master_satu_sehat_location', ['akses' => $akses, 'id' => $code, 'faskes_code' =>$faskesVal]) }}" class="btn btn-sm btn-outline-secondary ss-btn">
            <i class="fas fa-plus me-1"></i> Lokasi Baru
        </a>
        @endif
    </div>

    <div class="card-body p-3 p-md-4 ss-surface">
        <form method="POST" action="{{ route('master_satu_sehat_location_save', ['akses' => $akses, 'id' =>$code]) }}">
            @csrf
            <input type="hidden" name="id_ss_location" value="{{ $editLocation->id_ss_location ?? '' }}">

            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Faskes / Cabang</label>
                    <select name="ss_faskes_code" class="form-select" required>
                        @foreach($configsCollection as$cfg)
                        @php
                        $curFaskes = strtoupper($editLocation->ss_faskes_code ?? $faskesVal);
                        @endphp
                        <option value="{{ $cfg->ss_faskes_code }}" {{ $curFaskes === strtoupper($cfg->ss_faskes_code) ? 'selected' : '' }}>
                            {{ $cfg->ss_faskes_name }} ({{$cfg->ss_faskes_code }})
                        </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Kode Ruangan Internal (`identifier.value`)</label>
                    <input type="text" name="internal_room_code" class="form-control font-mono-code"
                        value="{{ old('internal_room_code', $editLocation->internal_room_code ?? '') }}"
                        placeholder="Contoh: RK-POLI-01" required>
                </div>

                <div class="col-md-4">
                    <label class="form-label small fw-bold mb-1">Nama Ruangan / Poli (`name`)</label>
                    <input type="text" name="internal_room_name" class="form-control"
                        value="{{ old('internal_room_name', $editLocation->internal_room_name ?? '') }}"
                        placeholder="Contoh: Ruang Konsultasi Poli 01" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Tipe Fisik (`physicalType.code`)</label>
                    @php
                    $curType = old('physical_type_code',$editLocation->physical_type_code ?? 'ro');
                    @endphp
                    <select name="physical_type_code" id="selectPhysicalType" class="form-select" onchange="syncPhysicalDisplay(this)" required>
                        <option value="ro" data-display="Room" {{ $curType === 'ro' ? 'selected' : '' }}>ro — Room</option>
                        <option value="bu" data-display="Building" {{ $curType === 'bu' ? 'selected' : '' }}>bu — Building</option>
                        <option value="wi" data-display="Wing" {{ $curType === 'wi' ? 'selected' : '' }}>wi — Wing</option>
                        <option value="wa" data-display="Ward" {{ $curType === 'wa' ? 'selected' : '' }}>wa — Ward</option>
                        <option value="area" data-display="Area" {{ $curType === 'area' ? 'selected' : '' }}>area — Area</option>
                        <option value="ve" data-display="Vehicle" {{ $curType === 've' ? 'selected' : '' }}>ve — Vehicle</option>
                    </select>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Display Tipe Fisik</label>
                    <input type="text" name="physical_type_display" id="inputPhysicalDisplay" class="form-control"
                        value="{{ old('physical_type_display', $editLocation->physical_type_display ?? 'Room') }}" required>
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">Managing Organization IHS ID</label>
                    <input type="text" name="managing_org_ihs_id" class="form-control font-mono-code"
                        value="{{ old('managing_org_ihs_id', $defaultOrgId) }}"
                        placeholder="UUID Organization SATUSEHAT">
                </div>

                <div class="col-md-3">
                    <label class="form-label small fw-bold mb-1">IHS Location ID (UUID Hasil API)</label>
                    <input type="text" name="ihs_location_id" class="form-control font-mono-code"
                        value="{{ old('ihs_location_id', $editLocation->ihs_location_id ?? '') }}"
                        placeholder="Otomatis terisi saat didaftarkan">
                </div>

                <div class="col-12 d-flex flex-wrap justify-content-between align-items-center gap-3 pt-2">
                    <div class="form-check">
                        <input class="form-check-input" type="checkbox" name="daftar_sekarang" value="1" id="chkDaftarSekarang" checked>
                        <label class="form-check-label small fw-semibold" for="chkDaftarSekarang">
                            Langsung daftarkan ke API SATUSEHAT (<code>POST</code>/<code>PUT /Location</code>) setelah disimpan
                        </label>
                    </div>

                    <button type="submit" class="btn ss-btn ss-btn-primary px-4 py-2">
                        <i class="fas fa-cloud-arrow-up me-1"></i> Simpan &amp; Proses Location
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- 4. FILTER & DAFTAR LOCATION -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2 ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-list text-primary"></i>
            <h6 class="mb-0 fw-bold">Daftar Location (<code>ss_location</code>)</h6>
        </div>

        <form method="GET" action="{{ route('master_satu_sehat_location', ['akses' => $akses, 'id' =>$code]) }}" class="d-flex gap-2 align-items-center">
            <select name="faskes_code" class="form-select form-select-sm" style="min-width: 220px;">
                <option value="">-- Semua Faskes --</option>
                @foreach($configsCollection as$cfg)
                <option value="{{ $cfg->ss_faskes_code }}" {{ strtoupper($faskesVal) === strtoupper($cfg->ss_faskes_code) ? 'selected' : '' }}>
                    {{ $cfg->ss_faskes_name }} ({{$cfg->ss_faskes_code }})
                </option>
                @endforeach
            </select>
            <button type="submit" class="btn btn-sm ss-btn ss-btn-primary px-3">
                <i class="fas fa-filter me-1"></i> Filter
            </button>
        </form>
    </div>

    <div class="card-body p-0 ss-surface">
        <div class="table-responsive pb-3">
            <table id="tableLocationSs" class="table table-ss align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>Kode &amp; Nama Ruangan</th>
                        <th>Tipe Fisik &amp; Org</th>
                        <th>IHS Location ID (UUID)</th>
                        <th class="text-center">Status Sync</th>
                        <th class="text-center" style="width: 150px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($locationsCollection as $idx =>$loc)
                    @php
                    $synced = ((int) ($loc->sync_status ?? 0) === 1) && !empty($loc->ihs_location_id ?? '');
                    $typeCode =$loc->physical_type_code ?? 'ro';
                    $typeDisplay =$loc->physical_type_display ?? 'Room';
                    @endphp
                    <tr>
                        <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                        <td>
                            <div class="fw-bold font-mono-code">{{ $loc->internal_room_code ?? '-' }}</div>
                            <div class="fw-semibold">{{ $loc->internal_room_name ?? '-' }}</div>
                            <small class="text-muted font-mono-code">{{ $loc->ss_faskes_code ?? '-' }}</small>
                        </td>
                        <td class="font-mono-code small">
                            <div>Type: <strong>{{ $typeCode }}</strong> ({{$typeDisplay }})</div>
                            <div class="text-muted">Org: {{ $loc->managing_org_ihs_id ?? '-' }}</div>
                        </td>
                        <td class="font-mono-code small">
                            {{ ($loc->ihs_location_id ?? '') ?: 'Belum terdaftar' }}
                        </td>
                        <td class="text-center">
                            <span class="ss-badge {{ $synced ? 'badge-ok' : 'badge-wait' }}">
                                {{ $synced ? 'Terdaftar' : 'Draft / Belum' }}
                            </span>
                        </td>
                        <td class="text-center">
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('master_satu_sehat_location', ['akses' => $akses, 'id' =>$code, 'faskes_code' => $faskesVal, 'edit_id' =>$loc->id_ss_location]) }}"
                                    class="btn btn-sm btn-outline-primary ss-btn py-1 px-2" title="Edit">
                                    <i class="fas fa-pen"></i>
                                </a>

                                <form method="POST" action="{{ route('master_satu_sehat_location_register', ['akses' => $akses, 'id' =>$code]) }}">
                                    @csrf
                                    <input type="hidden" name="id_ss_location" value="{{ $loc->id_ss_location }}">
                                    <button type="submit" class="btn btn-sm ss-btn ss-btn-primary py-1 px-2" title="Daftarkan / Kirim ke SATUSEHAT">
                                        <i class="fas fa-paper-plane"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td class="text-center text-muted">-</td>
                        <td class="text-muted small">Belum ada data</td>
                        <td class="text-muted small">Belum ada data lokasi pada <code>ss_location</code>. Silakan isi form di atas.</td>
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

<!-- 5. LOG TERAKHIR LOCATION (ss_api_log) -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-terminal text-info"></i>
            <h6 class="mb-0 fw-bold">Log Request &amp; Response Location (<code>ss_api_log</code>)</h6>
        </div>
        <span class="badge bg-secondary">{{ $logsCollection->count() }} LOG</span>
    </div>
    <div class="card-body p-3 p-md-4 ss-surface">
        @forelse($logsCollection as$log)
        <div class="border rounded-3 p-3 mb-3" style="border-color: var(--ss-border) !important;">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="font-mono-code small">
                    <strong>{{ $log->http_method ?? '-' }}</strong> {{ $log->endpoint_url ?? '-' }}
                    <span class="ms-2 badge {{ (($log->http_status_code ?? 0) >= 200 && ($log->http_status_code ?? 0) < 300) ? 'bg-success' : 'bg-danger' }}">
                        HTTP {{ $log->http_status_code ?? '-' }}
                    </span>
                </div>
                <small class="text-muted font-mono-code">{{ $log->created_at ?? '-' }}</small>
            </div>
            <div class="row g-2">
                <div class="col-md-6">
                    <div class="small fw-bold mb-1">Request Payload</div>
                    <div class="json-box">{{ $log->request_payload ?? '' }}</div>
                </div>
                <div class="col-md-6">
                    <div class="small fw-bold mb-1">Response Payload</div>
                    <div class="json-box">{{ $log->response_payload ?? '' }}</div>
                </div>
            </div>
        </div>
        @empty
        <div class="text-muted small">Belum ada log pendaftaran Location pada <code>ss_api_log</code>.</div>
        @endforelse
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.js"></script>
<script src="https://cdn.datatables.net/2.2.2/js/dataTables.bootstrap5.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/dataTables.responsive.js"></script>
<script src="https://cdn.datatables.net/responsive/3.0.4/js/responsive.bootstrap5.js"></script>

<script>
    new DataTable('#tableLocationSs', {
        responsive: true,
        language: {
            search: "_INPUT_",
            searchPlaceholder: "Cari kode / nama ruangan / UUID...",
            lengthMenu: "Tampilkan _MENU_ data",
            info: "Menampilkan _START_ sampai _END_ dari _TOTAL_ data"
        }
    });

    function syncPhysicalDisplay(selectEl) {
        const opt = selectEl.options[selectEl.selectedIndex];
        const disp = opt ? (opt.getAttribute('data-display') || '') : '';
        if (disp) {
            document.getElementById('inputPhysicalDisplay').value = disp;
        }
    }
</script>
@endsection
