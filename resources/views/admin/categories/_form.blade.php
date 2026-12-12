@php
    $isEdit = isset($category);
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name_id" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.categories.field_name_id') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="name_id"
                    name="name_id"
                    type="text"
                    required
                    value="{{ old('name_id', $category->name_id ?? '') }}"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('name_id')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="name_en" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.categories.field_name_en') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="name_en"
                    name="name_en"
                    type="text"
                    required
                    value="{{ old('name_en', $category->name_en ?? '') }}"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('name_en')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="slug" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.categories.field_slug') }}
                </label>
                <input
                    id="slug"
                    name="slug"
                    type="text"
                    value="{{ old('slug', $category->slug ?? '') }}"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-slate-500">{{ __('master.categories.field_slug_hint') }}</p>
                @error('slug')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="icon" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.categories.field_icon') }}
                </label>
                <select
                    id="icon"
                    name="icon"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    @foreach ($iconOptions as $iconOption)
                        <option value="{{ $iconOption }}" @selected(old('icon', $category->icon ?? 'tag') === $iconOption)>
                            {{ $iconOption }}
                        </option>
                    @endforeach
                </select>
                @error('icon')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-medium text-slate-700 mb-1.5">
                {{ __('master.categories.field_description') }}
            </label>
            <textarea
                id="description"
                name="description"
                rows="3"
                class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
            >{{ old('description', $category->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $category->is_active ?? true))
                    class="w-4 h-4 rounded border-slate-300 text-[#047857] focus:ring-[#047857]"
                >
                <span class="text-sm text-slate-700">{{ __('master.common.active_option') }}</span>
            </label>

            <div class="flex items-center justify-end gap-2.5">
                <a
                    href="{{ route('admin.categories.index') }}"
                    class="px-4 py-2 text-sm font-medium rounded-lg border border-[#E2E8F0] text-slate-700 hover:bg-slate-50 transition-colors"
                >
                    {{ __('master.common.cancel') }}
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-[#047857] hover:bg-[#065F46] text-white transition-colors"
                >
                    {{ $isEdit ? __('master.common.save') : __('master.common.create') }}
                </button>
            </div>
        </div>
    </div>

    <aside class="bg-white border border-[#E2E8F0] rounded-xl p-5 h-fit space-y-3">
        <div class="w-9 h-9 rounded-lg bg-[#ECFDF5] text-[#047857] flex items-center justify-center">
            <x-icon name="tag" class="w-4 h-4" />
        </div>
        <h2 class="text-sm font-semibold text-slate-900">{{ __('master.categories.guide_title') }}</h2>
        <p class="text-xs leading-relaxed text-slate-600">{{ __('master.categories.guide_body') }}</p>
    </aside>
</div>
