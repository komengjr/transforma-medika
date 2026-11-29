<div class="modal-header modal-ent-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
    <div>
        <span class="ent-badge mb-1" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
            <i class="fas fa-user-plus me-1"></i> TAMBAH DATA PASIEN
        </span>
        <h5 class="modal-title fw-bold text-white mb-0">
            Registrasi Pasien Baru (<span class="font-mono-code text-info">medical_patient</span>)
        </h5>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="form-add-patient" method="POST">
    @csrf
    <div class="modal-body p-4">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label fw-bold small">PID <span class="text-danger">*</span></label>
                <input type="text" name="pid" class="form-control font-mono-code" placeholder="Contoh: P-1002" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Awalan</label>
                <input type="text" name="awalan" class="form-control" placeholder="Tn / Ny / An">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Nama Pasien <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Akhiran / Title</label>
                <div class="input-group g-2">
                    <input type="text" name="akhiran" class="form-control" placeholder="Akhiran">
                    <input type="text" name="title" class="form-control" placeholder="Title">
                </div>
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jk" class="form-select" required>
                    <option value="L">Laki - Laki (L)</option>
                    <option value="P">Perempuan (P)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Tipe Identitas</label>
                <select name="tipe_id" class="form-select">
                    <option value="">-- Pilih --</option>
                    <option value="KTP">KTP</option>
                    <option value="SIM">SIM</option>
                    <option value="PASPOR">PASPOR</option>
                    <option value="KIA">KIA</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">No. Identitas (NIK / SIM)</label>
                <input type="text" name="no_id" class="form-control font-mono-code">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tgl_lahir" class="form-control font-mono-code" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Umur</label>
                <input type="number" name="umur" class="form-control font-mono-code">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Agama</label>
                <input type="text" name="agama" class="form-control">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">No. Handphone <span class="text-danger">*</span></label>
                <input type="text" name="no_hp" class="form-control font-mono-code" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Email</label>
                <input type="email" name="email" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Provinsi</label>
                <input type="text" name="provinsi" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kota / Kabupaten</label>
                <input type="text" name="kota" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kelurahan</label>
                <input type="text" name="kelurahan" class="form-control">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="alamat" rows="2" class="form-control" required></textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Catatan</label>
                <textarea name="catatan" rows="2" class="form-control"></textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--ent-grid-border);">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i> Batal
        </button>
        <button type="submit" class="btn ent-btn ent-btn-primary btn-sm px-4">
            <i class="fas fa-save me-1"></i> Simpan Pasien
        </button>
    </div>
</form>
