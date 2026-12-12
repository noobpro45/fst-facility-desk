<x-app-layout :title="__('reports.history_title')" :heading="__('reports.history_title')">
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-slate-600">{{ __('reports.history_subtitle') }}</p>
            @can('create', \App\Models\Report::class)
                <a
                    href="{{ route('reports.create') }}"
                    class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-sm font-medium text-white transition-colors shrink-0"
                >
                    <x-icon name="plus" class="w-4 h-4" />
                    <span>{{ __('reports.actions.create') }}</span>
                </a>
            @endcan
        </div>

        {{-- Asymmetric Status Summary Strip (Bento-inspired proportional strip) --}}
        <div class="grid grid-cols-2 lg:grid-cols-6 gap-3">
            <div class="col-span-2 bg-white border border-[#E2E8F0] rounded-xl p-4 flex items-center justify-between">
                <div>
                    <p class="text-xs font-medium text-slate-500">{{ __('reports.summary.total') }}</p>
                    <p class="mt-1 text-2xl font-mono font-semibold text-slate-900">{{ $summary['total'] }}</p>
                </div>
                <span class="w-10 h-10 rounded-lg bg-[#ECFDF5] text-[#047857] flex items-center justify-center">
                    <x-icon name="clipboard-list" class="w-5 h-5" />
                </span>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="w-2 h-2 rounded-full bg-amber-500"></span>
                    <span class="text-[11px] font-medium text-slate-500">{{ __('reports.summary.pending') }}</span>
                </div>
                <p class="mt-2 text-xl font-mono font-semibold text-slate-900">{{ $summary['pending'] }}</p>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="w-2 h-2 rounded-full bg-sky-600"></span>
                    <span class="text-[11px] font-medium text-slate-500">{{ __('reports.summary.in_progress') }}</span>
                </div>
                <p class="mt-2 text-xl font-mono font-semibold text-slate-900">{{ $summary['in_progress'] }}</p>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    <span class="text-[11px] font-medium text-slate-500">{{ __('reports.summary.resolved') }}</span>
                </div>
                <p class="mt-2 text-xl font-mono font-semibold text-slate-900">{{ $summary['resolved'] }}</p>
            </div>

            <div class="bg-white border border-[#E2E8F0] rounded-xl p-4">
                <div class="flex items-center justify-between">
                    <span class="w-2 h-2 rounded-full bg-rose-600"></span>
                    <span class="text-[11px] font-medium text-slate-500">{{ __('reports.summary.rejected') }}</span>
                </div>
                <p class="mt-2 text-xl font-mono font-semibold text-slate-900">{{ $summary['rejected'] }}</p>
            </div>
        </div>

        {{-- History Ledger Table --}}
        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            @include('reports.partials._filter-bar', [
                'action' => route('reports.history'),
                'filters' => $filters,
                'categories' => $categories,
                'buildings' => $buildings,
                'statuses' => $statuses,
                'showScope' => false,
            ])

            {{-- Mobile & Tablet Card List (< lg) --}}
            <div class="lg:hidden divide-y divide-[#E2E8F0]">
                @forelse ($reports as $report)
                    <div class="p-4 space-y-3 hover:bg-[#F8FAFC] transition-colors">
                        <div class="flex items-start gap-3">
                            <img
                                src="{{ $report->photoUrl() }}"
                                alt="{{ $report->ticket_code }}"
                                class="w-12 h-12 rounded-lg border border-[#E2E8F0] object-cover shrink-0 bg-slate-100"
                            >
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center justify-between gap-2">
                                    <a
                                        href="{{ route('reports.show', $report) }}"
                                        class="font-mono text-xs font-semibold text-[#047857] hover:underline"
                                    >
                                        {{ $report->ticket_code }}
                                    </a>
                                    <span class="text-[11px] font-mono text-slate-400 shrink-0">
                                        {{ $report->created_at->translatedFormat('d M Y') }}
                                    </span>
                                </div>
                                <a href="{{ route('reports.show', $report) }}" class="block text-sm font-semibold text-slate-900 line-clamp-2 mt-0.5">
                                    {{ $report->title }}
                                </a>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-priority-badge :priority="$report->priority" />
                            <x-status-badge :status="$report->status" />
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs pt-1">
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-400">{{ __('reports.table.category_location') }}</p>
                                <p class="font-medium text-slate-800 truncate">{{ $report->category->localizedName() }}</p>
                                <p class="text-[11px] text-slate-500 truncate">
                                    <span class="font-mono">{{ $report->location->code }}</span> · {{ $report->location->room }}
                                </p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-400">{{ __('reports.table.assignee') }}</p>
                                @if ($report->assignee)
                                    <p class="font-medium text-slate-800 truncate">{{ $report->assignee->name }}</p>
                                @else
                                    <p class="text-slate-400 italic">{{ __('reports.table.unassigned') }}</p>
                                @endif
                            </div>
                        </div>

                        <div class="pt-2 border-t border-[#E2E8F0] flex items-center justify-end gap-2">
                            <a
                                href="{{ route('reports.show', $report) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <x-icon name="eye" class="w-3.5 h-3.5" />
                                <span>{{ __('reports.actions.view') }}</span>
                            </a>
                            @can('update', $report)
                                <a
                                    href="{{ route('reports.edit', $report) }}"
                                    aria-label="{{ __('reports.actions.edit') }}"
                                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                >
                                    <x-icon name="pencil" class="w-3.5 h-3.5" />
                                </a>
                            @endcan
                            @can('delete', $report)
                                <form
                                    method="POST"
                                    action="{{ route('reports.destroy', $report) }}"
                                    onsubmit="return confirm('{{ __('reports.actions.delete_confirm') }}')"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                    >
                                        <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                    </button>
                                </form>
                            @endcan
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        {{ __('reports.table.empty_history') }}
                    </div>
                @endforelse
            </div>

            {{-- Desktop Table (>= lg) --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-6 py-3">{{ __('reports.table.ticket') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.category_location') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.assignee') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.priority') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.status') }}</th>
                            <th class="px-6 py-3 text-right">{{ __('reports.table.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-sm">
                        @forelse ($reports as $report)
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-6 py-3.5 max-w-xs">
                                    <div class="flex items-start gap-3">
                                        <img
                                            src="{{ $report->photoUrl() }}"
                                            alt="{{ $report->ticket_code }}"
                                            class="w-11 h-11 rounded-lg border border-[#E2E8F0] object-cover shrink-0 bg-slate-100"
                                        >
                                        <div class="min-w-0">
                                            <a
                                                href="{{ route('reports.show', $report) }}"
                                                class="font-mono text-xs font-semibold text-[#047857] hover:underline"
                                            >
                                                {{ $report->ticket_code }}
                                            </a>
                                            <p class="text-xs font-semibold text-slate-900 line-clamp-2 mt-0.5">
                                                {{ $report->title }}
                                            </p>
                                            <p class="text-[11px] font-mono text-slate-400 mt-0.5">
                                                {{ $report->created_at->translatedFormat('d M Y, H:i') }}
                                            </p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-4 py-3.5">
                                    <div class="flex items-center gap-1.5 text-xs font-medium text-slate-800">
                                        <x-icon :name="$report->category->icon ?: 'tag'" class="w-3.5 h-3.5 text-slate-500 shrink-0" />
                                        <span>{{ $report->category->localizedName() }}</span>
                                    </div>
                                    <p class="text-xs text-slate-500 mt-0.5">
                                        <span class="font-mono text-[11px] text-slate-600">{{ $report->location->code }}</span>
                                        · {{ $report->location->room }}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-xs">
                                    @if ($report->assignee)
                                        <span class="font-medium text-slate-800">{{ $report->assignee->name }}</span>
                                    @else
                                        <span class="text-slate-400 italic">{{ __('reports.table.unassigned') }}</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-priority-badge :priority="$report->priority" />
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-status-badge :status="$report->status" />
                                </td>
                                <td class="px-6 py-3.5 text-right">
                                    <div class="inline-flex items-center justify-end gap-1.5">
                                        <a
                                            href="{{ route('reports.show', $report) }}"
                                            class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                        >
                                            <x-icon name="eye" class="w-3.5 h-3.5" />
                                            <span>{{ __('reports.actions.view') }}</span>
                                        </a>
                                        @can('update', $report)
                                            <a
                                                href="{{ route('reports.edit', $report) }}"
                                                aria-label="{{ __('reports.actions.edit') }}"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                                title="{{ __('reports.actions.edit') }}"
                                            >
                                                <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            </a>
                                        @endcan
                                        @can('delete', $report)
                                            <form
                                                method="POST"
                                                action="{{ route('reports.destroy', $report) }}"
                                                onsubmit="return confirm('{{ __('reports.actions.delete_confirm') }}')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 px-2.5 py-1.5 rounded-md border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                                    title="{{ __('reports.actions.delete') }}"
                                                >
                                                    <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    {{ __('reports.table.empty_history') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($reports->hasPages())
                <div class="px-6 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $reports->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
