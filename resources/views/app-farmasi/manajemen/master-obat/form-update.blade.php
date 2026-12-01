<style>
    .ent-modal-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
    }

    .ent-form-label {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        margin-bottom: 5px;
    }

    .ent-input-group-text {
        background-color: rgba(79, 70, 229, 0.07) !important;
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-right: none !important;
        border-radius: 10px 0 0 10px !important;
        color: #4f46e5 !important;
        padding-left: 12px;
        padding-right: 12px;
    }

    [data-bs-theme="dark"] .ent-input-group-text,
    .dark .ent-input-group-text {
        background-color: rgba(129, 140, 248, 0.12) !important;
        border-color: rgba(129, 140, 248, 0.32) !important;
        color: #a5b4fc !important;
    }

    .ent-form-control,
    .ent-form-select {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-left: none !important;
        border-radius: 0 10px 10px 0 !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        min-height: 40px;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .ent-form-control:focus,
    .ent-form-select:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    .ent-form-textarea {
        border: 1px solid rgba(99, 102, 241, 0.28) !important;
        border-radius: 10px !important;
        font-weight: 600 !important;
        font-size: 0.82rem !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .ent-form-textarea:focus {
        border-color: #4f46e5 !important;
        box-shadow: 0 0 0 3px rgba(79, 70, 229, 0.14) !important;
    }

    .ent-img-dropzone {
        border: 1px dashed rgba(99, 102, 241, 0.38);
        border-radius: 12px;
        background-color: rgba(79, 70, 229, 0.04);
        padding: 12px;
        height: 100%;
        display: flex;
        flex-direction: column;
        justify-content: space-between;
    }

    .ent-img-preview-box {
        width: 100%;
        height: 145px;
        border-radius: 10px;
        border: 1px solid rgba(99, 102, 241, 0.24);
        background-color: var(--bs-body-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }

    .ent-btn-update {
        background: linear-gradient(135deg, #d97706 0%, #b45309 100%);
        border: none;
        color: #ffffff !important;
        font-weight: 600 !important;
        border-radius: 10px;
        font-size: 0.8rem;
        transition: all 0.18s ease;
    }

    .ent-btn-update:hover {
        transform: translateY(-1px);
        box-shadow: 0 6px 16px rgba(217, 119, 6, 0.3);
    }

    .ent-form-footer {
        background-color: rgba(79, 70, 229, 0.04);
        border-top: 1px solid rgba(99, 102, 241, 0.22);
    }
</style>

@php
    $jenis = DB::table('farm_data_jenis')->get();
    $satuan = DB::table('farm_data_satuan')->get();
    $existingCategories = DB::table('farm_data_obat')
        ->whereNotNull('farm_data_obat_cat')
        ->where('farm_data_obat_cat', '!=', '')
        ->distinct()
        ->orderBy('farm_data_obat_cat')
        ->pluck('farm_data_obat_cat');

    $gambarUrl = !empty($data->farm_data_obat_gambar) ? asset($data->farm_data_obat_gambar) : '';
    $isActiveVal = isset($data->is_active) ? (int) $data->is_active : 1;
@endphp

<div class="card border-0 mb-0 bg-transparent">
    <!-- Header Banner Panel Modal -->
    <div class="card-header ent-modal-banner py-3 px-4">
        <div class="d-flex align-items-center justify-content-between pe-4">
            <div>
                <div class="d-flex align-items-center gap-2 mb-1">
                    <span class="badge bg-warning text-dark text-uppercase fw-bold" style="font-size: 0.65rem; letter-spacing: 0.04em;">
                        <i class="fas fa-edit me-1"></i> Edit Master Farmasi
                    </span>
                    <span class="font-mono-code" style="color: #94a3b8; font-size: 0.72rem;">{{ $data->farm_data_obat_code }}</span>
                </div>
                <h5 class="mb-0 text-white fw-bold" id="staticBackdropLabel">
                    Form Update Data Obat
                </h5>
                <small style="color: #cbd5e1; font-size: 0.72rem;">Support by {{ env('APP_LABEL') }}</small>
            </div>

            <div class="form-check form-switch mb-0">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active_obat_update" value="1" {{ $isActiveVal === 1 ? 'checked' : '' }}>
                <label class="form-check-label text-white fw-semibold" for="is_active_obat_update" style="font-size: 0.78rem;">
                    Status Aktif
                </label>
            </div>
        </div>
    </div>

    <!-- Body Panel Form -->
    <div class="card-body p-4" style="max-height: 76vh; overflow-y: auto;">
        <form class="row g-3" id="form-update-obat" enctype="multipart/form-data">
            @csrf
            <input type="hidden" name="code" value="{{ $data->farm_data_obat_code }}">

            <!-- Kolom Kiri: Foto Kemasan Obat -->
            <div class="col-md-4">
                <div class="ent-img-dropzone">
                    <div>
                        <label class="form-label ent-form-label d-block">Gambar / Kemasan Obat</label>
                        <div class="ent-img-preview-box mb-2">
                            <img id="preview-gambar-obat-update"
                                src="{{ $gambarUrl }}"
                                alt="Preview {{ $data->farm_data_obat_name }}"
                                style="{{ $gambarUrl ? 'display: block;' : 'display: none;' }} width: 100%; height: 100%; object-fit: cover;"
                                onerror="this.style.display='none'; document.getElementById('placeholder-gambar-obat-update').style.display='block';">
                            <div id="placeholder-gambar-obat-update" class="text-center text-primary" style="{{ $gambarUrl ? 'display: none;' : 'display: block;' }}">
                                <i class="fas fa-capsules fa-2x mb-1 opacity-75"></i>
                                <div style="font-size: 0.7rem; font-weight: 600;">Belum ada foto</div>
                            </div>
                        </div>
                    </div>

                    <div>
                        <input type="file" name="gambar" id="input-gambar-obat-update" class="form-control form-control-sm" accept="image/png,image/jpeg,image/jpg,image/webp">
                        <small class="text-secondary d-block mt-1" style="font-size: 0.67rem;">
                            Kosongkan jika tidak mengubah foto · Maks. 2MB
                        </small>
                    </div>
                </div>
            </div>

            <!-- Kolom Kanan: Identitas Utama Obat -->
            <div class="col-md-8">
                <div class="row g-3">
                    <div class="col-12">
                        <label class="form-label ent-form-label">Nama Obat <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text ent-input-group-text"><i class="fas fa-pills"></i></span>
                            <input type="text" name="name" class="form-control ent-form-control" value="{{ $data->farm_data_obat_name }}" placeholder="Nama obat..." required>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label ent-form-label">Zat Aktif / Generik</label>
                        <div class="input-group">
                            <span class="input-group-text ent-input-group-text"><i class="fas fa-flask"></i></span>
                            <input type="text" name="generik" class="form-control ent-form-control" value="{{ $data->farm_data_obat_generik ?? '' }}" placeholder="Contoh: Paracetamol">
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label ent-form-label">Kategori Obat <span class="text-danger">*</span></label>
                        <div class="input-group">
                            <span class="input-group-text ent-input-group-text"><i class="fas fa-tags"></i></span>
                            <input type="text" name="kategori" list="datalist-kategori-obat-update" class="form-control ent-form-control" value="{{ $data->farm_data_obat_cat ?? '' }}" placeholder="Ketik / pilih kategori..." required>
                            <datalist id="datalist-kategori-obat-update">
                                @foreach ($existingCategories as $cat)
                                    <option value="{{ $cat }}">
                                @endforeach
                                <option value="Analgesik & Antipiretik">
                                <option value="Analgesik & Antiinflamasi">
                                <option value="Antibiotik">
                                <option value="Antihistamin & Alergi">
                                <option value="Antihipertensi">
                                <option value="Antidiabetes">
                                <option value="Antihiperlipidemia">
                                <option value="Saluran Cerna">
                                <option value="Mukolitik & Ekspektoran">
                                <option value="Kortikosteroid">
                                <option value="Vitamin & Suplemen">
                                <option value="Obat Mata">
                                <option value="Antiseptik & Luka">
                            </datalist>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label ent-form-label">Golongan Obat</label>
                        <div class="input-group">
                            <span class="input-group-text ent-input-group-text"><i class="fas fa-shield-alt"></i></span>
                            @php $golonganAktif = $data->farm_data_obat_golongan ?? ''; @endphp
                            <select name="golongan" class="form-select ent-form-select">
                                <option value="">-- Pilih Golongan --</option>
                                @foreach (['Obat Bebas', 'Obat Bebas Terbatas', 'Obat Keras', 'Psikotropika', 'Narkotika', 'Fitofarmaka / Herbal'] as $gol)
                                    <option value="{{ $gol }}" {{ $golonganAktif === $gol ? 'selected' : '' }}>{{ $gol }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label ent-form-label">Pabrik / Produsen</label>
                        <div class="input-group">
                            <span class="input-group-text ent-input-group-text"><i class="fas fa-industry"></i></span>
                            <input type="text" name="pabrik" class="form-control ent-form-control" value="{{ $data->farm_data_obat_pabrik ?? '' }}" placeholder="Contoh: Kimia Farma / Sanbe Farma">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Baris Bawah: Satuan, Jenis, Stok Minimum -->
            <div class="col-md-4">
                <label class="form-label ent-form-label">Satuan Obat <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-balance-scale"></i></span>
                    <select name="satuan" class="form-select ent-form-select" required>
                        <option value="">Pilih Satuan</option>
                        @foreach ($satuan as $sa)
                            <option value="{{ $sa->farm_data_satuan_code }}" {{ $data->farm_data_obat_satuan == $sa->farm_data_satuan_code ? 'selected' : '' }}>
                                {{ $sa->farm_data_satuan_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label ent-form-label">Jenis / Bentuk Sediaan <span class="text-danger">*</span></label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-notes-medical"></i></span>
                    <select name="jenis" class="form-select ent-form-select" required>
                        <option value="">Pilih Jenis</option>
                        @foreach ($jenis as $je)
                            <option value="{{ $je->farm_data_jenis_code }}" {{ $data->farm_data_obat_jenis == $je->farm_data_jenis_code ? 'selected' : '' }}>
                                {{ $je->farm_data_jenis_name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>

            <div class="col-md-4">
                <label class="form-label ent-form-label">Stok Minimum</label>
                <div class="input-group">
                    <span class="input-group-text ent-input-group-text"><i class="fas fa-exclamation-triangle"></i></span>
                    <input type="number" name="stok_min" class="form-control ent-form-control font-mono-code" value="{{ $data->farm_data_obat_stok_minimum ?? 0 }}" min="0">
                </div>
            </div>

            <div class="col-12">
                <label class="form-label ent-form-label">Keterangan / Indikasi Singkat</label>
                <textarea name="keterangan" class="form-control ent-form-textarea" rows="2" placeholder="Catatan indikasi, aturan simpan, atau keterangan tambahan obat...">{{ $data->farm_data_obat_keterangan ?? '' }}</textarea>
            </div>
        </form>
    </div>

    <!-- Footer Panel -->
    <div class="card-footer ent-form-footer py-3 px-4 d-flex justify-content-end align-items-center gap-2">
        <button type="button" class="btn btn-sm btn-secondary rounded-3 px-3 py-2 fw-semibold" data-bs-dismiss="modal">
            Batal
        </button>
        <span id="menu-add-data-obat">
            <button type="button" class="btn ent-btn-update btn-sm px-4 py-2" id="button-save-update-data-obat">
                <i class="fas fa-sync-alt me-1"></i> Update Data Obat
            </button>
        </span>
    </div>
</div>

<script>
    $('#input-gambar-obat-update').on('change', function() {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#placeholder-gambar-obat-update').hide();
            $('#preview-gambar-obat-update').attr('src', e.target.result).show();
        };
        reader.readAsDataURL(file);
    });
</script>
