<x-app-layout :title="__('master.locations.edit_title')" :heading="__('master.locations.edit_title')">
    <div class="space-y-5">
        <a href="{{ route('admin.locations.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>{{ __('master.common.back') }}</span>
        </a>

        <form method="POST" action="{{ route('admin.locations.update', $location) }}">
            @csrf
            @method('PUT')
            @include('admin.locations._form', ['location' => $location])
        </form>
    </div>
</x-app-layout>
