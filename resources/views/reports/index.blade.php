<x-app-layout :title="__('reports.title')" :heading="__('reports.title')">
    @php
        $authUser = auth()->user();
        $isMine = $filters['scope'] === 'mine';
    @endphp

    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="space-y-1">
                <p class="text-sm text-slate-600">{{ __('reports.subtitle') }}</p>
            </div>

            <div class="flex items-center gap-2.5 shrink-0">
                @if ($authUser->isPetugas())
                    <div class="inline-flex rounded-lg border border-[#E2E8F0] bg-white p-0.5">
                        <a
                            href="{{ route('reports.index') }}"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ ! $isMine ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            {{ __('reports.tabs.all') }}
                        </a>
                        <a
                            href="{{ route('reports.index', ['scope' => 'mine']) }}"
                            class="px-3 py-1.5 rounded-md text-xs font-medium transition-colors {{ $isMine ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-600 hover:text-slate-900' }}"
                        >
                            {{ __('reports.tabs.mine') }}
                        </a>
                    </div>
                @endif

                @can('create', \App\Models\Report::class)
                    <a
                        href="{{ route('reports.create') }}"
                        class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-sm font-medium text-white transition-colors"
                    >
                        <x-icon name="plus" class="w-4 h-4" />
                        <span>{{ __('reports.actions.create') }}</span>
                    </a>
                @endcan
            </div>
        </div>

        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            @include('reports.partials._filter-bar', [
                'action' => route('reports.index'),
                'filters' => $filters,
                'categories' => $categories,
                'buildings' => $buildings,
                'statuses' => $statuses,
                'showScope' => $authUser->isPetugas(),
            ])

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-6 py-3">{{ __('reports.table.ticket') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.category_location') }}</th>
                            <th class="px-4 py-3">{{ __('reports.table.reporter') }}</th>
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
                                        · {{ $report->location->building }}
                                    </p>
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-700">
                                    <p class="font-medium text-slate-900">{{ $report->reporter->name }}</p>
                                    @if ($report->reporter->unit_or_department)
                                        <p class="text-[11px] text-slate-500">{{ $report->reporter->unit_or_department }}</p>
                                    @endif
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
                                            >
                                                <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            </a>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-6 py-10 text-center text-sm text-slate-500">
                                    {{ __('reports.table.empty') }}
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
