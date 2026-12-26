@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ss-teal: #0d9488;
        --ss-teal-dark: #0f766e;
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

    .ss-card > .card-header {
        border-bottom: 1px solid var(--ss-border) !important;
    }

    .ss-surface {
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

    .badge-warn {
        background-color: rgba(245, 158, 11, 0.15) !important;
        color: #f59e0b !important;
        border: 1px solid rgba(245, 158, 11, 0.35);
    }

    .badge-err {
        background-color: rgba(244, 63, 94, 0.15) !important;
        color: #f43f5e !important;
        border: 1px solid rgba(244, 63, 94, 0.35);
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
</style>
@endsection

@section('content')
@php
    $configsCollection = collect($configs ?? []);
    $logsCollection    = collect($recentLogs ?? []);
    $cfg               = $activeConfig ?? null;

    $tokenExpAt = !empty($cfg->ss_token_expired_at) ? \Carbon\Carbon::parse($cfg->ss_token_expired_at) : null;
    $tokenValid = !empty($cfg->ss_access_token) && $tokenExpAt && $tokenExpAt->subMinute()->isFuture();

    $currentUrl = url()->current();
@endphp

<!-- 1. BANNER SETUP SATUSEHAT -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ss-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-gears position-absolute text-white" style="font-size: 8.5rem; right: -12px; bottom: -24px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ss-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0" style="width: 60px; height: 60px;">
                            <i class="fas fa-sliders fa-2x text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ss-badge" style="background: rgba(45, 212, 191, 0.22); border: 1px solid rgba(45, 212, 191, 0.5); color: #99f6e4;">
                                    <i class="fas fa-plug me-1"></i> SETUP &amp; KONEKSI API
                                </span>
                                <span class="font-mono-code" style="color: #ccfbf1; font-size: 0.75rem;">
                                    Akses: {{ $akses }} &bull; Kode: {{ $code }}
                                </span>
                            </div>
                            <h4 class="mb-0 fw-bold text-white">
                                Setup Integrasi <span class="fw-normal" style="color: #ccfbf1;">SATUSEHAT Kemenkes</span>
                            </h4>
                            <p class="mb-0 small" style="color: #ccfbf1;">
                                Kelola kredensial OAuth2, endpoint Staging/Production, generate Access Token, dan uji koneksi langsung ke server FHIR.
                            </p>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
                        <a href="{{ $currentUrl }}?new=1" class="btn btn-outline-light btn-sm ss-btn px-3 py-2">
                            <i class="fas fa-plus me-1"></i> Tambah Faskes Baru
                        </a>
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
            @foreach($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

<!-- 2. PILIH FASKES TERDAFTAR -->
@if($configsCollection->isNotEmpty())
    <div class="ss-card mb-3">
        <div class="card-body py-3 px-4 ss-surface d-flex flex-wrap align-items-center justify-content-between gap-3">
            <div class="d-flex align-items-center gap-2">
                <i class="fas fa-building-hospital text-primary"></i>
                <span class="fw-bold small">Konfigurasi Faskes Tersimpan:</span>
            </div>
            <form method="GET" action="{{ $currentUrl }}" class="d-flex align-items-center gap-2 flex-grow-1" style="max-width: 480px;">
                <select name="faskes_code" class="form-select" onchange="this.form.submit()">
                    @foreach($configsCollection as $item)
                        <option value="{{ $item->ss_faskes_code }}" {{ ($cfg->ss_faskes_code ?? '') === $item->ss_faskes_code ? 'selected' : '' }}>
                            {{ $item->ss_faskes_name }} ({{ $item->ss_faskes_code }} &bull; {{ strtoupper($item->ss_environment) }})
                        </option>
                    @endforeach
                </select>
            </form>
        </div>
    </div>
@endif

<div class="row g-3 mb-3">
    <!-- 3. FORM KONFIGURASI UTAMA (ss_config) -->
    <div class="col-lg-8">
        <div class="ss-card h-100">
            <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-key text-primary"></i>
                    <h6 class="mb-0 fw-bold">Konfigurasi Kredensial &amp; Endpoint (<code>ss_config</code>)</h6>
                </div>
                <span class="ss-badge {{ ($cfg->ss_environment ?? 'staging') === 'production' ? 'badge-ok' : 'badge-warn' }}">
                    {{ strtoupper($cfg->ss_environment ?? 'staging') }}
                </span>
            </div>

            <div class="card-body p-4 ss-surface">
                <form method="POST" action="{{ $currentUrl }}/save">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Kode Faskes / Cabang</label>
                            <input type="text" name="ss_faskes_code" class="form-control font-mono-code"
                                value="{{ old('ss_faskes_code', $cfg->ss_faskes_code ?? '') }}"
                                placeholder="Contoh: LAB-PTK-01" required>
                        </div>

                        <div class="col-md-5">
                            <label class="form-label small fw-bold mb-1">Nama Faskes / Laboratorium</label>
                            <input type="text" name="ss_faskes_name" class="form-control"
                                value="{{ old('ss_faskes_name', $cfg->ss_faskes_name ?? '') }}"
                                placeholder="Nama Unit / Faskes" required>
                        </div>

                        <div class="col-md-3">
                            <label class="form-label small fw-bold mb-1">Environment</label>
                            <select name="ss_environment" id="ssEnvironment" class="form-select" onchange="applyEnvironmentUrls(this.value)">
                                <option value="staging" {{ old('ss_environment', $cfg->ss_environment ?? 'staging') === 'staging' ? 'selected' : '' }}>Staging</option>
                                <option value="production" {{ old('ss_environment', $cfg->ss_environment ?? '') === 'production' ? 'selected' : '' }}>Production</option>
                            </select>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Organization ID (IHS)</label>
                            <input type="text" name="ss_organization_id" class="form-control font-mono-code"
                                value="{{ old('ss_organization_id', $cfg->ss_organization_id ?? '') }}"
                                placeholder="ID Organisasi SATUSEHAT" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Client ID</label>
                            <input type="text" name="ss_client_id" class="form-control font-mono-code"
                                value="{{ old('ss_client_id', $cfg->ss_client_id ?? '') }}"
                                placeholder="OAuth2 Client ID" required>
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Client Secret</label>
                            <input type="password" name="ss_client_secret" class="form-control font-mono-code"
                                placeholder="{{ !empty($cfg->ss_client_secret) ? '•••••• (kosongkan jika tidak diubah)' : 'Masukkan Client Secret' }}">
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">Auth URL (OAuth2)</label>
                            <input type="text" name="ss_auth_url" id="ssAuthUrl" class="form-control font-mono-code"
                                value="{{ old('ss_auth_url', $cfg->ss_auth_url ?? 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1') }}" required>
                        </div>

                        <div class="col-md-6">
                            <label class="form-label small fw-bold mb-1">FHIR Base URL</label>
                            <input type="text" name="ss_base_url" id="ssBaseUrl" class="form-control font-mono-code"
                                value="{{ old('ss_base_url', $cfg->ss_base_url ?? 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1') }}" required>
                        </div>

                        <div class="col-md-8">
                            <label class="form-label small fw-bold mb-1">Consent URL</label>
                            <input type="text" name="ss_consent_url" id="ssConsentUrl" class="form-control font-mono-code"
                                value="{{ old('ss_consent_url', $cfg->ss_consent_url ?? 'https://api-satusehat-stg.dto.kemkes.go.id/consent/v1') }}">
                        </div>

                        <div class="col-md-4">
                            <label class="form-label small fw-bold mb-1">Status Konfigurasi</label>
                            <select name="ss_status" class="form-select">
                                <option value="1" {{ (int) old('ss_status', $cfg->ss_status ?? 1) === 1 ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ (int) old('ss_status', $cfg->ss_status ?? 1) === 0 ? 'selected' : '' }}>Non-Aktif</option>
                            </select>
                        </div>

                        <div class="col-12 d-flex justify-content-end gap-2 pt-2">
                            <button type="submit" class="btn ss-btn ss-btn-primary px-4 py-2">
                                <i class="fas fa-floppy-disk me-1"></i> Simpan Konfigurasi
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- 4. PANEL TOKEN OAUTH2 & TEST KONEKSI LANGSUNG -->
    <div class="col-lg-4">
        <div class="ss-card h-100">
            <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-shield-halved text-success"></i>
                    <h6 class="mb-0 fw-bold">Token &amp; Uji Koneksi</h6>
                </div>
                <span class="ss-badge {{ $tokenValid ? 'badge-ok' : 'badge-warn' }}">
                    {{ $tokenValid ? 'Token Aktif' : 'Perlu Token' }}
                </span>
            </div>

            <div class="card-body p-4 ss-surface d-flex flex-column justify-content-between gap-3">
                <div>
                    <div class="mb-2">
                        <div class="text-muted small fw-semibold">Masa Berlaku Token</div>
                        <div class="font-mono-code small fw-bold">
                            {{ $cfg->ss_token_expired_at ?? 'Belum pernah digenerate' }}
                        </div>
                    </div>

                    <div>
                        <label class="form-label small fw-bold mb-1">Bearer Access Token</label>
                        <textarea class="form-control font-mono-code" rows="4" readonly>{{ $cfg->ss_access_token ?? 'Token belum tersedia' }}</textarea>
                    </div>
                </div>

                @if(!empty($cfg->ss_faskes_code))
                    <div class="d-grid gap-2">
                        <form method="POST" action="{{ $currentUrl }}/token">
                            @csrf
                            <input type="hidden" name="ss_faskes_code" value="{{ $cfg->ss_faskes_code }}">
                            <button type="submit" class="btn ss-btn ss-btn-primary w-100 py-2">
                                <i class="fas fa-key me-1"></i> Generate / Refresh Token OAuth2
                            </button>
                        </form>

                        <form method="POST" action="{{ $currentUrl }}/test-koneksi">
                            @csrf
                            <input type="hidden" name="ss_faskes_code" value="{{ $cfg->ss_faskes_code }}">
                            <button type="submit" class="btn btn-outline-success ss-btn w-100 py-2">
                                <i class="fas fa-satellite-dish me-1"></i> Test Koneksi FHIR (/Organization)
                            </button>
                        </form>
                    </div>
                @else
                    <div class="alert alert-info small mb-0">
                        Simpan konfigurasi faskes terlebih dahulu untuk mengaktifkan tombol Generate Token dan Test Koneksi.
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- 5. LOG KONEKSI & TOKEN TERAKHIR (ss_api_log) -->
<div class="ss-card mb-4">
    <div class="card-header py-3 px-4 d-flex justify-content-between align-items-center ss-surface">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-terminal text-primary"></i>
            <h6 class="mb-0 fw-bold">Riwayat Log OAuth2 &amp; Uji Koneksi (<code>ss_api_log</code>)</h6>
        </div>
        <span class="ss-badge badge-ok">{{ $logsCollection->count() }} LOG</span>
    </div>

    <div class="card-body p-0 ss-surface">
        <div class="table-responsive">
            <table class="table table-ss align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 45px;">No</th>
                        <th>Waktu</th>
                        <th>Faskes</th>
                        <th>Tipe</th>
                        <th>Endpoint</th>
                        <th class="text-center">HTTP</th>
                        <th class="text-center">Durasi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($logsCollection as $idx => $log)
                        @php
                            $httpCode = (int) ($log->http_status_code ?? 0);
                            $httpBadge = ($httpCode >= 200 && $httpCode < 300) ? 'badge-ok' : 'badge-err';
                        @endphp
                        <tr>
                            <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                            <td class="font-mono-code small">{{ $log->created_at }}</td>
                            <td class="font-mono-code small fw-bold">{{ $log->ss_faskes_code }}</td>
                            <td><span class="badge bg-light text-dark border font-mono-code">{{ $log->resource_type }}</span></td>
                            <td class="font-mono-code small text-break">{{ $log->http_method }} {{ $log->endpoint_url }}</td>
                            <td class="text-center"><span class="ss-badge {{ $httpBadge }}">{{ $httpCode ?: '-' }}</span></td>
                            <td class="text-center font-mono-code small">{{ $log->duration_ms ? $log->duration_ms . ' ms' : '-' }}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted small py-3">
                                Belum ada log koneksi atau token pada <code>ss_api_log</code>.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script>
    function applyEnvironmentUrls(env) {
        const authInput    = document.getElementById('ssAuthUrl');
        const baseInput    = document.getElementById('ssBaseUrl');
        const consentInput = document.getElementById('ssConsentUrl');

        if (!authInput || !baseInput) return;

        if (env === 'production') {
            authInput.value    = 'https://api-satusehat.kemkes.go.id/oauth2/v1';
            baseInput.value    = 'https://api-satusehat.kemkes.go.id/fhir-r4/v1';
            if (consentInput) consentInput.value = 'https://api-satusehat.kemkes.go.id/consent/v1';
        } else {
            authInput.value    = 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1';
            baseInput.value    = 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1';
            if (consentInput) consentInput.value = 'https://api-satusehat-stg.dto.kemkes.go.id/consent/v1';
        }
    }
</script>
@endsection
