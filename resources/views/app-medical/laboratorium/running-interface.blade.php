@extends('layouts.layouts')

@section('base.css')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
<link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">

<style>
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-surface-bg: #ffffff;
    }

    [data-bs-theme="dark"],
    .dark {
        --ent-surface-bg: #0f172a;
    }

    body {
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }

    .ent-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--ent-surface-bg);
        color: var(--bs-body-color);
        overflow: hidden;
    }

    .ent-card>.card-header {
        background-color: transparent !important;
        border-bottom: 1px solid var(--ent-grid-border) !important;
    }

    .ent-header-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border: 1px solid rgba(99, 102, 241, 0.35);
        border-radius: 16px;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.22);
        color: #ffffff;
    }

    .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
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

    .instrument-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        padding: 14px 16px;
        background-color: var(--ent-surface-bg);
        transition: all 0.2s ease;
    }

    .instrument-card.is-running {
        border-color: rgba(5, 150, 105, 0.55);
        box-shadow: 0 6px 18px -4px rgba(5, 150, 105, 0.18);
    }

    .live-dot {
        width: 9px;
        height: 9px;
        border-radius: 50%;
        display: inline-block;
        background-color: #94a3b8;
    }

    .is-running .live-dot {
        background-color: #10b981;
        box-shadow: 0 0 0 4px rgba(16, 185, 129, 0.25);
        animation: pulseLive 1.5s infinite;
    }

    @keyframes pulseLive {
        0% {
            transform: scale(0.95);
            opacity: 1;
        }

        70% {
            transform: scale(1.15);
            opacity: 0.7;
        }

        100% {
            transform: scale(0.95);
            opacity: 1;
        }
    }

    .form-switch .form-check-input {
        width: 2.6em;
        height: 1.35em;
        cursor: pointer;
    }

    .form-switch .form-check-input:checked {
        background-color: #059669;
        border-color: #059669;
    }

    .table-custom {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
        --bs-table-bg: transparent;
        --bs-table-color: var(--bs-body-color);
        --bs-table-border-color: var(--ent-grid-border);
    }

    .table-custom thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 11px 12px;
    }

    .table-custom td {
        border: 1px solid var(--ent-grid-border) !important;
        padding: 10px 12px;
        vertical-align: middle;
        font-size: 0.82rem;
    }
</style>
@endsection

@section('content')
<!-- HEADER BANNER -->
<div class="row mb-3">
    <div class="col-12">
        <div class="card ent-header-banner p-1">
            <div class="card-body p-3 p-md-4 text-white">
                <div class="row align-items-center gy-3">
                    <div class="col-lg-8 d-flex align-items-center">
                        <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                            style="width: 56px; height: 56px;">
                            <i class="fas fa-satellite-dish fs-4 text-info"></i>
                        </div>
                        <div>
                            <div class="d-flex align-items-center gap-2 flex-wrap mb-1">
                                <span class="ent-badge" style="background: rgba(16, 185, 129, 0.2); border: 1px solid rgba(16, 185, 129, 0.45); color: #6ee7b7;">
                                    <i class="fas fa-broadcast-tower me-1"></i> MULTI-INSTRUMENT REALTIME
                                </span>
                                <span style="color: #94a3b8; font-size: 0.74rem; font-weight: 600;">Live Stream Receiver</span>
                            </div>
                            <h4 class="fw-bold mb-0" style="color: #ffffff;">
                                Running Interface Instrumen <span class="fw-normal" style="color: #cbd5e1; font-size: 0.92rem;">• Realtime Alat Aktif</span>
                            </h4>
                        </div>
                    </div>

                    <div class="col-lg-4 text-lg-end d-flex justify-content-lg-end align-items-center gap-2 flex-wrap">
                        <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                            <span class="fw-bold font-mono-code small" id="badge-active-count">
                                <i class="fas fa-power-off me-1 text-success"></i> {{ count($activeIds) }} ALAT ON
                            </span>
                        </div>
                        <button type="button" class="btn btn-sm btn-light fw-bold" id="btn-clear-stream" style="border-radius: 10px;">
                            <i class="fas fa-eraser me-1"></i> Bersihkan Log
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- PANEL ON/OFF MULTI INSTRUMEN -->
<div class="ent-card mb-3">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold" style="font-size: 0.96rem;">
            <i class="fas fa-toggle-on me-2 text-primary"></i> Kontrol ON / OFF Instrumen Realtime (Dapat Menjalankan 2+ Alat)
        </h5>
        <div class="d-flex gap-2">
            <button type="button" class="btn btn-sm btn-outline-success fw-bold" id="btn-turn-on-all" style="border-radius: 9px;">
                <i class="fas fa-play me-1"></i> Aktifkan Semua
            </button>
            <button type="button" class="btn btn-sm btn-outline-danger fw-bold" id="btn-turn-off-all" style="border-radius: 9px;">
                <i class="fas fa-stop me-1"></i> Matikan Semua
            </button>
        </div>
    </div>
    <div class="card-body p-3 p-md-4">
        @if($instruments->isEmpty())
        <div class="text-center py-4 text-muted small">Belum ada instrumen yang terdaftar di <code>medical_master_alat</code>.</div>
        @else
        <div class="row g-3">
            @foreach($instruments as $alat)
            @php
            $isOn = in_array((int) $alat->instrument_id, $activeIds, true);
            @endphp
            <div class="col-md-6 col-xl-4">
                <div class="instrument-card {{ $isOn ? 'is-running' : '' }}" id="card-alat-{{ $alat->instrument_id }}">
                    <div class="d-flex justify-content-between align-items-start gap-2">
                        <div>
                            <div class="d-flex align-items-center gap-2 mb-1">
                                <span class="live-dot"></span>
                                <span class="fw-bold font-mono-code text-primary small">{{ $alat->kode_alat }}</span>
                                <span class="ent-badge status-text" style="{{ $isOn ? 'background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;' : 'background: rgba(100, 116, 139, 0.14); border: 1px solid rgba(100, 116, 139, 0.35); color: #475569;' }}">
                                    {{ $isOn ? 'ON • RUNNING' : 'OFF • STANDBY' }}
                                </span>
                            </div>
                            <h6 class="fw-bold mb-1">{{ $alat->nama_alat }}</h6>
                            <div class="text-muted small font-mono-code" style="font-size: 0.73rem;">
                                {{ $alat->lokasi_ruangan ?? 'Lab' }} • {{ $alat->tipe_koneksi ?? '-' }}
                                @if($alat->ip_address)
                                ({{ $alat->ip_address }}{{ $alat->port ? ':' . $alat->port : '' }})
                                @endif
                            </div>
                            <div class="mt-2">
                                <span class="ent-badge" style="background: rgba(79, 70, 229, 0.1); border: 1px solid rgba(79, 70, 229, 0.25); color: #4338ca;">
                                    {{ $alat->total_parameter_aktif }} Parameter Terikat
                                </span>
                            </div>
                        </div>

                        <div class="form-check form-switch m-0">
                            <input class="form-check-input toggle-instrument-switch"
                                type="checkbox"
                                role="switch"
                                data-instrument-id="{{ $alat->instrument_id }}"
                                {{ $isOn ? 'checked' : '' }}
                                {{ $alat->status !== 'aktif' ? 'disabled' : '' }}>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>
</div>

<!-- STREAM HASIL REALTIME -->
<div class="ent-card mb-4">
    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center flex-wrap gap-2">
        <h5 class="mb-0 fw-bold" style="font-size: 0.96rem;">
            <i class="fas fa-stream me-2 text-success"></i> Log Data Masuk Realtime dari Alat Aktif
        </h5>
        <span class="text-muted small font-mono-code" id="last-poll-indicator">Polling: setiap 2.5 detik</span>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-custom align-middle" id="table-realtime-stream">
                <thead>
                    <tr>
                        <th style="width: 90px;">Waktu</th>
                        <th>Instrumen</th>
                        <th>No. Order</th>
                        <th>Pemeriksaan</th>
                        <th>Parameter</th>
                        <th class="text-end">Nilai</th>
                        <th class="text-center" style="width: 75px;">Flag</th>
                        <th>Rujukan</th>
                    </tr>
                </thead>
                <tbody id="realtime-stream-body">
                    <tr id="empty-stream-row">
                        <td colspan="8" class="text-center py-4 text-muted small">
                            Menunggu data masuk dari instrumen yang berstatus <strong>ON</strong>...
                        </td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('base.js')
<script>
    $(document).ready(function() {
        let lastId = 0;

        function getActiveInstrumentIds() {
            const ids = [];
            $('.toggle-instrument-switch:checked:not(:disabled)').each(function() {
                ids.push(parseInt($(this).data('instrument-id'), 10));
            });
            return ids;
        }

        function refreshActiveBadge() {
            const count = getActiveInstrumentIds().length;
            $('#badge-active-count').html('<i class="fas fa-power-off me-1 text-success"></i> ' + count + ' ALAT ON');
        }

        function setCardRunningState(instrumentId, isOn) {
            const card = $('#card-alat-' + instrumentId);
            const badge = card.find('.status-text');
            if (isOn) {
                card.addClass('is-running');
                badge.text('ON • RUNNING').attr('style', 'background: rgba(5, 150, 105, 0.14); border: 1px solid rgba(5, 150, 105, 0.35); color: #047857;');
            } else {
                card.removeClass('is-running');
                badge.text('OFF • STANDBY').attr('style', 'background: rgba(100, 116, 139, 0.14); border: 1px solid rgba(100, 116, 139, 0.35); color: #475569;');
            }
            refreshActiveBadge();
        }

        function toggleInstrument(instrumentId, isOn) {
            setCardRunningState(instrumentId, isOn);
            $.ajax({
                url: "{{ route('running_interface_toggle_alat') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    instrument_id: instrumentId,
                    is_on: isOn ? 1 : 0
                }
            });
        }

        $(document).on('change', '.toggle-instrument-switch', function() {
            const id = parseInt($(this).data('instrument-id'), 10);
            const isOn = $(this).is(':checked');
            toggleInstrument(id, isOn);
        });

        $('#btn-turn-on-all').on('click', function() {
            $('.toggle-instrument-switch:not(:disabled)').each(function() {
                if (!$(this).is(':checked')) {
                    $(this).prop('checked', true);
                    toggleInstrument(parseInt($(this).data('instrument-id'), 10), true);
                }
            });
        });

        $('#btn-turn-off-all').on('click', function() {
            $('.toggle-instrument-switch:not(:disabled)').each(function() {
                if ($(this).is(':checked')) {
                    $(this).prop('checked', false);
                    toggleInstrument(parseInt($(this).data('instrument-id'), 10), false);
                }
            });
        });

        $('#btn-clear-stream').on('click', function() {
            $('#realtime-stream-body').html(
                '<tr id="empty-stream-row"><td colspan="8" class="text-center py-4 text-muted small">Log dibersihkan. Menunggu data masuk...</td></tr>'
            );
        });

        function pollRealtimeStream() {
            const activeIds = getActiveInstrumentIds();
            const kodeLab = $('#filter-kode-lab').val() || '';

            if (activeIds.length === 0) {
                $('#last-poll-indicator').text('Standby (0 alat ON)');
                return;
            }

            $.ajax({
                url: "{{ route('running_interface_poll') }}",
                type: "POST",
                data: {
                    _token: "{{ csrf_token() }}",
                    instrument_ids: activeIds,
                    kode_lab: kodeLab,
                    last_id: lastId
                },
                success: function(res) {
                    $('#last-poll-indicator').text('Sync terakhir: ' + new Date().toLocaleTimeString('id-ID'));
                    if (res.status === 'success' && Array.isArray(res.items) && res.items.length > 0) {
                        $('#empty-stream-row').remove();
                        res.items.forEach(function(item) {
                            if (item.id > lastId) {
                                lastId = item.id;
                            }
                            const rowHtml = `
                        <tr>
                            <td class="font-mono-code text-muted">${item.waktu}</td>
                            <td>
                                <div class="fw-bold">${item.nama_alat}</div>
                                <small class="font-mono-code text-primary">${item.kode_alat}</small>
                            </td>
                            <td>
                                <div class="fw-bold font-mono-code text-primary">${item.kode_lab}</div>
                                <small class="font-mono-code text-muted">${item.no_registrasi} • ${item.nama_pasien}</small>
                            </td>
                            <td class="text-uppercase fw-semibold">${item.pemeriksaan}</td>
                            <td>
                                <span class="fw-bold">${item.label_parameter}</span>
                                <small class="font-mono-code text-muted">(${item.kode_parameter})</small>
                            </td>
                            <td class="text-end font-mono-code fw-bold text-success">${item.nilai} ${item.satuan}</td>
                            <td class="text-center font-mono-code fw-bold">${item.flag}</td>
                            <td class="font-mono-code small">${item.rujukan}</td>
                        </tr>
                    `;
                            $('#realtime-stream-body').prepend(rowHtml);
                        });
                    }
                }
            });
        }

        setInterval(pollRealtimeStream, 2500);
    });
</script>
@endsection
