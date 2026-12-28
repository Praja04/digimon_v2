<?php

namespace App\Http\Controllers\Maintenance;

use App\Http\Controllers\Controller;
use App\Models\Notification;
use App\Models\User;
use App\Services\EngineeringMtcSipilService;
use Illuminate\Http\Client\Response as HttpClientResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class MtcSipilController extends Controller
{
    public function __construct(private EngineeringMtcSipilService $api)
    {
    }

    private function resolveDeptContext(?string $rawDept = null): array
    {
        $raw = $rawDept !== null ? $rawDept : (Auth::user()?->departemen ?? '');
        $clean = strtolower(trim((string) $raw));
        $qcAliases = [
            'qc',
            'quality control',
            'quality_control',
            'quality-control',
            'qa',
            'quality assurance',
            'qc/qa',
            'qa/qc',
        ];

        if (
            $clean === ''
            || in_array($clean, array_merge($qcAliases, ['it', 'ite']), true)
            || str_contains($clean, 'quality')
            || preg_match('/\b(qc|qa)\b/i', $clean)
        ) {
            return [
                'source_app' => 'qc',
                'dept'       => 'qc',
                'label'      => 'QC',
                'aliases'    => $qcAliases,
            ];
        }

        return [
            'source_app' => Str::slug($clean, '_'),
            'dept'       => $clean,
            'label'      => Str::title($clean),
            'aliases'    => [$clean],
        ];
    }

    private function jsonApiResponse(array $res, int $defaultStatus = 200)
    {
        $httpStatus = (int) ($res['http_status'] ?? $defaultStatus);
        unset($res['http_status']);

        if (empty($res['status']) && $httpStatus >= 200 && $httpStatus < 300) {
            $httpStatus = 422;
        }

        return response()->json($res, $httpStatus);
    }

    private function getLocalApproversByPermission(string $permissionName, array $fallbackRoleIds)
    {
        $users = User::query()
            ->where(function ($q) use ($permissionName) {
                $q->whereHas('directPermissions', function ($p) use ($permissionName) {
                    $p->where('name', $permissionName)
                        ->where(function ($r) {
                            $r->where('rbac_user_permission.is_revoked', false)
                                ->orWhereNull('rbac_user_permission.is_revoked');
                        });
                })->orWhereHas('rbacRoles.permissions', function ($p) use ($permissionName) {
                    $p->where('name', $permissionName);
                });
            })
            ->whereDoesntHave('directPermissions', function ($p) use ($permissionName) {
                $p->where('name', $permissionName)
                    ->where('rbac_user_permission.is_revoked', true);
            })
            ->orderBy('name')
            ->get(['id', 'name', 'role', 'departemen']);

        if ($users->isEmpty()) {
            $users = User::query()
                ->whereIn('role', $fallbackRoleIds)
                ->orderBy('name')
                ->get(['id', 'name', 'role', 'departemen']);
        }

        return $users->map(function ($u) {
            return [
                'id'           => $u->id,
                'username'     => $u->name,
                'nama_lengkap' => $u->name,
                'jabatan'      => $u->role,
                'departemen'   => $u->departemen ?: 'QC',
            ];
        })->values();
    }

    private function isSipilAdmin(): bool
    {
        $user = Auth::user();
        if (!$user) {
            return false;
        }

        return strtolower(trim((string) $user->role)) === 'head of dapartement'
            || $user->hasPermission('super-admin');
    }

    private function sendApprovalNotification(int $userId, int $mainId, ?string $area, ?string $tanggal, string $deptLabel = 'QC'): void
    {
        if ($userId <= 0) {
            return;
        }

        try {
            $tglLabel = $tanggal ? date('d F Y', strtotime($tanggal)) : '-';
            Notification::create([
                'user_id'            => $userId,
                'process'            => 'MtcSipilUser',
                'title'              => "Approval Inspeksi Sipil ({$deptLabel})",
                'status_disposition' => 'Menunggu Approval',
                'message'            => 'Inspeksi Sipil area ' . ($area ?: '-') . ' tanggal ' . $tglLabel . ' menunggu persetujuan Anda.',
                'status'             => 'unread',
                'redirect'           => route('mtc.sipil.approval.index'),
            ]);
        } catch (\Throwable $e) {
            Log::warning('MtcSipilController::sendApprovalNotification failed: ' . $e->getMessage());
        }
    }

    // ==================== FORM ====================

    public function formIndex()
    {
        $ctx = $this->resolveDeptContext();
        return view('maintenance.sipil.form', [
            'deptLabel' => $ctx['label'],
            'sourceApp' => $ctx['source_app'],
        ]);
    }

    // ==================== AGENDA ====================

    public function agendaIndex()
    {
        $ctx = $this->resolveDeptContext();
        return view('maintenance.sipil.agenda', [
            'deptLabel' => $ctx['label'],
            'sourceApp' => $ctx['source_app'],
        ]);
    }

    public function agendaData(Request $request)
    {
        $ctx = $this->resolveDeptContext();
        $params = array_filter([
            'dept'   => $ctx['dept'],
            'tahun'  => $request->query('tahun', now()->year),
            'bulan'  => $request->query('bulan', 'all'),
            'search' => $request->query('search'),
        ], fn($v) => $v !== null && $v !== '');

        $res = $this->api->getAgenda($params);
        return $this->jsonApiResponse($res);
    }

    public function getConfig()
    {
        $ctx = $this->resolveDeptContext();
        $res = $this->api->getConfig($ctx['dept']);

        if (!empty($res['status']) && isset($res['data'])) {
            $res['data']['approvers'] = [
                'staff'      => $this->getLocalApproversByPermission('mtc-sipil-approval-staff', [2]),
                'supervisor' => $this->getLocalApproversByPermission('mtc-sipil-approval-supervisor', [0, 1]),
            ];
            $res['data']['dept_context'] = $ctx;
        }

        return $this->jsonApiResponse($res);
    }

    public function apiApprovers(Request $request)
    {
        $expectedKey = (string) config('services.engineering.api_key', '');
        if ($expectedKey !== '') {
            $provided = (string) $request->header('X-API-KEY', '');
            if (!hash_equals($expectedKey, $provided)) {
                return response()->json([
                    'status'  => false,
                    'message' => 'Unauthorized: API key tidak valid.',
                ], 401);
            }
        }

        return response()->json([
            'status' => true,
            'data'   => [
                'staff'      => $this->getLocalApproversByPermission('mtc-sipil-approval-staff', [2]),
                'supervisor' => $this->getLocalApproversByPermission('mtc-sipil-approval-supervisor', [0, 1]),
            ],
        ]);
    }

    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'tanggal'                   => ['required', 'date'],
            'waktu_mulai'               => ['required', 'string', 'max:20'],
            'waktu_selesai'             => ['nullable', 'string', 'max:20'],
            'area'                      => ['required', 'string', 'max:255'],
            'lokasi'                    => ['nullable', 'string', 'max:255'],
            'departemen'                => ['required', 'string', 'max:100'],
            'catatan'                   => ['nullable', 'string'],
            'checklists'                => ['required', 'array', 'min:1'],
            'checklists.*.checklist_id' => ['nullable', 'integer'],
            'checklists.*.field_key'    => ['nullable', 'string', 'max:100'],
            'checklists.*.status'       => ['required', 'in:ok,ng,1,0,true,false,OK,NG'],
            'checklists.*.keterangan'   => ['nullable', 'string'],
            'staff_id'                  => ['required', 'exists:users,id'],
            'supervisor_id'             => ['required', 'exists:users,id'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
                'errors'  => $validator->errors(),
            ], 422);
        }

        $ctx = $this->resolveDeptContext();
        $deptCtx = $this->resolveDeptContext($request->input('departemen'));
        $user = Auth::user();
        $staffUser = User::find($request->input('staff_id'));
        $spvUser = User::find($request->input('supervisor_id'));

        $payload = [
            'tanggal'            => $request->input('tanggal'),
            'waktu_mulai'        => $request->input('waktu_mulai'),
            'waktu_selesai'      => $request->input('waktu_selesai'),
            'area'               => $request->input('area'),
            'lokasi'             => $request->input('lokasi'),
            'departemen'         => $deptCtx['label'],
            'catatan'            => $request->input('catatan'),
            'checklists'         => $request->input('checklists'),
            'source_app'         => $ctx['source_app'],
            'submitted_by_id'    => $user->id,
            'submitted_by_name'  => $user->name,
            'external_approvers' => [
                [
                    'level'         => 2,
                    'role'          => 'staff',
                    'approver_id'   => $staffUser->id,
                    'approver_name' => $staffUser->name,
                ],
                [
                    'level'         => 3,
                    'role'          => 'supervisor',
                    'approver_id'   => $spvUser->id,
                    'approver_name' => $spvUser->name,
                ],
            ],
        ];

        $res = $this->api->store($payload);

        if (!empty($res['status']) && !empty($res['data']['id'])) {
            $nextApproverId = (int) ($res['data']['next_approval']['external_approver_id'] ?? $staffUser->id);
            $this->sendApprovalNotification(
                $nextApproverId,
                (int) $res['data']['id'],
                $request->input('area'),
                $request->input('tanggal'),
                $ctx['label']
            );
        }

        return $this->jsonApiResponse($res, 201);
    }

    // ==================== DATA & CRUD ====================

    public function dataIndex()
    {
        $ctx = $this->resolveDeptContext();
        return view('maintenance.sipil.data', [
            'deptLabel' => $ctx['label'],
            'sourceApp' => $ctx['source_app'],
        ]);
    }

    public function getData(Request $request)
    {
        $ctx = $this->resolveDeptContext();
        $filters = array_filter([
            'source_app' => $ctx['source_app'],
            'dept'       => $ctx['dept'],
            'jenis_mtc'  => $request->query('jenis_mtc'),
            'start_date' => $request->query('start_date'),
            'end_date'   => $request->query('end_date'),
            'area'       => $request->query('area'),
            'status'     => $request->query('status'),
            'search'     => $request->query('search'),
            'start'      => $request->query('start', 0),
            'length'     => $request->query('length', 20),
        ], fn($v) => $v !== null && $v !== '');

        $res = $this->api->getData($filters);
        return $this->jsonApiResponse($res);
    }

    public function detail($id)
    {
        $res = $this->api->getDetail((int) $id);
        return $this->jsonApiResponse($res);
    }

    public function update(Request $request, $id)
    {
        $ctx = $this->resolveDeptContext();
        $deptCtx = $this->resolveDeptContext($request->input('departemen'));
        $user = Auth::user();
        $payload = $request->only([
            'tanggal',
            'waktu_mulai',
            'waktu_selesai',
            'area',
            'lokasi',
            'departemen',
            'catatan',
            'checklists',
        ]);
        $payload['departemen'] = $deptCtx['label'];
        $payload['source_app'] = $ctx['source_app'];
        $payload['allow_edit_approved'] = ($user && $user->hasPermission('mtc-sipil-data-plus')) || $this->isSipilAdmin();

        $res = $this->api->update((int) $id, $payload);
        return $this->jsonApiResponse($res);
    }

    public function destroy($id)
    {
        $ctx = $this->resolveDeptContext();
        $res = $this->api->delete((int) $id, $ctx['source_app']);
        return $this->jsonApiResponse($res);
    }

    public function tracking($id)
    {
        $res = $this->api->getTracking((int) $id);
        return $this->jsonApiResponse($res);
    }

    public function downloadPdf($id)
    {
        $result = $this->api->downloadPdf((int) $id);

        if (!$result instanceof HttpClientResponse) {
            return $this->jsonApiResponse($result, 502);
        }

        if (!$result->successful()) {
            $json = $result->json();
            return response()->json([
                'status'  => false,
                'message' => $json['message'] ?? 'Gagal mengunduh PDF laporan dari server Engineering.',
            ], $result->status());
        }

        $disposition = $result->header('Content-Disposition') ?: 'attachment; filename="Laporan_Sipil_User_' . $id . '.pdf"';

        return response($result->body(), 200, [
            'Content-Type'        => 'application/pdf',
            'Content-Disposition' => $disposition,
        ]);
    }

    // ==================== APPROVAL ====================

    public function approvalIndex()
    {
        $ctx = $this->resolveDeptContext();
        return view('maintenance.sipil.approval', [
            'deptLabel' => $ctx['label'],
            'sourceApp' => $ctx['source_app'],
        ]);
    }

    public function approvalData(Request $request)
    {
        $ctx = $this->resolveDeptContext();
        $isAdmin = $this->isSipilAdmin();
        $params = [
            'source_app' => $ctx['source_app'],
            'status'     => $request->query('status', 'pending'),
            'is_admin'   => $isAdmin ? 1 : 0,
        ];

        if ($isAdmin) {
            if ($request->filled('approver_id')) {
                $params['approver_id'] = (int) $request->query('approver_id');
            }
        } else {
            $params['approver_id'] = Auth::id();
        }

        $res = $this->api->getApprovals($params);
        return $this->jsonApiResponse($res);
    }

    public function approve(Request $request, $id)
    {
        $ctx = $this->resolveDeptContext();
        $user = Auth::user();
        $res = $this->api->approve((int) $id, [
            'source_app'    => $ctx['source_app'],
            'approver_id'   => $user->id,
            'approver_name' => $user->name,
            'is_admin'      => $this->isSipilAdmin(),
        ]);

        if (!empty($res['status'])) {
            $next = $res['data']['next_approval'] ?? null;
            if (!empty($next['external_approver_id'])) {
                $this->sendApprovalNotification(
                    (int) $next['external_approver_id'],
                    (int) ($next['mtc_main_id'] ?? 0),
                    $next['area'] ?? null,
                    $next['tanggal'] ?? null,
                    $ctx['label']
                );
            }
        }

        return $this->jsonApiResponse($res);
    }

    public function reject(Request $request, $id)
    {
        $validator = Validator::make($request->all(), [
            'catatan' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Catatan penolakan wajib diisi.',
            ], 422);
        }

        $ctx = $this->resolveDeptContext();
        $user = Auth::user();
        $res = $this->api->reject((int) $id, [
            'source_app'    => $ctx['source_app'],
            'approver_id'   => $user->id,
            'approver_name' => $user->name,
            'catatan'       => $request->input('catatan'),
            'is_admin'      => $this->isSipilAdmin(),
        ]);

        return $this->jsonApiResponse($res);
    }

    public function massApprove(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => 'Pilih minimal 1 data approval.',
            ], 422);
        }

        $ctx = $this->resolveDeptContext();
        $user = Auth::user();
        $res = $this->api->massApprove([
            'source_app'    => $ctx['source_app'],
            'approver_id'   => $user->id,
            'approver_name' => $user->name,
            'ids'           => $request->input('ids'),
            'is_admin'      => $this->isSipilAdmin(),
        ]);

        if (!empty($res['status']) && !empty($res['data']['next_approvals'])) {
            foreach ($res['data']['next_approvals'] as $next) {
                if (!empty($next['external_approver_id'])) {
                    $this->sendApprovalNotification(
                        (int) $next['external_approver_id'],
                        (int) ($next['mtc_main_id'] ?? 0),
                        $next['area'] ?? null,
                        $next['tanggal'] ?? null,
                        $ctx['label']
                    );
                }
            }
        }

        return $this->jsonApiResponse($res);
    }

    public function massReject(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'ids'     => ['required', 'array', 'min:1'],
            'ids.*'   => ['integer'],
            'catatan' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'status'  => false,
                'message' => $validator->errors()->first(),
            ], 422);
        }

        $ctx = $this->resolveDeptContext();
        $user = Auth::user();
        $res = $this->api->massReject([
            'source_app'    => $ctx['source_app'],
            'approver_id'   => $user->id,
            'approver_name' => $user->name,
            'ids'           => $request->input('ids'),
            'catatan'       => $request->input('catatan'),
            'is_admin'      => $this->isSipilAdmin(),
        ]);

        return $this->jsonApiResponse($res);
    }
}
