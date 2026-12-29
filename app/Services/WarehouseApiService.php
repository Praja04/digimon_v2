<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WarehouseApiService
{
    private string $baseUrl;

    public function __construct()
    {
        // Prioritaskan WRH_API dari env atau config, dengan fallback ke http://10.11.10.130:8087/api
        $this->baseUrl = rtrim(
            config('services.warehouse.api_url') 
                ?? env('WRH_API') 
                ?? 'http://10.11.10.130:8087/api',
            '/'
        );
    }

    /**
     * Dapatkan Base URL Warehouse API
     */
    public function getBaseUrl(): string
    {
        return $this->baseUrl;
    }

    /**
     * HTTP client standar tanpa proxy dan memprioritaskan IPv4 untuk endpoint internal.
     */
    private function vmsHttpClient(int $timeout = 6)
    {
        return Http::timeout($timeout)->withOptions([
            'proxy' => '',
            'curl'  => [
                CURLOPT_IPRESOLVE => CURL_IPRESOLVE_V4,
            ],
        ]);
    }

    /**
     * Tarik daftar kendaraan VMS (by SPB), opsional filter area (WRM / WPM).
     * Endpoint: http://10.11.10.130:8087/api/vehicle/by-spb
     *
     * @param string|null $area
     * @return array
     */
    public function getVehiclesBySpbList(?string $area = null): array
    {
        $url = "{$this->baseUrl}/vehicle/by-spb";
        $queryParams = [];
        $cleanArea = strtoupper(trim((string) $area));
        if ($cleanArea !== '') {
            $queryParams['area'] = $cleanArea;
        }

        try {
            $response = $this->vmsHttpClient(6)->get($url, $queryParams);

            if ($response->successful()) {
                $payload = $response->json();
                $items = (isset($payload['data']) && is_array($payload['data'])) ? $payload['data'] : [];

                return [
                    'status'  => $payload['status'] ?? (!empty($items) ? 'success' : 'not_found'),
                    'found'   => (bool)($payload['found'] ?? !empty($items)),
                    'total'   => (int)($payload['total'] ?? count($items)),
                    'message' => $payload['message'] ?? (!empty($items) ? 'Data kendaraan berhasil ditemukan.' : 'Belum ada data kendaraan di VMS.'),
                    'data'    => $items,
                ];
            }

            return [
                'status'  => 'error',
                'found'   => false,
                'total'   => 0,
                'message' => 'Server VMS mengembalikan status HTTP ' . $response->status(),
                'data'    => [],
            ];
        } catch (\Throwable $e) {
            Log::warning("WarehouseApiService: Gagal mengambil daftar kendaraan VMS (area: {$cleanArea}): " . $e->getMessage());

            return [
                'status'  => 'error',
                'found'   => false,
                'total'   => 0,
                'message' => 'Tidak dapat terhubung ke server VMS: ' . $e->getMessage(),
                'data'    => [],
            ];
        }
    }

    /**
     * Tarik data kendaraan VMS (Plat Nomor & Jam Kedatangan) berdasarkan No SPB.
     * Endpoint: http://10.11.10.130:8087/api/vehicle/spb/{no_spb}
     *
     * @param string $noSpb
     * @return array
     */
    public function getVehicleBySpb(string $noSpb): array
    {
        $cleanSpb = trim($noSpb);
        if ($cleanSpb === '') {
            return [
                'status'  => 'error',
                'found'   => false,
                'message' => 'Nomor SPB tidak boleh kosong.',
                'data'    => null,
            ];
        }

        $url = "{$this->baseUrl}/vehicle/spb/{$cleanSpb}";

        try {
            $response = $this->vmsHttpClient(6)->get($url);

            if ($response->successful()) {
                $payload = $response->json();
                $found = (bool)($payload['found'] ?? (!empty($payload['data'])));

                return [
                    'status'  => $payload['status'] ?? ($found ? 'success' : 'not_found'),
                    'found'   => $found,
                    'message' => $payload['message'] ?? ($found ? 'Data kendaraan berhasil ditemukan.' : 'Data kendaraan tidak ditemukan.'),
                    'data'    => $payload['data'] ?? null,
                ];
            }

            return [
                'status'  => 'error',
                'found'   => false,
                'message' => 'Server VMS mengembalikan status HTTP ' . $response->status(),
                'data'    => null,
            ];
        } catch (\Throwable $e) {
            Log::warning("WarehouseApiService: Gagal menghubungi VMS API untuk SPB {$cleanSpb}: " . $e->getMessage());

            return [
                'status'  => 'error',
                'found'   => false,
                'message' => 'Tidak dapat terhubung ke server VMS: ' . $e->getMessage(),
                'data'    => null,
            ];
        }
    }

    /**
     * Tarik master barang WPM.
     * Endpoint: http://10.11.10.130:8087/api/wpm/master-barang
     *
     * @param string|null $query
     * @return array
     */
    public function getMasterBarang(?string $query = null): array
    {
        $queryParams = [];
        $trimmedQuery = trim((string) $query);

        if ($trimmedQuery !== '') {
            $queryParams['q'] = $trimmedQuery;
        }

        $cacheKey = 'wpm_master_barang_' . md5(json_encode($queryParams));

        try {
            $url = "{$this->baseUrl}/wpm/master-barang";

            $response = $this->vmsHttpClient(8)->get($url, $queryParams);

            $response->throw();

            $payload = $response->json();

            $data = [];
            if (isset($payload['data']['data']) && is_array($payload['data']['data'])) {
                $data = $payload['data']['data'];
            } elseif (isset($payload['data']) && is_array($payload['data'])) {
                $data = $payload['data'];
            } elseif (is_array($payload)) {
                $data = $payload;
            }

            if (!empty($data)) {
                cache()->put($cacheKey, $data, now()->addMinutes(15));
            }

            return $data;
        } catch (\Throwable $exception) {
            $cached = cache()->get($cacheKey);

            if (!empty($cached) && is_array($cached)) {
                return $cached;
            }

            throw $exception;
        }
    }

    /**
     * Sinkronisasi mulai proses sampling QC ke Vehicle Monitoring (Warehouse).
     * Dipicu setelah Konfirmasi Jam Sampling 1 (Awal) di RMPM.
     *
     * @param array $payload
     * @return array
     */
    public function syncQcStartSampling(array $payload): array
    {
        $url = "{$this->baseUrl}/vehicle/qc/start-sampling";

        try {
            $response = $this->vmsHttpClient(5)
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $body = $response->json();

            if ($response->successful()) {
                Log::info('WarehouseApiService: Sinkronisasi mulai sampling QC berhasil.', [
                    'no_spb' => $payload['no_spb'] ?? null,
                    'no_pol' => $payload['no_pol'] ?? null,
                ]);

                return [
                    'synced'  => true,
                    'status'  => (string) ($body['status'] ?? 'success'),
                    'message' => (string) ($body['message'] ?? 'Sinkronisasi mulai sampling QC berhasil.'),
                    'data'    => $body['data'] ?? null,
                ];
            }

            $msg = (string) ($body['message'] ?? ('Server VMS mengembalikan status HTTP ' . $response->status()));
            Log::warning("WarehouseApiService: Sinkronisasi mulai sampling QC gagal ({$response->status()}): {$msg}", [
                'no_spb' => $payload['no_spb'] ?? null,
                'no_pol' => $payload['no_pol'] ?? null,
            ]);

            return [
                'synced'  => false,
                'status'  => (string) ($body['status'] ?? 'error'),
                'message' => $msg,
                'data'    => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('WarehouseApiService: Tidak dapat menghubungi VMS untuk syncQcStartSampling: ' . $e->getMessage(), [
                'no_spb' => $payload['no_spb'] ?? null,
                'no_pol' => $payload['no_pol'] ?? null,
            ]);

            return [
                'synced'  => false,
                'status'  => 'error',
                'message' => 'Tidak dapat terhubung ke server VMS: ' . $e->getMessage(),
                'data'    => null,
            ];
        }
    }

    /**
     * Sinkronisasi hasil disposisi QC (Release / Reject) ke Vehicle Monitoring (Warehouse).
     * Dipicu setelah Simpan Final Analisa / Update Disposisi di RMPM.
     *
     * @param array $payload
     * @return array
     */
    public function syncQcDisposition(array $payload): array
    {
        $url = "{$this->baseUrl}/vehicle/qc/disposition";

        try {
            $response = $this->vmsHttpClient(5)
                ->acceptJson()
                ->asJson()
                ->post($url, $payload);

            $body = $response->json();

            if ($response->successful()) {
                Log::info('WarehouseApiService: Sinkronisasi disposisi QC berhasil.', [
                    'no_spb'    => $payload['no_spb'] ?? null,
                    'no_pol'    => $payload['no_pol'] ?? null,
                    'qc_status' => $payload['qc_status'] ?? null,
                ]);

                return [
                    'synced'  => true,
                    'status'  => (string) ($body['status'] ?? 'success'),
                    'message' => (string) ($body['message'] ?? 'Sinkronisasi disposisi QC berhasil.'),
                    'data'    => $body['data'] ?? null,
                ];
            }

            $msg = (string) ($body['message'] ?? ('Server VMS mengembalikan status HTTP ' . $response->status()));
            Log::warning("WarehouseApiService: Sinkronisasi disposisi QC gagal ({$response->status()}): {$msg}", [
                'no_spb'    => $payload['no_spb'] ?? null,
                'no_pol'    => $payload['no_pol'] ?? null,
                'qc_status' => $payload['qc_status'] ?? null,
            ]);

            return [
                'synced'  => false,
                'status'  => (string) ($body['status'] ?? 'error'),
                'message' => $msg,
                'data'    => null,
            ];
        } catch (\Throwable $e) {
            Log::warning('WarehouseApiService: Tidak dapat menghubungi VMS untuk syncQcDisposition: ' . $e->getMessage(), [
                'no_spb'    => $payload['no_spb'] ?? null,
                'no_pol'    => $payload['no_pol'] ?? null,
                'qc_status' => $payload['qc_status'] ?? null,
            ]);

            return [
                'synced'  => false,
                'status'  => 'error',
                'message' => 'Tidak dapat terhubung ke server VMS: ' . $e->getMessage(),
                'data'    => null,
            ];
        }
    }
}
