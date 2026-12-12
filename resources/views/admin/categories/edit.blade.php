<x-app-layout :title="__('master.categories.edit_title')" :heading="__('master.categories.edit_title')">
    <div class="space-y-5">
        <a href="{{ route('admin.categories.index') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-slate-600 hover:text-slate-900">
            <x-icon name="arrow-left" class="w-3.5 h-3.5" />
            <span>{{ __('master.common.back') }}</span>
        </a>

        <form method="POST" action="{{ route('admin.categories.update', $category) }}">
            @csrf
            @method('PUT')
            @include('admin.categories._form', ['category' => $category])
        </form>
    </div>
</x-app-layout>
