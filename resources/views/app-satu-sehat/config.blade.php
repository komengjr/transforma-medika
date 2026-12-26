@extends('layouts.layouts')

@section('content')
<div class="row mb-3">
    <div class="col-12 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <div>
            <h4 class="mb-0 fw-bold">Konfigurasi API SATUSEHAT (<code>ss_config</code>)</h4>
            <small class="text-muted">Atur kredensial OAuth2, Environment, Organization ID, dan Access Token</small>
        </div>
        <a href="{{ url('dashboard/' . $code) }}" class="btn btn-outline-secondary btn-sm">
            <i class="fas fa-arrow-left me-1"></i> Kembali ke Dashboard
        </a>
    </div>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif
@if(session('error'))
    <div class="alert alert-danger">{{ session('error') }}</div>
@endif

<div class="card border-0 shadow-sm rounded-3">
    <div class="card-body p-4">
        <form method="POST" action="{{ url('satusehat/' . $akses . '/' . $code . '/config/save') }}">
            @csrf
            <div class="row g-3">
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Kode Faskes</label>
                    <input type="text" name="ss_faskes_code" class="form-control" value="{{ $activeConfig->ss_faskes_code ?? 'FK-01' }}" required>
                </div>
                <div class="col-md-5">
                    <label class="form-label fw-semibold small">Nama Faskes / Cabang</label>
                    <input type="text" name="ss_faskes_name" class="form-control" value="{{ $activeConfig->ss_faskes_name ?? '' }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Environment</label>
                    <select name="ss_environment" class="form-select">
                        <option value="staging" {{ ($activeConfig->ss_environment ?? 'staging') === 'staging' ? 'selected' : '' }}>Staging</option>
                        <option value="production" {{ ($activeConfig->ss_environment ?? '') === 'production' ? 'selected' : '' }}>Production</option>
                    </select>
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Organization ID (IHS)</label>
                    <input type="text" name="ss_organization_id" class="form-control" value="{{ $activeConfig->ss_organization_id ?? '' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Client ID</label>
                    <input type="text" name="ss_client_id" class="form-control" value="{{ $activeConfig->ss_client_id ?? '' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Client Secret</label>
                    <input type="password" name="ss_client_secret" class="form-control" placeholder="{{ !empty($activeConfig->ss_client_secret) ? '******** (kosongkan jika tetap)' : 'Masukkan Client Secret' }}">
                </div>

                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Auth URL</label>
                    <input type="text" name="ss_auth_url" class="form-control" value="{{ $activeConfig->ss_auth_url ?? 'https://api-satusehat-stg.dto.kemkes.go.id/oauth2/v1' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">FHIR Base URL</label>
                    <input type="text" name="ss_base_url" class="form-control" value="{{ $activeConfig->ss_base_url ?? 'https://api-satusehat-stg.dto.kemkes.go.id/fhir-r4/v1' }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label fw-semibold small">Status</label>
                    <select name="ss_status" class="form-select">
                        <option value="1" {{ ($activeConfig->ss_status ?? 1) == 1 ? 'selected' : '' }}>Aktif</option>
                        <option value="0" {{ ($activeConfig->ss_status ?? 1) == 0 ? 'selected' : '' }}>Non-Aktif</option>
                    </select>
                </div>

                <div class="col-12">
                    <label class="form-label fw-semibold small">Token Aktif (Expired: {{ $activeConfig->ss_token_expired_at ?? '-' }})</label>
                    <textarea class="form-control font-monospace" rows="2" readonly>{{ $activeConfig->ss_access_token ?? 'Belum ada token' }}</textarea>
                </div>

                <div class="col-12 d-flex justify-content-end gap-2">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-1"></i> Simpan Konfigurasi
                    </button>
                </div>
            </div>
        </form>

        @if(!empty($activeConfig->ss_faskes_code))
            <form method="POST" action="{{ url('satusehat/' . $akses . '/' . $code . '/config/token') }}" class="mt-3">
                @csrf
                <input type="hidden" name="ss_faskes_code" value="{{ $activeConfig->ss_faskes_code }}">
                <button type="submit" class="btn btn-success btn-sm">
                    <i class="fas fa-key me-1"></i> Generate / Refresh Access Token Sekarang
                </button>
            </form>
        @endif
    </div>
</div>
@endsection
