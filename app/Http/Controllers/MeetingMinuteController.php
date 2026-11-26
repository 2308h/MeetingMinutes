<?php

namespace App\Http\Controllers;

use App\Http\Requests\MeetingMinuteRequest;
use App\Models\MeetingMinute;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class MeetingMinuteController extends Controller
{
    public function index(Request $request): View
    {
        $filters = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'from' => ['nullable', 'date'],
            'to' => ['nullable', 'date', 'after_or_equal:from'],
            'status' => ['nullable', 'in:draft,final'],
        ]);

        $meetings = MeetingMinute::with('user')
            ->withCount([
                'actionItems',
                'actionItems as pending_items_count' => fn ($q) => $q->where('status', 'pending'),
            ])
            ->filter($filters)
            ->latest('meeting_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('meeting-minutes.index', compact('meetings', 'filters'));
    }

    public function create(): View
    {
        return view('meeting-minutes.create', ['meeting' => new MeetingMinute]);
    }

    public function store(MeetingMinuteRequest $request): RedirectResponse
    {
        $request->user()->meetingMinutes()->create($request->validated());

        return redirect()->route('meeting-minutes.index')
            ->with('success', 'Meeting minutes created successfully.');
    }

    public function show(MeetingMinute $meetingMinute): View
    {
        $meetingMinute->load(['user', 'actionItems' => fn ($q) => $q->orderBy('status')->orderBy('deadline')]);

        return view('meeting-minutes.show', ['meeting' => $meetingMinute]);
    }

    public function edit(MeetingMinute $meetingMinute): View
    {
        Gate::authorize('update', $meetingMinute);

        return view('meeting-minutes.edit', ['meeting' => $meetingMinute]);
    }

    public function update(MeetingMinuteRequest $request, MeetingMinute $meetingMinute): RedirectResponse
    {
        Gate::authorize('update', $meetingMinute);

        $meetingMinute->update($request->validated());

        return redirect()->route('meeting-minutes.show', $meetingMinute)
            ->with('success', 'Meeting minutes updated successfully.');
    }

    public function destroy(MeetingMinute $meetingMinute): RedirectResponse
    {
        Gate::authorize('delete', $meetingMinute);

        $meetingMinute->delete();

        return redirect()->route('meeting-minutes.index')
            ->with('success', 'Meeting minutes deleted.');
    }
}
