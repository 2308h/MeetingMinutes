<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Action Items</h2>
    </x-slot>

    @php
        $current = $filters['status'] ?? '';
        $tabs = ['' => 'All', 'pending' => 'Pending', 'overdue' => 'Overdue', 'completed' => 'Completed'];
    @endphp

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            <div class="flex flex-wrap items-center justify-between gap-3">
                <nav class="flex flex-wrap gap-1 bg-white rounded-lg shadow-sm p-1">
                    @foreach ($tabs as $value => $label)
                        <a href="{{ route('action-items.index', array_filter(['status' => $value, 'search' => $filters['search'] ?? null])) }}"
                           class="px-3 py-1.5 rounded-md text-sm font-medium {{ $current === $value ? 'bg-indigo-600 text-white' : 'text-gray-600 hover:bg-gray-100' }}">{{ $label }}</a>
                    @endforeach
                </nav>
                <form method="GET" action="{{ route('action-items.index') }}" class="flex gap-2">
                    @if ($current)<input type="hidden" name="status" value="{{ $current }}">@endif
                    <x-text-input name="search" type="search" :value="$filters['search'] ?? ''" placeholder="Search task or person" class="w-56" />
                    <x-primary-button>Search</x-primary-button>
                </form>
            </div>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if ($items->isEmpty())
                    <p class="p-10 text-center text-gray-500">No action items found.</p>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">Task</th>
                                    <th class="px-4 py-3">Responsible</th>
                                    <th class="px-4 py-3">Deadline</th>
                                    <th class="px-4 py-3 hidden md:table-cell">Meeting</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($items as $item)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 font-medium {{ $item->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-900' }}">{{ $item->task }}</td>
                                        <td class="px-4 py-3 text-gray-700">{{ $item->responsible_person }}</td>
                                        <td class="px-4 py-3 whitespace-nowrap {{ $item->isOverdue() ? 'text-red-600 font-medium' : 'text-gray-700' }}">{{ $item->deadline->format('d M Y') }}</td>
                                        <td class="px-4 py-3 hidden md:table-cell">
                                            <a href="{{ route('meeting-minutes.show', $item->meeting_minute_id) }}#action-items" class="text-indigo-600 hover:underline">{{ $item->meetingMinute->title }}</a>
                                        </td>
                                        <td class="px-4 py-3"><x-status-badge :status="$item->status" :overdue="$item->isOverdue()" /></td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap">
                                            @can('manageActionItems', $item->meetingMinute)
                                                <form method="POST" action="{{ route('action-items.toggle', $item) }}" class="inline">
                                                    @csrf @method('PATCH')
                                                    <button class="text-indigo-600 hover:underline">{{ $item->status === 'pending' ? 'Mark completed' : 'Reopen' }}</button>
                                                </form>
                                                <a href="{{ route('action-items.edit', $item) }}" class="ms-3 text-gray-600 hover:underline">Edit</a>
                                            @else
                                                <span class="text-gray-400">—</span>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-t">{{ $items->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
