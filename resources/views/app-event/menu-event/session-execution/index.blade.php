<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Session Check-In - {{ $session->event_data_sub_session_name }}</title>

    <!-- Bootstrap 5.3 & Google Fonts -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=JetBrains+Mono:wght@500;700&display=swap" rel="stylesheet">
    <!-- FontAwesome 6 -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <!-- DataTables Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">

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
            min-height: 100vh;
            background-color: var(--bs-body-bg, var(--ent-surface));
            color: var(--bs-body-color);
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

        .input-scan-ent {
            background-color: var(--bs-body-bg, var(--ent-surface)) !important;
            border: 2px solid rgba(79, 70, 229, 0.45) !important;
            color: var(--bs-body-color) !important;
            letter-spacing: 1.5px;
            transition: all 0.2s ease;
        }

        .input-scan-ent:focus {
            border-color: var(--ent-indigo) !important;
            box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.18) !important;
        }

        .stat-card-ent {
            border: 1px solid var(--ent-grid-border);
            border-radius: 14px;
            background-color: var(--bs-body-bg, var(--ent-surface));
            color: var(--bs-body-color);
            box-shadow: 0 4px 16px -4px rgba(15, 23, 42, 0.08);
        }

        .stat-card-success {
            border-left: 4px solid var(--ent-emerald) !important;
        }

        .stat-card-total {
            border-left: 4px solid var(--ent-indigo) !important;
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

        .table-custom tbody td:first-child {
            border-left: none !important;
        }

        .table-custom tbody td:last-child {
            border-right: none !important;
        }

        @keyframes pulseSuccessEnt {
            0% {
                background-color: rgba(5, 150, 105, 0.22);
            }

            100% {
                background-color: transparent;
            }
        }

        .row-just-checked {
            animation: pulseSuccessEnt 2.5s ease-out;
        }

        #tableExecuteSession_wrapper > .row:first-child,
        #tableExecuteSession_wrapper .dt-layout-row:first-child {
            padding: 14px 18px 10px 18px;
            margin: 0 !important;
        }

        #tableExecuteSession_wrapper > .row:last-child,
        #tableExecuteSession_wrapper .dt-layout-row:last-child {
            padding: 12px 18px 16px 18px;
            margin: 0 !important;
            border-top: 1px solid var(--ent-grid-border);
        }
    </style>
</head>

<body>

    <div class="container-fluid px-3 px-md-4 py-4">
        <!-- 1. BANNER HEADER SESSION CHECK-IN -->
        <div class="row mb-3">
            <div class="col-12">
                <div class="card ent-header-banner p-1">
                    <div class="card-body p-3 p-md-4 text-white position-relative">
                        <i class="fas fa-qrcode position-absolute text-white" style="font-size: 9rem; right: -16px; bottom: -26px; opacity: 0.08; pointer-events: none;"></i>
                        <div class="row align-items-center gy-3 position-relative" style="z-index: 2;">
                            <div class="col-lg-8 d-flex align-items-center">
                                <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                                    style="width: 58px; height: 58px;">
                                    <i class="fas fa-user-check fa-lg text-info"></i>
                                </div>
                                <div>
                                    <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                        <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.45); color: #7dd3fc;">
                                            <i class="fas fa-clock me-1"></i> SESSION CHECK-IN
                                        </span>
                                        <span class="font-mono-code" style="color: #cbd5e1; font-size: 0.75rem; font-weight: 600;">
                                            {{ $session->event_data_sub_session_code }}
                                        </span>
                                    </div>
                                    <h4 class="mb-0 fw-bold" style="letter-spacing: -0.02em; color: #ffffff;">
                                        {{ $session->event_data_sub_session_name }}
                                    </h4>
                                    <p class="mb-0 small" style="color: #cbd5e1;">
                                        Sub Event: <strong class="text-white">{{ $subEvent->event_data_sub_name }}</strong>
                                    </p>
                                </div>
                            </div>
                            <div class="col-lg-4 text-lg-end">
                                <a href="javascript:history.back()" class="btn btn-light btn-sm ent-btn px-3 py-2 shadow-sm">
                                    <i class="fas fa-arrow-left me-1"></i> Kembali
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row g-3">
            <!-- Panel Left: Scanner & Stats -->
            <div class="col-lg-4">
                <!-- Camera & Input Card -->
                <div class="ent-card mb-3">
                    <div class="card-header py-3 px-3 px-md-4 d-flex justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-barcode text-primary"></i>
                            <h6 class="fw-bold mb-0">Scan Ticket</h6>
                        </div>
                        <button type="button" class="btn btn-sm btn-outline-primary ent-btn rounded-pill px-3" id="btn-toggle-camera">
                            <i class="fas fa-camera me-1"></i> Buka Kamera
                        </button>
                    </div>

                    <div class="card-body p-3 p-md-4 ent-body-surface">
                        <!-- Camera Container -->
                        <div id="reader-container" class="mb-3 d-none">
                            <div id="reader" class="rounded-4 overflow-hidden border shadow-sm" style="border-color: var(--ent-grid-border) !important;"></div>
                            <small class="text-muted d-block text-center mt-2" style="font-size: 0.72rem;">Arahkan QR Code Registrasi ke Kamera</small>
                        </div>

                        <!-- Input Form -->
                        <form id="form-scan-session" autocomplete="off">
                            @csrf
                            <input type="hidden" name="session_code" value="{{ $session->event_data_sub_session_code }}">

                            <div class="mb-3">
                                <label for="input_registration_code" class="form-label small fw-bold text-uppercase mb-1" style="font-size: 0.7rem;">
                                    Kode Registrasi Peserta
                                </label>
                                <div class="input-group">
                                    <span class="input-group-text" style="background-color: rgba(79, 70, 229, 0.08); border-color: rgba(79, 70, 229, 0.35); color: var(--ent-indigo);">
                                        <i class="fas fa-qrcode"></i>
                                    </span>
                                    <input type="text"
                                        class="form-control form-control-lg input-scan-ent font-mono-code text-uppercase fw-bold"
                                        id="input_registration_code"
                                        name="registration_code"
                                        placeholder="REG-XXXXX"
                                        autofocus
                                        required>
                                </div>
                            </div>

                            <button type="submit" class="btn ent-btn ent-btn-primary w-100 py-2.5" id="btn-submit-scan">
                                <i class="fas fa-check-circle me-1"></i> Check Session Now
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Stats Counters -->
                <div class="row g-3">
                    <div class="col-6">
                        <div class="stat-card-ent stat-card-total p-3 text-center">
                            <span class="text-muted small fw-bold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Total Peserta</span>
                            <h3 class="fw-bold text-primary mb-0 font-mono-code">{{ count($participants) }}</h3>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="stat-card-ent stat-card-success p-3 text-center">
                            <span class="text-success small fw-bold text-uppercase d-block mb-1" style="font-size: 0.68rem;">Sudah Masuk</span>
                            <h3 class="fw-bold text-success mb-0 font-mono-code" id="counter-hadir">
                                {{ $participants->whereNotNull('executed_at')->count() }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Panel Right: Table -->
            <div class="col-lg-8">
                <div class="ent-card mb-4">
                    <div class="card-header py-3 px-3 px-md-4 d-flex align-items-center justify-content-between flex-wrap gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <i class="fas fa-list-check text-primary"></i>
                            <h6 class="fw-bold mb-0">Daftar Kehadiran Sesi</h6>
                        </div>
                        <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-semibold" style="font-size: 0.7rem;">
                            <i class="fas fa-sync fa-spin me-1"></i> Live Update
                        </span>
                    </div>

                    <div class="card-body p-0 ent-body-surface">
                        <div class="ent-table-wrap">
                            <table id="tableExecuteSession" class="table table-custom align-middle mb-0 w-100">
                                <thead>
                                    <tr>
                                        <th class="text-center" style="width: 48px;">#</th>
                                        <th>Kode Registrasi</th>
                                        <th>Peserta</th>
                                        <th>Instansi</th>
                                        <th class="text-center">Status Sesi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($participants as $idx => $item)
                                    <tr id="row-reg-{{ $item->registration_code }}">
                                        <td class="text-center font-mono-code fw-bold">{{ $idx + 1 }}</td>
                                        <td>
                                            <span class="badge bg-primary-subtle text-primary border border-primary-subtle font-mono-code px-2.5 py-1 fw-bold" style="font-size: 0.72rem;">
                                                {{ $item->registration_code }}
                                            </span>
                                        </td>
                                        <td>
                                            <div class="fw-bold">{{ $item->full_name }}</div>
                                            <small class="text-muted font-mono-code" style="font-size: 0.7rem;">{{ $item->participant_code }}</small>
                                        </td>
                                        <td>{{ $item->institution ?? '-' }}</td>
                                        <td class="status-col text-center">
                                            @if($item->executed_at)
                                            <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.7rem;">
                                                <i class="fas fa-circle-check me-1"></i>
                                                <span class="time-text font-mono-code">{{ \Carbon\Carbon::parse($item->executed_at)->format('H:i:s') }}</span>
                                            </span>
                                            @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary-subtle rounded-pill px-3 py-1.5" style="font-size: 0.7rem;">
                                                <i class="fas fa-clock me-1"></i>Belum Diproses
                                            </span>
                                            @endif
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Audio Feedback -->
    <audio id="sound-success" src="https://assets.mixkit.co/active_storage/sfx/2869/2869-preview.mp3" preload="auto"></audio>
    <audio id="sound-error" src="https://assets.mixkit.co/active_storage/sfx/2868/2868-preview.mp3" preload="auto"></audio>

    <!-- JS Libraries -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script src="https://unpkg.com/html5-qrcode"></script>

    <script>
        $(document).ready(function() {
            let table = $('#tableExecuteSession').DataTable({
                pageLength: 10,
                order: [
                    [0, 'asc']
                ],
                language: {
                    search: "",
                    searchPlaceholder: "Cari nama / registration code..."
                }
            });

            $('#form-scan-session').on('submit', function(e) {
                e.preventDefault();
                let inputReg = $('#input_registration_code');
                let regCode = inputReg.val().trim();
                if (regCode) submitSessionCheck(regCode);
            });

            function submitSessionCheck(registrationCode) {
                let inputReg = $('#input_registration_code');

                $.ajax({
                    url: "{{ route('admin.session.process-check') }}",
                    type: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        session_code: "{{ $session->event_data_sub_session_code }}",
                        registration_code: registrationCode
                    },
                    beforeSend: function() {
                        $('#btn-submit-scan').prop('disabled', true);
                    },
                    success: function(res) {
                        inputReg.val('').focus();
                        $('#btn-submit-scan').prop('disabled', false);

                        if (res.status === 'success') {
                            document.getElementById('sound-success').play();

                            Swal.fire({
                                icon: 'success',
                                title: 'Berhasil Check-In!',
                                html: res.message,
                                timer: 2000,
                                showConfirmButton: false
                            });

                            let targetRow = $(`#row-reg-${registrationCode}`);
                            let nowTime = new Date().toLocaleTimeString('id-ID', {
                                hour: '2-digit',
                                minute: '2-digit',
                                second: '2-digit'
                            });

                            if (targetRow.length) {
                                targetRow.addClass('row-just-checked');
                                targetRow.find('.status-col').html(`
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3 py-1.5 fw-bold" style="font-size: 0.7rem;">
                                        <i class="fas fa-circle-check me-1"></i> ${nowTime}
                                    </span>
                                `);
                            }

                            let counterElem = $('#counter-hadir');
                            counterElem.text((parseInt(counterElem.text()) || 0) + 1);
                        } else {
                            document.getElementById('sound-error').play();

                            Swal.fire({
                                icon: 'warning',
                                title: 'Gagal Check-In',
                                html: res.message,
                                confirmButtonText: 'OK',
                                confirmButtonColor: '#4f46e5'
                            });
                        }
                    },
                    error: function(xhr) {
                        inputReg.val('').focus();
                        $('#btn-submit-scan').prop('disabled', false);
                        document.getElementById('sound-error').play();

                        let res = xhr.responseJSON;
                        let errorMessage = (res && res.message) ? res.message : 'Registration Code Tidak Valid atau Gangguan Sistem!';

                        Swal.fire({
                            icon: 'error',
                            title: 'Scan Gagal',
                            html: errorMessage,
                            confirmButtonText: 'Coba Lagi',
                            confirmButtonColor: '#ef4444'
                        });
                    }
                });
            }

            // Camera Handler
            let html5QrCode = null;
            let isCameraActive = false;

            $('#btn-toggle-camera').on('click', function() {
                let container = $('#reader-container');

                if (!isCameraActive) {
                    container.removeClass('d-none');
                    html5QrCode = new Html5Qrcode("reader");

                    html5QrCode.start({
                            facingMode: "environment"
                        }, {
                            fps: 15,
                            qrbox: {
                                width: 220,
                                height: 220
                            }
                        },
                        (decodedText) => {
                            $('#input_registration_code').val(decodedText);
                            submitSessionCheck(decodedText);
                        }
                    ).catch(err => {
                        Swal.fire({
                            icon: 'error',
                            title: 'Kamera Error',
                            text: 'Akses kamera ditolak atau tidak tersedia.'
                        });
                        container.addClass('d-none');
                    });

                    $(this).removeClass('btn-outline-primary').addClass('btn-danger text-white').html('<i class="fas fa-stop me-1"></i> Tutup Kamera');
                    isCameraActive = true;
                } else {
                    if (html5QrCode) {
                        html5QrCode.stop().then(() => container.addClass('d-none'));
                    }
                    $(this).removeClass('btn-danger text-white').addClass('btn-outline-primary').html('<i class="fas fa-camera me-1"></i> Buka Kamera');
                    isCameraActive = false;
                }
            });
        });
    </script>
</body>

</html>
