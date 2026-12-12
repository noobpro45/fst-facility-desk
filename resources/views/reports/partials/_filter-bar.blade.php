@props([
    'action',
    'filters',
    'categories',
    'buildings',
    'statuses',
    'showScope' => false,
])

@php
    $hasActiveFilters = $filters['search'] !== ''
        || $filters['category_id'] !== ''
        || $filters['building'] !== ''
        || ($filters['status'] !== '' && $filters['status'] !== 'all')
        || $filters['date_from'] !== ''
        || $filters['date_to'] !== '';
@endphp

<form method="GET" action="{{ $action }}" class="p-4 border-b border-[#E2E8F0] space-y-3">
    @if ($showScope && ! empty($filters['scope']) && $filters['scope'] !== 'all')
        <input type="hidden" name="scope" value="{{ $filters['scope'] }}">
    @endif

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-3">
        {{-- Keyword search --}}
        <div class="lg:col-span-4 relative">
            <x-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
            <input
                type="text"
                name="search"
                value="{{ $filters['search'] }}"
                placeholder="{{ __('reports.filters.search_placeholder') }}"
                class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
            >
        </div>

        {{-- Category --}}
        <div class="lg:col-span-3">
            <select
                name="category_id"
                class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
            >
                <option value="">{{ __('reports.filters.all_categories') }}</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) $filters['category_id'] === (string) $category->id)>
                        {{ $category->localizedName() }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Building --}}
        <div class="lg:col-span-3">
            <select
                name="building"
                class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
            >
                <option value="">{{ __('reports.filters.all_buildings') }}</option>
                @foreach ($buildings as $building)
                    <option value="{{ $building }}" @selected($filters['building'] === $building)>
                        {{ $building }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Status --}}
        <div class="lg:col-span-2">
            <select
                name="status"
                class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
            >
                <option value="all" @selected($filters['status'] === 'all')>{{ __('reports.filters.all_statuses') }}</option>
                @foreach ($statuses as $status)
                    <option value="{{ $status->value }}" @selected($filters['status'] === $status->value)>
                        {{ $status->label() }}
                    </option>
                @endforeach
            </select>
        </div>
    </div>

    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex flex-wrap items-center gap-2.5">
            <div class="flex items-center gap-2">
                <label for="date_from" class="text-xs text-slate-500 whitespace-nowrap">{{ __('reports.filters.date_from') }}</label>
                <input
                    id="date_from"
                    type="date"
                    name="date_from"
                    value="{{ $filters['date_from'] }}"
                    class="px-2.5 py-1.5 text-xs font-mono rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                >
            </div>
            <div class="flex items-center gap-2">
                <label for="date_to" class="text-xs text-slate-500 whitespace-nowrap">{{ __('reports.filters.date_to') }}</label>
                <input
                    id="date_to"
                    type="date"
                    name="date_to"
                    value="{{ $filters['date_to'] }}"
                    class="px-2.5 py-1.5 text-xs font-mono rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                >
            </div>
        </div>

        <div class="flex items-center gap-2">
            <button
                type="submit"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 text-xs font-semibold rounded-lg border border-[#E2E8F0] bg-white text-slate-700 hover:bg-slate-50 transition-colors"
            >
                <x-icon name="filter" class="w-3.5 h-3.5" />
                <span>{{ __('reports.actions.filter') }}</span>
            </button>
            @if ($hasActiveFilters)
                <a
                    href="{{ $showScope && ($filters['scope'] ?? 'all') === 'mine' ? $action . '?scope=mine' : $action }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 text-xs font-medium text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 transition-colors"
                >
                    <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                    <span>{{ __('reports.actions.reset') }}</span>
                </a>
            @endif
        </div>
    </div>
</form>
