@props(['label', 'value', 'href' => null, 'tone' => 'indigo'])
@php
    $toneClass = ['indigo' => 'text-indigo-600', 'amber' => 'text-amber-600', 'red' => 'text-red-600', 'gray' => 'text-gray-900'][$tone] ?? 'text-gray-900';
@endphp
<{{ $href ? 'a' : 'div' }} @if($href) href="{{ $href }}" @endif
    class="block bg-white rounded-lg shadow-sm p-5 {{ $href ? 'hover:shadow-md transition' : '' }}">
    <div class="text-sm font-medium text-gray-500">{{ $label }}</div>
    <div class="mt-1 text-3xl font-semibold {{ $toneClass }}">{{ $value }}</div>
</{{ $href ? 'a' : 'div' }}>
