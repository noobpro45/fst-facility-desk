@props([
    'priority',
])

@php
    $priorityEnum = $priority instanceof \App\Enums\ReportPriority
        ? $priority
        : \App\Enums\ReportPriority::from((string) $priority);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ' . $priorityEnum->badgeClasses(),
]) }}>
    {{ $priorityEnum->label() }}
</span>
