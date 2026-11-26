@if (session('success') || session('error'))
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-6">
        <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 5000)"
             role="status"
             class="flex items-start justify-between gap-4 rounded-lg border px-4 py-3 text-sm
                    {{ session('error') ? 'border-red-200 bg-red-50 text-red-800' : 'border-green-200 bg-green-50 text-green-800' }}">
            <span>{{ session('success') ?? session('error') }}</span>
            <button type="button" @click="show = false" class="opacity-60 hover:opacity-100" aria-label="Dismiss">&times;</button>
        </div>
    </div>
@endif
