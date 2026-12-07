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

    .font-mono-code {
        font-family: 'JetBrains Mono', monospace;
    }

    .ent-subpanel-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        box-shadow: 0 4px 18px -2px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .ent-subpanel-header-class {
        background: linear-gradient(135deg, #0f172a 0%, #312e81 60%, #4f46e5 100%);
        color: #ffffff;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
    }

    .ent-subpanel-header-session {
        background: linear-gradient(135deg, #0f172a 0%, #78350f 65%, #d97706 100%);
        color: #ffffff;
        padding: 12px 16px;
        border-bottom: 1px solid rgba(245, 158, 11, 0.35);
    }

    .ent-badge {
        border-radius: 9999px;
        padding: 3px 9px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.65rem;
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

    .table-subpanel {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .table-subpanel thead th {
        background-color: rgba(79, 70, 229, 0.1) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.4) !important;
        padding: 8px 10px;
        letter-spacing: 0.03em;
    }

    .table-subpanel td {
        border: 1px solid var(--ent-grid-border) !important;
        font-size: 0.78rem;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 8px 10px;
        vertical-align: middle;
    }

    .table-subpanel tbody tr:hover,
    .table-subpanel tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.06) !important;
    }

    .ent-form-box {
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        background-color: rgba(79, 70, 229, 0.03);
    }

    .ent-form-box .form-control,
    .ent-form-box .form-select {
        border-color: var(--ent-grid-border);
        background-color: var(--bs-body-bg, var(--ent-surface));
        color: var(--bs-body-color);
        font-size: 0.8rem;
    }

    .ent-form-box .form-control:focus,
    .ent-form-box .form-select:focus {
        border-color: var(--ent-indigo);
        box-shadow: 0 0 0 0.2rem rgba(79, 70, 229, 0.14);
    }
</style>

<div class="row g-3 p-2">
    <!-- SUB EVENT CLASS SECTION -->
    <div class="col-lg-7">
        <div class="ent-subpanel-card h-100 d-flex flex-column">
            <div class="ent-subpanel-header-class d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-ticket-alt text-info"></i>
                    <h6 class="mb-0 fw-bold text-white">Sub Event Class</h6>
                </div>
                <span class="ent-badge" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                    {{ count($data) }} Class
                </span>
            </div>

            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                <div id="data-table-event-class" class="table-responsive mb-3">
                    <table class="table table-subpanel align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Event Class Name</th>
                                <th>Room</th>
                                <th class="text-center">Price</th>
                                <th class="text-center">Kuota</th>
                                <th class="text-center" style="width: 48px;">#</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($data as $datas)
                            <tr>
                                <td class="fw-semibold">{{ $datas->event_data_sub_class_name }}</td>
                                <td>{{ $datas->event_data_sub_class_room }}</td>
                                <td class="text-center font-mono-code fw-bold text-success">
                                    Rp {{ number_format($datas->event_data_sub_class_price, 0, ',', '.') }}
                                </td>
                                <td class="text-center font-mono-code">
                                    <span class="badge bg-primary-subtle text-primary border border-primary-subtle rounded-pill">
                                        {{ $datas->event_data_sub_class_kuota }}
                                    </span>
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm py-0.5 px-1.5 rounded-2 btn-delete-class"
                                        data-id="{{ $datas->id_event_data_sub_class }}" title="Hapus Class">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center text-muted small py-3 fst-italic">Belum ada class ditambahkan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="ent-form-box p-3 mt-auto">
                    <form action="#" id="forms-sub-event-class" method="post">
                        @csrf
                        <input type="hidden" name="code_event" id="class_code_event" value="{{ $code }}">
                        <div class="row gx-2 gy-2">
                            <div class="col-sm-6">
                                <label class="form-label small fw-bold mb-1" for="nama_class">Class Name</label>
                                <input class="form-control form-control-sm" id="nama_class" name="nama_class" type="text" placeholder="e.g. Workshop VIP">
                            </div>
                            <div class="col-sm-6">
                                <label class="form-label small fw-bold mb-1" for="nama_room">Room Name</label>
                                <input class="form-control form-control-sm" id="nama_room" name="nama_room" type="text" placeholder="e.g. Room A">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold mb-1" for="class_price">Price</label>
                                <input class="form-control form-control-sm font-mono-code" id="class_price" type="number" name="class_price" placeholder="e.g. 150000">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold mb-1" for="class_kuota">Kuota</label>
                                <input class="form-control form-control-sm font-mono-code" id="class_kuota" type="number" name="class_kuota" placeholder="e.g. 50">
                            </div>
                            <div class="col-sm-4">
                                <label class="form-label small fw-bold mb-1" for="field-type">Type Class</label>
                                <select class="form-select form-select-sm" id="field-type" name="class_type">
                                    <option value="default" selected>Default</option>
                                    <option value="hide">Hide</option>
                                </select>
                            </div>
                        </div>
                    </form>
                </div>

                <div id="button-save-event-detail" class="mt-2 d-flex justify-content-end">
                    <button class="btn ent-btn ent-btn-primary btn-sm px-3" type="button" id="button-add-event-class">
                        <i class="fas fa-plus me-1"></i> Add Class
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- SUB EVENT SESSION SECTION -->
    <div class="col-lg-5">
        <div class="ent-subpanel-card h-100 d-flex flex-column">
            <div class="ent-subpanel-header-session d-flex align-items-center justify-content-between gap-2">
                <div class="d-flex align-items-center gap-2">
                    <i class="fas fa-clock text-warning"></i>
                    <h6 class="mb-0 fw-bold text-white">Sub Event Session</h6>
                </div>
                <span class="ent-badge" style="background: rgba(251, 191, 36, 0.22); border: 1px solid rgba(251, 191, 36, 0.45); color: #fde68a;">
                    {{ count($session) }} Session
                </span>
            </div>

            <div class="card-body p-3 d-flex flex-column flex-grow-1">
                <div id="data-table-event-session" class="table-responsive mb-3">
                    <table class="table table-subpanel align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Session Name</th>
                                <th class="text-center" style="width: 48px;">#</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($session as $sessions)
                            <tr>
                                <td class="fw-semibold">{{ $sessions->event_data_sub_session_name }}</td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-outline-danger btn-sm py-0.5 px-1.5 rounded-2 btn-delete-session"
                                        data-id="{{ $sessions->id_event_data_sub_session }}" title="Hapus Session">
                                        <i class="fas fa-trash-alt"></i>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="2" class="text-center text-muted small py-3 fst-italic">Belum ada session ditambahkan</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="ent-form-box p-3 mt-auto">
                    <form action="#" id="form-sub-event-session" method="post">
                        @csrf
                        <input type="hidden" name="code_event" id="session_code_event" value="{{ $code }}">
                        <div class="row gx-2">
                            <div class="col-sm-12">
                                <label class="form-label small fw-bold mb-1" for="nama_session">Session Name</label>
                                <input class="form-control form-control-sm" id="nama_session" name="nama_session" type="text" placeholder="Name (e.g. Session 1)">
                            </div>
                        </div>
                    </form>
                </div>

                <div id="button-save-event-session" class="mt-2 d-flex justify-content-end">
                    <button class="btn btn-warning ent-btn btn-sm px-3" type="button" id="button-add-event-session">
                        <i class="fas fa-plus me-1"></i> Add Session
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    $.ajaxSetup({
        headers: {
            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        }
    });

    // --- 1. PROSES ADD & DELETE SUB EVENT CLASS ---
    $(document).off("click", "#button-add-event-class").on("click", "#button-add-event-class", function(e) {
        e.preventDefault();
        var formData = $("#forms-sub-event-class").serialize();

        $('#button-save-event-detail').html('<div class="spinner-border spinner-border-sm text-primary my-2" role="status"></div>');

        $.ajax({
            url: "{{ route('menu_event_data_detail_event_saveClass') }}",
            type: "POST",
            data: formData,
            dataType: 'html',
            success: function(response) {
                if ($.trim(response) === "0") {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text: "Mohon isi field dengan lengkap!"
                    });
                } else {
                    $('#data-table-event-class').html(response);
                    $('#nama_class, #nama_room, #class_price, #class_kuota').val('');
                }
            },
            complete: function() {
                $('#button-save-event-detail').html('<button class="btn ent-btn ent-btn-primary btn-sm px-3" type="button" id="button-add-event-class"><i class="fas fa-plus me-1"></i> Add Class</button>');
            }
        });
    });

    $(document).off("click", ".btn-delete-class").on("click", ".btn-delete-class", function() {
        let id = $(this).data('id');
        let code = $('#class_code_event').val();

        if (confirm("Yakin ingin menghapus class ini?")) {
            $.ajax({
                url: `/event/sub-class/delete/${id}/${code}`,
                type: 'DELETE',
                dataType: 'html',
                success: function(response) {
                    $('#data-table-event-class').html(response);
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Class dihapus',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });
        }
    });

    // --- 2. PROSES ADD & DELETE SUB EVENT SESSION ---
    $(document).off("click", "#button-add-event-session").on("click", "#button-add-event-session", function(e) {
        e.preventDefault();
        var formData = $("#form-sub-event-session").serialize();

        $('#button-save-event-session').html('<div class="spinner-border spinner-border-sm text-warning my-2" role="status"></div>');

        $.ajax({
            url: "{{ route('menu_event_data_detail_event_save_session') }}",
            type: "POST",
            data: formData,
            dataType: 'html',
            success: function(response) {
                if ($.trim(response) === "0") {
                    Swal.fire({
                        icon: "error",
                        title: "Gagal",
                        text: "Mohon isi nama sesi!"
                    });
                } else {
                    $('#data-table-event-session').html(response);
                    $('#nama_session').val('');
                }
            },
            complete: function() {
                $('#button-save-event-session').html('<button class="btn btn-warning ent-btn btn-sm px-3" type="button" id="button-add-event-session"><i class="fas fa-plus me-1"></i> Add Session</button>');
            }
        });
    });

    $(document).off("click", ".btn-delete-session").on("click", ".btn-delete-session", function() {
        let id = $(this).data('id');
        let code = $('#session_code_event').val();

        if (confirm("Yakin ingin menghapus session ini?")) {
            $.ajax({
                url: `/event/sub-session/delete/${id}/${code}`,
                type: 'DELETE',
                dataType: 'html',
                success: function(response) {
                    $('#data-table-event-session').html(response);
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: 'Session dihapus',
                        showConfirmButton: false,
                        timer: 1500
                    });
                }
            });
        }
    });
</script>
