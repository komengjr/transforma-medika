<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class SatuSehatService
{
    public function getConfig(string $faskesCode)
    {
        if (!Schema::hasTable('ss_config')) {
            return null;
        }

        return DB::table('ss_config')
            ->whereRaw('UPPER(TRIM(ss_faskes_code)) = ?', [strtoupper(trim($faskesCode))])
            ->where('ss_status', 1)
            ->first();
    }

    public function getAccessToken(string $faskesCode, bool $forceRefresh = false): ?string
    {
        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return null;
        }

        $isStillValid = !$forceRefresh
            && !empty($cfg->ss_access_token)
            && !empty($cfg->ss_token_expired_at)
            && Carbon::parse($cfg->ss_token_expired_at)->subMinutes(2)->isFuture();

        if ($isStillValid) {
            return $cfg->ss_access_token;
        }

        $startMs = (int) round(microtime(true) * 1000);
        $url = rtrim($cfg->ss_auth_url, '/') . '/accesstoken?grant_type=client_credentials';

        $response = Http::asForm()
            ->timeout(25)
            ->post($url, [
                'client_id'     => $cfg->ss_client_id,
                'client_secret' => $cfg->ss_client_secret,
            ]);

        $durationMs = (int) round(microtime(true) * 1000) - $startMs;
        $body = $response->json();

        $this->writeLog([
            'ss_faskes_code'   => strtoupper(trim($faskesCode)),
            'no_registrasi'    => null,
            'resource_type'    => 'OAuthToken',
            'http_method'      => 'POST',
            'endpoint_url'     => $url,
            'http_status_code' => $response->status(),
            'request_payload'  => json_encode(['grant_type' => 'client_credentials', 'client_id' => $cfg->ss_client_id]),
            'response_payload' => $response->body(),
            'duration_ms'      => $durationMs,
            'triggered_by'     => auth()->id() ? (string) auth()->id() : 'system',
        ]);

        if (!$response->successful() || empty($body['access_token'])) {
            return null;
        }

        $expiresIn = (int) ($body['expires_in'] ?? 3500);
        $expiredAt = Carbon::now()->addSeconds(max(60, $expiresIn));

        DB::table('ss_config')
            ->where('id_ss_config', $cfg->id_ss_config)
            ->update([
                'ss_access_token'     => $body['access_token'],
                'ss_token_expired_at' => $expiredAt,
                'updated_at'          => Carbon::now(),
            ]);

        return $body['access_token'];
    }

    public function requestFhir(
        string $faskesCode,
        string $method,
        string $path,
        array $payload = [],
        ?string $noRegistrasi = null,
        string $resourceType = 'FHIR'
    ): array {
        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'status' => 0, 'data' => null, 'error' => 'Konfigurasi ss_config tidak ditemukan'];
        }

        $token = $this->getAccessToken($faskesCode);
        if (!$token) {
            return ['ok' => false, 'status' => 401, 'data' => null, 'error' => 'Gagal mendapatkan access_token OAuth2'];
        }

        $url = rtrim($cfg->ss_base_url, '/') . '/' . ltrim($path, '/');
        $startMs = (int) round(microtime(true) * 1000);

        $client = Http::withToken($token)
            ->acceptJson()
            ->contentType('application/json')
            ->timeout(30);

        $httpMethod = strtoupper($method);
        switch ($httpMethod) {
            case 'GET':
                $response = $client->get($url, $payload);
                break;
            case 'PUT':
                $response = $client->put($url, $payload);
                break;
            case 'PATCH':
                $response = $client->patch($url, $payload);
                break;
            default:
                $response = $client->post($url, $payload);
                break;
        }

        $durationMs = (int) round(microtime(true) * 1000) - $startMs;

        $this->writeLog([
            'ss_faskes_code'   => strtoupper(trim($faskesCode)),
            'no_registrasi'    => $noRegistrasi,
            'resource_type'    => $resourceType,
            'http_method'      => $httpMethod,
            'endpoint_url'     => $url,
            'http_status_code' => $response->status(),
            'request_payload'  => $httpMethod === 'GET' ? json_encode($payload) : json_encode($payload, JSON_UNESCAPED_SLASHES),
            'response_payload' => $response->body(),
            'duration_ms'      => $durationMs,
            'triggered_by'     => auth()->id() ? (string) auth()->id() : 'system',
        ]);

        $json = $response->json();

        if (!$response->successful()) {
            $errMsg = data_get($json, 'issue.0.diagnostics')
                ?: data_get($json, 'issue.0.details.text')
                ?: ('HTTP ' . $response->status());

            return [
                'ok'     => false,
                'status' => $response->status(),
                'data'   => $json,
                'error'  => $errMsg,
            ];
        }

        return [
            'ok'     => true,
            'status' => $response->status(),
            'data'   => $json,
            'error'  => null,
        ];
    }

    public function lookupPatientByNik(string $faskesCode, string $nik): ?string
    {
        $res = $this->requestFhir($faskesCode, 'GET', 'Patient', [
            'identifier' => 'https://fhir.kemkes.go.id/id/nik|' . trim($nik),
        ], null, 'PatientLookup');

        if (!$res['ok']) {
            return null;
        }

        return data_get($res['data'], 'entry.0.resource.id');
    }

    public function lookupPractitionerByNik(string $faskesCode, string $nik): ?string
    {
        $res = $this->requestFhir($faskesCode, 'GET', 'Practitioner', [
            'identifier' => 'https://fhir.kemkes.go.id/id/nik|' . trim($nik),
        ], null, 'PractitionerLookup');

        if (!$res['ok']) {
            return null;
        }

        return data_get($res['data'], 'entry.0.resource.id');
    }

    public function registerLocation(int $idSsLocation): array
    {
        if (!Schema::hasTable('ss_location')) {
            return ['ok' => false, 'message' => 'Tabel ss_location tidak ditemukan'];
        }

        $loc = DB::table('ss_location')->where('id_ss_location', $idSsLocation)->first();
        if (!$loc) {
            return ['ok' => false, 'message' => 'Data ss_location tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($loc->ss_faskes_code ?? ''));
        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $orgId = !empty($loc->managing_org_ihs_id ?? '')
            ? trim($loc->managing_org_ihs_id)
            : trim($cfg->ss_organization_id ?? '');

        if (empty($orgId)) {
            return ['ok' => false, 'message' => 'Organization IHS ID kosong'];
        }

        $typeCode    = !empty($loc->physical_type_code ?? '') ? trim($loc->physical_type_code) : 'ro';
        $typeDisplay = !empty($loc->physical_type_display ?? '') ? trim($loc->physical_type_display) : 'Room';
        $roomCode    = trim($loc->internal_room_code ?? '');
        $roomName    = trim($loc->internal_room_name ?? '');

        $payload = [
            'resourceType' => 'Location',
            'status'       => 'active',
            'name'         => $roomName,
            'mode'         => 'instance',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/location/' . $orgId,
                    'value'  => $roomCode,
                ],
            ],
            'physicalType' => [
                'coding' => [
                    [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/location-physical-type',
                        'code'    => $typeCode,
                        'display' => $typeDisplay,
                    ],
                ],
            ],
            'managingOrganization' => [
                'reference' => 'Organization/' . $orgId,
            ],
        ];

        $ihsLocId = trim($loc->ihs_location_id ?? '');
        if ($ihsLocId !== '') {
            $payload['id'] = $ihsLocId;
            $res = $this->requestFhir($faskesCode, 'PUT', 'Location/' . urlencode($ihsLocId), $payload, null, 'Location');
        } else {
            $res = $this->requestFhir($faskesCode, 'POST', 'Location', $payload, null, 'Location');
        }

        if ($res['ok']) {
            $newId = data_get($res['data'], 'id') ?: ($ihsLocId !== '' ? $ihsLocId : null);
            $updateData = [
                'managing_org_ihs_id' => $orgId,
                'ihs_location_id'     => $newId,
                'updated_at'          => Carbon::now(),
            ];
            if (Schema::hasColumn('ss_location', 'sync_status')) {
                $updateData['sync_status'] = 1;
            }
            if (Schema::hasColumn('ss_location', 'last_synced_at')) {
                $updateData['last_synced_at'] = Carbon::now();
            }

            DB::table('ss_location')->where('id_ss_location', $idSsLocation)->update($updateData);

            return ['ok' => true, 'ihs_location_id' => $newId, 'message' => 'Location berhasil didaftarkan'];
        }

        return ['ok' => false, 'message' => $res['error']];
    }

    public function sendEncounter(int $idSsEncounter): array
    {
        $enc = DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->first();
        if (!$enc) {
            return ['ok' => false, 'message' => 'Data ss_encounter tidak ditemukan'];
        }

        $cfg = $this->getConfig($enc->ss_faskes_code);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        if (empty($enc->ihs_patient_id) || empty($enc->ihs_practitioner_id) || empty($enc->ihs_location_id)) {
            $msg = 'IHS Patient / Practitioner / Location belum lengkap';
            DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $patient = DB::table('ss_patient')->where('no_rm', $enc->no_rm)->first();
        $pract   = DB::table('ss_practitioner')->where('ihs_practitioner_id', $enc->ihs_practitioner_id)->first();
        $loc     = DB::table('ss_location')->where('ihs_location_id', $enc->ihs_location_id)->first();

        switch ($enc->encounter_class) {
            case 'IMP':
                $classDisplay = 'inpatient encounter';
                break;
            case 'EMER':
                $classDisplay = 'emergency';
                break;
            default:
                $classDisplay = 'ambulatory';
                break;
        }

        $encounterStatus = !empty($enc->encounter_status) ? trim($enc->encounter_status) : 'arrived';
        $encounterClass  = !empty($enc->encounter_class) ? trim($enc->encounter_class) : 'AMB';
        $startIso        = Carbon::parse($enc->period_start)->toIso8601String();
        $endIso          = !empty($enc->period_end) ? Carbon::parse($enc->period_end)->toIso8601String() : null;

        $statusHistory = [
            [
                'status' => $encounterStatus,
                'period' => [
                    'start' => $startIso,
                ],
            ],
        ];
        if ($endIso !== null) {
            $statusHistory[0]['period']['end'] = $endIso;
        }

        $payload = [
            'resourceType' => 'Encounter',
            'status'       => $encounterStatus,
            'class'        => [
                'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ActCode',
                'code'    => $encounterClass,
                'display' => $classDisplay,
            ],
            'subject' => [
                'reference' => 'Patient/' . trim($enc->ihs_patient_id),
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : $enc->no_rm,
            ],
            'participant' => [
                [
                    'type' => [
                        [
                            'coding' => [
                                [
                                    'system'  => 'http://terminology.hl7.org/CodeSystem/v3-ParticipationType',
                                    'code'    => 'ATND',
                                    'display' => 'attender',
                                ],
                            ],
                        ],
                    ],
                    'individual' => [
                        'reference' => 'Practitioner/' . trim($enc->ihs_practitioner_id),
                        'display'   => ($pract && !empty($pract->doctor_name)) ? $pract->doctor_name : 'Practitioner',
                    ],
                ],
            ],
            'period' => [
                'start' => $startIso,
            ],
            'location' => [
                [
                    'location' => [
                        'reference' => 'Location/' . trim($enc->ihs_location_id),
                        'display'   => ($loc && !empty($loc->internal_room_name)) ? $loc->internal_room_name : 'Location',
                    ],
                ],
            ],
            'statusHistory' => $statusHistory,
            'serviceProvider' => [
                'reference' => 'Organization/' . trim($cfg->ss_organization_id),
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/encounter/' . trim($cfg->ss_organization_id),
                    'value'  => trim($enc->no_registrasi),
                ],
            ],
        ];

        if ($endIso !== null) {
            $payload['period']['end'] = $endIso;
        }

        if (!empty($enc->ihs_encounter_id)) {
            $payload['id'] = trim($enc->ihs_encounter_id);
            $res = $this->requestFhir(
                $enc->ss_faskes_code,
                'PUT',
                'Encounter/' . urlencode(trim($enc->ihs_encounter_id)),
                $payload,
                $enc->no_registrasi,
                'Encounter'
            );
        } else {
            $res = $this->requestFhir(
                $enc->ss_faskes_code,
                'POST',
                'Encounter',
                $payload,
                $enc->no_registrasi,
                'Encounter'
            );
        }

        if ($res['ok']) {
            $ihsEncId = data_get($res['data'], 'id') ?: $enc->ihs_encounter_id;
            DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
                'ihs_encounter_id'   => $ihsEncId,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            if ($ihsEncId && Schema::hasTable('ss_clinical_resource')) {
                DB::table('ss_clinical_resource')
                    ->where('no_registrasi', $enc->no_registrasi)
                    ->whereNull('ihs_encounter_id')
                    ->update(['ihs_encounter_id' => $ihsEncId]);
            }

            return ['ok' => true, 'ihs_encounter_id' => $ihsEncId, 'message' => 'Encounter berhasil dikirim'];
        }

        DB::table('ss_encounter')->where('id_ss_encounter', $idSsEncounter)->update([
            'sync_status'        => 'failed',
            'last_error_message' => $res['error'],
            'retry_count'        => DB::raw('retry_count + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $res['error']];
    }

    public function sendCondition(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Condition')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data Condition tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ''));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string) $row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $icdCode    = strtoupper(trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', ''))));
        $icdDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $icdCode)));
        $codeSystem = trim((string) ($row->code_system ?: 'http://hl7.org/fhir/sid/icd-10'));

        if ($icdCode === '' || $icdCode === '-') {
            $msg = 'Kode ICD-10 (code_value) kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $payload = [
            'resourceType' => 'Condition',
            'clinicalStatus' => [
                'coding' => [
                    [
                        'system'  => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                        'code'    => 'active',
                        'display' => 'Active',
                    ],
                ],
            ],
            'category' => [
                [
                    'coding' => [
                        [
                            'system'  => 'http://terminology.hl7.org/CodeSystem/condition-category',
                            'code'    => 'encounter-diagnosis',
                            'display' => 'Encounter Diagnosis',
                        ],
                    ],
                ],
            ],
            'code' => [
                'coding' => [
                    [
                        'system'  => $codeSystem,
                        'code'    => $icdCode,
                        'display' => $icdDisplay !== '' ? $icdDisplay : $icdCode,
                    ],
                ],
                'text' => $icdDisplay !== '' ? $icdDisplay : $icdCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'recordedDate' => Carbon::now()->toIso8601String(),
        ];

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'Condition/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'Condition'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'Condition',
                $payload,
                $row->no_registrasi,
                'Condition'
            );
        }

        if ($res['ok']) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $icdCode,
                'code_display'       => $icdDisplay !== '' ? $icdDisplay : $icdCode,
                'payload_json'       => json_encode($payload, JSON_UNESCAPED_SLASHES),
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'Condition berhasil dikirim'];
        }

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ihs_encounter_id'   => $ihsEncounterId,
            'payload_json'       => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'sync_status'        => 'failed',
            'last_error_message' => $res['error'],
            'retry_count'        => DB::raw('retry_count + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $res['error']];
    }

    public function sendObservation(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Observation')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data Observation tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ''));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string) $row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $loincCode    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $loincDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $loincCode)));
        $codeSystem   = trim((string) ($row->code_system ?: 'http://loinc.org'));

        if ($loincCode === '' || $loincCode === '-') {
            $msg = 'Kode LOINC (code_value) pada Observation kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $valNum  = data_get($decoded, 'valueQuantity.value');
        $valUnit = trim((string) data_get($decoded, 'valueQuantity.unit', data_get($decoded, 'valueQuantity.code', '')));

        if (!is_numeric($valNum)) {
            $msg = 'Nilai observasi (valueQuantity.value) tidak valid atau kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        if ($practitionerId !== '') {
            $performer = [
                [
                    'reference' => 'Practitioner/' . $practitionerId,
                    'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
                ],
            ];
        } else {
            $performer = [
                [
                    'reference' => 'Organization/' . trim((string) $cfg->ss_organization_id),
                    'display'   => $cfg->ss_faskes_name ?? 'Organization',
                ],
            ];
        }

        $nowIso = Carbon::now()->toIso8601String();
        $valueQuantity = [
            'value' => (float) $valNum,
        ];
        if ($valUnit !== '') {
            $valueQuantity['unit']   = $valUnit;
            $valueQuantity['system'] = 'http://unitsofmeasure.org';
            $valueQuantity['code']   = $valUnit;
        }

        $payload = [
            'resourceType' => 'Observation',
            'status'       => data_get($decoded, 'status', 'final'),
            'category'     => data_get($decoded, 'category', [
                [
                    'coding' => [
                        [
                            'system'  => 'http://terminology.hl7.org/CodeSystem/observation-category',
                            'code'    => 'vital-signs',
                            'display' => 'Vital Signs',
                        ],
                    ],
                ],
            ]),
            'code' => [
                'coding' => [
                    [
                        'system'  => $codeSystem,
                        'code'    => $loincCode,
                        'display' => $loincDisplay !== '' ? $loincDisplay : $loincCode,
                    ],
                ],
                'text' => $loincDisplay !== '' ? $loincDisplay : $loincCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'performer'         => $performer,
            'effectiveDateTime' => data_get($decoded, 'effectiveDateTime', $nowIso),
            'issued'            => data_get($decoded, 'issued', $nowIso),
            'valueQuantity'     => $valueQuantity,
        ];

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'Observation/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'Observation'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'Observation',
                $payload,
                $row->no_registrasi,
                'Observation'
            );
        }

        if ($res['ok']) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $loincCode,
                'code_display'       => $loincDisplay !== '' ? $loincDisplay : $loincCode,
                'payload_json'       => json_encode($payload, JSON_UNESCAPED_SLASHES),
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'Observation berhasil dikirim'];
        }

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ihs_encounter_id'   => $ihsEncounterId,
            'payload_json'       => json_encode($payload, JSON_UNESCAPED_SLASHES),
            'sync_status'        => 'failed',
            'last_error_message' => $res['error'],
            'retry_count'        => DB::raw('retry_count + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $res['error']];
    }

    public function sendProcedure(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Procedure')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data Procedure tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ($row->no_rm ?? '')));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        $rawPayload = $row->payload_json ?? ($row->fhir_payload ?? '');
        if (!empty($rawPayload)) {
            $tmp = json_decode((string) $rawPayload, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $procCode    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $procDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $procCode)));
        $codeSystem  = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://hl7.org/fhir/sid/icd-9-cm')));

        if ($procCode === '' || $procCode === '-') {
            $msg = 'Kode tindakan (code_value) pada Procedure kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $performer = [];
        if ($practitionerId !== '') {
            $performerItem = [
                'actor' => [
                    'reference' => 'Practitioner/' . $practitionerId,
                    'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
                ],
            ];

            if (!empty($cfg->ss_organization_id)) {
                $performerItem['onBehalfOf'] = [
                    'reference' => 'Organization/' . trim((string) $cfg->ss_organization_id),
                    'display'   => $cfg->ss_faskes_name ?? 'Organization',
                ];
            }

            $performer[] = $performerItem;
        }

        $nowIso = Carbon::now()->toIso8601String();
        $performedDateTime = data_get($decoded, 'performedDateTime');
        if (empty($performedDateTime)) {
            $performedDateTime = !empty($enc->period_start)
                ? Carbon::parse($enc->period_start)->toIso8601String()
                : $nowIso;
        }

        $payload = [
            'resourceType' => 'Procedure',
            'status'       => data_get($decoded, 'status', 'completed'),
            'code'         => [
                'coding' => [
                    [
                        'system'  => $codeSystem,
                        'code'    => $procCode,
                        'display' => $procDisplay !== '' ? $procDisplay : $procCode,
                    ],
                ],
                'text' => $procDisplay !== '' ? $procDisplay : $procCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'performedDateTime' => $performedDateTime,
        ];

        if (!empty($performer)) {
            $payload['performer'] = $performer;
        }

        $noteText = trim((string) ($row->note ?? data_get($decoded, 'note.0.text', '')));
        if ($noteText !== '') {
            $payload['note'] = [
                ['text' => $noteText],
            ];
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);
        $existingId = trim((string) ($row->ihs_resource_id ?? ''));

        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'Procedure/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'Procedure'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'Procedure',
                $payload,
                $row->no_registrasi,
                'Procedure'
            );
        }

        if ($res['ok']) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            $updateData = [
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $procCode,
                'code_display'       => $procDisplay !== '' ? $procDisplay : $procCode,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ];
            if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
                $updateData['payload_json'] = $encodedPayload;
            }
            if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                $updateData['fhir_payload'] = $encodedPayload;
            }

            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update($updateData);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'Procedure berhasil dikirim'];
        }

        $failData = [
            'ihs_encounter_id'   => $ihsEncounterId,
            'sync_status'        => 'failed',
            'last_error_message' => $res['error'],
            'retry_count'        => DB::raw('retry_count + 1'),
            'updated_at'         => Carbon::now(),
        ];
        if (Schema::hasColumn('ss_clinical_resource', 'payload_json')) {
            $failData['payload_json'] = $encodedPayload;
        }
        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
            $failData['fhir_payload'] = $encodedPayload;
        }

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update($failData);

        return ['ok' => false, 'message' => $res['error']];
    }
    public function sendServiceRequest(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'ServiceRequest')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data ServiceRequest tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ''));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string)$row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $codeValue   = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $codeDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $codeValue)));
        $codeSystem  = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://snomed.info/sct')));

        if ($codeValue === '' || $codeValue === '-') {
            $msg = 'Kode pemeriksaan (code_value) pada ServiceRequest kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $orgId = trim((string) ($cfg->ss_organization_id ?? ''));

        $performer = [];
        if ($practitionerId !== '') {
            $performer[] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        } elseif ($orgId !== '') {
            $performer[] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Organization',
            ];
        }

        if (empty($performer)) {
            $msg = 'IHS Practitioner atau Organization ID untuk ServiceRequest.performer belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('retry_count + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $payload = [
            'resourceType' => 'ServiceRequest',
            'status'       => data_get($decoded, 'status', 'active'),
            'intent'       => data_get($decoded, 'intent', 'order'),
            'category'     => data_get($decoded, 'category', [
                [
                    'coding' => [
                        [
                            'system'  => 'http://snomed.info/sct',
                            'code'    => '108252007',
                            'display' => 'Laboratory procedure',
                        ],
                    ],
                ],
            ]),
            'code' => [
                'coding' => [
                    [
                        'system'  => $codeSystem,
                        'code'    => $codeValue,
                        'display' => $codeDisplay !== '' ? $codeDisplay : $codeValue,
                    ],
                ],
                'text' => $codeDisplay !== '' ? $codeDisplay : $codeValue,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'authoredOn' => data_get($decoded, 'authoredOn', Carbon::now()->toIso8601String()),
            'performer'  => $performer,
        ];

        if ($practitionerId !== '') {
            $payload['requester'] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'ServiceRequest/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'ServiceRequest'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'ServiceRequest',
                $payload,
                $row->no_registrasi,
                'ServiceRequest'
            );
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if ($res['ok']) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ss_faskes_code'     => $faskesCode,
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $codeValue,
                'code_display'       => $codeDisplay !== '' ? $codeDisplay : $codeValue,
                'payload_json'       => $encodedPayload,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'ServiceRequest berhasil dikirim'];
        }

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ss_faskes_code'     => $faskesCode,
            'ihs_encounter_id'   => $ihsEncounterId,
            'payload_json'       => $encodedPayload,
            'sync_status'        => 'failed',
            'last_error_message' => $res['error'],
            'retry_count'        => DB::raw('retry_count + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $res['error']];
    }
    public function sendMedicationRequest(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'MedicationRequest')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data MedicationRequest tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ''));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string) $row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.code', ''))));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.display', $medCode))));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'medicationCodeableConcept.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            $msg = 'Kode obat (KFA / code_value) pada MedicationRequest kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $orgId = trim((string) ($cfg->ss_organization_id ?? ''));

        // Cari atau kirim resource Medication agar mendapatkan ihs_resource_id untuk medicationReference
        $medRow = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'Medication')
            ->where('code_value', $medCode)
            ->orderBy('id_ss_resource', 'DESC')
            ->first();

        if (!$medRow) {
            $medRow = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $row->no_registrasi)
                ->where('resource_type', 'Medication')
                ->whereNotNull('ihs_resource_id')
                ->orderBy('id_ss_resource', 'DESC')
                ->first();
        }

        $medPayload = [
            'resourceType' => 'Medication',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                ],
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use'    => 'official',
                    'value'  => $medCode . '-' . $row->no_registrasi . '-' . $recordId,
                ],
            ],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $medCode,
                    'display' => $medDisplay !== '' ? $medDisplay : $medCode,
                ]],
                'text' => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'status' => 'active',
            'extension' => [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code'    => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ],
            ],
        ];

        $medIhsId   = trim((string) ($medRow->ihs_resource_id ?? ''));
        $medLastErr = '';

        if ($medIhsId === '') {
            $medRes = $this->requestFhir(
                $faskesCode,
                'POST',
                'Medication',
                $medPayload,
                $row->no_registrasi,
                'Medication'
            );

            $medEncoded = json_encode($medPayload, JSON_UNESCAPED_SLASHES);
            if (!empty($medRes['ok'])) {
                $medIhsId = trim((string) (
                    data_get($medRes['data'], 'id')
                    ?? data_get($medRes['data'], 'resource.id')
                    ?? ''
                ));

                $medVals = [
                    'ss_faskes_code'     => $faskesCode,
                    'no_registrasi'      => $row->no_registrasi,
                    'ihs_encounter_id'   => $ihsEncounterId,
                    'resource_type'      => 'Medication',
                    'internal_ref_id'    => $medRow->internal_ref_id ?? ('MED-' . ($row->internal_ref_id ?: $recordId)),
                    'ihs_resource_id'    => $medIhsId !== '' ? $medIhsId : null,
                    'code_system'        => $codeSystem,
                    'code_value'         => $medCode,
                    'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                    'payload_json'       => $medEncoded,
                    'sync_status'        => $medIhsId !== '' ? 'success' : 'failed',
                    'last_error_message' => $medIhsId !== '' ? null : 'ID resource Medication tidak ditemukan pada respons SATUSEHAT',
                    'synced_at'          => $medIhsId !== '' ? Carbon::now() : null,
                    'updated_at'         => Carbon::now(),
                ];
                $cleanMed = [];
                foreach ($medVals as $col => $val) {
                    if (Schema::hasColumn('ss_clinical_resource', $col)) {
                        $cleanMed[$col] = $val;
                    }
                }
                if ($medRow) {
                    DB::table('ss_clinical_resource')->where('id_ss_resource', $medRow->id_ss_resource)->update($cleanMed);
                } elseif (!empty($cleanMed)) {
                    if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                        $cleanMed['created_at'] = Carbon::now();
                    }
                    DB::table('ss_clinical_resource')->insert($cleanMed);
                }

                if ($medIhsId === '') {
                    $medLastErr = 'Respons POST Medication sukses namun field id kosong';
                }
            } else {
                $medLastErr = trim((string) ($medRes['error'] ?? 'Gagal POST Medication'));
            }
        }

        if ($medIhsId === '') {
            $msg = 'Gagal mendapatkan ID resource Medication dari SATUSEHAT untuk MedicationRequest.medicationReference'
                . ($medLastErr !== '' ? ' (' . $medLastErr . ')' : '');
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $qtyVal  = (float) (data_get($decoded, 'dispenseRequest.quantity.value', 1) ?: 1);
        $qtyUnit = trim((string) data_get($decoded, 'dispenseRequest.quantity.unit', 'Tablet'));
        $qtyCode = trim((string) data_get($decoded, 'dispenseRequest.quantity.code', 'TAB'));
        $qtySys  = trim((string) data_get($decoded, 'dispenseRequest.quantity.system', 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm'));
        $sigText = trim((string) data_get($decoded, 'dosageInstruction.0.text', 'Sesuai anjuran dokter'));

        $reqIdentifierValue = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?? '')));
        if ($reqIdentifierValue === '') {
            $reqIdentifierValue = 'REQ-' . ($row->no_registrasi ?? $recordId) . '-' . $medCode . '-' . $recordId;
        }

        $categoryDecoded = data_get($decoded, 'category');
        $categoryPayload = (is_array($categoryDecoded) && !empty($categoryDecoded))
            ? $categoryDecoded
            : [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/medicationrequest-category',
                    'code'    => 'outpatient',
                    'display' => 'Outpatient',
                ]],
            ]];

        $dosageDecoded   = data_get($decoded, 'dosageInstruction');
        $firstDosageText = trim((string) data_get($dosageDecoded, '0.text', ''));
        $dosagePayload   = (is_array($dosageDecoded) && !empty($dosageDecoded) && $firstDosageText !== '')
            ? $dosageDecoded
            : [[
                'sequence' => 1,
                'text'     => $sigText !== '' ? $sigText : 'Sesuai anjuran dokter',
            ]];

        $dispenseDecoded = data_get($decoded, 'dispenseRequest');
        $dispenseQtyVal  = (float) data_get($dispenseDecoded, 'quantity.value', 0);
        $dispensePayload = (is_array($dispenseDecoded) && $dispenseQtyVal > 0)
            ? $dispenseDecoded
            : [
                'quantity' => [
                    'value'  => max(1, $qtyVal),
                    'unit'   => $qtyUnit !== '' ? $qtyUnit : 'Tablet',
                    'system' => $qtySys !== '' ? $qtySys : 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                    'code'   => $qtyCode !== '' ? $qtyCode : 'TAB',
                ],
            ];

        $authoredOnRaw = trim((string) data_get($decoded, 'authoredOn', ''));
        $authoredOnIso = $authoredOnRaw !== '' ? $authoredOnRaw : Carbon::now()->toIso8601String();

        $payload = [
            'resourceType' => 'MedicationRequest',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId,
                    'use'    => 'official',
                    'value'  => $reqIdentifierValue,
                ],
            ],
            'status' => data_get($decoded, 'status', 'active'),
            'intent' => data_get($decoded, 'intent', 'order'),
            'category' => $categoryPayload,
            'medicationReference' => [
                'reference' => 'Medication/' . $medIhsId,
                'display'   => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'authoredOn'        => $authoredOnIso,
            'dosageInstruction' => $dosagePayload,
            'dispenseRequest'   => $dispensePayload,
        ];

        if ($practitionerId !== '') {
            $payload['requester'] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'MedicationRequest/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'MedicationRequest'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'MedicationRequest',
                $payload,
                $row->no_registrasi,
                'MedicationRequest'
            );
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if (!empty($res['ok'])) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ss_faskes_code'     => $faskesCode,
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $medCode,
                'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                'payload_json'       => $encodedPayload,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'MedicationRequest berhasil dikirim'];
        }

        $errMsg = trim((string) ($res['error'] ?? 'Gagal mengirim MedicationRequest ke SATUSEHAT'));

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ss_faskes_code'     => $faskesCode,
            'ihs_encounter_id'   => $ihsEncounterId,
            'payload_json'       => $encodedPayload,
            'sync_status'        => 'failed',
            'last_error_message' => $errMsg,
            'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $errMsg];
    }
    public function sendMedicationDispense(int $recordId, ?string $ihsMedReqId = null): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'MedicationDispense')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data MedicationDispense tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ''));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            $msg = 'IHS Patient atau IHS Encounter belum tersedia';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string) $row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.code', ''))));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.display', $medCode))));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'medicationCodeableConcept.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            $msg = 'Kode obat (KFA / code_value) pada MedicationDispense kosong';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $orgId = trim((string) ($cfg->ss_organization_id ?? ''));

        // Cari atau kirim resource Medication agar mendapatkan ihs_resource_id
        $medRow = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'Medication')
            ->where('code_value', $medCode)
            ->orderBy('id_ss_resource', 'DESC')
            ->first();

        if (!$medRow) {
            $medRow = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $row->no_registrasi)
                ->where('resource_type', 'Medication')
                ->whereNotNull('ihs_resource_id')
                ->orderBy('id_ss_resource', 'DESC')
                ->first();
        }

        $medPayload = [
            'resourceType' => 'Medication',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                ],
            ],
            'identifier' => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use'    => 'official',
                    'value'  => $medCode . '-' . $row->no_registrasi . '-' . $recordId,
                ],
            ],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $medCode,
                    'display' => $medDisplay !== '' ? $medDisplay : $medCode,
                ]],
                'text' => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'status' => 'active',
            'extension' => [
                [
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code'    => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ],
            ],
        ];

        $medIhsId   = trim((string) ($medRow->ihs_resource_id ?? ''));
        $medLastErr = '';

        if ($medIhsId === '') {
            $medRes = $this->requestFhir(
                $faskesCode,
                'POST',
                'Medication',
                $medPayload,
                $row->no_registrasi,
                'Medication'
            );

            $medEncoded = json_encode($medPayload, JSON_UNESCAPED_SLASHES);
            if (!empty($medRes['ok'])) {
                $medIhsId = trim((string) (
                    data_get($medRes['data'], 'id')
                    ?? data_get($medRes['data'], 'resource.id')
                    ?? ''
                ));

                $medVals = [
                    'ss_faskes_code'     => $faskesCode,
                    'no_registrasi'      => $row->no_registrasi,
                    'ihs_encounter_id'   => $ihsEncounterId,
                    'resource_type'      => 'Medication',
                    'internal_ref_id'    => $medRow->internal_ref_id ?? ('MED-' . ($row->internal_ref_id ?: $recordId)),
                    'ihs_resource_id'    => $medIhsId !== '' ? $medIhsId : null,
                    'code_system'        => $codeSystem,
                    'code_value'         => $medCode,
                    'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                    'payload_json'       => $medEncoded,
                    'sync_status'        => $medIhsId !== '' ? 'success' : 'failed',
                    'last_error_message' => $medIhsId !== '' ? null : 'ID resource Medication tidak ditemukan pada respons SATUSEHAT',
                    'synced_at'          => $medIhsId !== '' ? Carbon::now() : null,
                    'updated_at'         => Carbon::now(),
                ];
                $cleanMed = [];
                foreach ($medVals as $col => $val) {
                    if (Schema::hasColumn('ss_clinical_resource', $col)) {
                        $cleanMed[$col] = $val;
                    }
                }
                if ($medRow) {
                    DB::table('ss_clinical_resource')->where('id_ss_resource', $medRow->id_ss_resource)->update($cleanMed);
                } elseif (!empty($cleanMed)) {
                    if (Schema::hasColumn('ss_clinical_resource', 'created_at')) {
                        $cleanMed['created_at'] = Carbon::now();
                    }
                    DB::table('ss_clinical_resource')->insert($cleanMed);
                }

                if ($medIhsId === '') {
                    $medLastErr = 'Respons POST Medication sukses namun field id kosong';
                }
            } else {
                $medLastErr = trim((string) ($medRes['error'] ?? 'Gagal POST Medication'));
            }
        }

        if ($medIhsId === '') {
            $msg = 'Gagal mendapatkan ID resource Medication dari SATUSEHAT untuk MedicationDispense.medicationReference'
                . ($medLastErr !== '' ? ' (' . $medLastErr . ')' : '');
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        // Cari IHS ID MedicationRequest (wajib untuk authorizingPrescription)
        $medReqRefId = trim((string) ($ihsMedReqId ?? ''));
        if ($medReqRefId === '') {
            $reqQuery = DB::table('ss_clinical_resource')
                ->where('no_registrasi', $row->no_registrasi)
                ->where('resource_type', 'MedicationRequest')
                ->whereNotNull('ihs_resource_id')
                ->where('ihs_resource_id', '!=', '');

            if (!empty($row->internal_ref_id)) {
                $reqRefId = str_replace('DISP-', 'REQ-', (string) $row->internal_ref_id);
                $exactReq = (clone $reqQuery)->where('internal_ref_id', $reqRefId)->orderBy('id_ss_resource', 'DESC')->first();
                if ($exactReq) {
                    $medReqRefId = trim((string) $exactReq->ihs_resource_id);
                }
            }

            if ($medReqRefId === '') {
                $byCodeReq = (clone $reqQuery)->where('code_value', $medCode)->orderBy('id_ss_resource', 'DESC')->first();
                if ($byCodeReq) {
                    $medReqRefId = trim((string) $byCodeReq->ihs_resource_id);
                }
            }

            if ($medReqRefId === '') {
                $anyReq = $reqQuery->orderBy('id_ss_resource', 'DESC')->first();
                if ($anyReq) {
                    $medReqRefId = trim((string) $anyReq->ihs_resource_id);
                }
            }
        }

        if ($medReqRefId === '') {
            $msg = 'IHS Resource ID MedicationRequest belum tersedia untuk MedicationDispense.authorizingPrescription (pastikan MedicationRequest berhasil terkirim terlebih dahulu)';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $performer = [];
        if ($practitionerId !== '') {
            $performer[] = [
                'actor' => [
                    'reference' => 'Practitioner/' . $practitionerId,
                    'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Petugas Farmasi',
                ],
            ];
        } elseif ($orgId !== '') {
            $performer[] = [
                'actor' => [
                    'reference' => 'Organization/' . $orgId,
                    'display'   => $cfg->ss_faskes_name ?? 'Farmasi',
                ],
            ];
        }

        $qtyVal  = (float) (data_get($decoded, 'quantity.value', 1) ?: 1);
        $qtyUnit = trim((string) data_get($decoded, 'quantity.unit', 'Tablet'));
        $qtyCode = trim((string) data_get($decoded, 'quantity.code', 'TAB'));
        $qtySys  = trim((string) data_get($decoded, 'quantity.system', 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm'));
        $nowIso  = Carbon::now()->toIso8601String();

        $dispIdentifierValue = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?? '')));
        if ($dispIdentifierValue === '') {
            $dispIdentifierValue = 'DISP-' . ($row->no_registrasi ?? $recordId) . '-' . $medCode . '-' . $recordId;
        }

        $dispIdentifierSystem = 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId;

        $payload = [
            'resourceType' => 'MedicationDispense',
            'identifier'   => [
                [
                    'system' => $dispIdentifierSystem,
                    'use'    => 'official',
                    'value'  => $dispIdentifierValue,
                ],
            ],
            'status' => data_get($decoded, 'status', 'completed'),
            'medicationReference' => [
                'reference' => 'Medication/' . $medIhsId,
                'display'   => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'context' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'authorizingPrescription' => [
                [
                    'reference' => 'MedicationRequest/' . $medReqRefId,
                ],
            ],
            'quantity' => [
                'value'  => max(1, $qtyVal),
                'unit'   => $qtyUnit !== '' ? $qtyUnit : 'Tablet',
                'system' => $qtySys !== '' ? $qtySys : 'http://terminology.hl7.org/CodeSystem/v3-orderableDrugForm',
                'code'   => $qtyCode !== '' ? $qtyCode : 'TAB',
            ],
            'whenHandedOver' => data_get($decoded, 'whenHandedOver', $nowIso),
        ];

        if (!empty($performer)) {
            $payload['performer'] = $performer;
        }

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'MedicationDispense/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'MedicationDispense'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'MedicationDispense',
                $payload,
                $row->no_registrasi,
                'MedicationDispense'
            );
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if (!empty($res['ok'])) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ss_faskes_code'     => $faskesCode,
                'ihs_encounter_id'   => $ihsEncounterId,
                'ihs_resource_id'    => $newId,
                'code_system'        => $codeSystem,
                'code_value'         => $medCode,
                'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                'payload_json'       => $encodedPayload,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'MedicationDispense berhasil dikirim'];
        }

        $errMsg = trim((string) ($res['error'] ?? 'Gagal mengirim MedicationDispense ke SATUSEHAT'));

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ss_faskes_code'     => $faskesCode,
            'ihs_encounter_id'   => $ihsEncounterId,
            'payload_json'       => $encodedPayload,
            'sync_status'        => 'failed',
            'last_error_message' => $errMsg,
            'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $errMsg];
    }
    public function sendEpisodeOfCare(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'EpisodeOfCare')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data EpisodeOfCare tidak ditemukan'];
        }

        $faskesCode = strtoupper(trim($row->ss_faskes_code ?? ''));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['ok' => false, 'message' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = Schema::hasTable('ss_encounter') && !empty($row->no_registrasi)
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $ihsPatientId = trim((string) ($enc->ihs_patient_id ?? ''));
        if ($ihsPatientId === '') {
            $msg = 'IHS Patient belum tersedia untuk registrasi ini';
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'sync_status'        => 'failed',
                'last_error_message' => $msg,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ]);
            return ['ok' => false, 'message' => $msg];
        }

        $decoded = [];
        if (!empty($row->payload_json)) {
            $tmp = json_decode((string) $row->payload_json, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        $orgId = trim((string) ($cfg->ss_organization_id ?? ''));
        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $eocStatus = trim((string) data_get($decoded, 'status', 'active'));
        $typeCode = trim((string) ($row->code_value ?: data_get($decoded, 'type.0.coding.0.code', 'pac')));
        $typeDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'type.0.coding.0.display', 'Postacute Care')));
        $identifierValue = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?: ('EOC-' . $row->no_registrasi . '-' . $recordId))));

        $periodStart = trim((string) data_get($decoded, 'period.start', ''));
        $period = [
            'start' => $periodStart !== '' ? $periodStart : Carbon::now()->toIso8601String(),
        ];
        $periodEnd = trim((string) data_get($decoded, 'period.end', ''));
        if ($periodEnd !== '') {
            $period['end'] = $periodEnd;
        }

        $payload = [
            'resourceType' => 'EpisodeOfCare',
            'identifier'   => [
                [
                    'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $orgId,
                    'use'    => 'official',
                    'value'  => $identifierValue,
                ],
            ],
            'status' => $eocStatus !== '' ? $eocStatus : 'active',
            'type'   => [
                [
                    'coding' => [
                        [
                            'system'  => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                            'code'    => $typeCode !== '' ? $typeCode : 'pac',
                            'display' => $typeDisplay !== '' ? $typeDisplay : 'Postacute Care',
                        ],
                    ],
                ],
            ],
            'patient' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => trim((string) data_get($decoded, 'patient.display', $ihsPatientId)),
            ],
            'period' => $period,
        ];

        if ($orgId !== '') {
            $payload['managingOrganization'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Faskes',
            ];
        }

        if ($practitionerId !== '') {
            $payload['careManager'] = [
                'reference' => 'Practitioner/' . $practitionerId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        $diagnosis = data_get($decoded, 'diagnosis');
        if (is_array($diagnosis) && !empty($diagnosis)) {
            $payload['diagnosis'] = $diagnosis;
        }

        $existingId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingId !== '') {
            $payload['id'] = $existingId;
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                'EpisodeOfCare/' . urlencode($existingId),
                $payload,
                $row->no_registrasi,
                'EpisodeOfCare'
            );
        } else {
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                'EpisodeOfCare',
                $payload,
                $row->no_registrasi,
                'EpisodeOfCare'
            );
        }

        $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

        if (!empty($res['ok'])) {
            $newId = data_get($res['data'], 'id') ?: ($existingId !== '' ? $existingId : null);
            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
                'ss_faskes_code'     => $faskesCode,
                'ihs_encounter_id'   => $enc->ihs_encounter_id ?? $row->ihs_encounter_id,
                'ihs_resource_id'    => $newId,
                'code_system'        => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                'code_value'         => $typeCode,
                'code_display'       => $typeDisplay,
                'payload_json'       => $encodedPayload,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ]);

            return ['ok' => true, 'ihs_resource_id' => $newId, 'message' => 'EpisodeOfCare berhasil dikirim'];
        }

        $errMsg = trim((string) ($res['error'] ?? 'Gagal mengirim EpisodeOfCare ke SATUSEHAT'));

        DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update([
            'ss_faskes_code'     => $faskesCode,
            'ihs_encounter_id'   => $enc->ihs_encounter_id ?? $row->ihs_encounter_id,
            'payload_json'       => $encodedPayload,
            'sync_status'        => 'failed',
            'last_error_message' => $errMsg,
            'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
            'updated_at'         => Carbon::now(),
        ]);

        return ['ok' => false, 'message' => $errMsg];
    }
    protected function writeLog(array $data): void
    {
        if (!Schema::hasTable('ss_api_log')) {
            return;
        }

        DB::table('ss_api_log')->insert(array_merge($data, [
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]));
    }
}
