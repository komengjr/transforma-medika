<style>
    .movie-form-section {
        border: 1px solid rgba(99, 102, 241, 0.22);
        border-radius: 12px;
        padding: 14px 16px;
        background-color: rgba(99, 102, 241, 0.03);
    }

    .movie-form-section-title {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.05em;
        color: #6366f1;
        margin-bottom: 10px;
        display: flex;
        align-items: center;
        gap: 6px;
    }

    .btn-primary-gradient {
        background: linear-gradient(135deg, #e11d48 0%, #be123c 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(225, 29, 72, 0.28);
    }

    .btn-primary-gradient:hover {
        background: linear-gradient(135deg, #be123c 0%, #9f1239 100%);
        color: #ffffff;
    }
</style>

<div class="modal-body p-0">
    <div class="p-3 p-md-4">
        <form class="row g-3" id="form-input-movie" enctype="multipart/form-data">
            @csrf

            <!-- Bagian 1: Informasi Utama -->
            <div class="col-12">
                <div class="movie-form-section">
                    <div class="movie-form-section-title">
                        <i class="fas fa-film"></i> Informasi Utama Konten
                    </div>

                    <div class="row g-3">
                        <!-- Pilihan Tipe Konten -->
                        <div class="col-md-4">
                            <label for="content-type-select" class="form-label fw-semibold fs--1">Tipe Konten</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-layer-group text-primary"></i></span>
                                <select name="type" id="content-type-select" class="form-select form-select-sm fw-bold">
                                    <option value="movie">Movie (Film Lepas)</option>
                                    <option value="series">Series (Serial TV / Ber-episode)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Nama Movie / Series -->
                        <div class="col-md-4">
                            <label for="input-title-movie" class="form-label fw-semibold fs--1" id="label-title-text">Nama Movie</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-heading"></i></span>
                                <input type="text" id="input-title-movie" name="title" class="form-control form-control-sm"
                                    placeholder="Contoh: Interstellar / Stranger Things" required>
                            </div>
                        </div>

                        <!-- Genre -->
                        <div class="col-md-4">
                            <label for="input-genre-movie" class="form-label fw-semibold fs--1">Genre</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-tags"></i></span>
                                <input type="text" id="input-genre-movie" name="genre" class="form-control form-control-sm"
                                    placeholder="Action, Sci-Fi, Drama">
                            </div>
                        </div>

                        <!-- Release Date -->
                        <div class="col-md-4">
                            <label for="input-release-date" class="form-label fw-semibold fs--1">Release Date</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-calendar-alt"></i></span>
                                <input type="date" id="input-release-date" name="release_date" class="form-control form-control-sm">
                            </div>
                        </div>

                        <!-- Rating -->
                        <div class="col-md-4">
                            <label for="input-rating-movie" class="form-label fw-semibold fs--1">Rating</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-star text-warning"></i></span>
                                <input type="text" id="input-rating-movie" name="rating" class="form-control form-control-sm"
                                    placeholder="8.5 / 10">
                            </div>
                        </div>

                        <!-- Subtitle -->
                        <div class="col-md-4">
                            <label for="input-subtitle-movie" class="form-label fw-semibold fs--1">Subtitle / Kualitas Teks</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-closed-captioning"></i></span>
                                <input type="text" id="input-subtitle-movie" name="subtitle" class="form-control form-control-sm"
                                    placeholder="SUB INDO, Eng, Dual">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 2: Media Visual & Trailer -->
            <div class="col-12">
                <div class="movie-form-section">
                    <div class="movie-form-section-title">
                        <i class="fas fa-photo-video"></i> Poster, Backdrop &amp; Trailer
                    </div>

                    <div class="row g-3">
                        <!-- Link Poster -->
                        <div class="col-md-4">
                            <label for="input-poster-url" class="form-label fw-semibold fs--1">Link Poster (Cover)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-image"></i></span>
                                <input type="url" id="input-poster-url" name="poster" class="form-control form-control-sm"
                                    placeholder="https://image-link.com/poster.jpg">
                            </div>
                        </div>

                        <!-- Link Backdrop -->
                        <div class="col-md-4">
                            <label for="input-backdrop-url" class="form-label fw-semibold fs--1">Link Backdrop (Banner Besar)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-images"></i></span>
                                <input type="url" id="input-backdrop-url" name="backdrop" class="form-control form-control-sm"
                                    placeholder="https://image-link.com/backdrop.jpg">
                            </div>
                        </div>

                        <!-- Link Trailer -->
                        <div class="col-md-4">
                            <label for="input-trailer-url" class="form-label fw-semibold fs--1">Link Trailer (YouTube)</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fab fa-youtube text-danger"></i></span>
                                <input type="url" id="input-trailer-url" name="triler" class="form-control form-control-sm"
                                    placeholder="https://youtube.com/watch?v=...">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Bagian 3: Sumber Video (Khusus Movie) atau Catatan Series -->
            <div class="col-12 movie-only-field">
                <div class="movie-form-section">
                    <div class="movie-form-section-title">
                        <i class="fas fa-play-circle"></i> Sumber Streaming Movie
                    </div>

                    <div class="row g-3">
                        <!-- Type Link -->
                        <div class="col-md-4">
                            <label for="type-link-select" class="form-label fw-semibold fs--1">Type Link Video</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="fas fa-link"></i></span>
                                <select name="type_link" id="type-link-select" class="form-select form-select-sm fw-semibold">
                                    <option value="online">Online (URL / Embed)</option>
                                    <option value="local">Local (Upload File)</option>
                                </select>
                            </div>
                        </div>

                        <!-- Link / File Movie -->
                        <div class="col-md-8">
                            <label for="video-input-field" class="form-label fw-semibold fs--1" id="label-video-input">Link Movie (URL Online)</label>
                            <div class="input-group" id="video-input-container">
                                <span class="input-group-text"><i class="fas fa-video"></i></span>
                                <input type="text" name="video" id="video-input-field" class="form-control form-control-sm"
                                    placeholder="https://domain.com/video.mp4 atau embed link">
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notifikasi Khusus Series -->
            <div class="col-12 series-only-field d-none">
                <div class="alert alert-info fs--1 mb-0 py-2.5 px-3 rounded-3">
                    <i class="fas fa-info-circle me-1"></i>
                    <strong>Catatan Series:</strong> Episode tidak diinput di form ini, tetapi dapat ditambahkan melalui tombol
                    <strong>"Tambah Episode"</strong> pada kartu series setelah data master tersimpan.
                </div>
            </div>

            <!-- Bagian 4: Sinopsis -->
            <div class="col-12">
                <label for="input-description-movie" class="form-label fw-semibold fs--1">Deskripsi / Sinopsis</label>
                <div class="input-group">
                    <span class="input-group-text"><i class="fas fa-align-left"></i></span>
                    <textarea id="input-description-movie" name="description" class="form-control fs--1" rows="3"
                        placeholder="Sinopsis atau ringkasan alur cerita..."></textarea>
                </div>
            </div>
        </form>
    </div>
</div>

<!-- Modal Footer -->
<div class="modal-footer px-3 px-md-4 py-2.5 d-flex align-items-center justify-content-between"
    style="border-top: 1px solid rgba(99, 102, 241, 0.22);">
    <button type="button" class="btn btn-outline-secondary rounded-pill px-4 btn-sm fw-semibold" data-bs-dismiss="modal">
        Batal
    </button>
    <span id="menu-add-data-movie">
        <button type="button" class="btn btn-primary-gradient rounded-pill px-4 btn-sm fw-semibold"
            id="button-simpan-data-movie" data-code="">
            <i class="fas fa-save me-1"></i> Simpan Master Data
        </button>
    </span>
</div>

<script>
    $(document).off('change', '#content-type-select').on('change', '#content-type-select', function() {
        const val = $(this).val();
        if (val === 'series') {
            $('#label-title-text').text('Nama Series');
            $('.movie-only-field').addClass('d-none');
            $('.series-only-field').removeClass('d-none');
            $('#video-input-field').prop('required', false);
        } else {
            $('#label-title-text').text('Nama Movie');
            $('.movie-only-field').removeClass('d-none');
            $('.series-only-field').addClass('d-none');
            $('#type-link-select').trigger('change');
        }
    });

    $(document).off('change', '#type-link-select').on('change', '#type-link-select', function() {
        const linkType = $(this).val();
        const container = $('#video-input-container');
        const labelText = $('#label-video-input');
        const isMovie = $('#content-type-select').val() === 'movie';

        if (linkType === 'local') {
            labelText.text('Upload File Video (Local)');
            container.html(`
                <span class="input-group-text"><i class="fas fa-file-upload"></i></span>
                <input type="file" name="video" id="video-input-field" class="form-control form-control-sm"
                    accept="video/mp4,video/mkv,video/avi" ${isMovie ? 'required' : ''}>
            `);
        } else {
            labelText.text('Link Movie (URL Online)');
            container.html(`
                <span class="input-group-text"><i class="fas fa-video"></i></span>
                <input type="text" name="video" id="video-input-field" class="form-control form-control-sm"
                    placeholder="https://domain.com/video.mp4 atau embed link" ${isMovie ? 'required' : ''}>
            `);
        }
    });
</script>
