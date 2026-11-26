<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">All Meetings</h2>
            <a href="{{ route('meeting-minutes.create') }}" class="inline-flex items-center px-4 py-2 bg-indigo-600 rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">+ New Meeting</a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            {{-- Search & filter --}}
            <form method="GET" action="{{ route('meeting-minutes.index') }}" class="bg-white shadow-sm rounded-lg p-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-6 items-end">
                <div class="lg:col-span-2">
                    <x-input-label for="search" value="Search title or location" />
                    <x-text-input id="search" name="search" type="search" class="mt-1 block w-full" :value="$filters['search'] ?? ''" placeholder="e.g. Budget, Room 204" />
                </div>
                <div>
                    <x-input-label for="from" value="From date" />
                    <x-text-input id="from" name="from" type="date" class="mt-1 block w-full" :value="$filters['from'] ?? ''" />
                </div>
                <div>
                    <x-input-label for="to" value="To date" />
                    <x-text-input id="to" name="to" type="date" class="mt-1 block w-full" :value="$filters['to'] ?? ''" />
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="">All</option>
                        <option value="draft" @selected(($filters['status'] ?? '') === 'draft')>Draft</option>
                        <option value="final" @selected(($filters['status'] ?? '') === 'final')>Final</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <x-primary-button class="justify-center flex-1">Filter</x-primary-button>
                    @if (array_filter($filters))
                        <a href="{{ route('meeting-minutes.index') }}" class="inline-flex items-center px-3 text-sm text-gray-600 hover:text-gray-900">Clear</a>
                    @endif
                </div>
                <x-input-error :messages="$errors->get('to')" class="sm:col-span-2 lg:col-span-6" />
            </form>

            <div class="bg-white shadow-sm rounded-lg overflow-hidden">
                @if ($meetings->isEmpty())
                    <div class="p-10 text-center text-gray-500">
                        @if (array_filter($filters))
                            No meetings match your filters.
                        @else
                            No meetings recorded yet. <a href="{{ route('meeting-minutes.create') }}" class="text-indigo-600 hover:underline">Create the first one</a>.
                        @endif
                    </div>
                @else
                    <div class="overflow-x-auto">
                        <table class="min-w-full divide-y divide-gray-200 text-sm">
                            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wider text-gray-500">
                                <tr>
                                    <th class="px-4 py-3">Title</th>
                                    <th class="px-4 py-3">Date</th>
                                    <th class="px-4 py-3 hidden md:table-cell">Location</th>
                                    <th class="px-4 py-3 hidden lg:table-cell">Chairperson</th>
                                    <th class="px-4 py-3">Status</th>
                                    <th class="px-4 py-3 hidden sm:table-cell">Action items</th>
                                    <th class="px-4 py-3 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach ($meetings as $meeting)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-4 py-3 min-w-[12rem]">
                                            <a href="{{ route('meeting-minutes.show', $meeting) }}" class="font-medium text-gray-900 hover:text-indigo-600">{{ $meeting->title }}</a>
                                            <div class="text-xs text-gray-500">by {{ $meeting->user->name }}</div>
                                        </td>
                                        <td class="px-4 py-3 whitespace-nowrap text-gray-700">
                                            {{ $meeting->meeting_date->format('d M Y') }}
                                            @if ($meeting->meeting_time)
                                                <div class="text-xs text-gray-500">{{ \Illuminate\Support\Carbon::parse($meeting->meeting_time)->format('h:i A') }}</div>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 hidden md:table-cell text-gray-700 max-w-xs truncate">{{ $meeting->location }}</td>
                                        <td class="px-4 py-3 hidden lg:table-cell text-gray-700">{{ $meeting->chairperson }}</td>
                                        <td class="px-4 py-3"><x-status-badge :status="$meeting->status" /></td>
                                        <td class="px-4 py-3 hidden sm:table-cell text-gray-700 whitespace-nowrap">
                                            {{ $meeting->action_items_count }}
                                            @if ($meeting->pending_items_count)
                                                <span class="block text-xs text-amber-700">({{ $meeting->pending_items_count }} pending)</span>
                                            @endif
                                        </td>
                                        <td class="px-4 py-3 text-right whitespace-nowrap space-x-3">
                                            <a href="{{ route('meeting-minutes.show', $meeting) }}" class="text-indigo-600 hover:underline">View</a>
                                            @can('update', $meeting)
                                                <a href="{{ route('meeting-minutes.edit', $meeting) }}" class="text-gray-600 hover:underline">Edit</a>
                                            @endcan
                                            @can('delete', $meeting)
                                                <form method="POST" action="{{ route('meeting-minutes.destroy', $meeting) }}" class="inline" onsubmit="return confirm('Delete these minutes and all their action items?')">
                                                    @csrf @method('DELETE')
                                                    <button class="text-red-600 hover:underline">Delete</button>
                                                </form>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                    <div class="px-4 py-3 border-t">{{ $meetings->links() }}</div>
                @endif
            </div>
        </div>
    </div>
</x-app-layout>
