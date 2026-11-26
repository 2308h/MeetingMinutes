<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ __('Dashboard') }}</h2>
            <a href="{{ route('meeting-minutes.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">+ New Meeting</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <x-stat-card label="Total meetings" :value="$totalMeetings" :href="route('meeting-minutes.index')" tone="gray" />
                <x-stat-card label="Created by me" :value="$myMeetings" tone="indigo" />
                <x-stat-card label="Pending action items" :value="$pendingCount" :href="route('action-items.index', ['status' => 'pending'])" tone="amber" />
                <x-stat-card label="Overdue" :value="$overdueCount" :href="route('action-items.index', ['status' => 'overdue'])" tone="red" />
            </div>

            <div class="grid lg:grid-cols-2 gap-6">
                <section class="bg-white rounded-lg shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4 border-b">
                        <h3 class="font-semibold text-gray-800">Recent meetings</h3>
                        <a href="{{ route('meeting-minutes.index') }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                    </div>
                    <ul class="divide-y">
                        @forelse ($recentMeetings as $meeting)
                            <li>
                                <a href="{{ route('meeting-minutes.show', $meeting) }}" class="flex items-center justify-between gap-3 px-5 py-3 hover:bg-gray-50">
                                    <div class="min-w-0">
                                        <div class="font-medium text-gray-900 truncate">{{ $meeting->title }}</div>
                                        <div class="text-sm text-gray-500 truncate">{{ $meeting->meeting_date->format('d M Y') }} · {{ $meeting->location }}</div>
                                    </div>
                                    <x-status-badge :status="$meeting->status" />
                                </a>
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-gray-500">
                                No meetings yet. <a href="{{ route('meeting-minutes.create') }}" class="text-indigo-600 hover:underline">Record your first one</a>.
                            </li>
                        @endforelse
                    </ul>
                </section>

                <section class="bg-white rounded-lg shadow-sm">
                    <div class="flex items-center justify-between px-5 py-4 border-b">
                        <h3 class="font-semibold text-gray-800">Pending action items</h3>
                        <a href="{{ route('action-items.index', ['status' => 'pending']) }}" class="text-sm text-indigo-600 hover:underline">View all</a>
                    </div>
                    <ul class="divide-y">
                        @forelse ($pendingItems as $item)
                            <li class="flex items-center justify-between gap-3 px-5 py-3">
                                <div class="min-w-0">
                                    <div class="font-medium text-gray-900 truncate">{{ $item->task }}</div>
                                    <div class="text-sm text-gray-500 truncate">
                                        {{ $item->responsible_person }} · due {{ $item->deadline->format('d M Y') }} ·
                                        <a href="{{ route('meeting-minutes.show', $item->meeting_minute_id) }}" class="hover:underline">{{ $item->meetingMinute->title }}</a>
                                    </div>
                                </div>
                                <x-status-badge :status="$item->status" :overdue="$item->isOverdue()" />
                            </li>
                        @empty
                            <li class="px-5 py-8 text-center text-gray-500">Nothing pending. 🎉</li>
                        @endforelse
                    </ul>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
