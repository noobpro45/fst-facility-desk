<x-app-layout :title="__('master.locations.title')" :heading="__('master.locations.title')">
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-slate-600">{{ __('master.locations.subtitle') }}</p>
            <a
                href="{{ route('admin.locations.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-sm font-medium text-white transition-colors shrink-0"
            >
                <x-icon name="plus" class="w-4 h-4" />
                <span>{{ __('master.locations.add_button') }}</span>
            </a>
        </div>

        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            {{-- Filter & search toolbar --}}
            <form method="GET" action="{{ route('admin.locations.index') }}" class="p-4 border-b border-[#E2E8F0] flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <x-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="{{ __('master.locations.search_placeholder') }}"
                        class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                    >
                </div>
                <select
                    name="building"
                    class="px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    <option value="">{{ __('master.locations.all_buildings') }}</option>
                    @foreach ($buildings as $buildingOption)
                        <option value="{{ $buildingOption }}" @selected($selectedBuilding === $buildingOption)>
                            {{ $buildingOption }}
                        </option>
                    @endforeach
                </select>
                <select
                    name="status"
                    class="px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    <option value="all" @selected($status === 'all')>{{ __('master.common.all_status') }}</option>
                    <option value="active" @selected($status === 'active')>{{ __('ui.active_badge') }}</option>
                    <option value="inactive" @selected($status === 'inactive')>{{ __('ui.inactive_badge') }}</option>
                </select>
                <div class="flex items-center gap-2">
                    <button
                        type="submit"
                        class="px-4 py-2 text-sm font-medium rounded-lg border border-[#E2E8F0] bg-white text-slate-700 hover:bg-slate-50 transition-colors"
                    >
                        {{ __('master.common.filter') }}
                    </button>
                    @if ($search !== '' || $selectedBuilding !== '' || $status !== 'all')
                        <a
                            href="{{ route('admin.locations.index') }}"
                            class="inline-flex items-center gap-1.5 px-3 py-2 text-sm text-slate-600 hover:text-slate-900 rounded-lg hover:bg-slate-100 transition-colors"
                        >
                            <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                            <span class="hidden sm:inline">{{ __('master.common.reset') }}</span>
                        </a>
                    @endif
                </div>
            </form>

            {{-- Mobile & Tablet Card List (< lg) --}}
            <div class="lg:hidden divide-y divide-[#E2E8F0]">
                @forelse ($locations as $location)
                    <div class="p-4 space-y-3 hover:bg-[#F8FAFC] transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="min-w-0">
                                <span class="inline-block font-mono text-xs font-semibold text-slate-900 bg-slate-100 px-2 py-0.5 rounded">
                                    {{ $location->code }}
                                </span>
                                <p class="mt-1.5 font-semibold text-slate-900 text-sm">{{ $location->room }}</p>
                                <p class="text-xs text-slate-500">{{ $location->building }} / {{ $location->floor }}</p>
                            </div>
                            @if ($location->is_active)
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                    {{ __('ui.active_badge') }}
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-800 shrink-0">
                                    <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                    {{ __('ui.inactive_badge') }}
                                </span>
                            @endif
                        </div>

                        <div class="text-xs">
                            @if ($location->hasCoordinates())
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs text-slate-600">
                                        {{ number_format($location->latitude, 6) }}, {{ number_format($location->longitude, 6) }}
                                    </span>
                                    <a
                                        href="{{ $location->googleMapsUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="text-[#047857] hover:text-[#065F46]"
                                        title="{{ __('master.locations.open_maps') }}"
                                    >
                                        <x-icon name="external-link" class="w-3.5 h-3.5" />
                                    </a>
                                </div>
                            @else
                                <span class="text-xs text-slate-400">{{ __('master.locations.no_coordinates') }}</span>
                            @endif
                        </div>

                        <div class="pt-2 border-t border-[#E2E8F0] flex items-center justify-end gap-2">
                            <a
                                href="{{ route('admin.locations.edit', $location) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <x-icon name="pencil" class="w-3.5 h-3.5" />
                                <span>{{ __('master.common.edit') }}</span>
                            </a>
                            <form
                                method="POST"
                                action="{{ route('admin.locations.destroy', $location) }}"
                                onsubmit="return confirm('{{ __('master.locations.delete_confirm') }}')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                >
                                    <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                    <span>{{ __('master.common.delete') }}</span>
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        {{ __('master.locations.empty') }}
                    </div>
                @endforelse
            </div>

            {{-- Table (>= lg) --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-6 py-3">{{ __('master.locations.col_code') }}</th>
                            <th class="px-4 py-3">{{ __('master.locations.col_location') }}</th>
                            <th class="px-4 py-3">{{ __('master.locations.col_coordinates') }}</th>
                            <th class="px-4 py-3">{{ __('master.locations.col_status') }}</th>
                            <th class="px-6 py-3 text-right">{{ __('master.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-sm">
                        @forelse ($locations as $location)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-6 py-3.5">
                                    <span class="font-mono text-xs font-semibold text-slate-900 bg-slate-100 px-2 py-1 rounded">
                                        {{ $location->code }}
                                    </span>
                                </td>
                                <td class="px-4 py-3.5">
                                    <p class="font-semibold text-slate-900 text-xs">{{ $location->room }}</p>
                                    <p class="text-xs text-slate-500">{{ $location->building }} / {{ $location->floor }}</p>
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($location->hasCoordinates())
                                        <div class="flex items-center gap-2">
                                            <span class="font-mono text-xs text-slate-600">
                                                {{ number_format($location->latitude, 6) }}, {{ number_format($location->longitude, 6) }}
                                            </span>
                                            <a
                                                href="{{ $location->googleMapsUrl() }}"
                                                target="_blank"
                                                rel="noopener noreferrer"
                                                class="text-[#047857] hover:text-[#065F46]"
                                                title="{{ __('master.locations.open_maps') }}"
                                            >
                                                <x-icon name="external-link" class="w-3.5 h-3.5" />
                                            </a>
                                        </div>
                                    @else
                                        <span class="text-xs text-slate-400">{{ __('master.locations.no_coordinates') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    @if ($location->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2.5 py-0.5 text-xs font-medium text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            {{ __('ui.active_badge') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2.5 py-0.5 text-xs font-medium text-rose-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            {{ __('ui.inactive_badge') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('admin.locations.edit', $location) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                        >
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>{{ __('master.common.edit') }}</span>
                                        </a>
                                        <form
                                            method="POST"
                                            action="{{ route('admin.locations.destroy', $location) }}"
                                            onsubmit="return confirm('{{ __('master.locations.delete_confirm') }}')"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button
                                                type="submit"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                            >
                                                <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                <span>{{ __('master.common.delete') }}</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-10 text-center text-sm text-slate-500">
                                    {{ __('master.locations.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($locations->hasPages())
                <div class="px-6 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $locations->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
