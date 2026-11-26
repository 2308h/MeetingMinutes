<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Create New Meeting</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('meeting-minutes.store') }}" class="bg-white shadow-sm rounded-lg p-6 space-y-6">
                @csrf
                @include('meeting-minutes._form')
                <div class="flex items-center justify-end gap-3 pt-2 border-t">
                    <a href="{{ route('meeting-minutes.index') }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    <x-primary-button>Save minutes</x-primary-button>
                </div>
            </form>
            <p class="mt-3 text-sm text-gray-500">You can add action items after saving, from the meeting's page.</p>
        </div>
    </div>
</x-app-layout>
