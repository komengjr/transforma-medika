<div class="modal-header modal-ent-header py-3 px-4" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%); color: #ffffff;">
    <div>
        <span class="ent-badge mb-1" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
            <i class="fas fa-user-edit me-1"></i> EDIT DATA PASIEN
        </span>
        <h5 class="modal-title fw-bold text-white mb-0">
            Update Pasien — <span class="font-mono-code text-info">{{ $patient->pid }}</span>
        </h5>
    </div>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
</div>

<form id="form-update-patient" method="POST">
    @csrf
    <input type="hidden" name="pid" value="{{ $patient->pid }}">

    <div class="modal-body p-4">
        <div class="row g-3">
            <div class="col-md-2">
                <label class="form-label fw-bold small">Awalan</label>
                <input type="text" name="awalan" class="form-control" value="{{ $patient->awalan }}" placeholder="Tn / Ny / An">
            </div>
            <div class="col-md-5">
                <label class="form-label fw-bold small">Nama Pasien <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control" value="{{ $patient->nama }}" required>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Akhiran</label>
                <input type="text" name="akhiran" class="form-control" value="{{ $patient->akhiran }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Title</label>
                <input type="text" name="title" class="form-control" value="{{ $patient->title }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Jenis Kelamin <span class="text-danger">*</span></label>
                <select name="jk" class="form-select" required>
                    <option value="L" {{ strtoupper($patient->jk ?? '') === 'L' ? 'selected' : '' }}>Laki - Laki (L)</option>
                    <option value="P" {{ strtoupper($patient->jk ?? '') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Tipe Identitas</label>
                <select name="tipe_id" class="form-select">
                    <option value="">-- Pilih --</option>
                    <option value="KTP" {{ ($patient->tipe_id ?? '') === 'KTP' ? 'selected' : '' }}>KTP</option>
                    <option value="SIM" {{ ($patient->tipe_id ?? '') === 'SIM' ? 'selected' : '' }}>SIM</option>
                    <option value="PASPOR" {{ ($patient->tipe_id ?? '') === 'PASPOR' ? 'selected' : '' }}>PASPOR</option>
                    <option value="KIA" {{ ($patient->tipe_id ?? '') === 'KIA' ? 'selected' : '' }}>KIA</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label fw-bold small">No. Identitas (NIK / SIM)</label>
                <input type="text" name="no_id" class="form-control font-mono-code" value="{{ $patient->no_id }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">Tempat Lahir <span class="text-danger">*</span></label>
                <input type="text" name="tempat_lahir" class="form-control" value="{{ $patient->tempat_lahir }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Tanggal Lahir <span class="text-danger">*</span></label>
                <input type="date" name="tgl_lahir" class="form-control font-mono-code" value="{{ $patient->tgl_lahir }}" required>
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Umur</label>
                <input type="number" name="umur" class="form-control font-mono-code" value="{{ $patient->umur }}">
            </div>
            <div class="col-md-2">
                <label class="form-label fw-bold small">Agama</label>
                <input type="text" name="agama" class="form-control" value="{{ $patient->agama }}">
            </div>

            <div class="col-md-4">
                <label class="form-label fw-bold small">No. Handphone <span class="text-danger">*</span></label>
                <input type="text" name="no_hp" class="form-control font-mono-code" value="{{ $patient->no_hp }}" required>
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Email</label>
                <input type="email" name="email" class="form-control" value="{{ $patient->email }}">
            </div>
            <div class="col-md-4">
                <label class="form-label fw-bold small">Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" value="{{ $patient->pekerjaan }}">
            </div>

            <div class="col-md-3">
                <label class="form-label fw-bold small">Provinsi</label>
                <input type="text" name="provinsi" class="form-control" value="{{ $patient->provinsi }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kota / Kabupaten</label>
                <input type="text" name="kota" class="form-control" value="{{ $patient->kota }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kecamatan</label>
                <input type="text" name="kecamatan" class="form-control" value="{{ $patient->kecamatan }}">
            </div>
            <div class="col-md-3">
                <label class="form-label fw-bold small">Kelurahan</label>
                <input type="text" name="kelurahan" class="form-control" value="{{ $patient->kelurahan }}">
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Alamat Lengkap <span class="text-danger">*</span></label>
                <textarea name="alamat" rows="2" class="form-control" required>{{ $patient->alamat }}</textarea>
            </div>

            <div class="col-12">
                <label class="form-label fw-bold small">Catatan</label>
                <textarea name="catatan" rows="2" class="form-control">{{ $patient->catatan }}</textarea>
            </div>
        </div>
    </div>

    <div class="modal-footer px-4 py-3" style="border-top: 1px solid var(--ent-grid-border);">
        <button type="button" class="btn btn-outline-secondary btn-sm px-3" data-bs-dismiss="modal">
            <i class="fas fa-times me-1"></i> Batal
        </button>
        <button type="submit" class="btn ent-btn ent-btn-primary btn-sm px-4">
            <i class="fas fa-save me-1"></i> Simpan Perubahan
        </button>
    </div>
</form>
