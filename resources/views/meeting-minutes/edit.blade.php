<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit: {{ $meeting->title }}</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('meeting-minutes.update', $meeting) }}" class="bg-white shadow-sm rounded-lg p-6 space-y-6">
                @csrf
                @method('PUT')
                @include('meeting-minutes._form')
                <div class="flex items-center justify-end gap-3 pt-2 border-t">
                    <a href="{{ route('meeting-minutes.show', $meeting) }}" class="text-sm text-gray-600 hover:text-gray-900">Cancel</a>
                    <x-primary-button>Update minutes</x-primary-button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
