<div class="ent-modal-profil">
    {{-- Header Modal --}}
    <div class="p-4 text-white" style="background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);">
        <div class="d-flex align-items-center gap-3 pe-4">
            <img id="previewFotoPegawai"
                src="{{ $fotoUrl ?? asset('asset/img/team/4.jpg') }}"
                alt="Foto Pegawai"
                class="rounded-circle border border-2 border-white border-opacity-75 shadow-sm"
                style="width: 64px; height: 64px; object-fit: cover; object-position: center top;"
                onerror="this.src='{{ asset('asset/img/team/4.jpg') }}'">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <h5 class="mb-0 fw-bold text-white">Update Data Profil Pegawai</h5>
                    <span class="badge rounded-pill bg-light text-primary ent-mono fs--2">
                        {{ $pegawai->hrm_m_pegawai_code ?? ($pegawaiCode ?? '-') }}
                    </span>
                </div>
                <p class="mb-0 fs--2 text-white-50 mt-1">
                    Perbarui identitas, kontak, penempatan, dan foto profil sesuai master data HRM.
                </p>
            </div>
        </div>
    </div>

    <form id="formUpdateProfilPegawai"
        method="POST"
        action="{{ $updateProfilUrl ?? route('personal_data_save_profil', ['akses' => $akses ?? request()->route('akses'), 'id' => $id ?? request()->route('id')]) }}"
        enctype="multipart/form-data"
        novalidate>
        @csrf
        <input type="hidden" name="id_hrm_m_pegawai" value="{{ $pegawai->id_hrm_m_pegawai ?? '' }}">

        <div class="modal-body p-4 fs--1" style="max-height: 72vh; overflow-y: auto;">
            {{-- 1. Identitas Utama --}}
            <div class="mb-4">
                <div class="fw-bold text-primary text-uppercase fs--2 mb-2 pb-1 border-bottom" style="letter-spacing: 0.05em;">
                    <i class="fas fa-id-badge me-1"></i> Identitas Utama
                </div>
                <div class="row g-3">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Pegawai <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_pegawai_code" class="form-control ent-mono"
                            value="{{ old('hrm_m_pegawai_code', $pegawai->hrm_m_pegawai_code ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">NIP <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_pegawai_nip" class="form-control ent-mono"
                            value="{{ old('hrm_m_pegawai_nip', $pegawai->hrm_m_pegawai_nip ?? '') }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">NIK (KTP) <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_pegawai_nik" class="form-control ent-mono" maxlength="20"
                            value="{{ old('hrm_m_pegawai_nik', $pegawai->hrm_m_pegawai_nik ?? '') }}" required>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_pegawai_name" class="form-control"
                            value="{{ old('hrm_m_pegawai_name', $pegawai->hrm_m_pegawai_name ?? '') }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Jenis Kelamin <span class="text-danger">*</span></label>
                        @php $sexVal = old('hrm_m_pegawai_sex', $pegawai->hrm_m_pegawai_sex ?? ''); @endphp
                        <select name="hrm_m_pegawai_sex" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            <option value="L" {{ in_array($sexVal, ['L', 'Laki-laki', 'Male']) ? 'selected' : '' }}>Laki-laki (L)</option>
                            <option value="P" {{ in_array($sexVal, ['P', 'Perempuan', 'Female']) ? 'selected' : '' }}>Perempuan (P)</option>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Agama <span class="text-danger">*</span></label>
                        @php $agamaVal = old('hrm_m_pegawai_agama', $pegawai->hrm_m_pegawai_agama ?? ''); @endphp
                        <select name="hrm_m_pegawai_agama" class="form-select" required>
                            <option value="">-- Pilih --</option>
                            @foreach(['Islam', 'Kristen Protestan', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $agm)
                            <option value="{{ $agm }}" {{ $agamaVal === $agm ? 'selected' : '' }}>{{ $agm }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tempat Lahir (DOP) <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_master_pegawai_dop" class="form-control"
                            placeholder="Contoh: Pontianak"
                            value="{{ old('hrm_master_pegawai_dop', $pegawai->hrm_master_pegawai_dop ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Tanggal Lahir (DOB) <span class="text-danger">*</span></label>
                        @php
                        $dobRaw = old('hrm_master_pegawai_dob', $pegawai->hrm_master_pegawai_dob ?? '');
                        $dobVal = $dobRaw ? \Illuminate\Support\Carbon::parse($dobRaw)->format('Y-m-d') : '';
                        @endphp
                        <input type="date" name="hrm_master_pegawai_dob" class="form-control ent-mono"
                            value="{{ $dobVal }}" required>
                    </div>
                </div>
            </div>

            {{-- 2. Kontak & Alamat --}}
            <div class="mb-4">
                <div class="fw-bold text-primary text-uppercase fs--2 mb-2 pb-1 border-bottom" style="letter-spacing: 0.05em;">
                    <i class="fas fa-address-book me-1"></i> Kontak &amp; Domisili
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">No. HP / WhatsApp <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_pegawai_hp" class="form-control ent-mono"
                            placeholder="08xxxxxxxxxx"
                            value="{{ old('hrm_m_pegawai_hp', $pegawai->hrm_m_pegawai_hp ?? '') }}" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Email <span class="text-danger">*</span></label>
                        <input type="email" name="hrm_m_pegawai_email" class="form-control"
                            value="{{ old('hrm_m_pegawai_email', $pegawai->hrm_m_pegawai_email ?? '') }}" required>
                    </div>
                    <div class="col-12">
                        <label class="form-label fw-semibold">Alamat Lengkap <span class="text-danger">*</span></label>
                        <textarea name="hrm_m_pegawai_address" rows="2" class="form-control" required>{{ old('hrm_m_pegawai_address', $pegawai->hrm_m_pegawai_address ?? '') }}</textarea>
                    </div>
                </div>
            </div>

            {{-- 3. Kepegawaian & Penempatan --}}
            <div class="mb-4">
                <div class="fw-bold text-primary text-uppercase fs--2 mb-2 pb-1 border-bottom" style="letter-spacing: 0.05em;">
                    <i class="fas fa-building me-1"></i> Kepegawaian &amp; Penempatan
                </div>
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Jabatan <span class="text-danger">*</span></label>
                        @if(isset($positions) && count($positions))
                        <select name="hrm_m_position_code" class="form-select" required>
                            <option value="">-- Pilih Jabatan --</option>
                            @foreach($positions as $pos)
                            @php $posCode = is_object($pos) ? ($pos->hrm_m_position_code ?? $pos->code) : $pos; @endphp
                            @php $posName = is_object($pos) ? ($pos->hrm_master_position_name ?? $pos->name ?? $posCode) : $pos; @endphp
                            <option value="{{ $posCode }}" {{ old('hrm_m_position_code', $pegawai->hrm_m_position_code ?? '') == $posCode ? 'selected' : '' }}>
                                {{ $posName }} ({{ $posCode }})
                            </option>
                            @endforeach
                        </select>
                        @else
                        <input type="text" name="hrm_m_position_code" class="form-control ent-mono"
                            value="{{ old('hrm_m_position_code', $pegawai->hrm_m_position_code ?? '') }}" required>
                        @endif
                    </div>

                    <div class="col-md-6">
                        <label class="form-label fw-semibold">Kode Departemen</label>
                        @if(isset($departemens) && count($departemens))
                        <select name="hrm_departemen_code" class="form-select">
                            <option value="">-- Pilih Departemen --</option>
                            @foreach($departemens as $dept)
                            @php $deptCode = is_object($dept) ? ($dept->hrm_departemen_code ?? $dept->code) : $dept; @endphp
                            @php $deptName = is_object($dept) ? ($dept->hrm_departemen_name ?? $dept->name ?? $deptCode) : $dept; @endphp
                            <option value="{{ $deptCode }}" {{ old('hrm_departemen_code', $pegawai->hrm_departemen_code ?? '') == $deptCode ? 'selected' : '' }}>
                                {{ $deptName }} ({{ $deptCode }})
                            </option>
                            @endforeach
                        </select>
                        @else
                        <input type="text" name="hrm_departemen_code" class="form-control ent-mono" maxlength="50"
                            value="{{ old('hrm_departemen_code', $pegawai->hrm_departemen_code ?? '') }}">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Lokasi Penempatan <span class="text-danger">*</span></label>
                        <input type="text" name="hrm_m_position_loc" class="form-control"
                            value="{{ old('hrm_m_position_loc', $pegawai->hrm_m_position_loc ?? '') }}" required>
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Kode Jam Kerja</label>
                        @if(isset($jamKerjas) && count($jamKerjas))
                        <select name="hrm_m_jam_kerja_code" class="form-select">
                            <option value="">-- Pilih Jam Kerja --</option>
                            @foreach($jamKerjas as $jk)
                            @php $jkCode = is_object($jk) ? ($jk->hrm_m_jam_kerja_code ?? $jk->code) : $jk; @endphp
                            @php $jkName = is_object($jk) ? ($jk->hrm_m_jam_kerja_name ?? $jk->name ?? $jkCode) : $jk; @endphp
                            <option value="{{ $jkCode }}" {{ old('hrm_m_jam_kerja_code', $pegawai->hrm_m_jam_kerja_code ?? '') == $jkCode ? 'selected' : '' }}>
                                {{ $jkName }} ({{ $jkCode }})
                            </option>
                            @endforeach
                        </select>
                        @else
                        <input type="text" name="hrm_m_jam_kerja_code" class="form-control ent-mono" maxlength="50"
                            value="{{ old('hrm_m_jam_kerja_code', $pegawai->hrm_m_jam_kerja_code ?? '') }}">
                        @endif
                    </div>

                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Status Pegawai <span class="text-danger">*</span></label>
                        @php $statusVal = old('hrm_m_pegawai_status', $pegawai->hrm_m_pegawai_status ?? 'Aktif'); @endphp
                        <select name="hrm_m_pegawai_status" class="form-select" required>
                            @foreach(['Aktif', 'Cuti', 'Resign', 'Nonaktif', 'Probation'] as $st)
                            <option value="{{ $st }}" {{ $statusVal === $st ? 'selected' : '' }}>{{ $st }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            {{-- 4. Foto Profil --}}
            <div>
                <div class="fw-bold text-primary text-uppercase fs--2 mb-2 pb-1 border-bottom" style="letter-spacing: 0.05em;">
                    <i class="fas fa-camera me-1"></i> Foto Profil
                </div>
                <div class="row g-3 align-items-center">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Upload Foto Baru</label>
                        <input type="file" name="hrm_m_pegawai_img" id="inputFotoPegawai" class="form-control" accept="image/jpeg,image/png,image/webp">
                        <div class="form-text fs--2">Format JPG, PNG, atau WEBP. Maksimal 2 MB.</div>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Path / Nama File Tersimpan</label>
                        <input type="text" name="hrm_m_pegawai_img_existing" class="form-control ent-mono fs--2" readonly
                            value="{{ $pegawai->hrm_m_pegawai_img ?? '' }}">
                    </div>
                </div>
            </div>
        </div>

        {{-- Footer Modal --}}
        <div class="modal-footer px-4 py-3 border-top">
            <button type="button" class="btn btn-secondary ent-btn" data-bs-dismiss="modal">Batal</button>
            <button type="submit" class="btn btn-primary ent-btn px-4" id="btnSubmitProfilPegawai">
                <i class="fas fa-save me-1"></i> Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    $(document).off('change', '#inputFotoPegawai').on('change', '#inputFotoPegawai', function() {
        const file = this.files && this.files[0];
        if (!file) return;
        const reader = new FileReader();
        reader.onload = function(e) {
            $('#previewFotoPegawai').attr('src', e.target.result);
        };
        reader.readAsDataURL(file);
    });

    $(document).off('submit', '#formUpdateProfilPegawai').on('submit', '#formUpdateProfilPegawai', function(e) {
        e.preventDefault();
        const form = this;
        const formData = new FormData(form);
        const $btn = $('#btnSubmitProfilPegawai');
        const oldHtml = $btn.html();

        $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

        $.ajax({
            url: $(form).attr('action'),
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            headers: {
                'X-CSRF-TOKEN': $('input[name="_token"]', form).val()
            }
        }).done(function(res) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil',
                    text: res.message || 'Data profil pegawai berhasil diperbarui.',
                    timer: 1300,
                    showConfirmButton: false
                }).then(() => location.reload());
            } else {
                location.reload();
            }
        }).fail(function(xhr) {
            let msg = xhr.responseJSON?.message || 'Gagal memperbarui profil pegawai.';
            if (xhr.responseJSON?.errors) {
                const firstErr = Object.values(xhr.responseJSON.errors)[0];
                if (Array.isArray(firstErr) && firstErr.length) msg = firstErr[0];
            }
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: 'error',
                    title: 'Validasi Gagal',
                    text: msg
                });
            } else {
                alert(msg);
            }
        }).always(function() {
            $btn.prop('disabled', false).html(oldHtml);
        });
    });
</script>
