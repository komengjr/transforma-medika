<style>
    .episode-form-section {
        border: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 12px;
        padding: 14px 16px;
        background-color: rgba(99, 102, 241, 0.03);
    }

    .episode-form-section-title {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #10b981;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .series-banner-info {
        background: linear-gradient(135deg, rgba(16, 185, 129, 0.1) 0%, rgba(37, 99, 235, 0.08) 100%);
        border: 1px solid rgba(16, 185, 129, 0.28);
        border-radius: 12px;
        padding: 10px 14px;
    }

    .btn-success-gradient {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.28);
    }

    .btn-success-gradient:hover {
        background: linear-gradient(135deg, #047857 0%, #065f46 100%);
        color: #ffffff;
    }
</style>

<div class="modal-body p-0">
    <div class="p-3 p-md-4">
        <form class="row g-3" id="form-input-episode" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="movie_id" value="{{ $series->id }}">

            <!-- Info Series -->
            <div class="col-12">
                <div class="series-banner-info d-flex align-items-center justify-content-between flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-2 fs--1">
                        <span class="badge bg-success rounded-pill px-2 py-1">
                            <i class="fas fa-tv me-1"></i> SERIES
                        </span>
                        <span>Menambahkan episode untuk: <strong class="text-primary">{{ $series->title }}</strong></span>
                    </div>
                    <span class="text-muted fs--2 font-mono-code">ID #{{ $series->id }}</span>
                </div>
            </div>

            <!-- Bagian 1: Identitas Season & Episode -->
            <div class="col-12">
                <div class="episode-form-section">
                    <div class="episode-form-section-title">
                        <i class="fas fa-list-ol"></i> Urutan &amp; Judul Episode
                    </div>

                    <div class="row g-3">
                        <!-- Season Number -->
                        <div class="col-6 col-md-3">
                            <label for="input-season-number" class="form-label fw-semibold fs--1">Season</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-layer-group text-primary"></i></span>
                                <input type="number" id="input-season-number" name="season_number"
                                    class="form-control form-control-sm fw-bold" placeholder="1" min="1" value="1" required>
                            </div>
                        </div>

                        <!-- Episode Number -->
                        <div class="col-6 col-md-3">
                            <label for="input-episode-number" class="form-label fw-semibold fs--1">Episode Ke-</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-hashtag text-success"></i></span>
                                <input type="number" id="input-episode-number" name="episode_number"
                                    class="form-control form-control-sm fw-bold" placeholder="1" min="1" required>
                            </div>
                        </div>

                        <!-- Judul Episode -->
                        <div class="col-12 col-md-6">
                            <label for="input-episode-title" class="form-label fw-semibold fs--1">Judul Episode</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                <input type="text" id="input-episode-title" name="title"
                                    class="form-control form-control-sm" placeholder="Contoh: Chapter One" required>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Sumber Video Episode -->
            <div class="col-12">
                <div class="episode-form-section">
                    <div class="episode-form-section-title">
                        <i class="fas fa-play-circle"></i> Sumber Video Episode
                    </div>

                    <div class="row g-3">
                        <!-- Tipe Link Video Episode -->
                        <div class="col-md-4">
                            <label for="type-link-episode-select" class="form-label fw-semibold fs--1">Type Link Video</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-link"></i></span>
                                <select name="type_link" id="type-link-episode-select" class="form-select form-select-sm fw-semibold">
                                    <option value="online">Online (URL / Embed)</option>
                                    <option value="local">Local (Chunk Upload)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Input Video Episode (Dinamis Online / Local) -->
                        <div class="col-md-8">
                            <label for="episode-video-input" class="form-label fw-semibold fs--1" id="label-episode-video">
                                Link Video Episode (URL Online)
                            </label>
                            <div class="input-group" id="episode-video-container">
                                <span class="input-group-text"><i class="fas fa-video"></i></span>
                                <input type="text" id="episode-video-input" name="video_url"
                                    class="form-control form-control-sm" placeholder="https://domain.com/episode1.mp4" required>
                            </div>
                            <div class="form-text fs--2 d-none" id="episode-file-info"></div>
                        </div>

                        <!-- Progress Bar untuk Upload Chunk -->
                        <div class="col-12 d-none" id="upload-progress-container">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <span class="fw-semibold fs--1 text-success">
                                    <i class="fas fa-cloud-upload-alt me-1"></i> Progress Upload Video
                                </span>
                                <span class="fs--2 text-muted font-mono-code" id="upload-chunk-status">Menyiapkan unggahan...</span>
                            </div>
                            <div class="progress rounded-pill" style="height: 18px;">
                                <div id="upload-progress-bar"
                                    class="progress-bar progress-bar-striped progress-bar-animated bg-success fs--2 fw-bold"
                                    role="progressbar" style="width: 0%;">0%</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Sinopsis Episode -->
            <div class="col-12">
                <label for="input-episode-description" class="form-label fw-semibold fs--1">Deskripsi / Sinopsis Episode</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                    <textarea id="input-episode-description" name="description" class="form-control fs--1" rows="3"
                        placeholder="Sinopsis singkat episode ini..."></textarea>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Footer untuk Episode -->
<div class="modal-footer px-3 px-md-4 py-2.5 d-flex align-items-center justify-content-between"
    style="border-top: 1px solid rgba(99, 102, 241, 0.22);">
    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold"
        id="button-batal-episode" data-bs-dismiss="modal">
        Batal
    </button>
    <button type="button" class="btn btn-success-gradient rounded-pill px-4 btn-sm fw-semibold" id="button-simpan-episode">
        <i class="fas fa-save me-1"></i> Simpan Episode
    </button>
</div>

<script>
    $(document).off('change', '#type-link-episode-select').on('change', '#type-link-episode-select', function() {
        const linkType = $(this).val();
        const container = $('#episode-video-container');
        const labelText = $('#label-episode-video');
        const fileInfo = $('#episode-file-info');

        fileInfo.addClass('d-none').text('');

        if (linkType === 'local') {
            labelText.text('Upload File Video Episode (Local - Mendukung File Besar)');
            container.html(`
                <span class="input-group-text"><i class="fas fa-file-upload text-success"></i></span>
                <input type="file" name="video" id="video-file-input" class="form-control form-control-sm"
                    accept="video/mp4,video/mkv,video/avi,video/webm" required>
            `);
        } else {
            labelText.text('Link Video Episode (URL Online)');
            container.html(`
                <span class="input-group-text"><i class="fas fa-video"></i></span>
                <input type="text" id="episode-video-input" name="video_url" class="form-control form-control-sm"
                    placeholder="https://domain.com/episode1.mp4" required>
            `);
        }
    });

    $(document).off('change', '#video-file-input').on('change', '#video-file-input', function() {
        const file = this.files && this.files[0] ? this.files[0] : null;
        const fileInfo = $('#episode-file-info');
        if (file) {
            const sizeMB = (file.size / (1024 * 1024)).toFixed(2);
            fileInfo.removeClass('d-none').html(`<i class="fas fa-file-video me-1 text-primary"></i> <strong>${file.name}</strong> (${sizeMB} MB)`);
        } else {
            fileInfo.addClass('d-none').text('');
        }
    });

    $(document).off('click', '#button-simpan-episode').on('click', '#button-simpan-episode', function(e) {
        e.preventDefault();

        const formElement = $("#form-input-episode")[0];
        if (!formElement.checkValidity()) {
            formElement.reportValidity();
            return;
        }

        const typeLink = $('#type-link-episode-select').val();
        const btnSave = $(this);
        const btnCancel = $('#button-batal-episode');

        // Mode local dengan chunk upload 2 MB per potongan
        if (typeLink === 'local' && $('#video-file-input')[0] && $('#video-file-input')[0].files[0]) {
            const file = $('#video-file-input')[0].files[0];
            const chunkSize = 2 * 1024 * 1024;
            const totalChunks = Math.ceil(file.size / chunkSize);
            let currentChunk = 0;
            const uploadId = Date.now();

            $('#upload-progress-container').removeClass('d-none');
            $('#upload-progress-bar').css('width', '0%').text('0%');
            $('#upload-chunk-status').text(`Chunk 1 / ${totalChunks}`);
            btnSave.html('<i class="fas fa-spinner fa-spin me-1"></i>Mengunggah...').prop('disabled', true);
            btnCancel.prop('disabled', true);

            function uploadChunk() {
                const start = currentChunk * chunkSize;
                const end = Math.min(start + chunkSize, file.size);
                const chunk = file.slice(start, end);

                $('#upload-chunk-status').text(`Chunk ${currentChunk + 1} / ${totalChunks}`);

                const chunkFormData = new FormData(formElement);
                chunkFormData.set('video', chunk, file.name);
                chunkFormData.append('dzchunkindex', currentChunk);
                chunkFormData.append('dztotalchunkcount', totalChunks);
                chunkFormData.append('upload_id', uploadId);

                $.ajax({
                    url: "{{ route('master_data_movie_save_episode') }}",
                    type: "POST",
                    data: chunkFormData,
                    processData: false,
                    contentType: false,
                    xhr: function() {
                        const xhr = new window.XMLHttpRequest();
                        xhr.upload.addEventListener("progress", function(evt) {
                            if (evt.lengthComputable) {
                                const percentComplete = Math.min(100, Math.round(((currentChunk * chunkSize) + evt.loaded) / file.size * 100));
                                $('#upload-progress-bar').css('width', percentComplete + '%').text(percentComplete + '%');
                            }
                        }, false);
                        return xhr;
                    }
                }).done(function(response) {
                    if (response && response.chunk_uploaded) {
                        currentChunk++;
                        if (currentChunk < totalChunks) {
                            uploadChunk();
                        }
                    } else {
                        $('#upload-progress-bar').css('width', '100%').text('100%');
                        $('#upload-chunk-status').text('Selesai');
                        Swal.fire({
                            icon: 'success',
                            title: 'Berhasil!',
                            text: (response && response.message) ? response.message : 'Episode berhasil ditambahkan!',
                            timer: 1500,
                            showConfirmButton: false
                        }).then(() => {
                            location.reload();
                        });
                    }
                }).fail(function(xhr) {
                    btnSave.html('<i class="fas fa-save me-1"></i>Simpan Episode').prop('disabled', false);
                    btnCancel.prop('disabled', false);
                    $('#upload-progress-container').addClass('d-none');

                    let errMsg = "Gagal mengunggah potongan video!";
                    if (xhr.responseJSON && xhr.responseJSON.message) {
                        errMsg = xhr.responseJSON.message;
                    }
                    Swal.fire({
                        icon: "error",
                        title: "Oops...",
                        text: errMsg
                    });
                });
            }

            uploadChunk();
        } else {
            // Mode URL Online
            btnSave.html('<i class="fas fa-spinner fa-spin me-1"></i>Menyimpan...').prop('disabled', true);
            btnCancel.prop('disabled', true);

            const formData = new FormData(formElement);

            $.ajax({
                url: "{{ route('master_data_movie_save_episode') }}",
                type: "POST",
                data: formData,
                processData: false,
                contentType: false,
            }).done(function(response) {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: (response && response.message) ? response.message : 'Episode berhasil disimpan!',
                    timer: 1500,
                    showConfirmButton: false
                }).then(() => {
                    location.reload();
                });
            }).fail(function(xhr) {
                btnSave.html('<i class="fas fa-save me-1"></i>Simpan Episode').prop('disabled', false);
                btnCancel.prop('disabled', false);

                let errMsg = "Gagal menyimpan episode!";
                if (xhr.responseJSON && xhr.responseJSON.message) {
                    errMsg = xhr.responseJSON.message;
                }
                Swal.fire({
                    icon: "error",
                    title: "Oops...",
                    text: errMsg
                });
            });
        }
    });
</script>
