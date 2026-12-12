@props([
    'role',
])

@php
    $roleEnum = $role instanceof \App\Enums\UserRole
        ? $role
        : \App\Enums\UserRole::from((string) $role);
@endphp

<span {{ $attributes->merge([
    'class' => 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium border ' . $roleEnum->badgeClasses(),
]) }}>
    {{ $roleEnum->label() }}
</span>
