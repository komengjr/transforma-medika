@extends('layouts.layouts')

@section('content')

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
        overflow: visible !important;
    }

    .ent-card > .card-header {
        border-bottom: 1px solid var(--ent-grid-border) !important;
        border-top-left-radius: 16px !important;
        border-top-right-radius: 16px !important;
    }

    .ent-body-surface {
        background-color: var(--bs-body-bg, var(--ent-surface));
        border-bottom-left-radius: 16px !important;
        border-bottom-right-radius: 16px !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
        overflow: hidden;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        color: #ffffff;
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

    .ent-btn {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        font-size: 0.78rem;
    }

    .ent-btn:hover {
        transform: translateY(-1px);
    }

    .ent-btn-primary {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
    }

    .ent-btn-primary:hover {
        color: #ffffff;
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
    }

    .ent-table-wrap {
        width: 100%;
        overflow: visible !important;
    }

    .table-custom {
        width: 100% !important;
        max-width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.12) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 10px 8px;
        letter-spacing: 0.03em;
        white-space: normal;
    }

    .table-custom thead th:first-child {
        border-left: none !important;
    }

    .table-custom thead th:last-child {
        border-right: none !important;
    }

    .table-custom tbody tr {
        transition: background-color 0.15s ease;
    }

    .table-custom tbody tr:hover,
    .table-custom tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 9px 8px;
        vertical-align: middle;
        font-size: 0.78rem;
        white-space: normal;
        word-break: break-word;
    }

    .table-custom td:last-child {
        white-space: nowrap;
        word-break: normal;
    }

    .table-custom tbody td:first-child {
        border-left: none !important;
    }

    .table-custom tbody td:last-child {
        border-right: none !important;
    }

    .modal-ent-content {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 18px !important;
        box-shadow: 0 25px 50px -12px rgba(15, 23, 42, 0.35) !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-input {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        background-color: var(--bs-body-bg, var(--ent-surface)) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.82rem;
    }

    .ent-input:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.15) !important;
    }
</style>

<!-- 1. BANNER HEADER ACCESS MANAGEMENT -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white position-relative">
                <i class="fas fa-user-shield position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 58px; height: 58px;">
                            <i class="fas fa-user-lock fa-lg text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                    <i class="fas fa-shield-alt me-1"></i> EVENT ACCESS CONTROL
                                </span>
                                <span style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">Manajemen Role &amp; Hak Akses Operator</span>
                            </div>
                            <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                Daftar Hak Akses Event
                            </h4>
                            <p class="mb-0 small" style="color: #cbd5e1;">
                                Kelola hak akses user, peran (role), dan status aktif untuk seluruh event.
                            </p>
                        </div>
                    </div>
                    <div class="col-lg-4 text-lg-end d-flex align-items-center justify-content-lg-end gap-2 flex-wrap">
                        <span class="ent-badge" style="background: rgba(255, 255, 255, 0.12); border: 1px solid rgba(255, 255, 255, 0.22); color: #ffffff;">
                            <i class="fas fa-users-cog me-1"></i> {{ count($accesses) }} Akses Terdaftar
                        </span>
                        <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3 py-2" data-bs-toggle="modal" data-bs-target="#modalTambahAkses">
                            <i class="fas fa-user-plus me-1"></i> Tambah Akses User
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- 2. ALERT NOTIFIKASI -->
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

@if(session('error'))
<div class="alert alert-danger alert-dismissible fade show rounded-3 border-0 shadow-sm mb-3" role="alert">
    <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif

<!-- 3. TABLE CARD HAK AKSES -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
        <div class="d-flex align-items-center gap-2">
            <i class="fas fa-key text-primary"></i>
            <div>
                <h6 class="mb-0 fw-bold">Matriks Hak Akses User Event</h6>
                <small class="text-muted" style="font-size: 0.72rem;">Daftar user yang memiliki otorisasi pada event tertentu</small>
            </div>
        </div>

        <button type="button" class="btn btn-sm ent-btn ent-btn-primary px-3" data-bs-toggle="modal" data-bs-target="#modalTambahAkses">
            <i class="fas fa-user-plus me-1"></i> Tambah Akses User
        </button>
    </div>

    <div class="card-body p-0 ent-body-surface">
        <div class="ent-table-wrap">
            <table class="table table-custom align-middle mb-0 w-100">
                <thead>
                    <tr>
                        <th class="text-center" style="width: 48px;">No</th>
                        <th>Nama Event</th>
                        <th>Nama User</th>
                        <th>User ID</th>
                        <th class="text-center">Role</th>
                        <th class="text-center">Status</th>
                        <th class="text-center" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($accesses as $key => $access)
                    <tr>
                        <td class="text-center font-mono-code fw-bold">{{ $key + 1 }}</td>
                        <td>
                            <div class="fw-bold">{{ $access->event_data_tittle ?? '-' }}</div>
                            <small class="text-muted font-mono-code" style="font-size: 0.7rem;">Kode: {{ $access->event_data_code ?? '-' }}</small>
                        </td>
                        <td class="fw-bold">{{ $access->user_name ?? '-' }}</td>
                        <td>
                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2 py-1" style="font-size: 0.68rem;">
                                {{ $access->userid }}
                            </span>
                        </td>
                        <td class="text-center">
                            <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">
                                {{ ucfirst($access->role) }}
                            </span>
                        </td>
                        <td class="text-center">
                            @if($access->status == 1)
                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">
                                <i class="fas fa-check-circle me-1"></i>Aktif
                            </span>
                            @else
                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-2.5 py-1 fw-bold" style="font-size: 0.68rem;">
                                Non-Aktif
                            </span>
                            @endif
                        </td>
                        <td class="text-center">
                            <form action="{{ route('event.access.destroy', $access->id_event_data_access) }}" method="POST" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus akses ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger btn-sm ent-btn py-1 px-2" title="Hapus Akses">
                                    <i class="fas fa-trash-alt me-1"></i> Hapus
                                </button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-muted py-4 small">Belum ada data akses user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- ================= MODAL TAMBAH AKSES USER ================= -->
<div class="modal fade" id="modalTambahAkses" tabindex="-1" aria-labelledby="modalTambahAksesLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modal-ent-content">
            <div class="modal-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
                <h6 class="modal-title mb-0 fw-bold text-white" id="modalTambahAksesLabel">
                    <i class="fas fa-user-lock me-2 text-info"></i>Tambah Akses User
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('event.access.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 ent-body-surface">

                    {{-- Pilih Event --}}
                    <div class="mb-3">
                        <label for="event_data_id" class="form-label fw-bold small mb-1">Pilih Event <span class="text-danger">*</span></label>
                        <select name="event_data_id" id="event_data_id" class="form-select ent-input @error('event_data_id') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Pilih Event --</option>
                            @foreach($events as $event)
                            <option value="{{ $event->id_event_data }}">{{ $event->event_data_tittle }} ({{ $event->event_data_code }})</option>
                            @endforeach
                        </select>
                        @error('event_data_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilih User dari tabel user_mains --}}
                    <div class="mb-3">
                        <label for="userid" class="form-label fw-bold small mb-1">Pilih User <span class="text-danger">*</span></label>
                        <select name="userid" id="userid" class="form-select ent-input @error('userid') is-invalid @enderror" required>
                            <option value="" selected disabled>-- Pilih User --</option>
                            @foreach($users as $user)
                            <option value="{{ $user->userid }}">{{ $user->fullname }} (ID: {{ $user->userid }})</option>
                            @endforeach
                        </select>
                        @error('userid')
                        <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    {{-- Pilih Role --}}
                    <div class="mb-1">
                        <label for="role" class="form-label fw-bold small mb-1">Role Akses <span class="text-danger">*</span></label>
                        <select name="role" id="role" class="form-select ent-input" required>
                            <option value="operator">Operator</option>
                            <option value="admin">Admin</option>
                            <option value="viewer">Viewer</option>
                        </select>
                    </div>

                </div>
                <div class="modal-footer px-4 py-3 border-top d-flex justify-content-end gap-2" style="border-color: var(--ent-grid-border) !important;">
                    <button type="button" class="btn btn-outline-secondary btn-sm ent-btn px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-sm ent-btn ent-btn-primary px-4">
                        <i class="fas fa-save me-1"></i> Simpan Akses
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
