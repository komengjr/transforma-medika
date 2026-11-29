<style>
    /* =========================================
       ENTERPRISE HEALTHCARE QUEUE CONSOLE
       (SYNC WITH DISPLAY, KIOSK & PATIENT LIST UI)
       ========================================= */
    :root {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-deep: #1e1b4b;
        --ent-indigo-soft: rgba(79, 70, 229, 0.10);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
    }

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
        font-variant-numeric: tabular-nums;
    }

    .fs--1 {
        font-size: 0.875rem !important;
    }

    .fs--2 {
        font-size: 0.75rem !important;
    }

    .ent-queue-body {
        background:
            radial-gradient(circle at 8% 10%, rgba(79, 70, 229, 0.08), transparent 36%),
            radial-gradient(circle at 92% 90%, rgba(2, 132, 199, 0.07), transparent 38%),
            #f8fafc;
        color: #0f172a;
    }

    .ent-card {
        background: #ffffff;
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.07);
    }

    .ent-input,
    .ent-select {
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: #0f172a !important;
        background-color: #ffffff !important;
        font-size: 0.84rem !important;
        min-height: 40px;
        transition: all 0.2s ease;
    }

    .ent-input:focus,
    .ent-select:focus {
        border-color: var(--ent-indigo) !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
        outline: none;
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 5px 12px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.72rem;
        letter-spacing: 0.03em;
    }

    .active-call-box {
        background: linear-gradient(145deg, #ffffff 0%, #f5f7ff 100%);
        border: 1px solid rgba(79, 70, 229, 0.3);
        border-radius: 14px;
        padding: 14px;
        position: relative;
        overflow: hidden;
    }

    .active-call-box::before {
        content: '';
        position: absolute;
        top: -45%;
        right: -8%;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(79, 70, 229, 0.11) 0%, transparent 70%);
        pointer-events: none;
    }

    .active-number {
        font-size: 3.15rem;
        font-weight: 800;
        background: linear-gradient(135deg, #0f172a 0%, #4f46e5 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        line-height: 1.05;
        letter-spacing: 1px;
        position: relative;
        z-index: 1;
    }

    .btn-action {
        border-radius: 10px;
        padding: 9px 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        transition: all 0.18s ease;
    }

    .btn-action:hover:not(:disabled) {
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

    .waiting-item-card {
        background: #ffffff;
        border: 1px solid var(--ent-grid-border);
        border-left: 4px solid var(--ent-indigo);
        border-radius: 10px;
        padding: 8px 12px;
        margin-bottom: 8px;
        transition: all 0.16s ease;
    }

    .waiting-item-card:hover {
        background: rgba(79, 70, 229, 0.04);
        transform: translateX(2px);
    }

    .waiting-scroll::-webkit-scrollbar {
        width: 5px;
    }

    .waiting-scroll::-webkit-scrollbar-track {
        background: rgba(79, 70, 229, 0.05);
        border-radius: 10px;
    }

    .waiting-scroll::-webkit-scrollbar-thumb {
        background: rgba(79, 70, 229, 0.35);
        border-radius: 10px;
    }

    .modal-ent-header {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        color: #ffffff;
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
    }
</style>

<div class="modal-body ent-queue-body p-3 p-md-4 rounded-3">
    <!-- Header Selection Bar (Bound By IP) -->
    <div class="ent-card p-3 mb-3">
        @if(!$assignedCounter)
        <div class="alert alert-danger border-0 rounded-3 mb-0 d-flex align-items-center" role="alert" style="background: rgba(225, 29, 72, 0.1); color: #9f1239;">
            <i class="fas fa-exclamation-triangle fs-4 me-3 text-danger"></i>
            <div class="fs--1">
                <strong>Akses Dibatasi!</strong> Komputer dengan IP <code class="font-mono-code fw-bold">{{ $clientIp }}</code> belum terdaftar dalam sistem <strong class="font-mono-code">medical_loket_counters</strong>. Silakan masukkan IP ini ke database terlebih dahulu.
            </div>
        </div>
        @else
        <div class="row g-3 align-items-end">
            <div class="col-md-5">
                <label class="form-label fw-bold text-secondary mb-1 fs--2 text-uppercase" style="letter-spacing: 0.04em;">
                    <i class="fas fa-hospital-user me-1 text-primary"></i> Filter Loket Pelayanan
                </label>
                <select class="form-select ent-select" id="selectLoket" onchange="initDataAntrian()">
                    <option value="">-- Semua Loket Terikat --</option>
                    @foreach($loketList as $loket)
                    <option value="{{ $loket->id }}">{{ $loket->nama_loket }} ({{ $loket->kode_prefix }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold text-secondary mb-1 fs--2 text-uppercase" style="letter-spacing: 0.04em;">
                    <i class="fas fa-desktop me-1 text-primary"></i> Counter / Meja (IP Terkunci)
                </label>
                <input type="text" class="form-control ent-input font-mono-code text-primary" value="Counter {{ $assignedCounter->nomor_counter }} (IP: {{ $clientIp }})" readonly>
            </div>
            <div class="col-md-3 text-md-end">
                <span class="ent-badge font-mono-code" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.3); color: #4338ca;" id="badgeTotalMenunggu">
                    <i class="fas fa-users me-1.5"></i> 0 Antrian Menunggu
                </span>
            </div>
        </div>
        @endif
    </div>

    @if($assignedCounter)
    <div class="row g-3">
        <!-- Boks Pemanggilan Antrian Aktif -->
        <div class="col-md-7">
            <div class="ent-card p-3 p-md-4 text-center h-100 d-flex flex-column justify-content-between">
                <div class="active-call-box mb-3">
                    <span class="ent-badge mb-1" style="background: rgba(79, 70, 229, 0.12); border: 1px solid rgba(79, 70, 229, 0.28); color: #4338ca;">
                        <i class="fas fa-headset me-1"></i> Sedang Dilayani
                    </span>
                    <div class="active-number font-mono-code my-2 fs-2" id="textNomorAktif">---</div>
                    <span class="badge rounded-pill px-3 py-2 fs--2 font-mono-code" style="background: rgba(2, 132, 199, 0.12); color: #0369a1; border: 1px solid rgba(2, 132, 199, 0.3);" id="textLoketAktif">
                        Siap Memanggil
                    </span>
                </div>

                <!-- Tombol Aksi Utama -->
                <div class="d-grid gap-2">
                    <!-- Baris Tombol Pemanggilan & Proses Registrasi -->
                    <div class="row g-2">
                        <div class="col-md-7">
                            <button type="button" class="btn ent-btn-primary btn-action w-100 fs--1" id="btnPanggilBerikutnya" onclick="panggilBerikutnya()">
                                <i class="fas fa-bullhorn me-1"></i> Panggil Berikutnya
                            </button>
                        </div>
                        <div class="col-md-5">
                            <button type="button" class="btn btn-info text-white btn-action w-100 fs--1 shadow-sm" style="background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); border: none;" id="btnProsesRegistrasi" onclick="openFullModalRegistrasi()" disabled>
                                <i class="fas fa-id-card me-1"></i> Proses Registrasi
                            </button>
                        </div>
                    </div>

                    <!-- Baris Tombol Kontrol (Panggil Ulang, Selesai, Batal) -->
                    <div class="row g-2">
                        <div class="col-4">
                            <button type="button" class="btn btn-warning btn-action w-100 text-white fs--2" style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border: none;" id="btnPanggilUlang" onclick="panggilUlang()" disabled>
                                <i class="fas fa-redo me-1"></i> Panggil Ulang
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-success btn-action w-100 fs--2" style="background: linear-gradient(135deg, #10b981 0%, #059669 100%); border: none;" id="btnSelesai" onclick="updateStatus('selesai')" disabled>
                                <i class="fas fa-check me-1"></i> Selesai
                            </button>
                        </div>
                        <div class="col-4">
                            <button type="button" class="btn btn-outline-danger btn-action w-100 fs--2" id="btnBatal" onclick="updateStatus('batal')" disabled>
                                <i class="fas fa-times me-1"></i> Lewati / Batal
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Daftar Sisa Antrian Menunggu -->
        <div class="col-md-5">
            <div class="ent-card p-3 h-100 d-flex flex-column">
                <div class="d-flex justify-content-between align-items-center mb-2 pb-2" style="border-bottom: 2px solid rgba(79, 70, 229, 0.25);">
                    <h6 class="fw-bold mb-0 text-dark fs-2 d-flex align-items-center">
                        <i class="fas fa-list-ol me-2" style="color: var(--ent-indigo);"></i>Daftar Menunggu
                    </h6>
                    <button type="button" class="btn btn-sm btn-light rounded-circle border" style="border-color: var(--ent-grid-border) !important;" onclick="initDataAntrian()" title="Segarkan Daftar">
                        <i class="fas fa-sync-alt fs--2" style="color: var(--ent-indigo);"></i>
                    </button>
                </div>

                <div class="overflow-auto waiting-scroll flex-grow-1" style="max-height: 340px;" id="containerMenunggu">
                    <!-- Dynamic List via Javascript -->
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Modal Fullscreen untuk Form Registrasi Pasien -->
<div class="modal fade" id="modalFullRegistrasi" tabindex="-1" aria-hidden="true" data-bs-backdrop="static">
    <div class="modal-dialog modal-fullscreen">
        <div class="modal-content border-0">
            <div class="modal-header modal-ent-header py-2 px-3">
                <h5 class="modal-title fw-bold text-white fs-3 d-flex align-items-center gap-2 mb-0">
                    <i class="fas fa-user-plus text-info"></i>
                    <span>Form Registrasi Pasien</span>
                    <span id="labelNomorAntrianReg" class="badge bg-warning text-dark font-mono-code fs--1 px-3 py-1 rounded-pill">---</span>
                </h5>
                <button class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-0 bg-light" id="contentModalFullRegistrasi">
                <div class="d-flex justify-content-center align-items-center h-100">
                    <div class="spinner-border text-primary" role="status">
                        <span class="visually-hidden">Loading...</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- JavaScript Logic -->
<script>
    (() => {
        let currentLogId = null;
        let activeNomorAntrian = null;
        const csrfToken = "{{ csrf_token() }}";

        const Toast = Swal.mixin({
            toast: true,
            position: 'top-end',
            showConfirmButton: false,
            timer: 3000,
            timerProgressBar: true
        });

        async function initDataAntrian() {
            try {
                const selectLoketEl = document.getElementById('selectLoket');
                const selectedLoket = selectLoketEl ? selectLoketEl.value : '';
                const res = await fetch(`{{ route('antrian.petugas.data') }}?loket_id=${selectedLoket}`);
                const data = await res.json();

                if (res.ok && data.success) {
                    if (data.sedang_dilayani) {
                        currentLogId = data.sedang_dilayani.id;
                        activeNomorAntrian = data.sedang_dilayani.nomor_antrian;

                        document.getElementById('textNomorAktif').textContent = data.sedang_dilayani.nomor_antrian;
                        document.getElementById('textLoketAktif').textContent = `Melayani di Counter ${data.counter.nomor_counter}`;
                        toggleButtons(true);
                    } else {
                        currentLogId = null;
                        activeNomorAntrian = null;

                        document.getElementById('textNomorAktif').textContent = "---";
                        document.getElementById('textLoketAktif').textContent = "Siap Memanggil";
                        toggleButtons(false);
                    }

                    document.getElementById('badgeTotalMenunggu').innerHTML = `<i class="fas fa-users me-1.5"></i> ${data.total_menunggu} Antrian Menunggu`;

                    let htmlList = '';
                    if (data.list_menunggu && data.list_menunggu.length > 0) {
                        data.list_menunggu.forEach((item, index) => {
                            let jam = item.created_at ? new Date(item.created_at).toLocaleTimeString([], {
                                hour: '2-digit',
                                minute: '2-digit'
                            }) : '-';
                            htmlList += `
                        <div class="waiting-item-card d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold fs--1 font-mono-code text-dark">#${index + 1} - ${item.nomor_antrian}</span>
                                <div class="fs--2 text-secondary font-mono-code"><i class="far fa-clock me-1"></i>${jam}</div>
                            </div>
                            <span class="ent-badge" style="background: rgba(245, 158, 11, 0.15); border: 1px solid rgba(245, 158, 11, 0.4); color: #b45309;">Menunggu</span>
                        </div>`;
                        });
                    } else {
                        htmlList = '<div class="text-center text-secondary fs--1 my-4 fw-semibold"><i class="far fa-folder-open me-1"></i> Tidak ada antrian menunggu.</div>';
                    }
                    document.getElementById('containerMenunggu').innerHTML = htmlList;
                }
            } catch (err) {
                console.error('Error fetching data:', err);
            }
        }

        async function panggilBerikutnya() {
            try {
                const selectedLoket = document.getElementById('selectLoket').value;
                const res = await fetch("{{ route('antrian.panggil') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        loket_id: selectedLoket
                    })
                });

                const data = await res.json();
                if (res.ok && data.success) {
                    Toast.fire({
                        icon: 'success',
                        title: `Memanggil antrian ${data.nomor_antrian || ''}`
                    });
                    initDataAntrian();
                } else {
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi Antrian',
                        text: data.message || 'Tidak ada antrian tersisa.',
                        confirmButtonColor: '#4f46e5'
                    });
                }
            } catch (err) {
                Swal.fire({
                    icon: 'error',
                    title: 'Kesalahan Sistem',
                    text: 'Gagal terhubung ke server.'
                });
            }
        }

        async function panggilUlang() {
            if (!currentLogId) return;
            try {
                const res = await fetch("{{ route('antrian.panggil.ulang') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        log_id: currentLogId
                    })
                });
                if (res.ok) {
                    Toast.fire({
                        icon: 'info',
                        title: 'Panggil ulang berhasil dikirim'
                    });
                }
            } catch (err) {
                console.error('Error re-calling:', err);
            }
        }

        async function updateStatus(status) {
            if (!currentLogId) return;
            const isBatal = status === 'batal';
            const confirmResult = await Swal.fire({
                title: isBatal ? 'Lewati / Batalkan Antrian?' : 'Selesaikan Antrian?',
                text: isBatal ? 'Nomor antrian ini akan dilewati.' : 'Antrian ini telah selesai dilayani.',
                icon: isBatal ? 'warning' : 'question',
                showCancelButton: true,
                confirmButtonColor: isBatal ? '#e11d48' : '#059669',
                cancelButtonColor: '#64748b',
                confirmButtonText: isBatal ? 'Ya, Batalkan!' : 'Ya, Selesai!',
                cancelButtonText: 'Kembali'
            });

            if (!confirmResult.isConfirmed) return;

            try {
                const res = await fetch("{{ route('antrian.update.status') }}", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': csrfToken
                    },
                    body: JSON.stringify({
                        log_id: currentLogId,
                        status: status
                    })
                });

                const data = await res.json();
                if (data.success) {
                    Toast.fire({
                        icon: 'success',
                        title: isBatal ? 'Antrian dibatalkan' : 'Antrian selesai dilayani'
                    });
                    initDataAntrian();
                }
            } catch (err) {
                console.error('Error updating status:', err);
            }
        }

        function openFullModalRegistrasi() {
            if (!activeNomorAntrian) return;

            document.getElementById('labelNomorAntrianReg').textContent = activeNomorAntrian;

            const modalEl = document.getElementById('modalFullRegistrasi');
            const modalInstance = new bootstrap.Modal(modalEl);
            modalInstance.show();

            $('#contentModalFullRegistrasi').html(
                '<div class="d-flex justify-content-center align-items-center h-100"><div class="spinner-border text-primary" role="status"><span class="visually-hidden">Loading...</span></div></div>'
            );

            $.ajax({
                url: "{{ route('registrasi_pasien_poses_registrasi_pasien') }}",
                type: "GET",
                data: {
                    nomor_antrian: activeNomorAntrian,
                    log_id: currentLogId
                },
                success: function(response) {
                    $('#contentModalFullRegistrasi').html(response);
                },
                error: function() {
                    $('#contentModalFullRegistrasi').html('<div class="alert alert-danger m-4 fs--1">Gagal memuat form registrasi.</div>');
                }
            });
        }

        function toggleButtons(hasActiveQueue) {
            document.getElementById('btnPanggilBerikutnya').disabled = hasActiveQueue;
            document.getElementById('btnProsesRegistrasi').disabled = !hasActiveQueue;
            document.getElementById('btnPanggilUlang').disabled = !hasActiveQueue;
            document.getElementById('btnSelesai').disabled = !hasActiveQueue;
            document.getElementById('btnBatal').disabled = !hasActiveQueue;
        }

        window.initDataAntrian = initDataAntrian;
        window.panggilBerikutnya = panggilBerikutnya;
        window.panggilUlang = panggilUlang;
        window.updateStatus = updateStatus;
        window.openFullModalRegistrasi = openFullModalRegistrasi;

        initDataAntrian();
        if (window.antrianInterval) clearInterval(window.antrianInterval);
        window.antrianInterval = setInterval(initDataAntrian, 5000);
    })();
</script>
