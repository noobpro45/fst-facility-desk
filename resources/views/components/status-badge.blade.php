@props([
    'status',
])

@php
    $statusEnum = $status instanceof \App\Enums\ReportStatus
        ? $status
        : \App\Enums\ReportStatus::from((string) $status);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-xs font-medium border ' . $statusEnum->badgeClasses(),
]) }}>
    <span class="w-1.5 h-1.5 rounded-full {{ $statusEnum->dotClasses() }}" aria-hidden="true"></span>
    {{ $statusEnum->label() }}
</span>
