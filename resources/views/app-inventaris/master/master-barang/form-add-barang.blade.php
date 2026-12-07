<style>
    .ent-modal-header-grad {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        /* color: #ffffff; */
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
        background: rgba(56, 189, 248, 0.2);
        border: 1px solid rgba(56, 189, 248, 0.4);
        /* color: #7dd3fc; */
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

    #browseFile {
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

    .ent-btn-save-barang {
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

    .ent-btn-save-barang:hover {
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
                <i class="fas fa-box-open fs-5 text-info"></i>
            </div>
            <div>
                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                    <span class="ent-modal-badge">
                        <i class="fas fa-boxes me-1"></i> MASTER INVENTARIS
                    </span>
                    <span class="small" style="color: #cbd5e1;">Sistem Manajemen Aset Transforma</span>
                </div>
                <h5 class="mb-0 fw-bold" style="color: white;">Tambah Barang Inventaris Baru</h5>
            </div>
        </div>
    </div>

    <form method="POST" action="#" enctype="multipart/form-data" id="form-add-data-barang">
        @csrf
        <div class="p-4" id="showdatabarang">
            <div class="row g-4">

                <!-- Kolom Upload Gambar -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-image"></i> Foto Aset / Barang
                    </div>

                    <div class="ent-preview-box text-center mb-3">
                        <a href="#" data-fancybox="images">
                            <img src="{{ asset('img/lab.png') }}" alt="Preview Barang" id="videoPreview">
                        </a>
                    </div>

                    <label for="browseFile" class="ent-upload-box w-100 d-block text-center mb-2">
                        <input type="file" id="browseFile" />
                        <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                        <div class="fw-bold small">Klik untuk Unggah Gambar</div>
                        <small class="text-muted d-block" style="font-size: 0.72rem;">Format: JPG, JPEG, PNG</small>
                    </label>

                    <div class="progress shadow-sm mt-2" style="height: 16px; display: none; border-radius: 9999px; overflow: hidden;">
                        <div class="progress-bar progress-bar-striped progress-bar-animated bg-success loading"
                            role="progressbar" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100" style="width: 0%">0%</div>
                    </div>
                </div>

                <!-- Form Data Utama -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-info-circle"></i> Informasi Utama
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="nama_barang">Nama Barang <span class="text-danger">*</span></label>
                        <input type="text" name="nama_barang" class="form-control ent-modal-input" id="nama_barang"
                            placeholder="Contoh: Laptop Dell Latitude" required>
                    </div>

                    <div class="mb-3">
                        <label for="klasifikasi" class="form-label fw-bold small mb-1 text-uppercase" style="font-size: 0.65rem; color: var(--bs-secondary-color, #64748b);">
                            Klasifikasi Inventaris <span class="text-danger">*</span>
                        </label>
                        <select class="form-select choices-single-jenis" name="klasifikasi" id="klasifikasi" required>
                            <option value="">Pilih Jenis Inventaris</option>
                            @foreach ($class as $clas)
                            <option value="{{ $clas->id_inv_data_class_code }}">{{ $clas->id_inv_data_class_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="kategori_barang">Kategori Aset <span class="text-danger">*</span></label>
                        <select class="form-select ent-modal-select kategori_barang" id="kategori_barang" name="jenis" required>
                            <option value="1">Aset Perusahaan</option>
                            <option value="0">Non Aset / Sub-Inventaris</option>
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="tgl_beli">Tgl Pembelian <span class="text-danger">*</span></label>
                            <input type="date" name="tgl_beli" class="form-control ent-modal-input" id="tgl_beli" required>
                        </div>
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="dengan-rupiah">Harga Perolehan <span class="text-danger">*</span></label>
                            <input type="text" name="harga_perolehan" class="form-control ent-modal-input" id="dengan-rupiah"
                                placeholder="Rp 0" required>
                            <input id="link" type="text" name="link" hidden>
                        </div>
                    </div>
                </div>

                <!-- Form Spesifikasi & Lokasi -->
                <div class="col-lg-4">
                    <div class="ent-section-title">
                        <i class="fas fa-sliders-h"></i> Detail &amp; Penempatan
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="suplier">Supplier / Vendor <span class="text-danger">*</span></label>
                        <input type="text" name="suplier" class="form-control ent-modal-input" id="suplier"
                            placeholder="PT. Distributor Utama" required>
                    </div>

                    <div class="mb-3">
                        <label for="lokasi" class="form-label fw-bold small mb-1 text-uppercase" style="font-size: 0.65rem; color: var(--bs-secondary-color, #64748b);">
                            Lokasi / Ruangan <span class="text-danger">*</span>
                        </label>
                        <select class="form-select choices-single-lokasi" name="lokasi" id="lokasi" required>
                            <option value="">Pilih Ruangan Penempatan</option>
                            <option value="1">Rumah 01</option>
                        </select>
                    </div>

                    <div class="row g-2">
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="merk">Merek</label>
                            <input type="text" name="merk" class="form-control ent-modal-input" id="merk"
                                placeholder="Asus, HP, dll">
                        </div>
                        <div class="col-md-6 mb-3 ent-form-floating">
                            <label for="type">Tipe Barang</label>
                            <input type="text" name="type" class="form-control ent-modal-input" id="type"
                                placeholder="Model / Type">
                        </div>
                    </div>

                    <div class="mb-3 ent-form-floating">
                        <label for="seri">Nomor Serial (S/N)</label>
                        <input type="text" name="seri" class="form-control ent-modal-input" id="seri"
                            placeholder="SN-123456789">
                    </div>
                </div>

            </div>
        </div>

        <!-- Footer Modal -->
        <div class="modal-footer px-4 py-3 ent-modal-footer d-flex justify-content-end gap-2">
            <button type="button" class="btn btn-outline-secondary px-4" style="border-radius: 10px; font-weight: 600; font-size: 0.82rem;" data-bs-dismiss="modal">
                <i class="fas fa-times me-1"></i> Batal
            </button>
            <div id="menu-simpan-data">
                <button type="button" class="btn ent-btn-save-barang" id="button-simpan-data">
                    <i class="fas fa-save me-1"></i> Simpan Data Inventaris
                </button>
            </div>
        </div>
    </form>
</div>

<script src="{{ asset('asset/js/rupiah.js') }}"></script>
<script>
    new window.Choices(document.querySelector(".choices-single-jenis"));
    new window.Choices(document.querySelector(".choices-single-lokasi"));
</script>
<script type="text/javascript">
    var browseFile = $('#browseFile');
    var resumable = new Resumable({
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

    resumable.assignBrowse(browseFile[0]);

    resumable.on('fileAdded', function(file) {
        showProgress();
        resumable.upload();
    });

    resumable.on('fileProgress', function(file) {
        updateProgress(Math.floor(file.progress() * 100));
    });

    resumable.on('fileSuccess', function(file, response) {
        response = JSON.parse(response);
        $('#videoPreview').attr('src', response.path);
        $('#link').val(response.filename);
        hideProgress();
    });

    resumable.on('fileError', function(file, response) {
        alert('Gagal mengunggah gambar.');
        hideProgress();
    });

    var progress = $('.progress');

    function showProgress() {
        progress.find('.loading').css('width', '0%').html('0%');
        progress.show();
    }

    function updateProgress(value) {
        progress.find('.loading').css('width', `${value}%`).html(`${value}%`);
    }

    function hideProgress() {
        progress.hide();
    }
</script>
