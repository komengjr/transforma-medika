<style>
    .ent-modal-header-grad {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }

    .ent-modal-pill {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        border-radius: 12px;
        width: 46px;
        height: 46px;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .ent-modal-badge {
        border-radius: 9999px;
        padding: 3px 10px;
        font-weight: 700;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        font-size: 0.66rem;
        letter-spacing: 0.04em;
        background: rgba(245, 158, 11, 0.2);
        border: 1px solid rgba(245, 158, 11, 0.45);
        color: #fcd34d;
    }

    .ent-section-title {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6366f1;
        margin-bottom: 0.9rem;
        padding-bottom: 0.4rem;
        border-bottom: 1px solid rgba(99, 102, 241, 0.25);
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .ent-preview-box {
        border: 1px solid rgba(99, 102, 241, 0.28);
        border-radius: 14px;
        padding: 10px;
        background: rgba(79, 70, 229, 0.04);
        overflow: hidden;
    }

    .ent-preview-box img {
        max-height: 210px;
        width: 100%;
        object-fit: cover;
        border-radius: 10px;
    }

    .ent-upload-box {
        border: 2px dashed rgba(99, 102, 241, 0.45);
        border-radius: 14px;
        background: rgba(79, 70, 229, 0.04);
        padding: 1.15rem 1rem;
        transition: all 0.2s ease;
        cursor: pointer;
    }

    .ent-upload-box:hover {
        background: rgba(79, 70, 229, 0.1);
        border-color: #4f46e5;
        transform: translateY(-1px);
    }

    #browseFileEdit {
        display: none;
    }

    .ent-form-floating {
        position: relative;
    }

    .ent-form-floating label {
        position: absolute;
        top: 5px;
        left: 11px;
        font-size: 0.62rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        color: var(--bs-secondary-color, #64748b);
        pointer-events: none;
        z-index: 5;
    }

    .ent-modal-input {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 19px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.82rem !important;
        height: 45px !important;
        transition: all 0.2s ease;
    }

    .ent-modal-select {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        color: var(--bs-body-color) !important;
        background-color: var(--bs-body-bg) !important;
        padding-top: 17px !important;
        padding-bottom: 5px !important;
        padding-left: 11px !important;
        font-size: 0.82rem !important;
        height: 45px !important;
        transition: all 0.2s ease;
    }

    .ent-modal-input:focus,
    .ent-modal-select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        outline: none;
    }

    .ent-btn-update-barang {
        background: linear-gradient(135deg, #4f46e5 0%, #4338ca 100%);
        border: none;
        color: #ffffff;
        font-weight: 600;
        border-radius: 10px;
        padding: 9px 20px;
        font-size: 0.82rem;
        box-shadow: 0 4px 12px rgba(79, 70, 229, 0.25);
        transition: all 0.18s ease;
    }

    .ent-btn-update-barang:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(79, 70, 229, 0.35);
        color: #ffffff;
    }

    .ent-modal-footer {
        border-top: 1px solid rgba(99, 102, 241, 0.22);
    }
</style>

<div class="modal-body p-0">
    <!-- Header Modal -->
    <div class="ent-modal-header-grad py-3 px-4 pe-5">
        <div class="d-flex align-items-center gap-3">
            <div class="ent-modal-pill">
                <i class="fas fa-edit fs-5 text-warning"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <span class="ent-modal-badge">
                        <i class="fas fa-pen me-1"></i> EDIT INVENTARIS
                    </span>
                    <span class="font-mono-code small" style="color: #cbd5e1;">
                        Kode: {{ $data->inv_data_master_code }}
                    </span>
                </div>
                <h5 class="mb-0 fw-bold text-white">Edit Data Barang Inventaris</h5>
            </div>
        </div>
    </div>

    <form method="POST" action="#" enctype="multipart/form-data" id="form-edit-data-barang">
        @csrf
        <input type="hidden" name="code" value="{{ $data->inv_data_master_code }}">

        <div class="p-4">
            <div class="row g-4">

                <!-- Kolom Upload Gambar -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-image"></i> Foto Aset / Barang
                    </div>

                    <div class="ent-preview-box text-center mb-3">
                        @php
                            $previewUrl = !empty($data->inv_data_master_file)
                                ? Storage::url($data->inv_data_master_file)
                                : asset('img/lab.png');
                        @endphp
                        <img src="{{ $previewUrl }}" alt="Preview Barang" id="videoPreviewEdit">
                    </div>

                    <label for="browseFileEdit" class="ent-upload-box w-100 d-block text-center mb-2">
                        <input type="file" id="browseFileEdit" />
                        <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <div class="fw-bold small">Ganti Foto Barang (Opsional)</div>
                        <small class="text-muted d-block" style="font-size: 0.72rem;">Biarkan kosong jika tidak ingin mengganti foto</small>
                    </label>

                    <div class="progress-edit shadow-sm mt-2" style="height: 16px; display: none; border-radius: 9999px; overflow: hidden;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success loading-edit"
                            role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">0%</div>
                    </div>
                </div>

                <!-- Form Data Utama -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-info-circle"></i> Informasi Utama
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="edit_nama_barang">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control ent-modal-input" id="edit_nama_barang"
                            value="{{ $data->inv_data_master_name }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_klasifikasi" class="form-label fw-bold small mb-1 text-uppercase" style="font-size: 0.65rem; color: var(--bs-secondary-color, #64748b);">
                            Klasifikasi Inventaris <span class="text-danger">*</span>
                        </label>
                        <select class="form-select choices-single-jenis-edit" name="klasifikasi" id="edit_klasifikasi" required>
                            <option value="">Pilih Jenis Inventaris</option>
                            @foreach ($class as $clas)
                                <option value="{{ $clas->id_inv_data_class_code }}"
                                    {{ $data->id_inv_data_class_code == $clas->id_inv_data_class_code ? 'selected' : '' }}>
                                    {{ $clas->id_inv_data_class_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="edit_kategori_barang">Kategori Aset <span class="text-danger">*</span></label>
                        <select class="form-select ent-modal-select" id="edit_kategori_barang" name="jenis" required>
                            <option value="1" {{ (int) ($data->inv_data_master_aset ?? 1) === 1 ? 'selected' : '' }}>Aset Perusahaan</option>
                            <option value="0" {{ (int) ($data->inv_data_master_aset ?? 1) === 0 ? 'selected' : '' }}>Non Aset / Sub-Inventaris</option>
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="edit_tgl_beli">Tgl Pembelian <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_beli" class="form-control ent-modal-input" id="edit_tgl_beli"
                                value="{{ !empty($data->inv_data_master_tgl_beli) ? date('Y-m-d', strtotime($data->inv_data_master_tgl_beli)) : '' }}" required>
                        </div>
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="edit-dengan-rupiah">Harga Perolehan <span class="text-danger">*</span></label>
                            <input type="text" name="harga_perolehan" class="form-control ent-modal-input" id="edit-dengan-rupiah"
                                value="{{ number_format((float) ($data->inv_data_master_harga ?? 0), 0, ',', '.') }}" required>
                            <input id="link_edit" type="text" name="link" hidden>
                        </div>
                    </div>
                </div>

                <!-- Form Spesifikasi & Lokasi -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-sliders-h"></i> Detail &amp; Penempatan
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="edit_suplier">Supplier / Vendor <span class="text-danger">*</span></label>
                        <input type="text" name="suplier" class="form-control ent-modal-input" id="edit_suplier"
                            value="{{ $data->inv_data_master_supplier ?? '' }}" required>
                    </div>

                    <div class="mb-3">
                        <label for="edit_lokasi" class="form-label fw-bold small mb-1 text-uppercase" style="font-size: 0.65rem; color: var(--bs-secondary-color, #64748b);">
                            Lokasi / Ruangan <span class="text-danger">*</span>
                        </label>
                        <select class="form-select choices-single-lokasi-edit" name="lokasi" id="edit_lokasi" required>
                            <option value="">Pilih Ruangan Penempatan</option>
                            @foreach ($locations as $loc)
                                <option value="{{ $loc->inv_data_location_code }}"
                                    {{ $data->inv_data_location_code == $loc->inv_data_location_code ? 'selected' : '' }}>
                                    {{ $loc->inv_data_location_name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="edit_merk">Merek</label>
                            <input type="text" name="merk" class="form-control ent-modal-input" id="edit_merk"
                                value="{{ $data->inv_data_master_merk ?? '' }}">
                        </div>
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="edit_type">Tipe Barang</label>
                            <input type="text" name="type" class="form-control ent-modal-input" id="edit_type"
                                value="{{ $data->inv_data_master_type ?? '' }}">
                        </div>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-7 mb-3 ent-form-floating">
                            <label for="edit_seri">Nomor Serial (S/N)</label>
                            <input type="text" name="seri" class="form-control ent-modal-input" id="edit_seri"
                                value="{{ $data->inv_data_master_seri ?? '' }}">
                        </div>
                        <div class="col-md-5 mb-3 ent-form-floating">
                            <label for="edit_status">Status Barang</label>
                            <select class="form-select ent-modal-select" name="status" id="edit_status">
                                <option value="1" {{ (string) ($data->inv_data_master_status ?? '0') === '1' ? 'selected' : '' }}>Aktif</option>
                                <option value="0" {{ (string) ($data->inv_data_master_status ?? '0') === '0' ? 'selected' : '' }}>Belum Aktif</option>
                            </select>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Modal -->
        <div class="modal-footer px-4 py-3 ent-modal-footer d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-secondary px-4" style="border-radius: 10px; font-weight: 600; font-size: 0.82rem;" data-bs-dismiss="modal">
                <i class="fas fa-times me-1"></i> Batal
            </button>
            <div id="menu-update-data">
                <button type="button" class="btn ent-btn-update-barang" id="button-simpan-update-barang">
                    <i class="fas fa-save me-1"></i> Update Data Inventaris
                </button>
            </div>
        </div>
    </form>
</div>

<script>
    new window.Choices(document.querySelector(".choices-single-jenis-edit"));
    new window.Choices(document.querySelector(".choices-single-lokasi-edit"));

    $('#edit-dengan-rupiah').on('keyup', function() {
        let angka = $(this).val().replace(/[^0-9]/g, '');
        $(this).val(angka.replace(/\B(?=(\d{3})+(?!\d))/g, '.'));
    });

    var browseFileEdit = $('#browseFileEdit');
    if (typeof Resumable !== 'undefined' && browseFileEdit.length) {
        var resumableEdit = new Resumable({
            target: "{{ route('master_barang_add_upload_gambar') }}",
            query: {
                _token: '{{ csrf_token() }}'
            },
            fileType: ['jpg', 'jpeg', 'png'],
            headers: {
                'Accept': 'application/json'
            },
            testChunks: false,
            throttleProgressCallbacks: 1,
        });

        resumableEdit.assignBrowse(browseFileEdit[0]);

        resumableEdit.on('fileAdded', function(file) {
            $('.progress-edit').show().find('.loading-edit').css('width', '0%').html('0%');
            resumableEdit.upload();
        });

        resumableEdit.on('fileProgress', function(file) {
            let pct = Math.floor(file.progress() * 100);
            $('.progress-edit').find('.loading-edit').css('width', pct + '%').html(pct + '%');
        });

        resumableEdit.on('fileSuccess', function(file, response) {
            response = JSON.parse(response);
            $('#videoPreviewEdit').attr('src', response.path);
            $('#link_edit').val(response.filename);
            $('.progress-edit').hide();
        });

        resumableEdit.on('fileError', function() {
            Swal.fire('Error', 'Gagal mengunggah gambar.', 'error');
            $('.progress-edit').hide();
        });
    }
</script>
