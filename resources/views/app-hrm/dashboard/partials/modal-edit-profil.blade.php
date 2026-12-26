<div class="modal-header" style="background: linear-gradient(135deg, #0f172a 0%, #312e81 100%); color: #fff;">
    <h5 class="modal-title fw-bold mb-0">Edit Profil Singkat Pegawai</h5>
    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
</div>
<form id="formEditProfilPegawai">
    @csrf
    <input type="hidden" name="simpan_profil" value="1">
    <input type="hidden" name="pegawai_code" value="{{ $pegawai->hrm_m_pegawai_code ?? $code }}">
    <div class="modal-body p-4 fs--1">
        <div class="mb-3">
            <label class="form-label fw-bold">No. HP / WhatsApp</label>
            <input type="text" name="no_hp" class="form-control" value="{{ $pegawai->hrm_m_pegawai_phone ?? '' }}">
        </div>
        <div class="mb-3">
            <label class="form-label fw-bold">Alamat / Domisili</label>
            <input type="text" name="alamat" class="form-control" value="{{ $pegawai->hrm_m_pegawai_address ?? '' }}">
        </div>
        <div class="mb-0">
            <label class="form-label fw-bold">Deskripsi Singkat</label>
            <textarea name="deskripsi" rows="4" class="form-control">{{ $pegawai->hrm_m_pegawai_desc ?? '' }}</textarea>
        </div>
    </div>
    <div class="modal-footer">
        <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
        <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
    </div>
</form>
