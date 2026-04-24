<?php

namespace App\Http\Controllers;

use App\Models\SupportRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminSupportRequestController extends Controller
{
    private const FILTER_LABELS = [
        'all' => 'All',
        'open' => 'Open',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    private const STATUS_OPTIONS = [
        'open' => 'Open',
        'in_progress' => 'In progress',
        'resolved' => 'Resolved',
        'closed' => 'Closed',
    ];

    public function index(Request $request): View
    {
        $currentStatus = (string) $request->query('status', 'all');

        abort_unless(array_key_exists($currentStatus, self::FILTER_LABELS), 404);

        $query = SupportRequest::query()
            ->with([
                'user:id,name,email',
                'handler:id,name',
            ])
            ->latest();

        if ($currentStatus !== 'all') {
            $query->where('status', $currentStatus);
        }

        $statusCounts = [
            'all' => SupportRequest::query()->count(),
        ];

        foreach (self::STATUS_OPTIONS as $status => $label) {
            $statusCounts[$status] = SupportRequest::query()
                ->where('status', $status)
                ->count();
        }

        return view('admin.support-requests', [
            'supportRequests' => $query->get(),
            'filterLabels' => self::FILTER_LABELS,
            'statusOptions' => self::STATUS_OPTIONS,
            'statusCounts' => $statusCounts,
            'currentStatus' => $currentStatus,
        ]);
    }

    public function update(Request $request, SupportRequest $supportRequest): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:open,in_progress,resolved,closed'],
            'response' => ['nullable', 'string', 'max:3000'],
            'filter_status' => ['nullable', 'in:all,open,in_progress,resolved,closed'],
        ]);

        $response = trim((string) ($validated['response'] ?? ''));
        $existingResponse = trim((string) ($supportRequest->response ?? ''));

        $supportRequest->update([
            'status' => $validated['status'],
            'response' => $response !== '' ? $response : null,
            'handled_by_id' => auth()->id(),
            'responded_at' => $response === ''
                ? null
                : ($existingResponse === $response && $supportRequest->responded_at
                    ? $supportRequest->responded_at
                    : now()),
        ]);

        $filterStatus = $validated['filter_status'] ?? 'all';

        return redirect()
            ->route(
                'admin.support-requests.index',
                $filterStatus === 'all' ? [] : ['status' => $filterStatus],
            )
            ->with('support_request_updated', "Support request {$supportRequest->reference} updated.");
    }
}
