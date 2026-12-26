<style>
    .ent-modal-wrap {
        --ent-indigo: #4f46e5;
        --ent-indigo-dark: #4338ca;
        --ent-indigo-soft: rgba(79, 70, 229, 0.12);
        --ent-grid-border: rgba(99, 102, 241, 0.28);
        --ent-emerald: #059669;
        --ent-sky: #0284c7;
        --ent-amber: #d97706;
        --ent-rose: #e11d48;
        --tooth-red: #ef4444;
        --tooth-blue: #3b82f6;
        --tooth-dark: #1e293b;
        --tooth-gray: #64748b;
        font-family: 'Plus Jakarta Sans', sans-serif;
        color: var(--bs-body-color);
        background-color: var(--bs-body-bg);
        border: 1px solid var(--ent-grid-border) !important;
        border-radius: 16px;
        overflow: visible !important;
    }

    .ent-modal-wrap .ent-section-card {
        border: 1px solid var(--ent-grid-border);
        border-radius: 16px;
        box-shadow: 0 4px 20px -2px rgba(15, 23, 42, 0.08);
        background-color: var(--bs-body-bg);
        margin-bottom: 1.25rem;
        overflow: hidden;
    }

    .ent-modal-wrap .ent-section-card.icd10-card-visible {
        overflow: visible !important;
    }

    .ent-modal-wrap .ent-banner-top {
        background: linear-gradient(135deg, #0f172a 0%, #1e1b4b 55%, #312e81 100%);
        border-bottom: 1px solid rgba(99, 102, 241, 0.35);
        color: #ffffff;
        position: relative;
        overflow: hidden;
        border-radius: 16px 16px 0 0;
    }

    .ent-modal-wrap .ent-glass-pill {
        background: rgba(255, 255, 255, 0.09);
        backdrop-filter: blur(8px);
        border: 1px solid rgba(255, 255, 255, 0.16);
        border-radius: 12px;
        color: #ffffff;
    }

    .ent-modal-wrap .form-header-ent {
        background-color: rgba(79, 70, 229, 0.09);
        color: var(--bs-body-color);
        padding: 13px 18px;
        font-weight: 700;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.04em;
        border-bottom: 1px solid var(--ent-grid-border);
    }

    .ent-modal-wrap .form-label-ent {
        font-size: 0.68rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.03em;
        color: var(--bs-secondary-color, #64748b);
        margin-bottom: 5px;
        display: block;
    }

    .ent-modal-wrap .form-control,
    .ent-modal-wrap .form-select {
        border: 1px solid var(--ent-grid-border) !important;
        background-color: var(--bs-body-bg) !important;
        font-weight: 600;
        font-size: 0.82rem;
        color: var(--bs-body-color) !important;
        border-radius: 10px !important;
        padding: 8px 12px;
        transition: all 0.2s ease;
    }

    .ent-modal-wrap input.form-control,
    .ent-modal-wrap select.form-select {
        height: 42px;
    }

    .ent-modal-wrap .form-control:focus,
    .ent-modal-wrap .form-select:focus,
    .ent-modal-wrap textarea:focus {
        box-shadow: 0 0 0 3.5px rgba(79, 70, 229, 0.15) !important;
        border-color: var(--ent-indigo) !important;
        outline: none;
    }

    .ent-modal-wrap .btn-ent {
        font-weight: 600 !important;
        border-radius: 10px;
        transition: all 0.18s ease;
        letter-spacing: 0.01em;
        font-size: 0.82rem;
    }

    .ent-modal-wrap .btn-ent:hover {
        transform: translateY(-1px);
    }

    .ent-modal-wrap .btn-ent-success {
        background: linear-gradient(135deg, #059669 0%, #047857 100%);
        border: none;
        color: #ffffff;
        box-shadow: 0 4px 12px rgba(5, 150, 105, 0.25);
    }

    .ent-modal-wrap .btn-ent-success:hover {
        box-shadow: 0 6px 16px rgba(5, 150, 105, 0.35);
        color: #ffffff;
    }

    .ent-modal-wrap .btn-ent-outline {
        border: 1px solid var(--ent-grid-border);
        color: var(--bs-body-color);
    }

    .ent-modal-wrap .btn-ent-outline:hover {
        background-color: rgba(79, 70, 229, 0.08);
        border-color: var(--ent-indigo);
        color: var(--bs-body-color);
    }

    .ent-modal-wrap .table-ent {
        width: 100% !important;
        border-collapse: collapse !important;
        margin-bottom: 0 !important;
    }

    .ent-modal-wrap .table-ent thead th {
        background-color: rgba(79, 70, 229, 0.09) !important;
        color: var(--bs-body-color) !important;
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        border: 1px solid var(--ent-grid-border) !important;
        border-bottom: 2px solid rgba(79, 70, 229, 0.45) !important;
        padding: 12px 12px;
        letter-spacing: 0.04em;
    }

    .ent-modal-wrap .table-ent thead th:first-child {
        border-left: none !important;
    }

    .ent-modal-wrap .table-ent thead th:last-child {
        border-right: none !important;
    }

    .ent-modal-wrap .table-ent tbody tr {
        transition: background-color 0.15s ease;
    }

    .ent-modal-wrap .table-ent tbody tr:hover td {
        background-color: rgba(79, 70, 229, 0.07) !important;
    }

    .ent-modal-wrap .table-ent tbody td {
        border: 1px solid var(--ent-grid-border) !important;
        font-weight: 500;
        color: var(--bs-body-color) !important;
        padding: 11px 12px;
        vertical-align: middle;
        font-size: 0.83rem;
    }

    .ent-modal-wrap .table-ent tbody td:first-child {
        border-left: none !important;
    }

    .ent-modal-wrap .table-ent tbody td:last-child {
        border-right: none !important;
    }

    .odontogram-container {
        display: flex;
        flex-direction: column;
        gap: 14px;
        align-items: center;
        background-color: rgba(79, 70, 229, 0.04);
        padding: 20px;
        border: 1px solid var(--ent-grid-border);
        border-radius: 14px;
        overflow-x: auto;
    }

    .odontogram-row {
        display: flex;
        gap: 18px;
    }

    .odontogram-quadrant {
        display: flex;
        gap: 6px;
    }

    .tooth-box {
        width: 36px;
        height: 46px;
        border: 1.5px solid var(--ent-grid-border);
        border-radius: 8px;
        background-color: var(--bs-body-bg);
        display: flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        font-family: 'JetBrains Mono', monospace;
        font-size: 0.82rem;
        color: var(--bs-body-color);
        cursor: pointer;
        box-shadow: 0 2px 5px rgba(15, 23, 42, 0.08);
        transition: all 0.15s ease;
        position: relative;
    }

    .tooth-normal {
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
        text-shadow: none;
        background-image: none !important;
    }

    .ent-badge-pill {
        border-radius: 9999px;
        padding: 4px 10px;
        font-weight: 700;
        text-transform: uppercase;
        font-size: 0.68rem;
        letter-spacing: 0.03em;
        display: inline-flex;
        align-items: center;
    }

    #icd10-search-results .list-group-item {
        background-color: var(--bs-body-bg);
        color: var(--bs-body-color);
        border-color: var(--ent-grid-border);
    }

    #icd10-search-results .list-group-item:hover {
        background-color: rgba(79, 70, 229, 0.08);
    }
</style>

<div class="modal-body p-0 ent-modal-wrap">
    <div class="ent-banner-top p-3 p-md-4">
        <div class="row align-items-center gy-2 position-relative" style="z-index: 2;">
            <div class="col-md-8 d-flex align-items-center">
                <div class="ent-glass-pill me-3 d-flex align-items-center justify-content-center flex-shrink-0"
                    style="width: 52px; height: 52px;">
                    <i class="fas fa-stethoscope text-info fs-2"></i>
                </div>
                <div>
                    <div class="d-flex align-items-center gap-2 mb-1">
                        <span class="ent-badge-pill" style="background: rgba(56, 189, 248, 0.2); border: 1px solid rgba(56, 189, 248, 0.4); color: #7dd3fc;">
                            <i class="fas fa-file-medical me-1"></i> TEMPLATE: {{ $template_type }}
                        </span>
                        <span style="color: #94a3b8; font-size: 0.75rem; font-weight: 600;">Otorisasi Pemeriksaan Medis</span>
                    </div>
                    <h5 class="mb-0 text-white fw-bold" style="letter-spacing: -0.02em;">
                        Pratinjau & Verifikasi: <span class="fw-normal" style="color: #cbd5e1;">{{ $data->m_poli_name ?? 'Poliklinik' }}</span>
                    </h5>
                </div>
            </div>
            <div class="col-md-4 text-md-end pe-md-4">
                <div class="ent-glass-pill d-inline-flex align-items-center px-3 py-2">
                    <span class="fw-bold text-white" style="font-family: 'JetBrains Mono', monospace; font-size: 0.82rem;">
                        <i class="fas fa-hashtag text-info me-1"></i>{{ $data->no_registrasi }}
                    </span>
                </div>
            </div>
        </div>
    </div>

    <div class="p-3 p-md-4 bg-white" style="border-radius: 0 0 16px 16px;">
        <div class="row g-3">
            <div class="col-12">
                <div class="ent-section-card p-0">
                    <div class="row g-0">
                        <div class="col-md-2 d-flex align-items-center justify-content-center p-3" style="background: rgba(79, 70, 229, 0.07); border-right: 1px solid var(--ent-grid-border);">
                            @if (empty($data->master_patient_profile))
                                <img src="{{ asset('img/pasien.png') }}" class="rounded-circle shadow-sm" alt="Foto" style="width: 76px; height: 76px; object-fit: cover; border: 2px solid rgba(99, 102, 241, 0.45);">
                            @else
                                <img src="{{ $data->master_patient_profile }}" class="rounded-circle shadow-sm" alt="Foto" style="width: 76px; height: 76px; object-fit: cover; border: 2px solid rgba(99, 102, 241, 0.45);">
                            @endif
                        </div>
                        <div class="col-md-10 p-3 p-md-4">
                            <div class="row g-3 align-items-center">
                                <div class="col-md-4">
                                    <span class="form-label-ent">Nama Pasien</span>
                                    <div class="fw-bold fs-2">{{ $data->master_patient_name }}</div>
                                    <div class="fw-semibold opacity-75 mt-1" style="font-size: 0.78rem; font-family: 'JetBrains Mono', monospace;">
                                        <i class="fas fa-qrcode text-primary me-1"></i>RM: {{ $data->master_patient_code }}
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <span class="form-label-ent">Gender & Tgl Lahir</span>
                                    <div class="fw-semibold" style="font-size: 0.85rem;">{{ $data->master_patient_jk == 'L' ? 'Laki-Laki' : 'Perempuan' }}</div>
                                    <div class="fw-semibold opacity-75 mt-1" style="font-size: 0.82rem;">
                                        <i class="far fa-calendar-alt me-1"></i>{{ $data->master_patient_tgl_lahir }}
                                    </div>
                                </div>
                                <div class="col-md-5">
                                    <span class="form-label-ent">Dokter & Penjamin</span>
                                    <div class="fw-bold" style="font-size: 0.88rem;">
                                        <i class="fas fa-user-md text-primary me-1"></i> {{ $data->master_doctor_name ?? 'Belum Ditentukan' }}
                                    </div>
                                    <div class="mt-1">
                                        <span class="ent-badge-pill" style="background: rgba(16, 185, 129, 0.14); color: #10b981; border: 1px solid rgba(16, 185, 129, 0.35);">
                                            <i class="fas fa-shield-alt me-1"></i> {{ $data->nama_penjamin ?? 'UMUM' }}
                                            {{ !empty($data->nama_sub_penjamin) ? ' - ' . $data->nama_sub_penjamin : '' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <form id="form-handling-medis">
                    @csrf
                    <input type="hidden" name="no_registrasi" value="{{ $code }}">
                    <input type="hidden" name="jenis_template" value="{{ $template_type }}">
                    <input type="hidden" name="vital_map_json" id="input-vital-map-json" value="">
                    <div id="deleted-items-container"></div>

                    @if($template_type === 'GIGI' && in_array('odontogram', $menu_aktif))
                    <div class="ent-section-card">
                        <div class="form-header-ent d-flex align-items-center gap-2">
                            <i class="fas fa-tooth text-warning"></i> Pratinjau Odontogram Interaktif & Asesmen Gigi
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <div class="odontogram-container">
                                        <h6 class="fw-bold mb-1 pb-1 text-uppercase opacity-75" style="font-size: 0.72rem; letter-spacing: 0.04em; border-bottom: 1px solid var(--ent-grid-border);">RAHANG ATAS</h6>
                                        <div class="odontogram-row">
                                            <div class="odontogram-quadrant" id="quadrant-1">
                                                @foreach(range(18, 11) as $tooth)
                                                <div class="tooth-box tooth-normal" data-tooth="{{ $tooth }}"><span class="tooth-num">{{ $tooth }}</span></div>
                                                <input type="hidden" name="gigi[{{ $tooth }}]" id="input-gigi-{{ $tooth }}" value="NORMAL">
                                                @endforeach
                                            </div>
                                            <div style="width: 2px; background-color: rgba(99, 102, 241, 0.45);"></div>
                                            <div class="odontogram-quadrant" id="quadrant-2">
                                                @foreach(range(21, 28) as $tooth)
                                                <div class="tooth-box tooth-normal" data-tooth="{{ $tooth }}"><span class="tooth-num">{{ $tooth }}</span></div>
                                                <input type="hidden" name="gigi[{{ $tooth }}]" id="input-gigi-{{ $tooth }}" value="NORMAL">
                                                @endforeach
                                            </div>
                                        </div>
                                        <div style="height: 2px; width: 100%; background-color: rgba(99, 102, 241, 0.45); margin: 4px 0;"></div>
                                        <div class="odontogram-row">
                                            <div class="odontogram-quadrant" id="quadrant-4">
                                                @foreach(range(48, 41) as $tooth)
                                                <div class="tooth-box tooth-normal" data-tooth="{{ $tooth }}"><span class="tooth-num">{{ $tooth }}</span></div>
                                                <input type="hidden" name="gigi[{{ $tooth }}]" id="input-gigi-{{ $tooth }}" value="NORMAL">
                                                @endforeach
                                            </div>
                                            <div style="width: 2px; background-color: rgba(99, 102, 241, 0.45);"></div>
                                            <div class="odontogram-quadrant" id="quadrant-3">
                                                @foreach(range(31, 38) as $tooth)
                                                <div class="tooth-box tooth-normal" data-tooth="{{ $tooth }}"><span class="tooth-num">{{ $tooth }}</span></div>
                                                <input type="hidden" name="gigi[{{ $tooth }}]" id="input-gigi-{{ $tooth }}" value="NORMAL">
                                                @endforeach
                                            </div>
                                        </div>
                                        <h6 class="fw-bold mt-1 pt-1 text-uppercase opacity-75" style="font-size: 0.72rem; letter-spacing: 0.04em; border-top: 1px solid var(--ent-grid-border);">RAHANG BAWAH</h6>
                                    </div>
                                    <div class="d-flex justify-content-center gap-3 mt-3 flex-wrap">
                                        <div class="d-flex align-items-center gap-2"><span style="display:inline-block; width:14px; height:14px; border-radius: 4px; border:1.5px solid var(--ent-grid-border); background:var(--bs-body-bg);"></span> <span class="fw-semibold small">Normal</span></div>
                                        <div class="d-flex align-items-center gap-2"><span style="display:inline-block; width:14px; height:14px; border-radius: 4px; background:var(--tooth-red);"></span> <span class="fw-semibold small">Karies/Lubang</span></div>
                                        <div class="d-flex align-items-center gap-2"><span style="display:inline-block; width:14px; height:14px; border-radius: 4px; background:var(--tooth-blue);"></span> <span class="fw-semibold small">Tumpatan/Tambal</span></div>
                                        <div class="d-flex align-items-center gap-2"><span style="display:inline-block; width:14px; height:14px; border-radius: 4px; background:var(--tooth-dark);"></span> <span class="fw-semibold small">Hilang/Cabut</span></div>
                                        <div class="d-flex align-items-center gap-2"><span style="display:inline-block; width:14px; height:14px; border-radius: 4px; background:var(--tooth-gray);"></span> <span class="fw-semibold small">Sisa Akar</span></div>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ent">Kalkulus / Karang Gigi</label>
                                    <select class="form-select" name="gigi_kalkulus">
                                        <option value="TIDAK_ADA">Tidak Ada</option>
                                        <option value="RINGAN">Ringan</option>
                                        <option value="SEDANG">Sedang</option>
                                        <option value="BERAT">Berat</option>
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ent">Catatan Khusus Gigi Utama</label>
                                    <textarea class="form-control" rows="2" name="keluhan_gigi"></textarea>
                                </div>
                                <div class="col-12 mt-2">
                                    <label class="form-label-ent mb-2">Rincian Tindakan per Gigi</label>
                                    <div class="table-responsive rounded-3" style="border: 1px solid var(--ent-grid-border);">
                                        <table class="table table-ent w-100 mb-0" id="tabel-log-gigi">
                                            <thead>
                                                <tr>
                                                    <th width="15%" class="text-center">No Gigi</th>
                                                    <th width="35%">Kondisi / Diagnosa</th>
                                                    <th width="50%">Catatan / Rencana</th>
                                                </tr>
                                            </thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array('anamnesa', $menu_aktif))
                    <div class="ent-section-card">
                        <div class="form-header-ent d-flex align-items-center gap-2">
                            <i class="fas fa-comment-medical text-info"></i> Pratinjau Anamnesa & Riwayat Medis
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label-ent">Keluhan Utama</label>
                                    <textarea name="keluhan_utama" class="form-control" rows="2">{{ $existing_anamnesa->keluhan_utama ?? '' }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ent">Riwayat Penyakit Sekarang</label>
                                    <textarea name="riwayat_penyakit_sekarang" class="form-control" rows="2">{{ $existing_anamnesa->riwayat_penyakit_sekarang ?? '' }}</textarea>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label-ent">Riwayat Penyakit Dahulu</label>
                                    <textarea name="riwayat_penyakit_dahulu" class="form-control" rows="2">{{ $existing_anamnesa->riwayat_penyakit_dahulu ?? '' }}</textarea>
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ent">Riwayat Penyakit Keluarga</label>
                                    <input type="text" name="riwayat_penyakit_keluarga" class="form-control" value="{{ $existing_anamnesa->riwayat_penyakit_keluarga ?? '' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ent">Riwayat Alergi</label>
                                    <input type="text" name="riwayat_alergi" class="form-control" value="{{ $existing_anamnesa->riwayat_alergi ?? '' }}">
                                </div>
                                <div class="col-md-4">
                                    <label class="form-label-ent">Riwayat Penggunaan Obat</label>
                                    <input type="text" name="riwayat_penggunaan_obat" class="form-control" value="{{ $existing_anamnesa->riwayat_penggunaan_obat ?? '' }}">
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array('vital_sign', $menu_aktif))
                    @php
                        $tdRaw = trim((string) ($existing_vs->tekanan_darah ?? ''));
                        $tdParts = preg_split('/\s*\/\s*/', $tdRaw);
                        $sistolVal = $existing_vs->sistolik ?? $existing_vs->tekanan_darah_sistolik ?? ($tdParts[0] ?? '');
                        $diastolVal = $existing_vs->diastolik ?? $existing_vs->tekanan_darah_diastolik ?? ($tdParts[1] ?? '');
                    @endphp
                    <div class="ent-section-card" id="card-vital-sign-satusehat">
                        <div class="form-header-ent d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-heartbeat text-danger"></i> Pratinjau Tanda Vital & Fisik Umum (SATUSEHAT Observation)
                            </div>
                            <span class="ent-badge-pill" style="background: rgba(16, 185, 129, 0.14); color: #059669; border: 1px solid rgba(16, 185, 129, 0.35);">
                                <i class="fas fa-network-wired me-1"></i> VITAL MAP READY
                            </span>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3">
                                <div class="col-md-3">
                                    <label class="form-label-ent">Kesadaran</label>
                                    <select name="kesadaran" class="form-select" data-vital-key="kesadaran">
                                        @php $kesadaranVal = $existing_vs->kesadaran ?? 'Compos Mentis'; @endphp
                                        <option value="Compos Mentis" {{ $kesadaranVal == 'Compos Mentis' ? 'selected' : '' }}>Compos Mentis</option>
                                        <option value="Apatis" {{ $kesadaranVal == 'Apatis' ? 'selected' : '' }}>Apatis</option>
                                        <option value="Delirium" {{ $kesadaranVal == 'Delirium' ? 'selected' : '' }}>Delirium</option>
                                        <option value="Somnolen" {{ $kesadaranVal == 'Somnolen' ? 'selected' : '' }}>Somnolen</option>
                                        <option value="Sopor" {{ $kesadaranVal == 'Sopor' ? 'selected' : '' }}>Sopor</option>
                                        <option value="Coma" {{ $kesadaranVal == 'Coma' ? 'selected' : '' }}>Coma</option>
                                    </select>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Tekanan Darah (TD) <span class="text-muted">(mmHg)</span></label>
                                    <input type="text" name="tekanan_darah" id="vital-tekanan-darah" class="form-control vital-obs-field"
                                        value="{{ $tdRaw !== '' ? $tdRaw : (($sistolVal !== '' || $diastolVal !== '') ? ($sistolVal . '/' . $diastolVal) : '') }}"
                                        placeholder="cth: 120/80"
                                        data-vital-key="blood_pressure"
                                        data-unit="mm[Hg]">
                                    <input type="hidden" name="vital_map[sistolik][value]" id="vital-sistolik" value="{{ $sistolVal }}" data-loinc="8480-6" data-unit="mm[Hg]" data-code-text="Systolic blood pressure">
                                    <input type="hidden" name="vital_map[diastolik][value]" id="vital-diastolik" value="{{ $diastolVal }}" data-loinc="8462-4" data-unit="mm[Hg]" data-code-text="Diastolic blood pressure">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Nadi <span class="text-muted">(/min)</span></label>
                                    <input type="number" name="nadi" id="vital-nadi" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->nadi ?? '' }}"
                                        placeholder="cth: 80"
                                        data-vital-key="nadi"
                                        data-loinc="8867-4"
                                        data-unit="{beats}/min"
                                        data-code-text="Heart rate">
                                    <input type="hidden" name="vital_map[nadi][loinc]" value="8867-4">
                                    <input type="hidden" name="vital_map[nadi][unit]" value="{beats}/min">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Suhu Tubuh <span class="text-muted">(°C)</span></label>
                                    <input type="number" step="0.1" name="suhu" id="vital-suhu" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->suhu ?? '' }}"
                                        placeholder="cth: 36.5"
                                        data-vital-key="suhu"
                                        data-loinc="8310-5"
                                        data-unit="Cel"
                                        data-code-text="Body temperature">
                                    <input type="hidden" name="vital_map[suhu][loinc]" value="8310-5">
                                    <input type="hidden" name="vital_map[suhu][unit]" value="Cel">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Pernapasan (RR) <span class="text-muted">(/min)</span></label>
                                    <input type="number" name="pernapasan" id="vital-pernapasan" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->pernapasan ?? '' }}"
                                        placeholder="cth: 20"
                                        data-vital-key="pernapasan"
                                        data-loinc="9279-1"
                                        data-unit="{breaths}/min"
                                        data-code-text="Respiratory rate">
                                    <input type="hidden" name="vital_map[pernapasan][loinc]" value="9279-1">
                                    <input type="hidden" name="vital_map[pernapasan][unit]" value="{breaths}/min">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Saturasi O2 <span class="text-muted">(%)</span></label>
                                    <input type="number" name="saturasi_o2" id="vital-saturasi-o2" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->saturasi_o2 ?? '' }}"
                                        placeholder="cth: 98"
                                        data-vital-key="saturasi_o2"
                                        data-loinc="59408-5"
                                        data-unit="%"
                                        data-code-text="Oxygen saturation in Arterial blood by Pulse oximetry">
                                    <input type="hidden" name="vital_map[saturasi_o2][loinc]" value="59408-5">
                                    <input type="hidden" name="vital_map[saturasi_o2][unit]" value="%">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Berat Badan (BB) <span class="text-muted">(kg)</span></label>
                                    <input type="number" step="0.1" name="berat_badan" id="vital-berat-badan" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->berat_badan ?? '' }}"
                                        placeholder="cth: 60"
                                        data-vital-key="berat_badan"
                                        data-loinc="29463-7"
                                        data-unit="kg"
                                        data-code-text="Body weight">
                                    <input type="hidden" name="vital_map[berat_badan][loinc]" value="29463-7">
                                    <input type="hidden" name="vital_map[berat_badan][unit]" value="kg">
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-ent">Tinggi Badan (TB) <span class="text-muted">(cm)</span></label>
                                    <input type="number" step="0.1" name="tinggi_badan" id="vital-tinggi-badan" class="form-control vital-obs-field"
                                        value="{{ $existing_vs->tinggi_badan ?? '' }}"
                                        placeholder="cth: 170"
                                        data-vital-key="tinggi_badan"
                                        data-loinc="8302-2"
                                        data-unit="cm"
                                        data-code-text="Body height">
                                    <input type="hidden" name="vital_map[tinggi_badan][loinc]" value="8302-2">
                                    <input type="hidden" name="vital_map[tinggi_badan][unit]" value="cm">
                                </div>

                                <div class="col-12 mt-2">
                                    <label class="form-label-ent">Pemeriksaan Fisik Lain</label>
                                    <textarea name="pemeriksaan_fisik_lain" id="vital-fisik-lain" class="form-control" rows="2" data-vital-key="pemeriksaan_fisik_lain">{{ $existing_vs->pemeriksaan_fisik_lain ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array('tindakan', $menu_aktif))
                    @php $hasTindakan = !empty($existing_tindakan) && count($existing_tindakan) > 0; @endphp
                    <div class="ent-section-card" id="card-pratinjau-tindakan">
                        <div class="form-header-ent d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-vial text-primary"></i> Pratinjau Order Tindakan / Pemeriksaan
                            </div>
                            <span class="ent-badge-pill" id="badge-count-tindakan" style="background: rgba(79, 70, 229, 0.12); color: #4f46e5; border: 1px solid rgba(79, 70, 229, 0.3);">
                                {{ count($existing_tindakan ?? []) }} Item
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-ent w-100 mb-0" id="tabel-pratinjau-tindakan">
                                    <thead>
                                        <tr>
                                            <th width="{{ $hasTindakan ? '52%' : '60%' }}">Nama Tindakan</th>
                                            <th width="20%">Kategori</th>
                                            <th width="20%" class="text-end">Tarif</th>
                                            @if($hasTindakan)
                                            <th width="8%" class="text-center col-aksi-tindakan">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($existing_tindakan ?? [] as $tind)
                                        <tr data-tindakan-row="{{ $tind->id }}">
                                            <td class="fw-semibold">
                                                {{ $tind->nama_layanan }}
                                                <input type="hidden" name="order_pemeriksaan_id[]" value="{{ $tind->id }}">
                                                <input type="hidden" name="order_tarif[]" value="{{ $tind->tarif }}">
                                            </td>
                                            <td>
                                                <span class="ent-badge-pill" style="background: rgba(14, 165, 233, 0.14); color: #38bdf8; border: 1px solid rgba(14, 165, 233, 0.35);">
                                                    {{ $tind->kategori_tindakan }}
                                                </span>
                                            </td>
                                            <td class="text-end fw-bold" style="font-family: 'JetBrains Mono', monospace;">Rp {{ number_format($tind->tarif, 0, ',', '.') }}</td>
                                            <td class="text-center col-aksi-tindakan">
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-tindakan-poli"
                                                    data-id="{{ $tind->id }}"
                                                    data-nama="{{ e($tind->nama_layanan) }}"
                                                    title="Hapus Pemeriksaan">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr id="empty-row-tindakan">
                                            <td colspan="3" class="text-center opacity-75 py-4">Belum ada order tindakan.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array('resep', $menu_aktif))
                    @php $hasResep = !empty($existing_resep) && count($existing_resep) > 0; @endphp
                    <div class="ent-section-card" id="card-pratinjau-resep">
                        <div class="form-header-ent d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-pills text-warning"></i> Pratinjau E-Resep Obat
                            </div>
                            <span class="ent-badge-pill" id="badge-count-resep" style="background: rgba(217, 119, 6, 0.14); color: #d97706; border: 1px solid rgba(217, 119, 6, 0.35);">
                                {{ count($existing_resep ?? []) }} Item
                            </span>
                        </div>
                        <div class="card-body p-0">
                            <div class="table-responsive">
                                <table class="table table-ent w-100 mb-0" id="tabel-pratinjau-resep">
                                    <thead>
                                        <tr>
                                            <th width="{{ $hasResep ? '34%' : '40%' }}">Nama Obat</th>
                                            <th width="15%" class="text-center">Jumlah</th>
                                            <th width="18%" class="text-end">Subtotal Harga</th>
                                            <th width="25%">Aturan Pakai (Signa)</th>
                                            @if($hasResep)
                                            <th width="8%" class="text-center col-aksi-resep">Aksi</th>
                                            @endif
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @forelse($existing_resep ?? [] as $rsp)
                                        <tr data-resep-row="{{ $rsp->farm_data_obat_code }}">
                                            <td class="fw-semibold">
                                                {{ $rsp->farm_data_obat_name }}
                                                <input type="hidden" name="resep_obat_code[]" value="{{ $rsp->farm_data_obat_code }}">
                                                <input type="hidden" name="resep_harga[]" value="{{ $rsp->harga }}">
                                            </td>
                                            <td class="text-center fw-semibold">
                                                {{ $rsp->qty }} {{ $rsp->farm_data_obat_satuan }}
                                                <input type="hidden" name="resep_jumlah[]" value="{{ $rsp->qty }}">
                                            </td>
                                            <td class="text-end fw-bold" style="font-family: 'JetBrains Mono', monospace;">Rp {{ number_format($rsp->harga * $rsp->qty, 0, ',', '.') }}</td>
                                            <td>
                                                {{ $rsp->signa }}
                                                <input type="hidden" name="resep_signa[]" value="{{ $rsp->signa }}">
                                            </td>
                                            <td class="text-center col-aksi-resep">
                                                <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-resep-poli"
                                                    data-code="{{ $rsp->farm_data_obat_code }}"
                                                    data-nama="{{ e($rsp->farm_data_obat_name) }}"
                                                    title="Hapus Resep Obat">
                                                    <i class="fas fa-trash-alt"></i>
                                                </button>
                                            </td>
                                        </tr>
                                        @empty
                                        <tr id="empty-row-resep">
                                            <td colspan="4" class="text-center opacity-75 py-4">Belum ada resep obat.</td>
                                        </tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(in_array('diagnosa', $menu_aktif))
                    @php
                        $initIcdCode = $selected_icd10->icd10_code ?? ($existing_soap->icd10_code ?? '');
                        $initIcdDisplay = $selected_icd10->icd10_display ?? ($existing_soap->icd10_display ?? '');
                        $initIcdLabel = '';
                        if (!empty($selected_icd10)) {
                            $initIcdLabel = $selected_icd10->icd10_code . ' - ' . $selected_icd10->icd10_display;
                            if (!empty($selected_icd10->icd10_display_id) && strcasecmp($selected_icd10->icd10_display, $selected_icd10->icd10_display_id) !== 0) {
                                $initIcdLabel .= ' (' . $selected_icd10->icd10_display_id . ')';
                            }
                        } elseif ($initIcdCode !== '') {
                            $initIcdLabel = trim($initIcdCode . ' - ' . $initIcdDisplay, ' -');
                        }
                    @endphp
                    <div class="ent-section-card icd10-card-visible">
                        <div class="form-header-ent d-flex align-items-center gap-2">
                            <i class="fas fa-stethoscope text-success"></i> Pilih Diagnosa Utama ICD-10 (SATUSEHAT)
                        </div>
                        <div class="card-body p-3 p-md-4" style="overflow: visible;">
                            <div class="row g-3">
                                <div class="col-12">
                                    <label class="form-label-ent">Kode & Nama Diagnosa ICD-10 <span class="text-danger">*</span></label>

                                    <input type="hidden" name="icd10_code" id="select-icd10-poli" value="{{ $initIcdCode }}" required>
                                    <input type="hidden" name="icd10_display" id="input-icd10-display" value="{{ $initIcdDisplay }}">

                                    <div id="icd10-selected-box" class="mb-2 {{ $initIcdCode === '' ? 'd-none' : '' }}">
                                        <div class="d-flex align-items-center justify-content-between p-2 px-3 rounded-3"
                                            style="background: rgba(16, 185, 129, 0.12); border: 1px solid rgba(16, 185, 129, 0.35);">
                                            <div>
                                                <span class="badge bg-success me-2" id="icd10-selected-code-badge">{{ $initIcdCode }}</span>
                                                <span class="fw-bold small" id="icd10-selected-text">{{ $initIcdLabel }}</span>
                                            </div>
                                            <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2" id="btn-clear-icd10" title="Hapus pilihan ICD-10">
                                                <i class="fas fa-times me-1"></i> Ganti
                                            </button>
                                        </div>
                                    </div>

                                    <div class="input-group">
                                        <input type="text" id="search-icd10-input" class="form-control"
                                            placeholder="Ketik kode (mis. J06.9, E119) atau nama penyakit lalu klik pilihan di bawah..."
                                            autocomplete="off">
                                        <button type="button" class="btn btn-ent btn-ent-outline px-3" id="btn-cari-icd10">
                                            <i class="fas fa-search me-1"></i> Cari
                                        </button>
                                    </div>

                                    <div id="icd10-search-results" class="list-group mt-2 shadow-sm d-none"
                                        style="max-height: 220px; overflow-y: auto; border: 1px solid var(--ent-grid-border); border-radius: 10px;">
                                    </div>

                                    <small class="text-muted d-block mt-1">Ketik kode (mis. <code>J06.9</code>, <code>E119</code>) atau nama penyakit untuk menampilkan daftar pilihan ICD-10.</small>
                                </div>
                                <div class="col-12">
                                    <label class="form-label-ent">Catatan Klinis / Asesmen Dokter</label>
                                    <textarea name="diagnosa_akhir" id="textarea-diagnosa-akhir" class="form-control" rows="2" required>{{ $existing_soap->asesmen ?? '' }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endif

                    @php
                        $initProcCode    = $existing_procedure->code_value ?? '';
                        $initProcDisplay = $existing_procedure->code_display ?? '';
                        $initProcSystem  = $existing_procedure->code_system ?? 'http://hl7.org/fhir/sid/icd-9-cm';
                        $initProcBody    = $existing_procedure->body_site_display ?? '';
                        $initProcNote    = $existing_procedure->note ?? '';
                        $firstTindakanPoli = collect($existing_tindakan ?? [])->first();
                    @endphp
                    <div class="ent-section-card">
                        <div class="form-header-ent d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-procedures text-primary"></i> Input Tindakan Medis SATUSEHAT (FHIR Procedure)
                            </div>
                            <span class="ent-badge-pill" style="background: rgba(79, 70, 229, 0.14); color: #4f46e5; border: 1px solid rgba(79, 70, 229, 0.35);">
                                <i class="fas fa-share-square me-1"></i> MUNCUL DI MENU TINDAKAN SATUSEHAT
                            </span>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label-ent">Template Kode Tindakan (ICD-9-CM)</label>
                                    <select id="select-icd9-verif-poli" class="form-select">
                                        <option value="">-- Pilih Template ICD-9-CM atau Isi Manual --</option>
                                        @foreach(($icd9_catalog ?? []) as $cat)
                                        <option value="{{ $cat['code'] }}"
                                            data-system="{{ $cat['system'] }}"
                                            data-display="{{ $cat['display'] }}"
                                            {{ $initProcCode === $cat['code'] ? 'selected' : '' }}>
                                            {{ $cat['label'] }} [{{ $cat['code'] }}]
                                        </option>
                                        @endforeach
                                    </select>
                                </div>

                                <div class="col-md-5 d-flex align-items-end">
                                    @if($firstTindakanPoli)
                                    <button type="button" class="btn btn-ent btn-ent-outline w-100 py-2" id="btn-salin-tindakan-poli"
                                        data-nama-tindakan="{{ e($firstTindakanPoli->nama_layanan) }}">
                                        <i class="fas fa-download me-1 text-primary"></i> Ambil dari Order Poli ({{ \Illuminate\Support\Str::limit($firstTindakanPoli->nama_layanan, 22) }})
                                    </button>
                                    @endif
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-ent">Kode Tindakan (ICD-9-CM / Kode)</label>
                                    <input type="text" name="procedure_code" id="input-procedure-code" class="form-control"
                                        style="font-family: 'JetBrains Mono', monospace;"
                                        value="{{ $initProcCode }}" placeholder="Contoh: 89.03">
                                </div>

                                <div class="col-md-8">
                                    <label class="form-label-ent">Nama / Display Tindakan Medis</label>
                                    <input type="text" name="procedure_display" id="input-procedure-display" class="form-control"
                                        value="{{ $initProcDisplay }}" placeholder="Contoh: Interview and evaluation, described as brief">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-ent">Code System URI</label>
                                    <input type="text" name="procedure_system" id="input-procedure-system" class="form-control"
                                        style="font-family: 'JetBrains Mono', monospace;"
                                        value="{{ $initProcSystem }}">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label-ent">Area Tubuh / Body Site (Opsional)</label>
                                    <input type="text" name="procedure_body_site" id="input-procedure-body-site" class="form-control"
                                        value="{{ $initProcBody }}" placeholder="Contoh: Thorax, Extremitas atas kanan">
                                </div>

                                <div class="col-12">
                                    <label class="form-label-ent">Catatan Tindakan Medis (Opsional)</label>
                                    <textarea name="procedure_note" id="input-procedure-note" class="form-control" rows="2"
                                        placeholder="Catatan tindakan medis sebagai acuan kirim ke SATUSEHAT...">{{ $initProcNote }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="ent-section-card mb-0" id="card-ss-list-input">
                        <div class="form-header-ent d-flex align-items-center justify-content-between flex-wrap gap-2">
                            <div class="d-flex align-items-center gap-2">
                                <i class="fas fa-list-ul text-info"></i> Input Daftar Resource SATUSEHAT (FHIR List)
                            </div>
                            <span class="ent-badge-pill" style="background: rgba(14, 165, 233, 0.14); color: #0284c7; border: 1px solid rgba(14, 165, 233, 0.35);">
                                TERSIMPAN SAAT VERIFIKASI
                            </span>
                        </div>
                        <div class="card-body p-3 p-md-4">
                            <div class="row g-2 align-items-end mb-3">
                                <div class="col-md-2">
                                    <label class="form-label-ent">Resource Type</label>
                                    <select id="ss-list-resource-type" class="form-select">
                                        <option value="Observation">Observation</option>
                                        <option value="Condition">Condition</option>
                                        <option value="Procedure">Procedure</option>
                                        <option value="MedicationRequest">MedicationRequest</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label-ent">Kode</label>
                                    <input type="text" id="ss-list-code-value" class="form-control" style="font-family: 'JetBrains Mono', monospace;" placeholder="cth: 8867-4">
                                </div>
                                <div class="col-md-3">
                                    <label class="form-label-ent">Display / Nama</label>
                                    <input type="text" id="ss-list-code-display" class="form-control" placeholder="cth: Heart rate">
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label-ent">Nilai & Unit</label>
                                    <div class="input-group">
                                        <input type="text" id="ss-list-value" class="form-control" placeholder="Nilai">
                                        <input type="text" id="ss-list-unit" class="form-control" placeholder="Unit">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <label class="form-label-ent">Catatan</label>
                                    <input type="text" id="ss-list-note" class="form-control" placeholder="Opsional">
                                </div>
                                <div class="col-md-1">
                                    <button type="button" class="btn btn-ent btn-ent-outline w-100 py-2" id="btn-tambah-ss-list" title="Tambah ke List">
                                        <i class="fas fa-plus"></i>
                                    </button>
                                </div>
                            </div>

                            <div class="table-responsive rounded-3" style="border: 1px solid var(--ent-grid-border);">
                                <table class="table table-ent w-100 mb-0" id="tabel-ss-list-verif">
                                    <thead>
                                        <tr>
                                            <th width="16%">Resource</th>
                                            <th width="16%">Kode</th>
                                            <th width="28%">Display</th>
                                            <th width="16%">Nilai / Unit</th>
                                            <th width="16%">Catatan</th>
                                            <th width="8%" class="text-center">Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="col-12 mt-3 pt-3 d-flex justify-content-end gap-2" style="border-top: 1px solid var(--ent-grid-border);">
                <button type="button" class="btn btn-ent btn-ent-outline px-4 py-2" data-bs-dismiss="modal">Tutup</button>
                <button type="button" class="btn btn-ent btn-ent-success px-4 py-2" id="button-save-data-diagnosa-pasien-poli">
                    <i class="fas fa-check-circle me-2"></i> Verifikasi & Setujui Pemeriksaan
                </button>
            </div>
        </div>
    </div>
</div>

<script>
    (function() {
        let icd10Debounce = null;
        let ssListIndex = 0;

        function refreshTindakanState() {
            const $rows = $('#tabel-pratinjau-tindakan tbody tr[data-tindakan-row]');
            const count = $rows.length;
            $('#badge-count-tindakan').text(count + ' Item');

            if (count === 0) {
                $('.col-aksi-tindakan').remove();
                $('#tabel-pratinjau-tindakan tbody').html(
                    '<tr id="empty-row-tindakan"><td colspan="3" class="text-center opacity-75 py-4">Belum ada order tindakan.</td></tr>'
                );
            }
        }

        function refreshResepState() {
            const $rows = $('#tabel-pratinjau-resep tbody tr[data-resep-row]');
            const count = $rows.length;
            $('#badge-count-resep').text(count + ' Item');

            if (count === 0) {
                $('.col-aksi-resep').remove();
                $('#tabel-pratinjau-resep tbody').html(
                    '<tr id="empty-row-resep"><td colspan="4" class="text-center opacity-75 py-4">Belum ada resep obat.</td></tr>'
                );
            }
        }

        window.buildVitalMapSatuSehat = function() {
            const tdRaw = ($('#vital-tekanan-darah').val() || '').trim();
            const tdSplit = tdRaw.split('/').map(s => s.trim());
            const sistolikVal = tdSplit[0] || '';
            const diastolikVal = tdSplit[1] || '';

            $('#vital-sistolik').val(sistolikVal);
            $('#vital-diastolik').val(diastolikVal);

            const vitalMap = {
                sistolik: {
                    field: 'tekanan_darah',
                    loinc: '8480-6',
                    display: 'Systolic blood pressure',
                    unit: 'mm[Hg]',
                    value: sistolikVal !== '' ? Number(sistolikVal) : null
                },
                diastolik: {
                    field: 'tekanan_darah',
                    loinc: '8462-4',
                    display: 'Diastolic blood pressure',
                    unit: 'mm[Hg]',
                    value: diastolikVal !== '' ? Number(diastolikVal) : null
                },
                nadi: {
                    field: 'nadi',
                    loinc: '8867-4',
                    display: 'Heart rate',
                    unit: '{beats}/min',
                    value: ($('#vital-nadi').val() || '') !== '' ? Number($('#vital-nadi').val()) : null
                },
                suhu: {
                    field: 'suhu',
                    loinc: '8310-5',
                    display: 'Body temperature',
                    unit: 'Cel',
                    value: ($('#vital-suhu').val() || '') !== '' ? Number($('#vital-suhu').val()) : null
                },
                pernapasan: {
                    field: 'pernapasan',
                    loinc: '9279-1',
                    display: 'Respiratory rate',
                    unit: '{breaths}/min',
                    value: ($('#vital-pernapasan').val() || '') !== '' ? Number($('#vital-pernapasan').val()) : null
                },
                saturasi_o2: {
                    field: 'saturasi_o2',
                    loinc: '59408-5',
                    display: 'Oxygen saturation in Arterial blood by Pulse oximetry',
                    unit: '%',
                    value: ($('#vital-saturasi-o2').val() || '') !== '' ? Number($('#vital-saturasi-o2').val()) : null
                },
                berat_badan: {
                    field: 'berat_badan',
                    loinc: '29463-7',
                    display: 'Body weight',
                    unit: 'kg',
                    value: ($('#vital-berat-badan').val() || '') !== '' ? Number($('#vital-berat-badan').val()) : null
                },
                tinggi_badan: {
                    field: 'tinggi_badan',
                    loinc: '8302-2',
                    display: 'Body height',
                    unit: 'cm',
                    value: ($('#vital-tinggi-badan').val() || '') !== '' ? Number($('#vital-tinggi-badan').val()) : null
                }
            };

            $('#input-vital-map-json').val(JSON.stringify(vitalMap));
            return vitalMap;
        };

        function renderIcd10List(results) {
            const $list = $('#icd10-search-results');
            $list.empty();

            if (!Array.isArray(results) || results.length === 0) {
                $list.append('<div class="list-group-item small text-muted py-2">Data ICD-10 tidak ditemukan.</div>').removeClass('d-none');
                return;
            }

            results.forEach(function(item) {
                const code = item.icd10_code || item.id || '';
                const displayEn = item.icd10_display || '';
                const displayId = item.icd10_display_id || '';
                const label = item.text || (code + ' - ' + (displayId || displayEn));

                const $itemBtn = $('<button type="button" class="list-group-item list-group-item-action py-2 px-3 text-start"></button>');
                $itemBtn.html(
                    '<div class="fw-bold small" style="color: var(--ent-indigo); font-family: \'JetBrains Mono\', monospace;">' + code + '</div>' +
                    '<div class="small fw-semibold">' + label + '</div>'
                );

                $itemBtn.on('click', function() {
                    $('#select-icd10-poli').val(code).trigger('change');
                    $('#input-icd10-display').val(displayEn || displayId || code);
                    $('#icd10-selected-code-badge').text(code);
                    $('#icd10-selected-text').text(label);
                    $('#icd10-selected-box').removeClass('d-none');

                    const labelDiagnosa = code + ' - ' + (displayId || displayEn || '');
                    $('#textarea-diagnosa-akhir').val(labelDiagnosa);

                    $list.addClass('d-none').empty();
                    $('#search-icd10-input').val('');
                });

                $list.append($itemBtn);
            });

            $list.removeClass('d-none');
        }

        function cariIcd10Ajax(keyword) {
            $.ajax({
                url: "{{ route('poliklinik_search_icd10') }}",
                type: "GET",
                data: { q: keyword || '' },
                dataType: "json"
            }).done(function(data) {
                renderIcd10List(data.results || []);
            }).fail(function() {
                $('#icd10-search-results')
                    .html('<div class="list-group-item small text-danger py-2">Gagal mengambil data ICD-10.</div>')
                    .removeClass('d-none');
            });
        }

        // Hapus item pemeriksaan / tindakan
        $(document).off('click.delTindakanPoli').on('click.delTindakanPoli', '.btn-hapus-tindakan-poli', function() {
            const id = $(this).data('id');
            const nama = $(this).data('nama') || 'pemeriksaan ini';

            const doDelete = function() {
                if (id !== undefined && id !== '') {
                    $('#deleted-items-container').append(
                        `<input type="hidden" name="deleted_order_pemeriksaan_id[]" value="${id}">`
                    );
                }
                $(`tr[data-tindakan-row="${id}"]`).remove();
                refreshTindakanState();
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Pemeriksaan?',
                    text: `Hapus "${nama}" dari daftar order tindakan?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) doDelete();
                });
            } else if (confirm(`Hapus "${nama}" dari daftar order tindakan?`)) {
                doDelete();
            }
        });

        // Hapus item resep obat
        $(document).off('click.delResepPoli').on('click.delResepPoli', '.btn-hapus-resep-poli', function() {
            const code = $(this).data('code');
            const nama = $(this).data('nama') || 'obat ini';

            const doDelete = function() {
                if (code !== undefined && code !== '') {
                    $('#deleted-items-container').append(
                        `<input type="hidden" name="deleted_resep_obat_code[]" value="${code}">`
                    );
                }
                $(`tr[data-resep-row="${code}"]`).remove();
                refreshResepState();
            };

            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    title: 'Hapus Resep Obat?',
                    text: `Hapus "${nama}" dari daftar e-resep obat?`,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonText: 'Ya, Hapus',
                    cancelButtonText: 'Batal'
                }).then((res) => {
                    if (res.isConfirmed) doDelete();
                });
            } else if (confirm(`Hapus "${nama}" dari daftar e-resep obat?`)) {
                doDelete();
            }
        });

        $(document).off('input.vitalmap change.vitalmap').on('input.vitalmap change.vitalmap', '.vital-obs-field', function() {
            window.buildVitalMapSatuSehat();
        });

        $(document).off('input.icd10search').on('input.icd10search', '#search-icd10-input', function() {
            const val = $(this).val().trim();
            clearTimeout(icd10Debounce);
            icd10Debounce = setTimeout(function() {
                cariIcd10Ajax(val);
            }, 250);
        });

        $(document).off('click.icd10btn').on('click.icd10btn', '#btn-cari-icd10', function() {
            cariIcd10Ajax($('#search-icd10-input').val().trim());
        });

        $(document).off('keydown.icd10enter').on('keydown.icd10enter', '#search-icd10-input', function(e) {
            if (e.key === 'Enter') {
                e.preventDefault();
                cariIcd10Ajax($('#search-icd10-input').val().trim());
            }
        });

        $(document).off('click.icd10clear').on('click.icd10clear', '#btn-clear-icd10', function() {
            $('#select-icd10-poli').val('').trigger('change');
            $('#input-icd10-display').val('');
            $('#icd10-selected-box').addClass('d-none');
            $('#search-icd10-input').trigger('focus');
        });

        $(document).off('change.procicd9').on('change.procicd9', '#select-icd9-verif-poli', function() {
            const $opt = $(this).find('option:selected');
            const code = $opt.val() || '';
            if (code) {
                $('#input-procedure-code').val(code);
                $('#input-procedure-display').val($opt.data('display') || '');
                $('#input-procedure-system').val($opt.data('system') || 'http://hl7.org/fhir/sid/icd-9-cm');
            }
        });

        $(document).off('click.copyproc').on('click.copyproc', '#btn-salin-tindakan-poli', function() {
            const namaTind = $(this).attr('data-nama-tindakan') || '';
            if (namaTind && !$('#input-procedure-display').val().trim()) {
                $('#input-procedure-display').val(namaTind);
            }
            if (!$('#input-procedure-code').val().trim()) {
                $('#input-procedure-code').val('89.03');
            }
        });

        $(document).off('click.addsslist').on('click.addsslist', '#btn-tambah-ss-list', function() {
            const resType  = ($('#ss-list-resource-type').val() || '').trim();
            const codeVal  = ($('#ss-list-code-value').val() || '').trim();
            const codeDisp = ($('#ss-list-code-display').val() || '').trim();
            const valNum   = ($('#ss-list-value').val() || '').trim();
            const unitStr  = ($('#ss-list-unit').val() || '').trim();
            const noteStr  = ($('#ss-list-note').val() || '').trim();

            if (!resType || !codeVal) {
                if (typeof Swal !== 'undefined') {
                    Swal.fire({ icon: 'warning', title: 'Perhatian', text: 'Resource Type dan Kode wajib diisi.' });
                }
                return;
            }

            const idx = ssListIndex++;
            const displayLabel = codeDisp || codeVal;
            const valUnitLabel = valNum !== '' ? (valNum + (unitStr !== '' ? ' ' + unitStr : '')) : '-';

            const rowHtml = `
                <tr>
                    <td>
                        <span class="ent-badge-pill" style="background: rgba(79, 70, 229, 0.14); color: #4f46e5; border: 1px solid rgba(79, 70, 229, 0.35);">${resType}</span>
                        <input type="hidden" name="ss_list[${idx}][resource_type]" value="${resType}">
                    </td>
                    <td class="fw-bold" style="font-family: 'JetBrains Mono', monospace;">
                        ${codeVal}
                        <input type="hidden" name="ss_list[${idx}][code_value]" value="${codeVal}">
                    </td>
                    <td class="fw-semibold">
                        ${displayLabel}
                        <input type="hidden" name="ss_list[${idx}][code_display]" value="${displayLabel}">
                    </td>
                    <td>
                        ${valUnitLabel}
                        <input type="hidden" name="ss_list[${idx}][value]" value="${valNum}">
                        <input type="hidden" name="ss_list[${idx}][unit]" value="${unitStr}">
                    </td>
                    <td>
                        ${noteStr || '-'}
                        <input type="hidden" name="ss_list[${idx}][note]" value="${noteStr}">
                    </td>
                    <td class="text-center">
                        <button type="button" class="btn btn-sm btn-outline-danger btn-hapus-ss-list" title="Hapus"><i class="fas fa-trash"></i></button>
                    </td>
                </tr>`;

            $('#tabel-ss-list-verif tbody').append(rowHtml);
            $('#ss-list-code-value').val('');
            $('#ss-list-code-display').val('');
            $('#ss-list-value').val('');
            $('#ss-list-unit').val('');
            $('#ss-list-note').val('');
        });

        $(document).off('click.delsslist').on('click.delsslist', '.btn-hapus-ss-list', function() {
            $(this).closest('tr').remove();
        });
    })();

    $(document).ready(function() {
        if (typeof window.buildVitalMapSatuSehat === 'function') {
            window.buildVitalMapSatuSehat();
        }

        // Autoload data lama Odontogram pada pratinjau
        @if(isset($existing_soap) && $existing_soap)
            @if($template_type === 'GIGI' && !empty($existing_soap->data_spesifik_poli))
                let savedData = {!! $existing_soap->data_spesifik_poli !!};

                if (savedData.kalkulus) {
                    $('select[name="gigi_kalkulus"]').val(savedData.kalkulus);
                }

                if (savedData.gigi_status) {
                    for (const [toothNo, statusStr] of Object.entries(savedData.gigi_status)) {
                        if (statusStr !== 'NORMAL') {
                            let inputHidden = $('#input-gigi-' + toothNo);
                            inputHidden.val(statusStr);
                            let statuses = statusStr.split(',');
                            let box = $(`[data-tooth="${toothNo}"]`);

                            box.removeClass('tooth-normal');
                            const colorMap = {'KARIES': 'var(--tooth-red)', 'TAMBALAN': 'var(--tooth-blue)', 'HILANG': 'var(--tooth-dark)', 'SISA_AKAR': 'var(--tooth-gray)'};
                            let activeColors = statuses.map(s => colorMap[s]);
                            box.css({'color': '#ffffff', 'text-shadow': '0 1px 2px rgba(0,0,0,0.6)'});

                            if(activeColors.length === 1) {
                                box.css('background-color', activeColors[0]);
                            } else {
                                let gradient = 'linear-gradient(135deg, ', step = 100 / activeColors.length, stops = [];
                                for(let i=0; i < activeColors.length; i++) {
                                    stops.push(`${activeColors[i]} ${i*step}%`);
                                    stops.push(`${activeColors[i]} ${(i+1)*step}%`);
                                }
                                box.css('background-image', gradient + stops.join(', ') + ')');
                            }

                            let conditionOpts = {'KARIES': 'Karies (Berlubang)', 'TAMBALAN': 'Tumpatan (Tambalan)', 'HILANG': 'Hilang / Dicabut', 'SISA_AKAR': 'Sisa Akar'};
                            let displayStatus = statuses.map(s => `<span class="ent-badge-pill me-1" style="background: rgba(79, 70, 229, 0.14); color: #818cf8; border: 1px solid rgba(79, 70, 229, 0.35);">${conditionOpts[s]}</span>`).join('');
                            let catatanVal = savedData.gigi_catatan[toothNo] || '';

                            let row = `<tr id="log-gigi-${toothNo}">
                                <td class="text-center fw-bold align-middle" style="font-family: 'JetBrains Mono', monospace;">${toothNo}</td>
                                <td class="align-middle">${displayStatus}</td>
                                <td class="align-middle"><input type="text" name="catatan_gigi[${toothNo}]" class="form-control form-control-sm" value="${catatanVal}"></td>
                            </tr>`;
                            $('#tabel-log-gigi tbody').append(row);
                        }
                    }
                }
            @endif
        @endif
    });
</script>
