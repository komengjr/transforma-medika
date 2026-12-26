@php
$icd9List = collect($icd9Preset ?? []);
$defaultIcd9 = $icd9List->first();
@endphp

<style>
    .verif-detail-surface {
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
        color: var(--bs-body-color);
    }

    .verif-avatar-ring {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        padding: 3px;
        background: linear-gradient(135deg, rgba(79, 70, 229, 0.25), rgba(14, 165, 233, 0.25));
        border: 1px solid var(--ent-grid-border);
        box-shadow: 0 6px 16px rgba(15, 23, 42, 0.08);
        overflow: hidden;
    }

    .verif-info-tile {
        border: 1px solid var(--ent-grid-border);
        border-radius: 11px;
        padding: 9px 10px;
        background-color: rgba(79, 70, 229, 0.04);
        height: 100%;
    }

    .verif-info-icon {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: rgba(79, 70, 229, 0.12);
        color: var(--ent-indigo);
        border: 1px solid var(--ent-grid-border);
        flex-shrink: 0;
        font-size: 0.78rem;
    }

    [data-bs-theme="dark"] .verif-info-icon,
    .dark .verif-info-icon {
        color: #a5b4fc;
    }

    .verif-btn-preview {
        background-color: rgba(225, 29, 72, 0.12);
        border: 1px solid rgba(225, 29, 72, 0.35);
        color: #e11d48;
    }

    .verif-btn-preview:hover {
        background-color: #e11d48;
        border-color: #e11d48;
        color: #ffffff;
    }

    .verif-btn-incomplete {
        background-color: rgba(225, 29, 72, 0.14) !important;
        border: 1px solid rgba(225, 29, 72, 0.4) !important;
        color: #e11d48 !important;
        opacity: 0.9;
    }

    .verif-btn-ready {
        background: linear-gradient(135deg, #059669 0%, #047857 100%) !important;
        border: none !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25) !important;
    }

    .verif-group-main td {
        background-color: rgba(79, 70, 229, 0.14) !important;
        color: var(--bs-body-color) !important;
        font-weight: 700 !important;
        font-size: 0.78rem !important;
    }

    .verif-group-sub td {
        background-color: rgba(79, 70, 229, 0.05) !important;
        color: var(--bs-body-color) !important;
        font-weight: 700 !important;
        font-size: 0.76rem !important;
    }

    .verif-table .form-control,
    .verif-table .form-select {
        min-height: 30px !important;
        height: 30px !important;
        padding-top: 3px !important;
        padding-bottom: 3px !important;
        padding-left: 7px !important;
        padding-right: 7px !important;
        font-size: 0.75rem !important;
        border-radius: 8px !important;
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    .verif-table .input-group .form-control {
        border-radius: 8px 0 0 8px !important;
        font-family: 'JetBrains Mono', monospace !important;
    }

    .verif-unit-addon {
        background-color: rgba(79, 70, 229, 0.08) !important;
        border: 1px solid var(--ent-grid-border) !important;
        border-left: none !important;
        border-radius: 0 8px 8px 0 !important;
        color: var(--bs-body-color) !important;
        font-size: 0.68rem !important;
        font-weight: 700 !important;
        font-family: 'JetBrains Mono', monospace;
    }

    .verif-pdf-frame {
        width: 100%;
        height: 450px;
        border: 1px solid var(--ent-grid-border);
        border-radius: 12px;
        background-color: var(--bs-body-bg, var(--ent-solid-bg));
    }

    .satusehat-panel {
        border: 1px solid rgba(2, 132, 199, 0.35);
        background-color: rgba(2, 132, 199, 0.05);
        border-radius: 12px;
    }
</style>

<div class="modal-body p-0 verif-detail-surface">
    <div class="ent-modal-header py-3 px-4 pe-5 d-flex justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <div class="ent-glass-pill d-flex align-items-center justify-content-center flex-shrink-0" style="width: 46px; height: 46px;">
                <i class="fas fa-microscope text-info fs-5"></i>
            </div>
            <div>
                <h5 class="mb-0 text-white fw-bold" id="staticBackdropLabel">Verifikasi &amp; Pengisian Hasil Lab (SATUSEHAT)</h5>
                <p class="small mb-0" style="color: #cbd5e1;">Lengkapi hasil parameter, kode ICD-9-CM tindakan &amp; LOINC sebelum verifikasi</p>
            </div>
        </div>
    </div>

    <div class="p-3 p-md-4">
        <form id="form-verifikasi-lab-satusehat" method="POST">
            @csrf
            <input type="hidden" name="code" value="{{ $code }}">
            <input type="hidden" name="reg" value="{{ $reg }}">

            <div class="row g-3 g-md-4" id="menu-verifikasi-hasil">
                <!-- Sidebar: Profil & Informasi Pasien -->
                <div class="col-lg-4">
                    <div class="card ent-card h-100">
                        <div class="ent-card-header py-3 px-3">
                            <div class="d-flex justify-content-between align-items-center gap-2">
                                <div>
                                    <span class="ent-field-label mb-1">
                                        <i class="fas fa-hashtag me-1 text-primary"></i>No. Registrasi
                                    </span>
                                    <span class="code-chip" style="font-size: 0.82rem;">{{ $reg }}</span>
                                </div>
                                <div class="text-end">
                                    <span class="ent-badge" style="background: rgba(2, 132, 199, 0.14); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.35);">
                                        <i class="fas fa-hospital-user me-1"></i>SATUSEHAT
                                    </span>
                                </div>
                            </div>
                        </div>

                        <div class="card-body p-3 ent-table-surface">
                            <div class="text-center mb-3 pt-1">
                                <div class="verif-avatar-ring mx-auto mb-3">
                                    <img src="{{ asset('img/pasien.png') }}" class="rounded-circle w-100 h-100 object-fit-cover" alt="Foto Pasien">
                                </div>

                                <h6 class="mb-1 fw-bold text-uppercase">{{ $data->master_patient_name ?? '-' }}</h6>
                                <div class="d-flex align-items-center justify-content-center gap-1">
                                    <span class="code-chip">
                                        <i class="fas fa-id-badge me-1"></i>RM: {{ $data->master_patient_code ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <div class="d-flex align-items-center my-3">
                                <div class="flex-grow-1" style="border-top: 1px solid var(--ent-grid-border);"></div>
                                <span class="mx-2 text-uppercase fw-bold opacity-75" style="font-size: 0.65rem; letter-spacing: 0.04em;">Informasi Personal</span>
                                <div class="flex-grow-1" style="border-top: 1px solid var(--ent-grid-border);"></div>
                            </div>

                            <div class="row g-2">
                                <div class="col-6">
                                    <div class="verif-info-tile d-flex align-items-center gap-2">
                                        <div class="verif-info-icon">
                                            <i class="fas fa-birthday-cake"></i>
                                        </div>
                                        <div class="overflow-hidden">
                                            <span class="ent-field-label mb-0" style="font-size: 0.6rem;">Tgl Lahir</span>
                                            <div class="fw-bold small" style="font-family: 'JetBrains Mono', monospace; font-size: 0.74rem;">
                                                {{ !empty($data->master_patient_tgl_lahir) ? date('d/m/Y', strtotime($data->master_patient_tgl_lahir)) : '-' }}
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-6">
                                    <div class="verif-info-tile d-flex align-items-center gap-2">
                                        <div class="verif-info-icon">
                                            <i class="fas fa-venus-mars"></i>
                                        </div>
                                        <div class="overflow-hidden">
                                            <span class="ent-field-label mb-0" style="font-size: 0.6rem;">Gender</span>
                                            <div class="fw-bold small" style="font-size: 0.74rem;">
                                                @if(strtolower($data->master_patient_jk ?? '') == 'l' || strtolower($data->master_patient_jk ?? '') == 'laki-laki')
                                                Laki-laki
                                                @elseif(strtolower($data->master_patient_jk ?? '') == 'p' || strtolower($data->master_patient_jk ?? '') == 'perempuan')
                                                Perempuan
                                                @else
                                                {{ $data->master_patient_jk ?? '-' }}
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="verif-info-tile d-flex align-items-center gap-2">
                                        <div class="verif-info-icon">
                                            <i class="fas fa-map-marker-alt"></i>
                                        </div>
                                        <div class="overflow-hidden">
                                            <span class="ent-field-label mb-0" style="font-size: 0.6rem;">Tempat Lahir</span>
                                            <div class="fw-bold small text-truncate">{{ $data->master_patient_tempat_lahir ?? '-' }}</div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-12 mt-3">
                                    <button type="button" class="btn ent-btn verif-btn-preview btn-sm w-100 py-2" id="button-verifikasi-preview-report"
                                        data-code="{{ $code }}" data-reg="{{ $reg }}">
                                        <i class="fas fa-file-pdf me-1"></i> Preview Report
                                    </button>
                                    <hr class="my-3" style="border-color: var(--ent-grid-border); opacity: 1;">
                                    <div id="view-map"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Main Content: Tindakan SATUSEHAT & Hasil Laboratorium -->
                <div class="col-lg-8">
                    <div class="card ent-card h-100">
                        <div class="ent-card-header py-3 px-3 d-flex flex-wrap justify-content-between align-items-center gap-2">
                            <h6 class="mb-0 fw-bold d-flex align-items-center gap-2">
                                <i class="fas fa-flask text-primary"></i>
                                <span>Pengisian Tindakan &amp; Hasil Laboratorium</span>
                            </h6>
                            <div class="d-flex flex-wrap align-items-center gap-2">
                                <span id="text-status-verifikasi" class="small fw-semibold"></span>

                                <button type="button" class="btn ent-btn btn-sm px-3 py-1" id="button-simpan-hasil-lab"
                                    style="background: rgba(2, 132, 199, 0.14); color: #0284c7; border: 1px solid rgba(2, 132, 199, 0.35);">
                                    <i class="fas fa-save me-1"></i> Simpan Hasil &amp; SATUSEHAT
                                </button>

                                <button type="button" class="btn ent-btn verif-btn-incomplete btn-sm px-3 py-1" id="button-verifikasi-hasil-lab"
                                    data-code="{{ $code }}" data-reg="{{ $reg }}" disabled>
                                    <i class="fas fa-exclamation-circle me-1" id="icon-button-verifikasi"></i>
                                    <span id="label-button-verifikasi">Hasil Belum Lengkap</span>
                                </button>
                            </div>
                        </div>

                        <div class="card-body p-3 ent-table-surface">
                            @foreach ($pemeriksaan as $pem)
                            @php
                            $curIcd9Code = !empty($pem->icd9_code) ? $pem->icd9_code : ($defaultIcd9->code ?? '90.59');
                            $curIcd9Display = !empty($pem->icd9_display) ? $pem->icd9_display : ($defaultIcd9->display ?? 'Other microscopic examination of blood');
                            $matchedIcd9 = $icd9List->firstWhere('code', $curIcd9Code);
                            @endphp

                            <!-- Panel Tindakan / Prosedur SATUSEHAT per Pemeriksaan -->
                            <div class="satusehat-panel p-2 mb-3">
                                <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-2">
                                    <div class="fw-bold small">
                                        <i class="fas fa-vial text-primary me-1"></i> {{ strtoupper($pem->t_pemeriksaan_list_name) }}
                                    </div>
                                    <span class="ent-badge" style="background: rgba(2, 132, 199, 0.16); color: #0369a1; border: 1px solid rgba(2, 132, 199, 0.35);">
                                        <i class="fas fa-link me-1"></i> SATUSEHAT Procedure / DiagnosticReport
                                    </span>
                                </div>

                                <div class="row g-2">
                                    <div class="col-md-6">
                                        <label class="ent-field-label mb-1">Preset Tindakan ICD-9-CM (medical_master_icd9)</label>
                                        <select class="form-select form-select-sm js-icd9-preset"
                                            data-code-target="#icd9-code-{{ $pem->detail_id }}-{{ $pem->t_pemeriksaan_list_code }}"
                                            data-disp-target="#icd9-disp-{{ $pem->detail_id }}-{{ $pem->t_pemeriksaan_list_code }}">
                                            @foreach($icd9List as $opt9)
                                            <option value="{{ $opt9->code }}" data-display="{{ $opt9->display }}" {{ $curIcd9Code === $opt9->code ? 'selected' : '' }}>
                                                {{ $opt9->code }} — {{ $opt9->display }}{{ !empty($opt9->display_id) ? ' (' . $opt9->display_id . ')' : '' }}
                                            </option>
                                            @endforeach
                                            @if(!$matchedIcd9 && !empty($curIcd9Code))
                                            <option value="{{ $curIcd9Code }}" data-display="{{ $curIcd9Display }}" selected>
                                                {{ $curIcd9Code }} — {{ $curIcd9Display }}
                                            </option>
                                            @endif
                                        </select>
                                    </div>
                                    <div class="col-md-2">
                                        <label class="ent-field-label mb-1">Kode ICD-9</label>
                                        <input type="text"
                                            id="icd9-code-{{ $pem->detail_id }}-{{ $pem->t_pemeriksaan_list_code }}"
                                            name="satusehat[{{ $pem->detail_id }}][icd9_code]"
                                            class="form-control form-control-sm"
                                            style="font-family: 'JetBrains Mono', monospace;"
                                            value="{{ $curIcd9Code }}"
                                            placeholder="90.59">
                                    </div>
                                    <div class="col-md-4">
                                        <label class="ent-field-label mb-1">Deskripsi Prosedur SATUSEHAT</label>
                                        <input type="text"
                                            id="icd9-disp-{{ $pem->detail_id }}-{{ $pem->t_pemeriksaan_list_code }}"
                                            name="satusehat[{{ $pem->detail_id }}][icd9_display]"
                                            class="form-control form-control-sm"
                                            value="{{ $curIcd9Display }}"
                                            placeholder="Deskripsi tindakan/prosedur">
                                    </div>
                                </div>
                            </div>

                            <!-- Tabel Parameter Hasil & LOINC / Flag -->
                            <div class="table-responsive mb-3">
                                <table class="table table-custom verif-table align-middle mb-0" style="width: 100%;">
                                    <thead>
                                        <tr>
                                            <th style="width: 24%;" class="text-start">Parameter</th>
                                            <th style="width: 18%;" class="text-start">Hasil</th>
                                            <th style="width: 13%;" class="text-center">Flag / Interp.</th>
                                            <th style="width: 14%;" class="text-center">Nilai Rujukan</th>
                                            <th style="width: 15%;" class="text-center">Kode LOINC</th>
                                            <th style="width: 16%;" class="text-start">Catatan</th>
                                        </tr>
                                    </thead>
                                    <tbody class="ent-table-surface">
                                        @php
                                        $parameters = DB::table('medical_master_parameter')
                                        ->where('master_pemeriksaan_id', $pem->t_pemeriksaan_list_code)
                                        ->whereNull('parent_id')
                                        ->orderBy('urutan', 'ASC')
                                        ->get();
                                        @endphp

                                        @foreach ($parameters as $param)
                                        @if($param->is_group == 1)
                                        <tr class="verif-group-sub">
                                            <td colspan="6" class="fw-bold ps-3 py-2">
                                                <i class="fas fa-folder text-warning me-2"></i>{{ $param->nama_parameter }}
                                            </td>
                                        </tr>

                                        @php
                                        $subParams = DB::table('medical_master_parameter')
                                        ->where('parent_id', $param->id)
                                        ->orderBy('urutan', 'ASC')
                                        ->get();
                                        @endphp

                                        @foreach($subParams as $sub)
                                        @php
                                        $nilai = DB::table('medical_transaksi_hasil')
                                        ->where('detail_id', $pem->detail_id)
                                        ->where('parameter_id', $sub->id)
                                        ->first();
                                        $curFlag = strtoupper($nilai->flag ?? '');
                                        @endphp
                                        <tr>
                                            <td class="ps-3">
                                                <span class="opacity-60 me-1 fw-bold">↳</span>
                                                <span class="fw-semibold">{{ $sub->nama_parameter }}</span>
                                            </td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control text-end fw-bold text-primary js-hasil-input"
                                                        name="hasil[{{ $pem->detail_id }}][{{ $sub->id }}][nilai]"
                                                        value="{{ $nilai ? $nilai->hasil : '' }}"
                                                        placeholder="Isi hasil">
                                                    @if(!empty($sub->satuan))
                                                    <span class="input-group-text verif-unit-addon px-2">
                                                        {{ $sub->satuan }}
                                                    </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <select class="form-select form-select-sm" name="hasil[{{ $pem->detail_id }}][{{ $sub->id }}][flag]">
                                                    <option value="" {{ $curFlag === '' ? 'selected' : '' }}>-</option>
                                                    <option value="N" {{ $curFlag === 'N' ? 'selected' : '' }}>N (Normal)</option>
                                                    <option value="L" {{ $curFlag === 'L' ? 'selected' : '' }}>L (Low)</option>
                                                    <option value="H" {{ $curFlag === 'H' ? 'selected' : '' }}>H (High)</option>
                                                    <option value="LL" {{ $curFlag === 'LL' ? 'selected' : '' }}>LL (Crit. Low)</option>
                                                    <option value="HH" {{ $curFlag === 'HH' ? 'selected' : '' }}>HH (Crit. High)</option>
                                                </select>
                                            </td>
                                            <td class="text-center fw-semibold" style="font-family: 'JetBrains Mono', monospace; font-size: 0.72rem;">
                                                {{ $sub->nilai_normal ?? '-' }}
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    style="font-family: 'JetBrains Mono', monospace;"
                                                    name="hasil[{{ $pem->detail_id }}][{{ $sub->id }}][loinc_code]"
                                                    value="{{ $nilai->loinc_code ?? ($sub->loinc_code ?? '') }}"
                                                    placeholder="cth: 718-7">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="hasil[{{ $pem->detail_id }}][{{ $sub->id }}][catatan]"
                                                    value="{{ $nilai ? $nilai->catatan : '' }}"
                                                    placeholder="Catatan">
                                            </td>
                                        </tr>
                                        @endforeach
                                        @else
                                        @php
                                        $nilai = DB::table('medical_transaksi_hasil')
                                        ->where('detail_id', $pem->detail_id)
                                        ->where('parameter_id', $param->id)
                                        ->first();
                                        $curFlag = strtoupper($nilai->flag ?? '');
                                        @endphp
                                        <tr>
                                            <td class="ps-2 fw-semibold">{{ $param->nama_parameter }}</td>
                                            <td>
                                                <div class="input-group input-group-sm">
                                                    <input type="text" class="form-control text-end fw-bold text-primary js-hasil-input"
                                                        name="hasil[{{ $pem->detail_id }}][{{ $param->id }}][nilai]"
                                                        value="{{ $nilai ? $nilai->hasil : '' }}"
                                                        placeholder="Isi hasil">
                                                    @if(!empty($param->satuan))
                                                    <span class="input-group-text verif-unit-addon px-2">
                                                        {{ $param->satuan }}
                                                    </span>
                                                    @endif
                                                </div>
                                            </td>
                                            <td class="text-center">
                                                <select class="form-select form-select-sm" name="hasil[{{ $pem->detail_id }}][{{ $param->id }}][flag]">
                                                    <option value="" {{ $curFlag === '' ? 'selected' : '' }}>-</option>
                                                    <option value="N" {{ $curFlag === 'N' ? 'selected' : '' }}>N (Normal)</option>
                                                    <option value="L" {{ $curFlag === 'L' ? 'selected' : '' }}>L (Low)</option>
                                                    <option value="H" {{ $curFlag === 'H' ? 'selected' : '' }}>H (High)</option>
                                                    <option value="LL" {{ $curFlag === 'LL' ? 'selected' : '' }}>LL (Crit. Low)</option>
                                                    <option value="HH" {{ $curFlag === 'HH' ? 'selected' : '' }}>HH (Crit. High)</option>
                                                </select>
                                            </td>
                                            <td class="text-center fw-semibold" style="font-family: 'JetBrains Mono', monospace; font-size: 0.72rem;">
                                                {{ $param->nilai_normal ?? '-' }}
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    style="font-family: 'JetBrains Mono', monospace;"
                                                    name="hasil[{{ $pem->detail_id }}][{{ $param->id }}][loinc_code]"
                                                    value="{{ $nilai->loinc_code ?? ($param->loinc_code ?? '') }}"
                                                    placeholder="cth: 718-7">
                                            </td>
                                            <td>
                                                <input type="text" class="form-control form-control-sm"
                                                    name="hasil[{{ $pem->detail_id }}][{{ $param->id }}][catatan]"
                                                    value="{{ $nilai ? $nilai->catatan : '' }}"
                                                    placeholder="Catatan">
                                            </td>
                                        </tr>
                                        @endif
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            @endforeach
                        </div>

                        <div class="card-footer py-3 px-3 d-flex justify-content-between align-items-center ent-table-surface" style="border-top: 1px solid var(--ent-grid-border);">
                            <button type="button" class="btn ent-btn ent-btn-reset btn-sm px-3" data-bs-dismiss="modal">
                                <i class="fas fa-times me-1"></i> Tutup Form
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    $(document).ready(function() {
        function checkFormCompleteness() {
            let emptyCount = 0;

            $('.js-hasil-input').each(function() {
                if ($(this).val().trim() === '') {
                    emptyCount++;
                }
            });

            const $btn = $('#button-verifikasi-hasil-lab');
            const $label = $('#label-button-verifikasi');
            const $icon = $('#icon-button-verifikasi');
            const $statusText = $('#text-status-verifikasi');

            if (emptyCount > 0) {
                $btn.removeClass('verif-btn-ready').addClass('verif-btn-incomplete').prop('disabled', true);
                $icon.attr('class', 'fas fa-exclamation-circle me-1');
                $label.text(`Hasil Belum Lengkap (${emptyCount} Kosong)`);
                $statusText.html(`<span class="text-danger"><i class="fas fa-info-circle me-1"></i> Ada ${emptyCount} parameter belum diisi</span>`);
            } else {
                $btn.removeClass('verif-btn-incomplete').addClass('verif-btn-ready').prop('disabled', false);
                $icon.attr('class', 'fas fa-check-circle me-1');
                $label.text('Verifikasi Hasil Sekarang');
                $statusText.html('<span class="text-success fw-bold"><i class="fas fa-check me-1"></i> Semua hasil siap diverifikasi</span>');
            }
        }

        checkFormCompleteness();

        $(document).off('input.labVerif change.labVerif', '.js-hasil-input')
            .on('input.labVerif change.labVerif', '.js-hasil-input', function() {
                checkFormCompleteness();
            });

        $(document).off('change.labSatusehat', '.js-icd9-preset')
            .on('change.labSatusehat', '.js-icd9-preset', function() {
                const $sel = $(this);
                const codeVal = ($sel.val() || '').trim();
                const dispVal = ($sel.find('option:selected').data('display') || '').trim();
                const codeTarget = $sel.data('code-target');
                const dispTarget = $sel.data('disp-target');
                if (codeTarget) $(codeTarget).val(codeVal);
                if (dispTarget) $(dispTarget).val(dispVal);
            });

        // Simpan hasil & data tindakan SATUSEHAT
        $('#button-simpan-hasil-lab').off('click').on('click', function(e) {
            e.preventDefault();
            const $form = $('#form-verifikasi-lab-satusehat');
            const $btn = $(this);
            const origHtml = $btn.html();

            $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan...');

            $.ajax({
                url: "{{ route('simpan_hasil_dan_satusehat_lab') }}",
                type: "POST",
                dataType: "json",
                data: $form.serialize(),
                success: function(res) {
                    Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: res.message || 'Hasil & data SATUSEHAT tersimpan',
                        showConfirmButton: false,
                        timer: 1800
                    });
                    checkFormCompleteness();
                },
                error: function(xhr) {
                    const msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                        xhr.responseJSON.message :
                        'Gagal menyimpan hasil dan data SATUSEHAT.';
                    Swal.fire("Gagal", msg, "error");
                },
                complete: function() {
                    $btn.prop('disabled', false).html(origHtml);
                }
            });
        });

        // Verifikasi Final (simpan dulu hasil & SATUSEHAT, lalu generate PDF terenkripsi)
        $('#button-verifikasi-hasil-lab').off('click').on('click', function(e) {
            e.preventDefault();
            const $form = $('#form-verifikasi-lab-satusehat');
            const code = $(this).data("code");
            const reg = $(this).data("reg");
            const $btn = $(this);

            Swal.fire({
                title: "Konfirmasi Verifikasi?",
                text: "Hasil & kode tindakan SATUSEHAT akan disimpan, status menjadi TERVERIFIKASI, dan PDF terenkripsi akan dibuat.",
                icon: "warning",
                showCancelButton: true,
                confirmButtonColor: "#059669",
                cancelButtonColor: "#e11d48",
                confirmButtonText: "Ya, Verifikasi!",
                cancelButtonText: "Batal",
                reverseButtons: true
            }).then((result) => {
                if (result.isConfirmed) {
                    $btn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span> Menyimpan &amp; Verifikasi...');

                    $.ajax({
                        url: "{{ route('simpan_hasil_dan_satusehat_lab') }}",
                        type: "POST",
                        dataType: "json",
                        data: $form.serialize()
                    }).done(function() {
                        $.ajax({
                            url: "{{ route('verifikasi_laboratorium_verifikasi_data') }}",
                            type: "POST",
                            cache: false,
                            data: {
                                "_token": "{{ csrf_token() }}",
                                "code": code,
                                "reg": reg,
                            },
                            success: function() {
                                Swal.fire({
                                    title: "Terverifikasi!",
                                    text: "Hasil laboratorium berhasil diverifikasi, data SATUSEHAT tersimpan, dan PDF telah dibuat.",
                                    icon: "success",
                                    timer: 2000,
                                    showConfirmButton: false
                                }).then(() => {
                                    const modalLabFullEl = document.getElementById('modal-lab-full');
                                    if (modalLabFullEl && window.bootstrap) {
                                        const inst = bootstrap.Modal.getInstance(modalLabFullEl);
                                        if (inst) inst.hide();
                                    }
                                    location.reload();
                                });
                            },
                            error: function() {
                                Swal.fire("Gagal!", "Terjadi kesalahan saat memverifikasi atau membuat PDF.", "error");
                                $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Verifikasi Hasil Sekarang');
                            }
                        });
                    }).fail(function(xhr) {
                        const msg = (xhr.responseJSON && xhr.responseJSON.message) ?
                            xhr.responseJSON.message :
                            'Gagal menyimpan hasil sebelum verifikasi.';
                        Swal.fire("Gagal!", msg, "error");
                        $btn.prop('disabled', false).html('<i class="fas fa-check-circle me-1"></i> Verifikasi Hasil Sekarang');
                    });
                }
            });
        });

        // Preview Dokumen
        $('#button-verifikasi-preview-report').off('click').on('click', function(e) {
            e.preventDefault();
            var code = $(this).data("code");
            var reg = $(this).data("reg");

            $('#view-map').html(`
                <div class="text-center py-4">
                    <div class="spinner-border text-primary" role="status"></div>
                    <p class="opacity-75 fw-semibold small mt-2 mb-0">Menyiapkan pratinjau dokumen...</p>
                </div>
            `);

            $.ajax({
                url: "{{ route('verifikasi_laboratorium_preview_report') }}",
                type: "POST",
                cache: false,
                data: {
                    "_token": "{{ csrf_token() }}",
                    "code": code,
                    "reg": reg,
                },
                success: function(data) {
                    $('#view-map').html('<iframe src="data:application/pdf;base64, ' + data + '" class="verif-pdf-frame" frameborder="0"></iframe>');
                },
                error: function() {
                    $('#view-map').html('<div class="alert alert-danger m-0 rounded-3 small fw-semibold"><i class="fas fa-exclamation-triangle me-1"></i>Gagal memuat pratinjau laporan.</div>');
                }
            });
        });
    });
</script>
