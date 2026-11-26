<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit action item</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('action-items.update', $item) }}" class="bg-white shadow-sm rounded-lg p-6 space-y-5">
                @csrf
                @method('PUT')
                <p class="text-sm text-gray-500">From meeting: <a href="{{ route('meeting-minutes.show', $item->meeting_minute_id) }}" class="text-indigo-600 hover:underline">{{ $item->meetingMinute->title }}</a></p>

                <div>
                    <x-input-label for="task" value="Task *" />
                    <x-text-input id="task" name="task" class="mt-1 block w-full" :value="old('task', $item->task)" required maxlength="255" />
                    <x-input-error :messages="$errors->get('task')" class="mt-2" />
                </div>
                <div class="grid gap-5 sm:grid-cols-2">
                    <div>
                        <x-input-label for="responsible_person" value="Responsible person *" />
                        <x-text-input id="responsible_person" name="responsible_person" class="mt-1 block w-full" :value="old('responsible_person', $item->responsible_person)" required maxlength="255" />
                        <x-input-error :messages="$errors->get('responsible_person')" class="mt-2" />
                    </div>
                    <div>
                        <x-input-label for="deadline" value="Deadline *" />
                        <x-text-input id="deadline" name="deadline" type="date" class="mt-1 block w-full" :value="old('deadline', $item->deadline->format('Y-m-d'))" required />
                        <x-input-error :messages="$errors->get('deadline')" class="mt-2" />
                    </div>
                </div>
                <div>
                    <x-input-label for="status" value="Status" />
                    <select id="status" name="status" class="mt-1 block w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                        <option value="pending" @selected(old('status', $item->status) === 'pending')>Pending</option>
                        <option value="completed" @selected(old('status', $item->status) === 'completed')>Completed</option>
                    </select>
                </div>
                <div class="flex items-center justify-end gap-3 pt-2 border-t">
                    <a href="{{ route('meeting-minutes.show', $item->meeting_minute_id) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    <x-primary-button>Save</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
