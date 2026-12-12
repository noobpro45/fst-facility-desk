<x-app-layout :title="__('master.users.edit_title')" :heading="__('master.users.edit_title')">
    <div class="space-y-5">
        <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>{{ __('master.common.back') }}</span>
        </a>

        <form method="POST" action="{{ route('admin.users.update', $managedUser) }}">
            @csrf
            @method('PUT')
            @include('admin.users._form', ['managedUser' => $managedUser])
        </form>
    </div>
</x-app-layout>
