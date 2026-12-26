@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-grid-border: rgba(99, 102, 241, 0.24);
        --ent-surface: #ffffff;
    }

    [data-bs-theme="dark"], .dark {
        --ent-surface: #0f172a;
    }

    body { font-family: 'Plus Jakarta Sans', sans-serif; }
    .font-mono-code { font-family: 'JetBrains Mono', monospace; }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-hero-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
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
        font-size: 0.82rem;
    }

    .ent-search-input {
        border: 1px solid var(--ent-grid-border);
        border-radius: 10px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        font-size: 0.82rem;
        padding: 7px 12px 7px 34px;
        min-width: 230px;
    }

    .ent-search-input:focus {
        border-color: var(--ent-indigo);
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14);
        outline: none;
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.08) !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
    }

    .table-custom td {
        vertical-align: middle;
        border-color: var(--ent-grid-border) !important;
    }
</style>
@endsection

@section('content')
@php
    $colLokasi  = collect($locations ?? []);
    $totalAktif = $colLokasi->where('inv_master_location_status', 'AKTIF')->count();
    $totalNon   = $colLokasi->where('inv_master_location_status', '!=', 'AKTIF')->count();
@endphp

<!-- Hero -->
<div class="card ent-hero-banner text-white mb-4">
    <div class="card-body p-4 d-flex flex-wrap align-items-center justify-content-between gap-3">
        <div>
            <span class="ent-badge mb-2" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                <i class="fas fa-map-marked-alt me-1"></i> Inventaris &bull; Master Data
            </span>
            <h4 class="text-white fw-bold mb-1">Master Lokasi Inventaris</h4>
            <p class="small mb-0" style="color: #cbd5e1;">
                Kelola kategori zona/gedung/cabang utama (<code>inv_master_location</code>) sebagai induk sub-lokasi aset.
            </p>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="badge bg-light text-primary px-3 py-2 rounded-pill font-mono-code">TOTAL: {{ $colLokasi->count() }}</span>
            <span class="badge bg-success px-3 py-2 rounded-pill font-mono-code">AKTIF: {{ $totalAktif }}</span>
            <span class="badge bg-secondary px-3 py-2 rounded-pill font-mono-code">NONAKTIF: {{ $totalNon }}</span>
            <button type="button" class="btn ent-btn btn-light text-primary px-3 py-2" id="btnOpenCreateLokasi">
                <i class="fas fa-plus me-1"></i> Tambah Lokasi
            </button>
        </div>
    </div>
</div>

<!-- Tabel Master Lokasi -->
<div class="ent-card">
    <div class="card-header py-3 px-4 d-flex flex-wrap align-items-center justify-content-between gap-2" style="background-color: rgba(79, 70, 229, 0.06);">
        <h6 class="mb-0 fw-bold"><i class="fas fa-list text-primary me-2"></i>Daftar Master Lokasi</h6>
        <div class="position-relative">
            <i class="fas fa-search text-muted position-absolute" style="left: 11px; top: 50%; transform: translateY(-50%); font-size: 0.78rem;"></i>
            <input type="text" id="filterLokasi" class="ent-search-input" placeholder="Cari kode atau nama lokasi...">
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-hover table-custom mb-0" id="tabelMasterLokasi">
            <thead>
                <tr>
                    <th style="width: 5%;" class="text-center">#</th>
                    <th style="width: 18%;">Kode Lokasi</th>
                    <th>Nama Master Lokasi</th>
                    <th style="width: 14%;" class="text-center">Sub-Lokasi</th>
                    <th style="width: 14%;" class="text-center">Status</th>
                    <th style="width: 16%;" class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($colLokasi as $i => $loc)
                    @php $isAktif = strtoupper($loc->inv_master_location_status) === 'AKTIF'; @endphp
                    <tr class="lokasi-row" data-search="{{ strtolower($loc->inv_master_location_code . ' ' . $loc->inv_master_location_name . ' ' . $loc->inv_master_location_status) }}">
                        <td class="text-center font-mono-code small">{{ $i + 1 }}</td>
                        <td class="font-mono-code fw-bold text-primary">{{ $loc->inv_master_location_code }}</td>
                        <td class="fw-semibold">{{ $loc->inv_master_location_name }}</td>
                        <td class="text-center font-mono-code small">{{ $loc->total_sub_lokasi ?? 0 }}</td>
                        <td class="text-center">
                            <span class="ent-badge {{ $isAktif ? 'bg-success-subtle text-success' : 'bg-secondary-subtle text-secondary' }}">
                                {{ $loc->inv_master_location_status }}
                            </span>
                        </td>
                        <td class="text-end text-nowrap">
                            <button type="button" class="btn btn-sm btn-outline-primary btn-edit-lokasi"
                                data-id="{{ $loc->id_inv_master_location }}"
                                data-code="{{ $loc->inv_master_location_code }}"
                                data-name="{{ $loc->inv_master_location_name }}"
                                data-status="{{ $loc->inv_master_location_status }}"
                                title="Edit">
                                <i class="fas fa-edit"></i>
                            </button>
                            <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-lokasi"
                                data-id="{{ $loc->id_inv_master_location }}"
                                data-code="{{ $loc->inv_master_location_code }}"
                                title="Hapus">
                                <i class="fas fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center text-muted py-4">Belum ada data master lokasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<!-- Modal Create / Edit Master Lokasi -->
<div class="modal fade" id="modalMasterLokasi" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form id="formMasterLokasi" class="modal-content ent-card border-0">
            @csrf
            <input type="hidden" id="lokasiId" value="">
            <div class="modal-header">
                <h5 class="modal-title fw-bold" id="modalMasterLokasiTitle">Tambah Master Lokasi</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body small">
                <div class="mb-3">
                    <label class="form-label fw-semibold">Kode Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="inv_master_location_code" id="lokasiCode" class="form-control font-mono-code text-uppercase" placeholder="Contoh: LOC-GDG" required>
                </div>
                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Master Lokasi <span class="text-danger">*</span></label>
                    <input type="text" name="inv_master_location_name" id="lokasiName" class="form-control" placeholder="Contoh: Gedung Utama / Gudang Pusat" required>
                </div>
                <div>
                    <label class="form-label fw-semibold">Status <span class="text-danger">*</span></label>
                    <select name="inv_master_location_status" id="lokasiStatus" class="form-select" required>
                        <option value="AKTIF">AKTIF</option>
                        <option value="NONAKTIF">NONAKTIF</option>
                    </select>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn ent-btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn ent-btn btn-primary px-4" id="btnSimpanLokasi">
                    <i class="fas fa-save me-1"></i> Simpan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@section('base.js')
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
(function () {
    const URL_STORE  = "{{ route('master_lokasi_store', ['akses' => $akses, 'id' => $code]) }}";
    const URL_UPDATE = "{{ route('master_lokasi_update', ['akses' => $akses, 'id' => $code, 'locationId' => '__ID__']) }}";
    const URL_DELETE = "{{ route('master_lokasi_destroy', ['akses' => $akses, 'id' => $code, 'locationId' => '__ID__']) }}";
    const CSRF_TOKEN = "{{ csrf_token() }}";

    const modalEl = document.getElementById('modalMasterLokasi');
    const modalInstance = typeof bootstrap !== 'undefined' ? new bootstrap.Modal(modalEl) : null;

    $('#filterLokasi').on('input', function () {
        const q = $(this).val().trim().toLowerCase();
        $('.lokasi-row').each(function () {
            const hay = $(this).data('search') || '';
            $(this).toggle(!q || String(hay).includes(q));
        });
    });

    $('#btnOpenCreateLokasi').on('click', function () {
        $('#lokasiId').val('');
        $('#modalMasterLokasiTitle').text('Tambah Master Lokasi');
        $('#formMasterLokasi')[0].reset();
        $('#lokasiStatus').val('AKTIF');
        modalInstance?.show();
    });

    $(document).on('click', '.btn-edit-lokasi', function () {
        $('#lokasiId').val($(this).data('id'));
        $('#modalMasterLokasiTitle').text('Edit Master Lokasi');
        $('#lokasiCode').val($(this).data('code'));
        $('#lokasiName').val($(this).data('name'));
        $('#lokasiStatus').val($(this).data('status'));
        modalInstance?.show();
    });

    $('#formMasterLokasi').on('submit', function (e) {
        e.preventDefault();
        const id = $('#lokasiId').val();
        const isEdit = Boolean(id);
        const url = isEdit ? URL_UPDATE.replace('__ID__', id) : URL_STORE;
        const payload = $(this).serializeArray();
        if (isEdit) payload.push({ name: '_method', value: 'PUT' });

        const $btn = $('#btnSimpanLokasi').prop('disabled', true);

        $.post(url, $.param(payload))
            .done(function (res) {
                modalInstance?.hide();
                Swal.fire({ icon: 'success', title: 'Berhasil', text: res.message, timer: 1200, showConfirmButton: false })
                    .then(() => location.reload());
            })
            .fail(function (xhr) {
                Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menyimpan data.' });
            })
            .always(() => $btn.prop('disabled', false));
    });

    $(document).on('click', '.btn-hapus-lokasi', function () {
        const id = $(this).data('id');
        const kode = $(this).data('code');
        const url = URL_DELETE.replace('__ID__', id);

        Swal.fire({
            title: `Hapus lokasi ${kode}?`,
            icon: 'warning',
            showCancelButton: true,
            confirmButtonText: 'Ya, Hapus'
        }).then((r) => {
            if (!r.isConfirmed) return;
            $.ajax({ url, type: 'DELETE', data: { _token: CSRF_TOKEN } })
                .done((res) => Swal.fire({ icon: 'success', title: 'Terhapus', text: res.message, timer: 1200, showConfirmButton: false }).then(() => location.reload()))
                .fail((xhr) => Swal.fire({ icon: 'error', title: 'Gagal', text: xhr.responseJSON?.message || 'Gagal menghapus.' }));
        });
    });
})();
</script>
@endsection
