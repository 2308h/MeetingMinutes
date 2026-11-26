<?php

namespace App\Http\Controllers;

use App\Models\ActionItem;
use App\Models\MeetingMinute;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __invoke(): View
    {
        $pending = ActionItem::pending();

        return view('dashboard', [
            'totalMeetings' => MeetingMinute::count(),
            'myMeetings' => MeetingMinute::where('user_id', auth()->id())->count(),
            'pendingCount' => (clone $pending)->count(),
            'overdueCount' => (clone $pending)->whereDate('deadline', '<', today())->count(),
            'recentMeetings' => MeetingMinute::with('user')->latest('meeting_date')->latest('id')->take(5)->get(),
            'pendingItems' => (clone $pending)->with('meetingMinute')->orderBy('deadline')->take(5)->get(),
        ]);
    }
}
