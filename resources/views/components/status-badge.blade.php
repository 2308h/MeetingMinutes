@props(['status', 'overdue' => false])
@php
    $label = $overdue ? 'Overdue' : ucfirst($status);
    $classes = match (true) {
        $overdue => 'bg-red-100 text-red-700 ring-red-600/20',
        $status === 'final', $status === 'completed' => 'bg-green-100 text-green-700 ring-green-600/20',
        default => 'bg-amber-100 text-amber-800 ring-amber-600/20',
    };
@endphp
<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-full px-2 py-0.5 text-xs font-medium ring-1 ring-inset $classes"]) }}>{{ $label }}</span>
