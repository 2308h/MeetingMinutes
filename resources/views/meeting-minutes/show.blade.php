<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $meeting->title }}</h2>
                    <x-status-badge :status="$meeting->status" />
                </div>
                <p class="mt-1 text-sm text-gray-500">Recorded by {{ $meeting->user->name }} · last updated {{ $meeting->updated_at->diffForHumans() }}</p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('meeting-minutes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">&larr; All meetings</a>
                @can('update', $meeting)
                    <a href="{{ route('meeting-minutes.edit', $meeting) }}" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest hover:bg-gray-50">Edit</a>
                @endcan
                @can('delete', $meeting)
                    <form method="POST" action="{{ route('meeting-minutes.destroy', $meeting) }}" onsubmit="return confirm('Delete these minutes and all their action items?')">
                        @csrf @method('DELETE')
                        <x-danger-button>Delete</x-danger-button>
                    </form>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            @if ($meeting->isFinal() && $meeting->user_id === auth()->id())
                <div class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                    These minutes are <strong>final</strong> and locked against editing. Action items can still be tracked below.
                </div>
            @endif

            <section class="bg-white shadow-sm rounded-lg p-6">
                <dl class="grid gap-x-6 gap-y-4 sm:grid-cols-2 lg:grid-cols-4 text-sm">
                    <div><dt class="text-gray-500">Date</dt><dd class="font-medium text-gray-900">{{ $meeting->meeting_date->format('l, d M Y') }}</dd></div>
                    <div><dt class="text-gray-500">Time</dt><dd class="font-medium text-gray-900">{{ $meeting->meeting_time ? \Illuminate\Support\Carbon::parse($meeting->meeting_time)->format('h:i A') : '—' }}</dd></div>
                    <div><dt class="text-gray-500">Chairperson</dt><dd class="font-medium text-gray-900">{{ $meeting->chairperson }}</dd></div>
                    <div><dt class="text-gray-500">Secretary</dt><dd class="font-medium text-gray-900">{{ $meeting->secretary }}</dd></div>
                    <div class="sm:col-span-2 lg:col-span-4"><dt class="text-gray-500">Location</dt>
                        <dd class="font-medium text-gray-900 break-words">
                            @if (filter_var($meeting->location, FILTER_VALIDATE_URL))
                                <a href="{{ $meeting->location }}" target="_blank" rel="noopener noreferrer" class="text-indigo-600 hover:underline">{{ $meeting->location }}</a>
                            @else
                                {{ $meeting->location }}
                            @endif
                        </dd>
                    </div>
                </dl>
            </section>

            @foreach (['attendees' => 'Attendees', 'agenda' => 'Agenda', 'discussion' => 'Discussion', 'decisions' => 'Decisions'] as $field => $label)
                <section class="bg-white shadow-sm rounded-lg p-6">
                    <h3 class="text-sm font-semibold uppercase tracking-wider text-gray-500 mb-2">{{ $label }}</h3>
                    <div class="text-gray-800 whitespace-pre-line leading-relaxed">{{ $meeting->{$field} }}</div>
                </section>
            @endforeach

            {{-- Action items --}}
            <section class="bg-white shadow-sm rounded-lg" id="action-items">
                <div class="px-6 py-4 border-b flex items-center justify-between">
                    <h3 class="font-semibold text-gray-800">Action items</h3>
                    <span class="text-sm text-gray-500">{{ $meeting->actionItems->where('status', 'pending')->count() }} pending / {{ $meeting->actionItems->count() }} total</span>
                </div>

                @if ($meeting->actionItems->isEmpty())
                    <p class="px-6 py-6 text-sm text-gray-500">No action items for this meeting yet.</p>
                @else
                    <ul class="divide-y">
                        @foreach ($meeting->actionItems as $item)
                            <li class="px-6 py-3 flex flex-wrap items-center justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="font-medium {{ $item->status === 'completed' ? 'line-through text-gray-400' : 'text-gray-900' }}">{{ $item->task }}</div>
                                    <div class="text-sm text-gray-500">{{ $item->responsible_person }} · due {{ $item->deadline->format('d M Y') }}</div>
                                </div>
                                <div class="flex items-center gap-3 text-sm">
                                    <x-status-badge :status="$item->status" :overdue="$item->isOverdue()" />
                                    @can('manageActionItems', $meeting)
                                        <form method="POST" action="{{ route('action-items.toggle', $item) }}">
                                            @csrf @method('PATCH')
                                            <button class="text-indigo-600 hover:underline">{{ $item->status === 'pending' ? 'Mark completed' : 'Reopen' }}</button>
                                        </form>
                                        <a href="{{ route('action-items.edit', $item) }}" class="text-gray-600 hover:underline">Edit</a>
                                        <form method="POST" action="{{ route('action-items.destroy', $item) }}" onsubmit="return confirm('Delete this action item?')">
                                            @csrf @method('DELETE')
                                            <button class="text-red-600 hover:underline">Delete</button>
                                        </form>
                                    @endcan
                                </div>
                            </li>
                        @endforeach
                    </ul>
                @endif

                @can('manageActionItems', $meeting)
                    <form method="POST" action="{{ route('action-items.store', $meeting) }}" class="border-t bg-gray-50 px-6 py-4 grid gap-3 sm:grid-cols-12 items-end rounded-b-lg">
                        @csrf
                        <div class="sm:col-span-5">
                            <x-input-label for="task" value="New task *" />
                            <x-text-input id="task" name="task" class="mt-1 block w-full" :value="old('task')" required maxlength="255" />
                            <x-input-error :messages="$errors->get('task')" class="mt-1" />
                        </div>
                        <div class="sm:col-span-3">
                            <x-input-label for="responsible_person" value="Responsible *" />
                            <x-text-input id="responsible_person" name="responsible_person" class="mt-1 block w-full" :value="old('responsible_person')" required maxlength="255" />
                            <x-input-error :messages="$errors->get('responsible_person')" class="mt-1" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-input-label for="deadline" value="Deadline *" />
                            <x-text-input id="deadline" name="deadline" type="date" class="mt-1 block w-full" :value="old('deadline')" required />
                            <x-input-error :messages="$errors->get('deadline')" class="mt-1" />
                        </div>
                        <div class="sm:col-span-2">
                            <x-primary-button class="w-full justify-center">Add</x-primary-button>
                        </div>
                    </form>
                @endcan
            </section>
        </div>
    </div>
</x-app-layout>
