<?php

namespace App\Http\Controllers\ScanKempu;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class ScanKempuController extends Controller
{
    protected string $warehouseApi;
    protected string $productionUrl;

    public function __construct()
    {
        $this->warehouseApi = rtrim((string) config('services.warehouse.api_url'), '/');
        $this->productionUrl = rtrim((string) (config('services.production.url') ?: env('PRODUCTION_URL', 'http://10.11.10.130:8095')), '/');
    }

    /**
     * Memeriksa apakah user saat ini berhak melakukan Force Scan QC
     * Otoritas: role != 'operator' ATAU memiliki permission 'kempu-qc-force'
     */
    /**
     * Memeriksa apakah user saat ini berhak melakukan input/ketik manual ID Kempu
     * Otoritas: role != 'operator' ATAU memiliki permission 'kempu-manual-input' / 'super-admin'
     */
    protected function canManualInput(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('super-admin')) {
            return true;
        }

        if (method_exists($user, 'hasAnyPermission') && $user->hasAnyPermission(['kempu-manual-input', 'super-admin'])) {
            return true;
        }

        $role = strtolower(trim($user->role ?? ''));
        if ($role && $role !== 'operator') {
            return true;
        }

        return false;
    }

    protected function canForceScan(): bool
    {
        $user = auth()->user();
        if (!$user) {
            return false;
        }

        if (method_exists($user, 'hasRole') && $user->hasRole('super-admin')) {
            return true;
        }

        if (method_exists($user, 'hasAnyPermission') && $user->hasAnyPermission(['kempu-qc-force', 'super-admin'])) {
            return true;
        }

        $role = strtolower(trim($user->role ?? ''));
        if ($role && $role !== 'operator') {
            return true;
        }

        return false;
    }

    /**
     * Halaman Report Scan Kempu QC (QC PM & QC Proses)
     */
    public function report()
    {
        try {
            $response = Http::timeout(8)->get("{$this->warehouseApi}/kempu/qc/report/stats");
            $statsData = $response->json('data') ?? [];
        } catch (\Throwable $e) {
            $statsData = [];
        }

        return view('app.scan_kempu.report', compact('statsData'));
    }

    /**
     * Halaman Dashboard Monitoring & Traceability Kempu (Dialihkan ke Report)
     */
    public function dashboard()
    {
        return redirect()->route('scan-kempu.report');
    }

    /**
     * Halaman Hub QC PM (Pengecekan Biasa & Cek Incoming Bulk)
     */
    public function pmIndex()
    {
        $response = Http::get("{$this->warehouseApi}/kempu/qc/pm/cards");
        $data = $response->json('data') ?? [];

        $totalQcPmPending = $data['total_qc_pm_pending'] ?? 0;
        $totalSpbPending  = $data['total_spb_pending'] ?? 0;
        $rawCards         = $data['cards'] ?? [];

        // Mapping route internal Digimon
        $cards = [
            'biasa' => array_merge($rawCards['biasa'] ?? [], [
                'route'       => route('scan-kempu.scan', 'qc-pm'),
                'badge_color' => 'primary',
                'icon'        => 'ri-qr-scan-2-line',
            ]),
            'bulk' => array_merge($rawCards['bulk'] ?? [], [
                'route'       => route('scan-kempu.pm.bulk'),
                'badge_color' => 'success',
                'icon'        => 'ri-stack-line',
            ]),
        ];

        if ($this->canForceScan() && isset($rawCards['qc-force'])) {
            $cards['qc-force'] = array_merge($rawCards['qc-force'], [
                'route'       => route('scan-kempu.scan', 'qc-pm-force'),
                'badge_color' => 'danger',
                'icon'        => 'ri-shield-flash-line',
            ]);
        }

        $canManualInput = $this->canManualInput();
        return view('app.scan_kempu.pm.index', compact('cards', 'totalQcPmPending', 'totalSpbPending', 'canManualInput'));
    }

    /**
     * Halaman Scanner Bulk Incoming QC PM
     */
    public function bulkView()
    {
        return view('app.scan_kempu.pm.bulk');
    }

    /**
     * Halaman Hub QC Proses (Pre Cuci & After Filling)
     */
    public function prosesIndex()
    {
        $response = Http::get("{$this->warehouseApi}/kempu/qc/proses/cards");
        $data = $response->json('data') ?? [];

        $totalPreCuciPending      = $data['total_pre_cuci_pending'] ?? 0;
        $totalAfterFillingPending = $data['total_after_filling_pending'] ?? 0;
        $totalReturPending        = $data['total_retur_pending'] ?? 0;
        $rawCards                 = $data['cards'] ?? [];

        $cards = [
            'qc-pre-cuci' => array_merge($rawCards['qc-pre-cuci'] ?? [], [
                'route'       => route('scan-kempu.scan', 'qc-pre-cuci'),
                'badge_color' => 'primary',
                'icon'        => 'ri-shield-check-line',
            ]),
            'qc-after-filling' => array_merge($rawCards['qc-after-filling'] ?? [], [
                'route'       => route('scan-kempu.scan', 'qc-after-filling'),
                'badge_color' => 'success',
                'icon'        => 'ri-flask-line',
            ]),
            'qc-retur' => array_merge($rawCards['qc-retur'] ?? [], [
                'route'       => route('scan-kempu.scan', 'qc-retur'),
                'badge_color' => 'warning',
                'icon'        => 'ri-reply-all-line',
            ]),
        ];

        if ($this->canForceScan() && isset($rawCards['qc-force'])) {
            $cards['qc-force'] = array_merge($rawCards['qc-force'], [
                'route'       => route('scan-kempu.scan', 'qc-proses-force'),
                'badge_color' => 'danger',
                'icon'        => 'ri-shield-flash-line',
            ]);
        }

        $canManualInput = $this->canManualInput();
        return view('app.scan_kempu.proses.index', compact('cards', 'totalPreCuciPending', 'totalAfterFillingPending', 'totalReturPending', 'canManualInput'));
    }

    /**
     * Halaman Scanner Individual (Biasa)
     */
    public function scan($type)
    {
        if (in_array($type, ['qc-force', 'qc-pm-force', 'qc-proses-force']) && !$this->canForceScan()) {
            return redirect()->route('scan-kempu.pm.index')
                ->with('error', 'Akses ditolak: Hanya user dengan otoritas khusus QC (Non-Operator) yang dapat mengakses Force Scan.');
        }

        $response = Http::get("{$this->warehouseApi}/kempu/qc/configs");
        $configs = $response->json('data') ?? [];

        if (!isset($configs[$type])) {
            return redirect()->route('scan-kempu.pm.index')->with('error', 'Tipe QC tidak valid.');
        }

        $card = $configs[$type];
        $pendingItems = [];
        if (!in_array($type, ['qc-force', 'qc-pm-force', 'qc-proses-force'])) {
            try {
                $pendingRes = Http::timeout(5)->get("{$this->warehouseApi}/kempu/qc/pending/{$type}");
                if ($pendingRes->successful()) {
                    $pendingItems = $pendingRes->json('data.pending_items') ?? [];
                }
            } catch (\Throwable $e) {
                // Abaikan jika API timeout, halaman scanner tetap bisa dibuka
            }
        }
        $canManualInput = $this->canManualInput();
        return view('app.scan_kempu.proses.scan', compact('card', 'canManualInput', 'pendingItems'));
    }

    /**
     * API Proxy: Mengambil data list kempu untuk datatable
     */
    public function traceabilityData(Request $request)
    {
        try {
            $response = Http::get("{$this->warehouseApi}/kempu/traceability/data", $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data dari server Warehouse: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }

    /**
     * API Proxy: Mengambil riwayat tracking per kempu (Timeline)
     */
    public function traceabilityHistory($id)
    {
        try {
            $response = Http::get("{$this->warehouseApi}/kempu/traceability/history/{$id}");
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data riwayat: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API Proxy: Mengambil detail traceability, foto per siklus & timeline audit trail (format dashboard WFG)
     */
    public function reportHistory($id)
    {
        try {
            $response = Http::timeout(10)->get("{$this->warehouseApi}/kempu/dashboard/history/" . rawurlencode((string) $id));
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data riwayat: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API Proxy: Mengambil statistik KPI & Charts untuk Dashboard
     */
    public function traceabilityStats()
    {
        try {
            $response = Http::get("{$this->warehouseApi}/kempu/traceability/stats");
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil statistik: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * API Proxy: Mengambil statistik KPI Report QC
     */
    public function reportStats(Request $request)
    {
        try {
            $response = Http::timeout(8)->get("{$this->warehouseApi}/kempu/qc/report/stats", $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil statistik report: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }

    /**
     * API Proxy: Mengambil data report QC (Server-side Pagination & Filter)
     */
    public function reportData(Request $request)
    {
        try {
            $response = Http::timeout(10)->get("{$this->warehouseApi}/kempu/qc/report/data", $request->all());
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data report: ' . $e->getMessage(),
                'data'    => [],
            ], 500);
        }
    }

    /**
     * Export Report CSV untuk QC Kempu
     */
    public function reportExport(Request $request)
    {
        try {
            $url = "{$this->warehouseApi}/kempu/qc/report/export?" . http_build_query($request->all());
            return redirect($url);
        } catch (\Throwable $e) {
            return redirect()->back()->with('error', 'Gagal mengunduh report: ' . $e->getMessage());
        }
    }

    /**
     * Proxy untuk Memuat Foto Filling Kempu dari Server Production maupun Server Warehouse (arsip lama)
     */
    public function photoProxy(Request $request)
    {
        $rawInput = trim((string) ($request->input('path') ?: $request->input('url')));
        if ($rawInput === '') {
            abort(404);
        }

        $warehouseBase  = rtrim(preg_replace('#/api/?$#', '', $this->warehouseApi), '/');
        $productionBase = rtrim($this->productionUrl, '/');

        $isProductionHint = false;
        $path = $rawInput;

        if (str_starts_with($path, 'production:')) {
            $isProductionHint = true;
            $path = substr($path, strlen('production:'));
        } elseif (filter_var($path, FILTER_VALIDATE_URL)) {
            $parsed      = parse_url($path);
            $whParsed    = parse_url($warehouseBase);
            $prodParsed  = parse_url($productionBase);
            $inputHost   = strtolower((string) ($parsed['host'] ?? ''));
            $inputPort   = (int) ($parsed['port'] ?? 80);
            $whHost      = strtolower((string) ($whParsed['host'] ?? ''));
            $whPort      = (int) ($whParsed['port'] ?? 80);
            $prodHost    = strtolower((string) ($prodParsed['host'] ?? ''));
            $prodPort    = (int) ($prodParsed['port'] ?? 80);

            if (
                ($inputHost === $prodHost && $inputPort === $prodPort) ||
                $inputPort === 8095 ||
                str_contains($inputHost, 'production') ||
                ($inputHost !== '' && ($inputHost !== $whHost || $inputPort !== $whPort))
            ) {
                $isProductionHint = true;
            }

            $path = $parsed['path'] ?? '';
        }

        // Sanitasi path traversal
        if (str_contains($path, '..') || str_contains($path, '\\')) {
            abort(400);
        }

        $path = ltrim($path, '/');
        if (!str_starts_with($path, 'storage/')) {
            $path = 'storage/' . $path;
        }

        $candidates = $isProductionHint
            ? [$productionBase, $warehouseBase]
            : [$warehouseBase, $productionBase];

        // Deduplikasi candidate base URL yang kosong atau sama
        $candidates = array_values(array_unique(array_filter($candidates)));

        foreach ($candidates as $baseUrl) {
            $fullUrl = $baseUrl . '/' . $path;
            try {
                $response = Http::timeout(10)->get($fullUrl);
                if ($response->successful()) {
                    return response($response->body(), 200, [
                        'Content-Type'  => $response->header('Content-Type') ?: 'image/jpeg',
                        'Cache-Control' => 'public, max-age=86400',
                    ]);
                }
            } catch (\Throwable $e) {
                // lanjut coba fallback base URL berikutnya
            }
        }

        abort(404);
    }

    /**
     * Proxy API: Ambil data Kempu untuk modal Edit Data (Detail Report)
     */
    public function editDataShow(Request $request, $id)
    {
        try {
            $response = Http::timeout(10)->acceptJson()->get("{$this->warehouseApi}/kempu/edit-data/" . rawurlencode((string) $id));
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data edit Kempu dari Warehouse: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Proxy API: Simpan perubahan data Kempu (append-only audit trail di Warehouse)
     */
    public function editDataUpdate(Request $request, $id)
    {
        $user = auth()->user();

        $payload = array_merge($request->except('_token'), [
            'operator_name'  => $user?->nama_lengkap ?? $user?->username ?? $user?->name ?? 'User',
            'operator_email' => $user?->email ?? null,
            'source_portal'  => 'Digimon',
        ]);

        try {
            $response = Http::timeout(15)->acceptJson()->post("{$this->warehouseApi}/kempu/edit-data/" . rawurlencode((string) $id), $payload);
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan perubahan data Kempu ke Warehouse: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Proxy API: Ambil detail transaksi scan untuk modal Edit Transaksi Scan
     */
    public function editScanShow(Request $request, $historyId)
    {
        try {
            $response = Http::timeout(10)->acceptJson()->get("{$this->warehouseApi}/kempu/edit-scan/" . (int) $historyId);
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal mengambil data transaksi scan dari Warehouse: ' . $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Proxy API: Simpan perubahan transaksi scan (tanggal/jam, PO, catatan)
     */
    public function editScanUpdate(Request $request, $historyId)
    {
        $user = auth()->user();

        $payload = array_merge($request->except('_token'), [
            'operator_name'  => $user?->nama_lengkap ?? $user?->username ?? $user?->name ?? 'User',
            'operator_email' => $user?->email ?? null,
            'source_portal'  => 'Digimon',
        ]);

        try {
            $response = Http::timeout(15)->acceptJson()->post("{$this->warehouseApi}/kempu/edit-scan/" . (int) $historyId, $payload);
            return response()->json($response->json(), $response->status());
        } catch (\Throwable $e) {
            return response()->json([
                'status'  => false,
                'message' => 'Gagal menyimpan perubahan transaksi scan ke Warehouse: ' . $e->getMessage(),
            ], 500);
        }
    }
}
