<?php

namespace App\Http\Controllers;

use App\Http\Requests\ActionItemRequest;
use App\Models\ActionItem;
use App\Models\MeetingMinute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ActionItemController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'in:pending,completed,overdue'],
            'search' => ['nullable', 'string', 'max:255'],
        ]);

        $items = ActionItem::with('meetingMinute')
            ->when($filters['status'] ?? null, function ($q, $status) {
                $status === 'overdue'
                    ? $q->pending()->whereDate('deadline', '<', today())
                    : $q->where('status', $status);
            })
            ->when($filters['search'] ?? null, function ($q, $search) {
                $q->where(fn ($q) => $q->where('task', 'like', "%{$search}%")
                    ->orWhere('responsible_person', 'like', "%{$search}%"));
            })
            ->orderByRaw("status = 'completed'") // pending first
            ->orderBy('deadline')
            ->paginate(15)
            ->withQueryString();

        return view('action-items.index', compact('items', 'filters'));
    }

    public function store(ActionItemRequest $request, MeetingMinute $meetingMinute): RedirectResponse
    {
        Gate::authorize('manageActionItems', $meetingMinute);

        $meetingMinute->actionItems()->create($request->validated());

        return redirect()->route('meeting-minutes.show', $meetingMinute)
            ->with('success', 'Action item added.');
    }

    public function edit(ActionItem $actionItem): View
    {
        Gate::authorize('manageActionItems', $actionItem->meetingMinute);

        return view('action-items.edit', ['item' => $actionItem]);
    }

    public function update(ActionItemRequest $request, ActionItem $actionItem): RedirectResponse
    {
        Gate::authorize('manageActionItems', $actionItem->meetingMinute);

        $actionItem->update($request->validated());

        return redirect()->route('meeting-minutes.show', $actionItem->meeting_minute_id)
            ->with('success', 'Action item updated.');
    }

    public function toggle(ActionItem $actionItem): RedirectResponse
    {
        Gate::authorize('manageActionItems', $actionItem->meetingMinute);

        $actionItem->update([
            'status' => $actionItem->status === 'pending' ? 'completed' : 'pending',
        ]);

        return back()->with('success', 'Action item marked as '.$actionItem->status.'.');
    }

    public function destroy(ActionItem $actionItem): RedirectResponse
    {
        Gate::authorize('manageActionItems', $actionItem->meetingMinute);

        $actionItem->delete();

        return back()->with('success', 'Action item deleted.');
    }
}
