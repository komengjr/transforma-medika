<?php

namespace App\Services;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class SatuSehatService
{
    // Di SatuSehatService
    public function lookupActiveEpisodeOfCareId(string $faskesCode, string $ihsPatientId, string $typeCode = 'pac'): ?string
    {
        $ihsPatientId = trim($ihsPatientId);
        if ($ihsPatientId === '') {
            return null;
        }

        $query = 'EpisodeOfCare?patient=' . urlencode($ihsPatientId) . '&status=active';
        $res = $this->requestFhir($faskesCode, 'GET', $query, [], null, 'EpisodeOfCare');
        if (empty($res['ok'])) {
            return null;
        }

        $entries = data_get($res['data'], 'entry', []);
        if (!is_array($entries)) {
            return null;
        }

        foreach ($entries as $entry) {
            $resource = data_get($entry, 'resource', []);
            $id = trim((string) data_get($resource, 'id', ''));
            $codings = data_get($resource, 'type.0.coding', []);
            if ($id === '') {
                continue;
            }
            foreach ($codings as $coding) {
                if (strtolower((string) data_get($coding, 'code', '')) === strtolower($typeCode)) {
                    return $id;
                }
            }
        }

        return null;
    }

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
        ?array $payload = [],
        ?string $noRegistrasi = null,
        ?string $resourceType = 'FHIR'
    ): array {
        $payload = $payload ?? [];
        $resourceType = trim((string) ($resourceType ?? '')) !== '' ? trim((string) $resourceType) : 'FHIR';
        $cleanFaskes = strtoupper(trim($faskesCode));

        $cfg = $this->getConfig($cleanFaskes);
        if (!$cfg) {
            return ['ok' => false, 'status' => 0, 'data' => null, 'error' => 'Konfigurasi ss_config tidak ditemukan'];
        }

        $token = $this->getAccessToken($cleanFaskes);
        if (!$token) {
            return ['ok' => false, 'status' => 401, 'data' => null, 'error' => 'Gagal mendapatkan access_token OAuth2'];
        }

        $url = rtrim((string) $cfg->ss_base_url, '/') . '/' . ltrim($path, '/');
        $startMs = (int) round(microtime(true) * 1000);
        $httpMethod = strtoupper(trim($method));

        $client = Http::withToken($token)
            ->acceptJson()
            ->contentType('application/json')
            ->timeout(30);

        try {
            switch ($httpMethod) {
                case 'GET':
                    $response = empty($payload) ? $client->get($url) : $client->get($url, $payload);
                    break;
                case 'PUT':
                    $response = $client->put($url, $payload);
                    break;
                case 'PATCH':
                    $response = $client->patch($url, $payload);
                    break;
                case 'DELETE':
                    $response = empty($payload) ? $client->delete($url) : $client->delete($url, $payload);
                    break;
                default:
                    $response = $client->post($url, $payload);
                    break;
            }
        } catch (\Throwable $e) {
            $durationMs = (int) round(microtime(true) * 1000) - $startMs;
            $errMsg = 'HTTP request gagal: ' . $e->getMessage();

            $this->writeLog([
                'ss_faskes_code'   => $cleanFaskes,
                'no_registrasi'    => $noRegistrasi,
                'resource_type'    => $resourceType,
                'http_method'      => $httpMethod,
                'endpoint_url'     => $url,
                'http_status_code' => 0,
                'request_payload'  => $httpMethod === 'GET' ? json_encode($payload) : json_encode($payload, JSON_UNESCAPED_SLASHES),
                'response_payload' => json_encode(['error' => $errMsg], JSON_UNESCAPED_SLASHES),
                'duration_ms'      => $durationMs,
                'triggered_by'     => auth()->id() ? (string) auth()->id() : 'system',
            ]);

            return [
                'ok'     => false,
                'status' => 0,
                'data'   => null,
                'error'  => $errMsg,
            ];
        }

        $durationMs = (int) round(microtime(true) * 1000) - $startMs;

        $this->writeLog([
            'ss_faskes_code'   => $cleanFaskes,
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

            $ruleNumber = data_get($json, 'issue.0.details.coding.0.code')
                ?: data_get($json, 'issue.0.extension.0.valueString');

            if ($ruleNumber && stripos((string) $errMsg, (string) $ruleNumber) === false) {
                $errMsg .= ' (Rule Number: ' . $ruleNumber . ')';
            }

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

    public function sendClinicalResource(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->first();
        if (!$row) {
            return ['ok' => false, 'message' => 'Data resource klinis tidak ditemukan'];
        }

        switch (trim((string) ($row->resource_type ?? ''))) {
            case 'Condition':
                return $this->sendCondition($recordId);
            case 'Observation':
                return $this->sendObservation($recordId);
            case 'Procedure':
                return $this->sendProcedure($recordId);
            case 'ServiceRequest':
                return $this->sendServiceRequest($recordId);
            case 'Specimen':
                return $this->sendSpecimen($recordId);
            case 'ImagingStudy':
                return $this->sendImagingStudy($recordId);
            case 'DiagnosticReport':
                return $this->sendDiagnosticReport($recordId);
            case 'Medication':
                return $this->sendMedication($recordId);
            case 'MedicationRequest':
                return $this->sendMedicationRequest($recordId);
            case 'MedicationDispense':
                return $this->sendMedicationDispense($recordId);
            case 'MedicationStatement':
                return $this->sendMedicationStatement($recordId);
            case 'EpisodeOfCare':
                return $this->sendEpisodeOfCare($recordId);
            default:
                return ['ok' => false, 'message' => 'Tipe resource belum didukung: ' . ($row->resource_type ?? '-')];
        }
    }

    protected function resolveFaskesAndContext(object $row, ?string $preferredType = null): array
    {
        $faskesCode = strtoupper(trim((string) ($row->ss_faskes_code ?? '')));
        if ($faskesCode === '' && Schema::hasTable('ss_config')) {
            $faskesCode = strtoupper(trim((string) DB::table('ss_config')
                ->where('ss_status', 1)
                ->orderBy('id_ss_config')
                ->value('ss_faskes_code')));
        }

        $cfg = $this->getConfig($faskesCode);
        if (!$cfg) {
            return ['error' => 'Konfigurasi faskes tidak aktif'];
        }

        $enc = (Schema::hasTable('ss_encounter') && !empty($row->no_registrasi))
            ? DB::table('ss_encounter')->where('no_registrasi', $row->no_registrasi)->first()
            : null;

        $noRm = trim((string) ($enc->no_rm ?? ($row->no_rm ?? '')));
        $patient = (Schema::hasTable('ss_patient') && $noRm !== '')
            ? DB::table('ss_patient')->where('no_rm', $noRm)->first()
            : null;

        $ihsPatientId   = trim((string) ($patient->ihs_patient_id ?? ($enc->ihs_patient_id ?? '')));
        $ihsEncounterId = trim((string) ($row->ihs_encounter_id ?? ($enc->ihs_encounter_id ?? '')));

        $practitionerId = trim((string) ($enc->ihs_practitioner_id ?? ''));
        $practRow = ($practitionerId !== '' && Schema::hasTable('ss_practitioner'))
            ? DB::table('ss_practitioner')->where('ihs_practitioner_id', $practitionerId)->first()
            : null;

        $decoded = [];
        $rawPayload = $row->payload_json ?? ($row->fhir_payload ?? '');
        if (!empty($rawPayload)) {
            $tmp = json_decode((string) $rawPayload, true);
            if (is_array($tmp)) {
                $decoded = $tmp;
            }
        }

        return [
            'error'          => null,
            'faskes_code'    => $faskesCode,
            'cfg'            => $cfg,
            'enc'            => $enc,
            'patient'        => $patient,
            'ihs_patient_id' => $ihsPatientId,
            'ihs_enc_id'     => $ihsEncounterId,
            'pract_id'       => $practitionerId,
            'pract_row'      => $practRow,
            'decoded'        => $decoded,
            'resource_type'  => $preferredType ?: (string) ($row->resource_type ?? 'FHIR'),
        ];
    }

    protected function markResourceFailed(int $recordId, string $message, array $extraUpdate = []): array
    {
        if (Schema::hasTable('ss_clinical_resource')) {
            $update = array_merge([
                'sync_status'        => 'failed',
                'last_error_message' => $message,
                'retry_count'        => DB::raw('COALESCE(retry_count, 0) + 1'),
                'updated_at'         => Carbon::now(),
            ], $extraUpdate);

            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update($update);
        }

        return ['ok' => false, 'message' => $message];
    }

    protected function isValidUuid(?string $value): bool
    {
        $val = trim((string) ($value ?? ''));
        if ($val === '') {
            return false;
        }

        return (bool) preg_match(
            '/^[0-9a-f]{8}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{4}-[0-9a-f]{12}$/i',
            $val
        );
    }

    protected function pushAndPersistResource(
        int $recordId,
        string $faskesCode,
        string $fhirResourceType,
        array $payload,
        ?string $noRegistrasi,
        ?string $existingIhsId,
        array $successColumns = []
    ): array {
        $cleanId = trim((string) ($existingIhsId ?? ''));

        // Jika existingIhsId ada tapi bukan UUID valid, bersihkan di DB dan paksa POST
        if ($cleanId !== '' && !$this->isValidUuid($cleanId)) {
            $cleanId = '';
            DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $recordId)
                ->update([
                    'ihs_resource_id' => null,
                    'updated_at'      => Carbon::now(),
                ]);
        }

        if ($cleanId !== '') {
            $payload['id'] = $cleanId;
            $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);
            $res = $this->requestFhir(
                $faskesCode,
                'PUT',
                $fhirResourceType . '/' . urlencode($cleanId),
                $payload,
                $noRegistrasi,
                $fhirResourceType
            );
        } else {
            // Pastikan tidak ada sisa key 'id' saat POST resource baru
            unset($payload['id']);
            $encodedPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);
            $res = $this->requestFhir(
                $faskesCode,
                'POST',
                $fhirResourceType,
                $payload,
                $noRegistrasi,
                $fhirResourceType
            );
        }

        if (!empty($res['ok'])) {
            $rawReturnedId = trim((string) (
                data_get($res['data'], 'id')
                ?? data_get($res['data'], 'resource.id')
                ?? ($cleanId !== '' ? $cleanId : '')
            ));
            $newId = $this->isValidUuid($rawReturnedId) ? $rawReturnedId : ($cleanId !== '' ? $cleanId : '');

            $updateData = array_merge([
                'ihs_resource_id'    => $newId !== '' ? $newId : null,
                'payload_json'       => $encodedPayload,
                'sync_status'        => 'success',
                'last_error_message' => null,
                'synced_at'          => Carbon::now(),
                'updated_at'         => Carbon::now(),
            ], $successColumns);

            if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
                $updateData['fhir_payload'] = $encodedPayload;
            }

            DB::table('ss_clinical_resource')->where('id_ss_resource', $recordId)->update($updateData);

            return [
                'ok'              => true,
                'ihs_resource_id' => $newId !== '' ? $newId : null,
                'message'         => $fhirResourceType . ' berhasil dikirim',
            ];
        }

        $errMsg = trim((string) ($res['error'] ?? ('Gagal mengirim ' . $fhirResourceType . ' ke SATUSEHAT')));
        $failUpdate = [
            'payload_json' => $encodedPayload,
        ];
        if (Schema::hasColumn('ss_clinical_resource', 'fhir_payload')) {
            $failUpdate['fhir_payload'] = $encodedPayload;
        }

        $this->markResourceFailed($recordId, $errMsg, $failUpdate);

        return ['ok' => false, 'message' => $errMsg];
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

        $ctx = $this->resolveFaskesAndContext($row, 'Condition');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $patient    = $ctx['patient'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $icdCode    = strtoupper(trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', ''))));
        $icdDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $icdCode)));
        $codeSystem = trim((string) ($row->code_system ?: 'http://hl7.org/fhir/sid/icd-10'));

        if ($icdCode === '' || $icdCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode ICD-10 (code_value) kosong');
        }

        $payload = [
            'resourceType' => 'Condition',
            'clinicalStatus' => [
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/condition-clinical',
                    'code'    => 'active',
                    'display' => 'Active',
                ]],
            ],
            'category' => [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/condition-category',
                    'code'    => 'encounter-diagnosis',
                    'display' => 'Encounter Diagnosis',
                ]],
            ]],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $icdCode,
                    'display' => $icdDisplay !== '' ? $icdDisplay : $icdCode,
                ]],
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

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'Condition',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $icdCode,
                'code_display'     => $icdDisplay !== '' ? $icdDisplay : $icdCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'Observation');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded      = $ctx['decoded'];
        $cfg          = $ctx['cfg'];
        $patient      = $ctx['patient'];
        $practRow     = $ctx['pract_row'];
        $practId      = $ctx['pract_id'];
        $noRm         = trim((string) ($ctx['enc']->no_rm ?? ''));
        $loincCode    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $loincDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $loincCode)));
        $codeSystem   = trim((string) ($row->code_system ?: 'http://loinc.org'));

        if ($loincCode === '' || $loincCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode LOINC (code_value) pada Observation kosong');
        }

        $valNum  = data_get($decoded, 'valueQuantity.value');
        $valUnit = trim((string) data_get($decoded, 'valueQuantity.unit', data_get($decoded, 'valueQuantity.code', '')));

        if (!is_numeric($valNum)) {
            return $this->markResourceFailed($recordId, 'Nilai observasi (valueQuantity.value) tidak valid atau kosong');
        }

        $performer = $practId !== ''
            ? [[
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ]]
            : [[
                'reference' => 'Organization/' . trim((string) $cfg->ss_organization_id),
                'display'   => $cfg->ss_faskes_name ?? 'Organization',
            ]];

        $nowIso = Carbon::now()->toIso8601String();
        $valueQuantity = ['value' => (float) $valNum];
        if ($valUnit !== '') {
            $valueQuantity['unit']   = $valUnit;
            $valueQuantity['system'] = 'http://unitsofmeasure.org';
            $valueQuantity['code']   = $valUnit;
        }

        $payload = [
            'resourceType' => 'Observation',
            'status'       => data_get($decoded, 'status', 'final'),
            'category'     => data_get($decoded, 'category', [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/observation-category',
                    'code'    => 'vital-signs',
                    'display' => 'Vital Signs',
                ]],
            ]]),
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $loincCode,
                    'display' => $loincDisplay !== '' ? $loincDisplay : $loincCode,
                ]],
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

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'Observation',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $loincCode,
                'code_display'     => $loincDisplay !== '' ? $loincDisplay : $loincCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'Procedure');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded     = $ctx['decoded'];
        $cfg         = $ctx['cfg'];
        $enc         = $ctx['enc'];
        $patient     = $ctx['patient'];
        $practRow    = $ctx['pract_row'];
        $practId     = $ctx['pract_id'];
        $noRm        = trim((string) ($enc->no_rm ?? ($row->no_rm ?? '')));
        $procCode    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $procDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $procCode)));
        $codeSystem  = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://hl7.org/fhir/sid/icd-9-cm')));

        if ($procCode === '' || $procCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode tindakan (code_value) pada Procedure kosong');
        }

        $performer = [];
        if ($practId !== '') {
            $performerItem = [
                'actor' => [
                    'reference' => 'Practitioner/' . $practId,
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
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $procCode,
                    'display' => $procDisplay !== '' ? $procDisplay : $procCode,
                ]],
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
            $payload['note'] = [['text' => $noteText]];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'Procedure',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $procCode,
                'code_display'     => $procDisplay !== '' ? $procDisplay : $procCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'ServiceRequest');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded     = $ctx['decoded'];
        $cfg         = $ctx['cfg'];
        $patient     = $ctx['patient'];
        $practRow    = $ctx['pract_row'];
        $practId     = $ctx['pract_id'];
        $noRm        = trim((string) ($ctx['enc']->no_rm ?? ''));
        $codeValue   = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $codeDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $codeValue)));
        $codeSystem  = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://snomed.info/sct')));

        if ($codeValue === '' || $codeValue === '-') {
            return $this->markResourceFailed($recordId, 'Kode pemeriksaan (code_value) pada ServiceRequest kosong');
        }

        $orgId = trim((string) ($cfg->ss_organization_id ?? ''));
        $performer = [];
        if ($practId !== '') {
            $performer[] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        } elseif ($orgId !== '') {
            $performer[] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Organization',
            ];
        }

        if (empty($performer)) {
            return $this->markResourceFailed($recordId, 'IHS Practitioner atau Organization ID untuk ServiceRequest.performer belum tersedia');
        }

        $payload = [
            'resourceType' => 'ServiceRequest',
            'status'       => data_get($decoded, 'status', 'active'),
            'intent'       => data_get($decoded, 'intent', 'order'),
            'category'     => data_get($decoded, 'category', [[
                'coding' => [[
                    'system'  => 'http://snomed.info/sct',
                    'code'    => '108252007',
                    'display' => 'Laboratory procedure',
                ]],
            ]]),
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $codeValue,
                    'display' => $codeDisplay !== '' ? $codeDisplay : $codeValue,
                ]],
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

        if ($practId !== '') {
            $payload['requester'] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'ServiceRequest',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $codeValue,
                'code_display'     => $codeDisplay !== '' ? $codeDisplay : $codeValue,
            ]
        );
    }

    public function sendSpecimen(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Specimen')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data Specimen tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'Specimen');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId = $ctx['ihs_patient_id'];
        if ($ihsPatientId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $specCode   = trim((string) ($row->code_value ?: data_get($decoded, 'type.coding.0.code', '119297000')));
        $specDisp   = trim((string) ($row->code_display ?: data_get($decoded, 'type.coding.0.display', 'Blood specimen')));
        $specSys    = trim((string) ($row->code_system ?: data_get($decoded, 'type.coding.0.system', 'http://snomed.info/sct')));
        $specIdent  = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?: ('SPEC-' . $recordId))));
        $collected  = trim((string) (data_get($decoded, 'collection.collectedDateTime') ?: Carbon::now()->toIso8601String()));

        $payload = [
            'resourceType' => 'Specimen',
            'identifier'   => [[
                'system' => 'http://sys-ids.kemkes.go.id/specimen/' . $orgId,
                'value'  => $specIdent,
            ]],
            'status' => data_get($decoded, 'status', 'available'),
            'type'   => [
                'coding' => [[
                    'system'  => $specSys,
                    'code'    => $specCode,
                    'display' => $specDisp,
                ]],
                'text' => $specDisp,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'collection' => [
                'collectedDateTime' => $collected,
            ],
        ];

        $srIhsId = trim((string) DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'ServiceRequest')
            ->whereNotNull('ihs_resource_id')
            ->where('ihs_resource_id', '!=', '')
            ->orderBy('id_ss_resource', 'DESC')
            ->value('ihs_resource_id'));

        if ($srIhsId !== '') {
            $payload['request'] = [[
                'reference' => 'ServiceRequest/' . $srIhsId,
            ]];
        }

        if ($practId !== '') {
            $payload['collection']['collector'] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Petugas Lab',
            ];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'Specimen',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ctx['ihs_enc_id'] ?: null,
                'code_system'      => $specSys,
                'code_value'       => $specCode,
                'code_display'     => $specDisp,
            ]
        );
    }

    public function sendImagingStudy(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'ImagingStudy')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data ImagingStudy tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'ImagingStudy');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded      = $ctx['decoded'];
        $cfg          = $ctx['cfg'];
        $patient      = $ctx['patient'];
        $noRm         = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId        = trim((string) ($cfg->ss_organization_id ?? ''));
        $modCode      = trim((string) ($row->code_value ?: data_get($decoded, 'series.0.modality.code', 'CR')));
        $modDisplay   = trim((string) ($row->code_display ?: data_get($decoded, 'series.0.modality.display', 'Computed Radiography')));
        $modSystem    = trim((string) ($row->code_system ?: data_get($decoded, 'series.0.modality.system', 'http://dicom.nema.org/resources/ontology/DCM')));
        $studyUid     = trim((string) (data_get($decoded, 'identifier.0.value') ?: ('urn:oid:2.16.840.1.113883.3.1.' . ($row->no_registrasi ?: $recordId) . '.' . $recordId)));
        $startedAt    = trim((string) (data_get($decoded, 'started') ?: Carbon::now()->toIso8601String()));
        $seriesCount  = max(1, (int) data_get($decoded, 'numberOfSeries', 1));
        $instCount    = max(1, (int) data_get($decoded, 'numberOfInstances', 1));

        $payload = [
            'resourceType' => 'ImagingStudy',
            'identifier'   => [[
                'system' => 'urn:ietf:rfc:3986',
                'value'  => $studyUid,
            ]],
            'status'  => data_get($decoded, 'status', 'available'),
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'started'           => $startedAt,
            'numberOfSeries'    => $seriesCount,
            'numberOfInstances' => $instCount,
            'series'            => [[
                'uid'      => $studyUid . '.1',
                'number'   => 1,
                'modality' => [
                    'system'  => $modSystem,
                    'code'    => $modCode,
                    'display' => $modDisplay,
                ],
                'numberOfInstances' => $instCount,
            ]],
        ];

        if ($orgId !== '') {
            $payload['referrer'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Radiologi',
            ];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'ImagingStudy',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $modSystem,
                'code_value'       => $modCode,
                'code_display'     => $modDisplay,
            ]
        );
    }

    public function sendDiagnosticReport(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'DiagnosticReport')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data DiagnosticReport tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'DiagnosticReport');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $codeVal    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '11502-2')));
        $codeDisp   = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', 'Laboratory report')));
        $codeSys    = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://loinc.org')));
        $conclusion = trim((string) (data_get($decoded, 'conclusion') ?: ($row->note ?? 'Hasil pemeriksaan tersedia')));
        $issuedAt   = trim((string) (data_get($decoded, 'issued') ?: Carbon::now()->toIso8601String()));

        $performer = [];
        if ($orgId !== '') {
            $performer[] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Penunjang',
            ];
        } elseif ($practId !== '') {
            $performer[] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Dokter Penunjang',
            ];
        }

        $payload = [
            'resourceType' => 'DiagnosticReport',
            'status'       => data_get($decoded, 'status', 'final'),
            'category'     => data_get($decoded, 'category', [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/v2-0074',
                    'code'    => 'LAB',
                    'display' => 'Laboratory',
                ]],
            ]]),
            'code' => [
                'coding' => [[
                    'system'  => $codeSys,
                    'code'    => $codeVal,
                    'display' => $codeDisp,
                ]],
                'text' => $codeDisp,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'encounter' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'effectiveDateTime' => data_get($decoded, 'effectiveDateTime', $issuedAt),
            'issued'            => $issuedAt,
            'conclusion'        => $conclusion,
        ];

        if (!empty($performer)) {
            $payload['performer'] = $performer;
        }

        $srIhsId = trim((string) DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'ServiceRequest')
            ->whereNotNull('ihs_resource_id')
            ->where('ihs_resource_id', '!=', '')
            ->orderBy('id_ss_resource', 'DESC')
            ->value('ihs_resource_id'));

        if ($srIhsId !== '') {
            $payload['basedOn'] = [[
                'reference' => 'ServiceRequest/' . $srIhsId,
            ]];
        }

        $imgIhsId = trim((string) DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'ImagingStudy')
            ->whereNotNull('ihs_resource_id')
            ->where('ihs_resource_id', '!=', '')
            ->orderBy('id_ss_resource', 'DESC')
            ->value('ihs_resource_id'));

        if ($imgIhsId !== '') {
            $payload['imagingStudy'] = [[
                'reference' => 'ImagingStudy/' . $imgIhsId,
            ]];
        }

        $specIhsId = trim((string) DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'Specimen')
            ->whereNotNull('ihs_resource_id')
            ->where('ihs_resource_id', '!=', '')
            ->orderBy('id_ss_resource', 'DESC')
            ->value('ihs_resource_id'));

        if ($specIhsId !== '') {
            $payload['specimen'] = [[
                'reference' => 'Specimen/' . $specIhsId,
            ]];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'DiagnosticReport',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSys,
                'code_value'       => $codeVal,
                'code_display'     => $codeDisp,
            ]
        );
    }

    public function sendMedication(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'Medication')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data Medication tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'Medication');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'code.coding.0.code', '')));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'code.coding.0.display', $medCode)));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'code.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode obat (KFA / code_value) pada Medication kosong');
        }

        $identVal = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?: ($medCode . '-' . $row->no_registrasi . '-' . $recordId))));

        $payload = [
            'resourceType' => 'Medication',
            'meta' => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                ],
            ],
            'identifier' => [[
                'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                'use'    => 'official',
                'value'  => $identVal,
            ]],
            'code' => [
                'coding' => [[
                    'system'  => $codeSystem,
                    'code'    => $medCode,
                    'display' => $medDisplay !== '' ? $medDisplay : $medCode,
                ]],
                'text' => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'status'    => data_get($decoded, 'status', 'active'),
            'extension' => data_get($decoded, 'extension', [[
                'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                'valueCodeableConcept' => [
                    'coding' => [[
                        'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                        'code'    => 'NC',
                        'display' => 'Non-compound',
                    ]],
                ],
            ]]),
        ];

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'Medication',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ctx['ihs_enc_id'] ?: null,
                'code_system'      => $codeSystem,
                'code_value'       => $medCode,
                'code_display'     => $medDisplay !== '' ? $medDisplay : $medCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'MedicationRequest');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.code', ''))));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.display', $medCode))));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'medicationCodeableConcept.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode obat (KFA / code_value) pada MedicationRequest kosong');
        }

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
                ->where('ihs_resource_id', '!=', '')
                ->orderBy('id_ss_resource', 'DESC')
                ->first();
        }

        $medIhsId = trim((string) ($medRow->ihs_resource_id ?? ''));
        $medLastErr = '';

        if ($medIhsId === '') {
            $medPayload = [
                'resourceType' => 'Medication',
                'meta' => [
                    'profile' => [
                        'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                    ],
                ],
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use'    => 'official',
                    'value'  => $medCode . '-' . $row->no_registrasi . '-' . $recordId,
                ]],
                'code' => [
                    'coding' => [[
                        'system'  => $codeSystem,
                        'code'    => $medCode,
                        'display' => $medDisplay !== '' ? $medDisplay : $medCode,
                    ]],
                    'text' => $medDisplay !== '' ? $medDisplay : $medCode,
                ],
                'status' => 'active',
                'extension' => [[
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code'    => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ]],
            ];

            $medRes = $this->requestFhir(
                $ctx['faskes_code'],
                'POST',
                'Medication',
                $medPayload,
                $row->no_registrasi,
                'Medication'
            );

            if (!empty($medRes['ok'])) {
                $medIhsId = trim((string) (
                    data_get($medRes['data'], 'id')
                    ?? data_get($medRes['data'], 'resource.id')
                    ?? ''
                ));

                $medVals = [
                    'ss_faskes_code'     => $ctx['faskes_code'],
                    'no_registrasi'      => $row->no_registrasi,
                    'ihs_encounter_id'   => $ihsEncounterId,
                    'resource_type'      => 'Medication',
                    'internal_ref_id'    => $medRow->internal_ref_id ?? ('MED-' . ($row->internal_ref_id ?: $recordId)),
                    'ihs_resource_id'    => $medIhsId !== '' ? $medIhsId : null,
                    'code_system'        => $codeSystem,
                    'code_value'         => $medCode,
                    'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                    'payload_json'       => json_encode($medPayload, JSON_UNESCAPED_SLASHES),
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
            return $this->markResourceFailed(
                $recordId,
                'Gagal mendapatkan ID resource Medication dari SATUSEHAT untuk MedicationRequest.medicationReference'
                    . ($medLastErr !== '' ? ' (' . $medLastErr . ')' : '')
            );
        }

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
            'identifier'   => [[
                'system' => 'http://sys-ids.kemkes.go.id/prescription/' . $orgId,
                'use'    => 'official',
                'value'  => $reqIdentifierValue,
            ]],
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

        if ($practId !== '') {
            $payload['requester'] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'MedicationRequest',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $medCode,
                'code_display'     => $medDisplay !== '' ? $medDisplay : $medCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'MedicationDispense');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.code', ''))));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.display', $medCode))));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'medicationCodeableConcept.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode obat (KFA / code_value) pada MedicationDispense kosong');
        }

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
                ->where('ihs_resource_id', '!=', '')
                ->orderBy('id_ss_resource', 'DESC')
                ->first();
        }

        $medIhsId = trim((string) ($medRow->ihs_resource_id ?? ''));
        $medLastErr = '';

        if ($medIhsId === '') {
            $medPayload = [
                'resourceType' => 'Medication',
                'meta' => [
                    'profile' => [
                        'https://fhir.kemkes.go.id/r4/StructureDefinition/Medication',
                    ],
                ],
                'identifier' => [[
                    'system' => 'http://sys-ids.kemkes.go.id/medication/' . $orgId,
                    'use'    => 'official',
                    'value'  => $medCode . '-' . $row->no_registrasi . '-' . $recordId,
                ]],
                'code' => [
                    'coding' => [[
                        'system'  => $codeSystem,
                        'code'    => $medCode,
                        'display' => $medDisplay !== '' ? $medDisplay : $medCode,
                    ]],
                    'text' => $medDisplay !== '' ? $medDisplay : $medCode,
                ],
                'status' => 'active',
                'extension' => [[
                    'url' => 'https://fhir.kemkes.go.id/r4/StructureDefinition/MedicationType',
                    'valueCodeableConcept' => [
                        'coding' => [[
                            'system'  => 'http://terminology.kemkes.go.id/CodeSystem/medication-type',
                            'code'    => 'NC',
                            'display' => 'Non-compound',
                        ]],
                    ],
                ]],
            ];

            $medRes = $this->requestFhir(
                $ctx['faskes_code'],
                'POST',
                'Medication',
                $medPayload,
                $row->no_registrasi,
                'Medication'
            );

            if (!empty($medRes['ok'])) {
                $medIhsId = trim((string) (
                    data_get($medRes['data'], 'id')
                    ?? data_get($medRes['data'], 'resource.id')
                    ?? ''
                ));

                $medVals = [
                    'ss_faskes_code'     => $ctx['faskes_code'],
                    'no_registrasi'      => $row->no_registrasi,
                    'ihs_encounter_id'   => $ihsEncounterId,
                    'resource_type'      => 'Medication',
                    'internal_ref_id'    => $medRow->internal_ref_id ?? ('MED-' . ($row->internal_ref_id ?: $recordId)),
                    'ihs_resource_id'    => $medIhsId !== '' ? $medIhsId : null,
                    'code_system'        => $codeSystem,
                    'code_value'         => $medCode,
                    'code_display'       => $medDisplay !== '' ? $medDisplay : $medCode,
                    'payload_json'       => json_encode($medPayload, JSON_UNESCAPED_SLASHES),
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
            return $this->markResourceFailed(
                $recordId,
                'Gagal mendapatkan ID resource Medication dari SATUSEHAT untuk MedicationDispense.medicationReference'
                    . ($medLastErr !== '' ? ' (' . $medLastErr . ')' : '')
            );
        }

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
            return $this->markResourceFailed(
                $recordId,
                'IHS Resource ID MedicationRequest belum tersedia untuk MedicationDispense.authorizingPrescription (pastikan MedicationRequest berhasil terkirim terlebih dahulu)'
            );
        }

        $performer = [];
        if ($practId !== '') {
            $performer[] = [
                'actor' => [
                    'reference' => 'Practitioner/' . $practId,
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

        $payload = [
            'resourceType' => 'MedicationDispense',
            'identifier'   => [[
                'system' => 'http://sys-ids.kemkes.go.id/prescription-item/' . $orgId,
                'use'    => 'official',
                'value'  => $dispIdentifierValue,
            ]],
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
            'authorizingPrescription' => [[
                'reference' => 'MedicationRequest/' . $medReqRefId,
            ]],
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

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'MedicationDispense',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $medCode,
                'code_display'     => $medDisplay !== '' ? $medDisplay : $medCode,
            ]
        );
    }
    public function sendMedicationStatement(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'MedicationStatement')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data MedicationStatement tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'MedicationStatement');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '' || $ihsEncounterId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient atau IHS Encounter belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));
        $medCode    = trim((string) ($row->code_value ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.code', ''))));
        $medDisplay = trim((string) ($row->code_display ?: data_get($decoded, 'medicationReference.display', data_get($decoded, 'medicationCodeableConcept.coding.0.display', $medCode))));
        $codeSystem = trim((string) ($row->code_system ?: data_get($decoded, 'medicationCodeableConcept.coding.0.system', 'http://sys-ids.kemkes.go.id/kfa')));

        if ($medCode === '' || $medCode === '-') {
            return $this->markResourceFailed($recordId, 'Kode obat (KFA / code_value) pada MedicationStatement kosong');
        }

        $medRow = DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'Medication')
            ->where('code_value', $medCode)
            ->orderBy('id_ss_resource', 'DESC')
            ->first();

        $medIhsId = trim((string) ($medRow->ihs_resource_id ?? ''));
        if ($medIhsId === '' && $medRow) {
            $medSend = $this->sendMedication((int) $medRow->id_ss_resource);
            if (!empty($medSend['ihs_resource_id'])) {
                $medIhsId = trim((string) $medSend['ihs_resource_id']);
            }
        }

        $medRefTarget = $medIhsId !== ''
            ? 'Medication/' . $medIhsId
            : trim((string) data_get($decoded, 'medicationReference.reference', 'Medication/' . ($row->internal_ref_id ?: $recordId)));

        $patientDisplay = ($patient && !empty($patient->patient_name))
            ? $patient->patient_name
            : ($noRm ?: $ihsPatientId);

        $infoSourceRef  = trim((string) data_get($decoded, 'informationSource.reference', ''));
        $infoSourceDisp = trim((string) data_get($decoded, 'informationSource.display', ''));

        if ($infoSourceRef === '') {
            if ($practId !== '') {
                $infoSourceRef  = 'Practitioner/' . $practId;
                $infoSourceDisp = $infoSourceDisp !== ''
                    ? $infoSourceDisp
                    : (($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner');
            } elseif ($ihsPatientId !== '') {
                $infoSourceRef  = 'Patient/' . $ihsPatientId;
                $infoSourceDisp = $infoSourceDisp !== '' ? $infoSourceDisp : $patientDisplay;
            } elseif ($orgId !== '') {
                $infoSourceRef  = 'Organization/' . $orgId;
                $infoSourceDisp = $infoSourceDisp !== '' ? $infoSourceDisp : ($cfg->ss_faskes_name ?? 'Organization');
            }
        }

        if ($infoSourceRef === '') {
            return $this->markResourceFailed($recordId, 'Reference untuk MedicationStatement.informationSource belum tersedia');
        }

        $informationSource = ['reference' => $infoSourceRef];
        if ($infoSourceDisp !== '') {
            $informationSource['display'] = $infoSourceDisp;
        }

        $nowIso     = Carbon::now()->toIso8601String();
        $effDate    = trim((string) (data_get($decoded, 'effectiveDateTime') ?: (!empty($ctx['enc']->period_start) ? Carbon::parse($ctx['enc']->period_start)->toIso8601String() : $nowIso)));
        $dosageText = trim((string) (data_get($decoded, 'dosage.0.text') ?: 'Sesuai anjuran dokter'));

        $payload = [
            'resourceType' => 'MedicationStatement',
            'status'       => data_get($decoded, 'status', 'active'),
            'category'     => data_get($decoded, 'category', [
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/medication-statement-category',
                    'code'    => 'outpatient',
                    'display' => 'Outpatient',
                ]],
            ]),
            'medicationReference' => [
                'reference' => $medRefTarget,
                'display'   => $medDisplay !== '' ? $medDisplay : $medCode,
            ],
            'subject' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => $patientDisplay,
            ],
            'context' => [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ],
            'effectiveDateTime' => $effDate,
            'dateAsserted'      => data_get($decoded, 'dateAsserted', $nowIso),
            'informationSource' => $informationSource,
            'dosage'            => data_get($decoded, 'dosage', [[
                'sequence' => 1,
                'text'     => $dosageText,
            ]]),
        ];

        $noteText = trim((string) data_get($decoded, 'note.0.text', ''));
        if ($noteText !== '') {
            $payload['note'] = [['text' => $noteText]];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'MedicationStatement',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId,
                'code_system'      => $codeSystem,
                'code_value'       => $medCode,
                'code_display'     => $medDisplay !== '' ? $medDisplay : $medCode,
            ]
        );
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

        $ctx = $this->resolveFaskesAndContext($row, 'EpisodeOfCare');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId = trim((string) ($ctx['ihs_patient_id'] ?? ''));
        if ($ihsPatientId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient belum tersedia untuk registrasi ini');
        }

        $decoded         = $ctx['decoded'];
        $cfg             = $ctx['cfg'];
        $enc             = $ctx['enc'];
        $patient         = $ctx['patient'];
        $practRow        = $ctx['pract_row'];
        $practId         = trim((string) ($ctx['pract_id'] ?? ''));
        $orgId           = trim((string) ($cfg->ss_organization_id ?? ''));
        $eocStatus       = trim((string) data_get($decoded, 'status', 'active'));
        $typeCode        = trim((string) ($row->code_value ?: data_get($decoded, 'type.0.coding.0.code', 'pac')));
        $typeDisplay     = trim((string) ($row->code_display ?: data_get($decoded, 'type.0.coding.0.display', 'Postacute Care')));
        $identifierValue = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?: ('EOC-' . $row->no_registrasi . '-' . $recordId))));

        $allowedStatuses = ['planned', 'waitlist', 'active', 'onhold', 'finished', 'cancelled', 'entered-in-error'];
        if (!in_array($eocStatus, $allowedStatuses, true)) {
            $eocStatus = 'active';
        }

        $periodStart = trim((string) data_get($decoded, 'period.start', ''));
        $period = [
            'start' => $periodStart !== ''
                ? Carbon::parse($periodStart)->toIso8601String()
                : (!empty($enc->period_start) ? Carbon::parse($enc->period_start)->toIso8601String() : Carbon::now()->toIso8601String()),
        ];

        $periodEnd = trim((string) data_get($decoded, 'period.end', ''));
        if ($periodEnd !== '') {
            $period['end'] = Carbon::parse($periodEnd)->toIso8601String();
        }

        $patientDisplay = trim((string) data_get($decoded, 'patient.display', ''));
        if ($patientDisplay === '') {
            $patientDisplay = ($patient && !empty($patient->patient_name))
                ? trim((string) $patient->patient_name)
                : $ihsPatientId;
        }

        $payload = [
            'resourceType' => 'EpisodeOfCare',
            'meta'         => [
                'profile' => [
                    'https://fhir.kemkes.go.id/r4/StructureDefinition/EpisodeOfCare',
                ],
            ],
            'identifier' => [[
                'system' => 'http://sys-ids.kemkes.go.id/episode-of-care/' . $orgId,
                'use'    => 'official',
                'value'  => $identifierValue,
            ]],
            'status' => $eocStatus,
            'type'   => [[
                'coding' => [[
                    'system'  => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                    'code'    => $typeCode !== '' ? $typeCode : 'pac',
                    'display' => $typeDisplay !== '' ? $typeDisplay : 'Postacute Care',
                ]],
            ]],
            'patient' => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => $patientDisplay,
            ],
            'period' => $period,
        ];

        if ($orgId !== '') {
            $payload['managingOrganization'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Faskes',
            ];
        }

        if ($practId !== '') {
            $payload['careManager'] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        }

        $diagnosis = data_get($decoded, 'diagnosis');
        if (is_array($diagnosis) && !empty($diagnosis)) {
            $cleanDiagnosis = [];
            foreach ($diagnosis as $idx => $item) {
                $condRef = trim((string) data_get($item, 'condition.reference', ''));
                if ($condRef !== '') {
                    $cleanItem = [
                        'condition' => ['reference' => $condRef],
                        'rank'      => (int) data_get($item, 'rank', $idx + 1),
                    ];
                    $condDisp = trim((string) data_get($item, 'condition.display', ''));
                    if ($condDisp !== '') {
                        $cleanItem['condition']['display'] = $condDisp;
                    }
                    $cleanDiagnosis[] = $cleanItem;
                }
            }
            if (!empty($cleanDiagnosis)) {
                $payload['diagnosis'] = $cleanDiagnosis;
            }
        }

        $existingIhsId = trim((string) ($row->ihs_resource_id ?? ''));
        if ($existingIhsId !== '' && !$this->isValidUuid($existingIhsId)) {
            $existingIhsId = null;
            DB::table('ss_clinical_resource')
                ->where('id_ss_resource', $recordId)
                ->update(['ihs_resource_id' => null, 'updated_at' => Carbon::now()]);
        }

        $result = $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'EpisodeOfCare',
            $payload,
            $row->no_registrasi,
            $existingIhsId,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $enc->ihs_encounter_id ?? $row->ihs_encounter_id,
                'code_system'      => 'http://terminology.hl7.org/CodeSystem/episodeofcare-type',
                'code_value'       => $typeCode,
                'code_display'     => $typeDisplay,
            ]
        );

        if (empty($result['ok']) && !empty($existingIhsId)) {
            $msg = (string) ($result['message'] ?? '');
            if (stripos($msg, 'consent') !== false || stripos($msg, 'privacy') !== false) {
                $msg .= ' [PUT ke ID ' . $existingIhsId . ' ditolak 403; kosongkan ihs_resource_id jika ingin tes POST baru]';
                $this->markResourceFailed($recordId, $msg);
                $result['message'] = $msg;
            }
        }

        return $result;
    }
    public function sendCarePlan(int $recordId): array
    {
        if (!Schema::hasTable('ss_clinical_resource')) {
            return ['ok' => false, 'message' => 'Tabel ss_clinical_resource tidak ditemukan'];
        }

        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'CarePlan')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data CarePlan tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'CarePlan');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId   = $ctx['ihs_patient_id'];
        $ihsEncounterId = $ctx['ihs_enc_id'];
        if ($ihsPatientId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient belum tersedia');
        }

        $decoded    = $ctx['decoded'];
        $cfg        = $ctx['cfg'];
        $patient    = $ctx['patient'];
        $practRow   = $ctx['pract_row'];
        $practId    = $ctx['pract_id'];
        $noRm       = trim((string) ($ctx['enc']->no_rm ?? ''));
        $orgId      = trim((string) ($cfg->ss_organization_id ?? ''));

        $cpStatus   = trim((string) data_get($decoded, 'status', 'active')) ?: 'active';
        $cpIntent   = trim((string) data_get($decoded, 'intent', 'plan')) ?: 'plan';
        $cpTitle    = trim((string) ($row->code_display ?: data_get($decoded, 'title', 'Rencana Tindak Lanjut & Kontrol')));
        $cpDesc     = trim((string) data_get($decoded, 'description', $cpTitle));
        $identVal   = trim((string) (data_get($decoded, 'identifier.0.value') ?: ($row->internal_ref_id ?: ('CP-' . ($row->no_registrasi ?: $recordId) . '-' . $recordId))));

        $startRaw   = trim((string) data_get($decoded, 'period.start', ''));
        $period     = [
            'start' => $startRaw !== ''
                ? $startRaw
                : (!empty($ctx['enc']->period_start) ? Carbon::parse($ctx['enc']->period_start)->toIso8601String() : Carbon::now()->toIso8601String()),
        ];

        $endRaw = trim((string) data_get($decoded, 'period.end', ''));
        if ($endRaw !== '') {
            $period['end'] = $endRaw;
        }

        $payload = [
            'resourceType' => 'CarePlan',
            'identifier'   => [[
                'system' => 'http://sys-ids.kemkes.go.id/careplan/' . $orgId,
                'use'    => 'official',
                'value'  => $identVal,
            ]],
            'status'      => $cpStatus,
            'intent'      => $cpIntent,
            'title'       => $cpTitle !== '' ? $cpTitle : 'Rencana Tindak Lanjut & Kontrol',
            'description' => $cpDesc !== '' ? $cpDesc : $cpTitle,
            'subject'     => [
                'reference' => 'Patient/' . $ihsPatientId,
                'display'   => ($patient && !empty($patient->patient_name)) ? $patient->patient_name : ($noRm ?: $ihsPatientId),
            ],
            'period'  => $period,
            'created' => trim((string) data_get($decoded, 'created', '')) ?: Carbon::now()->toIso8601String(),
        ];

        if ($ihsEncounterId !== '') {
            $payload['encounter'] = [
                'reference' => 'Encounter/' . $ihsEncounterId,
            ];
        }

        $eocIhsId = trim((string) DB::table('ss_clinical_resource')
            ->where('no_registrasi', $row->no_registrasi)
            ->where('resource_type', 'EpisodeOfCare')
            ->whereNotNull('ihs_resource_id')
            ->where('ihs_resource_id', '!=', '')
            ->orderByDesc('id_ss_resource')
            ->value('ihs_resource_id'));

        if ($eocIhsId !== '') {
            $payload['basedOn'] = [[
                'reference' => 'EpisodeOfCare/' . $eocIhsId,
                'display'   => 'EpisodeOfCare ' . ($row->no_registrasi ?? ''),
            ]];
        } elseif (is_array(data_get($decoded, 'basedOn')) && !empty(data_get($decoded, 'basedOn'))) {
            $payload['basedOn'] = data_get($decoded, 'basedOn');
        }

        if ($practId !== '') {
            $payload['author'] = [
                'reference' => 'Practitioner/' . $practId,
                'display'   => ($practRow && !empty($practRow->doctor_name)) ? $practRow->doctor_name : 'Practitioner',
            ];
        } elseif ($orgId !== '') {
            $payload['author'] = [
                'reference' => 'Organization/' . $orgId,
                'display'   => $cfg->ss_faskes_name ?? 'Faskes',
            ];
        }

        $activity = data_get($decoded, 'activity');
        if (is_array($activity) && !empty($activity)) {
            $payload['activity'] = $activity;
        } else {
            $payload['activity'] = [[
                'detail' => [
                    'status'      => 'scheduled',
                    'description' => $cpDesc !== '' ? $cpDesc : $cpTitle,
                ],
            ]];
        }

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'CarePlan',
            $payload,
            $row->no_registrasi,
            $row->ihs_resource_id ?? null,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ihsEncounterId !== '' ? $ihsEncounterId : null,
                'code_system'      => 'http://terminology.hl7.org/CodeSystem/careplan-category',
                'code_value'       => $cpIntent,
                'code_display'     => $cpTitle !== '' ? $cpTitle : 'Rencana Tindak Lanjut & Kontrol',
            ]
        );
    }
    public function sendAllergyIntolerance(int $recordId): array
    {
        $row = DB::table('ss_clinical_resource')
            ->where('id_ss_resource', $recordId)
            ->where('resource_type', 'AllergyIntolerance')
            ->first();

        if (!$row) {
            return ['ok' => false, 'message' => 'Data AllergyIntolerance tidak ditemukan'];
        }

        $ctx = $this->resolveFaskesAndContext($row, 'AllergyIntolerance');
        if ($ctx['error'] !== null) {
            return $this->markResourceFailed($recordId, $ctx['error']);
        }

        $ihsPatientId = trim((string) ($ctx['ihs_patient_id'] ?? ''));
        if ($ihsPatientId === '') {
            return $this->markResourceFailed($recordId, 'IHS Patient belum tersedia');
        }

        $decoded = $ctx['decoded'];
        $payload = is_array($decoded) && !empty($decoded) ? $decoded : [];
        $payload['resourceType'] = 'AllergyIntolerance';
        $payload['patient'] = [
            'reference' => 'Patient/' . $ihsPatientId,
            'display'   => data_get($payload, 'patient.display', $ctx['patient']->patient_name ?? $ihsPatientId),
        ];

        if (!empty($ctx['ihs_enc_id'])) {
            $payload['encounter'] = ['reference' => 'Encounter/' . $ctx['ihs_enc_id']];
        }

        $existingId = $this->isValidUuid($row->ihs_resource_id ?? null) ? trim((string) $row->ihs_resource_id) : null;

        return $this->pushAndPersistResource(
            $recordId,
            $ctx['faskes_code'],
            'AllergyIntolerance',
            $payload,
            $row->no_registrasi,
            $existingId,
            [
                'ss_faskes_code'   => $ctx['faskes_code'],
                'ihs_encounter_id' => $ctx['ihs_enc_id'] ?: null,
            ]
        );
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
