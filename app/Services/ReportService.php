<?php

namespace App\Services;

use App\Models\Report;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class ReportService
{
    private const ACTIVE_STATUSES = ['pending', 'under_review'];

    private const CONTENT_TABLES = [
        'user' => 'users', 'users' => 'users',
        'institution' => 'institutions', 'institutions' => 'institutions',
        'course' => 'courses', 'courses' => 'courses',
        'bootcamp' => 'bootcamps', 'bootcamps' => 'bootcamps',
        'material' => 'materials', 'materials' => 'materials',
        'discussion' => 'discussions', 'discussions' => 'discussions',
        'comment' => 'comments', 'comments' => 'comments',
        'review' => 'reviews', 'reviews' => 'reviews',
        'announcement' => 'announcements', 'announcements' => 'announcements',
        'quiz' => 'quizzes', 'quizzes' => 'quizzes',
        'question' => 'questions', 'questions' => 'questions',
        'certificate' => 'certificates', 'certificates' => 'certificates',
    ];

    public function create(User $reporter, array $data): Report
    {
        $contentType = strtolower($data['content_type']);
        $table = self::CONTENT_TABLES[$contentType] ?? null;
        if (! $table) {
            throw ValidationException::withMessages([
                'content_type' => 'Jenis konten yang dilaporkan tidak didukung.',
            ]);
        }
        $contentType = array_search($table, self::CONTENT_TABLES, true);

        if (! DB::table($table)->where('id', $data['content_id'])->exists()) {
            throw ValidationException::withMessages([
                'content_id' => 'Konten yang dilaporkan tidak ditemukan.',
            ]);
        }

        return DB::transaction(function () use ($reporter, $data, $contentType): Report {
            // Serialize submissions by reporter to avoid duplicate active reports on concurrent requests.
            User::query()->whereKey($reporter->id)->lockForUpdate()->firstOrFail();

            $duplicateExists = Report::query()
                ->where('user_id', $reporter->id)
                ->where('content_type', $contentType)
                ->where('content_id', $data['content_id'])
                ->whereIn('status', self::ACTIVE_STATUSES)
                ->exists();

            abort_if($duplicateExists, 409, 'Anda sudah memiliki laporan aktif untuk konten ini.');

            $report = Report::create([
                'user_id' => $reporter->id,
                'content_type' => $contentType,
                'content_id' => $data['content_id'],
                'category' => $data['category'],
                'description' => $data['description'],
                'status' => 'pending',
                'priority' => 'medium',
                'handling_history' => [[
                    'action' => 'created',
                    'actor_id' => $reporter->id,
                    'at' => now()->toISOString(),
                    'changes' => ['status' => ['from' => null, 'to' => 'pending']],
                ]],
            ]);

            return $report;
        });
    }

    public function updateByAdmin(Report $report, User $admin, array $data): Report
    {
        $changes = [];
        foreach (['status', 'priority', 'admin_notes'] as $field) {
            if (array_key_exists($field, $data) && $report->getAttribute($field) !== $data[$field]) {
                $changes[$field] = ['from' => $report->getAttribute($field), 'to' => $data[$field]];
            }
        }

        if ($changes === []) {
            return $report;
        }

        $report->fill(array_intersect_key($data, array_flip(['status', 'priority', 'admin_notes'])));
        $report->handled_by = $admin->id;
        $this->appendHistory($report, $admin, 'updated', $changes);
        $report->save();

        return $report->refresh();
    }

    public function resolve(Report $report, User $admin, string $resolutionAction, ?string $adminNotes = null): Report
    {
        $this->ensureActive($report);

        $changes = [
            'status' => ['from' => $report->status, 'to' => 'resolved'],
            'resolution_action' => ['from' => $report->resolution_action, 'to' => $resolutionAction],
        ];
        if ($adminNotes !== null) {
            $changes['admin_notes'] = ['from' => $report->admin_notes, 'to' => $adminNotes];
            $report->admin_notes = $adminNotes;
        }

        $report->status = 'resolved';
        $report->resolution_action = $resolutionAction;
        $report->handled_by = $admin->id;
        $report->resolved_at = now();
        $this->appendHistory($report, $admin, 'resolved', $changes);
        $report->save();

        return $report->refresh();
    }

    public function dismiss(Report $report, User $admin, string $dismissalReason, ?string $adminNotes = null): Report
    {
        $this->ensureActive($report);

        $changes = [
            'status' => ['from' => $report->status, 'to' => 'dismissed'],
            'dismissal_reason' => ['from' => $report->dismissal_reason, 'to' => $dismissalReason],
        ];
        if ($adminNotes !== null) {
            $changes['admin_notes'] = ['from' => $report->admin_notes, 'to' => $adminNotes];
            $report->admin_notes = $adminNotes;
        }

        $report->status = 'dismissed';
        $report->dismissal_reason = $dismissalReason;
        $report->handled_by = $admin->id;
        $this->appendHistory($report, $admin, 'dismissed', $changes);
        $report->save();

        return $report->refresh();
    }

    private function ensureActive(Report $report): void
    {
        abort_unless(in_array($report->status, self::ACTIVE_STATUSES, true), 409, 'Laporan ini sudah ditutup.');
    }

    private function appendHistory(Report $report, User $actor, string $action, array $changes): void
    {
        $history = $report->handling_history ?? [];
        $history[] = [
            'action' => $action,
            'actor_id' => $actor->id,
            'at' => now()->toISOString(),
            'changes' => $changes,
        ];
        $report->handling_history = $history;
    }
}
