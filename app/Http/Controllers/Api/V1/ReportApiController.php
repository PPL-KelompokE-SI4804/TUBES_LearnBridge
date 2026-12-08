<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Report;
use App\Services\ReportService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReportApiController extends Controller
{
    public function store(Request $request, ReportService $reports): JsonResponse
    {
        Gate::authorize('create', Report::class);
        $data = $request->validate([
            'content_type' => ['required', 'string', 'max:60'],
            'content_id' => ['required', 'integer', 'min:1'],
            'category' => ['required', 'string', 'max:100'],
            'description' => ['required', 'string', 'max:5000'],
        ]);

        $report = $reports->create($request->user(), $data);

        return response()->json([
            'message' => 'Laporan berhasil dikirim.',
            'data' => $this->serializeReport($report),
        ], 201);
    }

    public function indexMine(Request $request): JsonResponse
    {
        Gate::authorize('viewOwnReports', Report::class);
        $perPage = min(max($request->integer('per_page', 15), 1), 100);
        $reports = Report::query()
            ->where('user_id', $request->user()->id)
            ->latest('created_at')
            ->paginate($perPage);

        return response()->json([
            'data' => $reports->getCollection()->map(fn (Report $report) => $this->serializeReport($report))->values(),
            'meta' => $this->paginationMeta($reports),
        ]);
    }

    public function showMine(Request $request, int $id): JsonResponse
    {
        $report = Report::query()->where('user_id', $request->user()->id)->findOrFail($id);
        Gate::authorize('view', $report);

        return response()->json(['data' => $this->serializeReport($report)]);
    }

    public function indexForAdmin(Request $request): JsonResponse
    {
        Gate::authorize('viewAny', Report::class);
        $filters = $request->validate([
            'status' => ['sometimes', 'nullable', 'in:pending,under_review,resolved,dismissed'],
            'category' => ['sometimes', 'nullable', 'string', 'max:100'],
            'priority' => ['sometimes', 'nullable', 'in:low,medium,high,critical'],
            'content_type' => ['sometimes', 'nullable', 'string', 'max:60'],
            'per_page' => ['sometimes', 'integer', 'min:1', 'max:100'],
        ]);

        $query = Report::query()->with('reporter:id,name,email');
        foreach (['status', 'category', 'priority', 'content_type'] as $field) {
            if (! empty($filters[$field])) {
                $query->where($field, $filters[$field]);
            }
        }

        $reports = $query->latest('created_at')->paginate($filters['per_page'] ?? 15);

        return response()->json([
            'data' => $reports->getCollection()->map(fn (Report $report) => $this->serializeReport($report, true))->values(),
            'meta' => $this->paginationMeta($reports),
        ]);
    }

    public function showForAdmin(int $id): JsonResponse
    {
        Gate::authorize('viewAny', Report::class);
        $report = Report::with(['reporter:id,name,email', 'handler:id,name'])->findOrFail($id);

        return response()->json(['data' => $this->serializeReport($report, true)]);
    }

    public function updateForAdmin(Request $request, ReportService $reports, int $id): JsonResponse
    {
        $report = Report::findOrFail($id);
        Gate::authorize('update', $report);
        $data = $request->validate([
            'status' => ['sometimes', 'in:pending,under_review'],
            'priority' => ['sometimes', 'in:low,medium,high,critical'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);
        abort_if($data === [], 422, 'Isi minimal satu field untuk diperbarui.');
        abort_unless(in_array($report->status, ['pending', 'under_review'], true), 409, 'Laporan yang sudah ditutup tidak dapat diperbarui.');

        $report = $reports->updateByAdmin($report, $request->user(), $data);

        return response()->json([
            'message' => 'Laporan berhasil diperbarui.',
            'data' => $this->serializeReport($report->load(['reporter:id,name,email', 'handler:id,name']), true),
        ]);
    }

    public function resolve(Request $request, ReportService $reports, int $id): JsonResponse
    {
        $report = Report::findOrFail($id);
        Gate::authorize('resolve', $report);
        $data = $request->validate([
            'resolution_action' => ['required', 'string', 'max:5000'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        $report = $reports->resolve($report, $request->user(), $data['resolution_action'], $data['admin_notes'] ?? null);

        return response()->json([
            'message' => 'Laporan berhasil diselesaikan.',
            'data' => $this->serializeReport($report->load(['reporter:id,name,email', 'handler:id,name']), true),
        ]);
    }

    public function dismiss(Request $request, ReportService $reports, int $id): JsonResponse
    {
        $report = Report::findOrFail($id);
        Gate::authorize('dismiss', $report);
        $data = $request->validate([
            'dismissal_reason' => ['required', 'string', 'max:5000'],
            'admin_notes' => ['sometimes', 'nullable', 'string', 'max:5000'],
        ]);

        $report = $reports->dismiss($report, $request->user(), $data['dismissal_reason'], $data['admin_notes'] ?? null);

        return response()->json([
            'message' => 'Laporan ditutup sebagai tidak terbukti.',
            'data' => $this->serializeReport($report->load(['reporter:id,name,email', 'handler:id,name']), true),
        ]);
    }

    private function serializeReport(Report $report, bool $adminView = false): array
    {
        $data = [
            'id' => $report->id,
            'user_id' => $report->user_id,
            'content_type' => $report->content_type,
            'content_id' => $report->content_id,
            'category' => $report->category,
            'description' => $report->description,
            'status' => $report->status,
            'priority' => $report->priority,
            'resolution_action' => $report->resolution_action,
            'created_at' => $report->created_at,
            'updated_at' => $report->updated_at,
            'resolved_at' => $report->resolved_at,
        ];

        if ($adminView) {
            $data += [
                'admin_notes' => $report->admin_notes,
                'dismissal_reason' => $report->dismissal_reason,
                'handled_by' => $report->handled_by,
                'handling_history' => $report->handling_history ?? [],
                'reporter' => $report->reporter ? [
                    'id' => $report->reporter->id,
                    'name' => $report->reporter->name,
                    'email' => $report->reporter->email,
                ] : null,
                'handler' => $report->handler ? [
                    'id' => $report->handler->id,
                    'name' => $report->handler->name,
                ] : null,
            ];
        }

        return $data;
    }

    private function paginationMeta($paginator): array
    {
        return [
            'current_page' => $paginator->currentPage(),
            'last_page' => $paginator->lastPage(),
            'per_page' => $paginator->perPage(),
            'total' => $paginator->total(),
        ];
    }
}
