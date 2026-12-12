<x-app-layout :title="__('dashboard.page_title')" :heading="__('dashboard.page_title')">
    @php
        $statusChartPayload = [
            'labels' => $statusChart['labels'],
            'values' => $statusChart['values'],
            'colors' => $statusChart['colors'],
            'emptyLabel' => __('dashboard.charts.empty_status'),
        ];

        $categoryChartPayload = [
            'labels' => $categoryChart['labels'],
            'active' => $categoryChart['active'],
            'completed' => $categoryChart['completed'],
            'activeSeriesLabel' => __('dashboard.charts.series_active'),
            'completedSeriesLabel' => __('dashboard.charts.series_completed'),
        ];

        $ratingTitle = match ($scope) {
            'global' => __('dashboard.rating_card.title_global'),
            'operational' => __('dashboard.rating_card.title_operational'),
            default => __('dashboard.rating_card.title_personal'),
        };

        $recentTitle = match ($scope) {
            'global' => __('dashboard.recent_reports.title_global'),
            'operational' => __('dashboard.recent_reports.title_operational'),
            default => __('dashboard.recent_reports.title_personal'),
        };

        $filledStars = $ratingSummary['average'] !== null
            ? (int) round((float) $ratingSummary['average'])
            : 0;
    @endphp

    <div class="space-y-5">
        {{-- Bento Row 1: 8-col Operational Command Ledger + 4-col Service Satisfaction Index --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- 8-col Main Operational Card with Integrated 5-Cell Monospace KPI Strip --}}
            <section class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl flex flex-col justify-between overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <x-role-badge :role="$user->role" />
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#047857] bg-[#ECFDF5] border border-[#A7F3D0] px-2.5 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                            {{ __('dashboard.scope_badge.'.$scope) }}
                        </span>
                    </div>

                    <h2 class="mt-4 text-xl sm:text-2xl font-bold text-slate-900">
                        {{ $user->isPelapor() ? __('dashboard.greeting_reporter', ['name' => $user->name]) : __('dashboard.greeting', ['name' => $user->name]) }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-600 leading-relaxed max-w-2xl">
                        {{ __('dashboard.scope_description.'.$scope) }}
                    </p>

                    <div class="mt-5 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5">
                        @if ($user->hasRole('admin', 'pelapor'))
                            <a
                                href="{{ route('reports.create') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-white transition-colors"
                            >
                                <x-icon name="plus" class="w-3.5 h-3.5" />
                                <span>{{ __('dashboard.actions.create_report') }}</span>
                            </a>
                        @endif

                        @if ($user->isPetugas())
                            <a
                                href="{{ route('reports.index', ['scope' => 'mine']) }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-white transition-colors"
                            >
                                <x-icon name="user-check" class="w-3.5 h-3.5" />
                                <span>{{ __('dashboard.actions.view_my_tasks') }}</span>
                            </a>
                        @endif

                        @if ($user->hasRole('admin', 'petugas'))
                            <a
                                href="{{ route('reports.index') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-slate-700 transition-colors"
                            >
                                <x-icon name="clipboard-list" class="w-3.5 h-3.5 text-[#047857]" />
                                <span>{{ __('dashboard.actions.view_all_reports') }}</span>
                            </a>
                        @else
                            <a
                                href="{{ route('reports.history') }}"
                                class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-slate-700 transition-colors"
                            >
                                <x-icon name="history" class="w-3.5 h-3.5 text-[#047857]" />
                                <span>{{ __('dashboard.actions.view_my_history') }}</span>
                            </a>
                        @endif

                        <a
                            href="{{ route('maps.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-slate-700 transition-colors"
                        >
                            <x-icon name="map" class="w-3.5 h-3.5 text-[#1E3A8A]" />
                            <span>{{ __('dashboard.actions.open_facility_map') }}</span>
                        </a>
                    </div>
                </div>

                {{-- Integrated 5-Cell Monospace KPI Ledger Strip (Role-Adaptive, No 4-Card SaaS Cliché) --}}
                @if ($user->isPetugas() && $officerMetrics)
                    <div class="border-t border-[#E2E8F0] bg-[#F8FAFC] grid grid-cols-2 sm:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-[#E2E8F0]">
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.unassigned_queue') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-amber-700">{{ $officerMetrics['unassigned_queue'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.my_active_tasks') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#1E3A8A]">{{ $officerMetrics['my_active'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.my_resolved') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $officerMetrics['my_resolved'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.scoped_queue') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $kpis['total'] }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1 px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.resolution_rate') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $kpis['resolution_rate'] }}%</p>
                        </div>
                    </div>
                @else
                    <div class="border-t border-[#E2E8F0] bg-[#F8FAFC] grid grid-cols-2 sm:grid-cols-5 divide-y sm:divide-y-0 sm:divide-x divide-[#E2E8F0]">
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ $user->isPelapor() ? __('dashboard.kpi.my_submissions') : __('dashboard.kpi.total_reports') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $kpis['total'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.pending') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-amber-700">{{ $kpis['pending'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.in_progress') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#1E3A8A]">{{ $kpis['in_progress'] }}</p>
                        </div>
                        <div class="px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.resolved') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $kpis['resolved'] }}</p>
                        </div>
                        <div class="col-span-2 sm:col-span-1 px-4 py-3.5">
                            <p class="text-xs text-slate-500">{{ __('dashboard.kpi.resolution_rate') }}</p>
                            <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $kpis['resolution_rate'] }}%</p>
                        </div>
                    </div>
                @endif
            </section>

            {{-- 4-col Service Quality & Handling Rating Index --}}
            <section class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#E2E8F0]">
                        <h3 class="text-sm font-semibold text-slate-900">{{ $ratingTitle }}</h3>
                        <x-icon name="star" class="w-4 h-4 text-[#047857]" />
                    </div>

                    <div class="mt-4 flex items-baseline justify-between gap-3">
                        <div class="flex items-baseline gap-2">
                            <span class="text-3xl font-mono font-semibold text-slate-900">
                                {{ $ratingSummary['average_formatted'] }}
                            </span>
                            <span class="text-xs font-mono text-slate-500">{{ __('dashboard.rating_card.out_of') }}</span>
                        </div>

                        <div class="flex items-center gap-1" aria-hidden="true">
                            @for ($i = 1; $i <= 5; $i++)
                                <x-icon
                                    name="star"
                                    class="w-4 h-4 {{ $i <= $filledStars ? 'text-amber-500 fill-amber-400' : 'text-slate-200' }}"
                                />
                            @endfor
                        </div>
                    </div>

                    <p class="mt-1 text-xs text-slate-500">
                        {{ $ratingSummary['count'] > 0 ? trans_choice('dashboard.rating_card.based_on', $ratingSummary['count'], ['count' => $ratingSummary['count']]) : __('dashboard.rating_card.empty') }}
                    </p>

                    {{-- Compact 5-to-1 Star Distribution Ledger --}}
                    <div class="mt-4 space-y-1.5">
                        @foreach ($ratingSummary['distribution'] as $star => $dist)
                            <div class="flex items-center gap-2.5 text-xs">
                                <span class="w-4 font-mono text-slate-600">{{ $star }}</span>
                                <div class="flex-1 h-1.5 rounded-full bg-slate-100 overflow-hidden">
                                    <div
                                        class="h-full rounded-full bg-[#047857]"
                                        style="width: {{ $dist['percentage'] }}%"
                                    ></div>
                                </div>
                                <span class="w-6 text-right font-mono text-[11px] text-slate-500">{{ $dist['count'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="mt-5 pt-3.5 border-t border-[#E2E8F0]">
                    @if ($user->isPelapor() && $ratingSummary['awaiting_count'] > 0)
                        <a
                            href="{{ route('reports.history', ['status' => 'resolved']) }}"
                            class="flex items-center justify-between gap-2 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-2 text-xs font-medium text-[#065F46] hover:bg-emerald-100/70 transition-colors"
                        >
                            <span>{{ trans_choice('dashboard.rating_card.awaiting_rating_notice', $ratingSummary['awaiting_count'], ['count' => $ratingSummary['awaiting_count']]) }}</span>
                            <x-icon name="star" class="w-3.5 h-3.5 shrink-0" />
                        </a>
                    @elseif ($user->hasRole('admin', 'petugas') && $kpis['unassigned_pending'] > 0)
                        <a
                            href="{{ route('reports.index', ['status' => 'pending']) }}"
                            class="flex items-center justify-between gap-2 rounded-lg border border-amber-200 bg-amber-50 px-3 py-2 text-xs font-medium text-amber-800 hover:bg-amber-100/70 transition-colors"
                        >
                            <span>{{ __('dashboard.rating_card.unassigned_notice', ['count' => $kpis['unassigned_pending']]) }}</span>
                            <x-icon name="clock" class="w-3.5 h-3.5 shrink-0" />
                        </a>
                    @elseif ($ratingSummary['latest'] && $ratingSummary['latest']->feedback)
                        <div class="text-xs">
                            <p class="font-medium text-slate-700">
                                {{ __('dashboard.rating_card.latest_feedback') }}
                                <span class="font-mono text-[11px] text-slate-500">({{ $ratingSummary['latest']->report?->ticket_code }})</span>
                            </p>
                            <p class="mt-0.5 text-slate-500 line-clamp-2">{{ $ratingSummary['latest']->feedback }}</p>
                        </div>
                    @else
                        <div class="flex items-center justify-between text-xs text-slate-500">
                            <span>{{ __('dashboard.field_unit') }}</span>
                            <span class="font-medium text-slate-800 truncate max-w-[180px]">{{ $user->unit_or_department ?: __('dashboard.not_filled') }}</span>
                        </div>
                    @endif
                </div>
            </section>
        </div>

        {{-- Bento Row 2 (Inverted Asymmetry: 5-col Status Chart + 7-col Category Chart) --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- 5-col Reports by Status (Chart.js Doughnut + Exact Breakdown List) --}}
            <section class="lg:col-span-5 min-w-0 overflow-hidden bg-white border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.charts.status_title') }}</h3>
                            <p class="mt-0.5 text-xs text-slate-500">{{ __('dashboard.charts.status_subtitle') }}</p>
                        </div>
                        <x-icon name="pie-chart" class="w-4 h-4 text-slate-400 shrink-0 mt-0.5" />
                    </div>

                    <div class="relative mt-5 h-48 flex items-center justify-center">
                        <canvas
                            id="reports-status-chart"
                            data-payload='@json($statusChartPayload)'
                            aria-label="{{ __('dashboard.charts.status_title') }}"
                            role="img"
                        ></canvas>
                        <div class="pointer-events-none absolute inset-0 flex flex-col items-center justify-center">
                            <span class="text-2xl font-mono font-semibold text-slate-900">{{ $statusChart['total'] }}</span>
                            <span class="text-[11px] text-slate-500">{{ __('dashboard.charts.status_total_label') }}</span>
                        </div>
                    </div>
                </div>

                <div class="mt-5 pt-4 border-t border-[#E2E8F0] grid grid-cols-2 gap-2.5">
                    @foreach ($statusChart['items'] as $item)
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-2 flex items-center justify-between gap-2">
                            <div class="flex items-center gap-2 min-w-0">
                                <span class="w-2 h-2 rounded-full shrink-0" style="background-color: {{ $item['color'] }}"></span>
                                <span class="text-xs text-slate-700 truncate">{{ $item['label'] }}</span>
                            </div>
                            <span class="font-mono text-xs font-semibold text-slate-900 shrink-0">
                                {{ $item['count'] }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </section>

            {{-- 7-col Reports by Category (Chart.js Stacked Horizontal Bar) --}}
            <section class="lg:col-span-7 min-w-0 overflow-hidden bg-white border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.charts.category_title') }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('dashboard.charts.category_subtitle') }}</p>
                    </div>
                    <x-icon name="bar-chart-3" class="w-4 h-4 text-[#047857] shrink-0 mt-0.5" />
                </div>

                <div class="mt-4 h-72">
                    <canvas
                        id="reports-category-chart"
                        data-payload='@json($categoryChartPayload)'
                        aria-label="{{ __('dashboard.charts.category_title') }}"
                        role="img"
                    ></canvas>
                </div>
            </section>
        </div>

        {{-- Bento Row 3: 8-col Recent Reports Table + 4-col Spatial Building Hotspots --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- 8-col Latest Reports Ledger --}}
            <section class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between gap-3">
                    <h3 class="text-sm font-semibold text-slate-900">{{ $recentTitle }}</h3>
                    <a
                        href="{{ $user->isPelapor() ? route('reports.history') : route('reports.index') }}"
                        class="text-xs font-semibold text-[#047857] hover:text-[#065F46]"
                    >
                        {{ __('dashboard.recent_reports.view_all') }}
                    </a>
                </div>

                @if ($recentReports->isEmpty())
                    <div class="p-8 text-center">
                        <div class="w-10 h-10 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-center mx-auto text-slate-400">
                            <x-icon name="clipboard-list" class="w-5 h-5" />
                        </div>
                        <p class="mt-3 text-sm font-semibold text-slate-900">{{ __('dashboard.recent_reports.empty_title') }}</p>
                        <p class="mt-1 text-xs text-slate-500 max-w-md mx-auto">
                            {{ $user->isPelapor() ? __('dashboard.recent_reports.empty_hint_reporter') : __('dashboard.recent_reports.empty_hint_staff') }}
                        </p>
                    </div>
                @else
                    {{-- Mobile Card List (< md) --}}
                    <div class="md:hidden divide-y divide-[#E2E8F0]">
                        @foreach ($recentReports as $report)
                            <a href="{{ route('reports.show', $report) }}" class="block p-4 space-y-2 hover:bg-[#F8FAFC] transition-colors">
                                <div class="flex items-center justify-between gap-2">
                                    <span class="font-mono text-xs font-semibold text-[#047857]">
                                        {{ $report->ticket_code }}
                                    </span>
                                    <x-status-badge :status="$report->status" />
                                </div>
                                <p class="text-sm font-medium text-slate-900 line-clamp-2">
                                    {{ $report->title }}
                                </p>
                                <div class="flex items-center justify-between gap-2 pt-0.5">
                                    <p class="text-xs text-slate-500 truncate">
                                        {{ $report->category->localizedName() }} · <span class="font-mono">{{ $report->location->code }}</span>
                                    </p>
                                    <x-priority-badge :priority="$report->priority" />
                                </div>
                            </a>
                        @endforeach
                    </div>

                    {{-- Desktop Table (>= md) --}}
                    <div class="hidden md:block overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                                    <th class="px-6 py-2.5">{{ __('dashboard.recent_reports.col_ticket') }}</th>
                                    <th class="px-4 py-2.5">{{ __('dashboard.recent_reports.col_location') }}</th>
                                    <th class="px-4 py-2.5">{{ __('dashboard.recent_reports.col_priority') }}</th>
                                    <th class="px-6 py-2.5">{{ __('dashboard.recent_reports.col_status') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                                @foreach ($recentReports as $report)
                                    <tr class="hover:bg-[#F8FAFC] transition-colors">
                                        <td class="px-6 py-3.5">
                                            <a href="{{ route('reports.show', $report) }}" class="group block">
                                                <span class="font-mono text-xs font-semibold text-[#047857] group-hover:underline">
                                                    {{ $report->ticket_code }}
                                                </span>
                                                <p class="mt-0.5 text-xs font-medium text-slate-900 line-clamp-1">
                                                    {{ $report->title }}
                                                </p>
                                            </a>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <p class="text-xs font-medium text-slate-800">{{ $report->category->localizedName() }}</p>
                                            <p class="mt-0.5 text-[11px] text-slate-500">
                                                <span class="font-mono">{{ $report->location->code }}</span>
                                                <span>- {{ $report->location->room }}</span>
                                            </p>
                                        </td>
                                        <td class="px-4 py-3.5">
                                            <x-priority-badge :priority="$report->priority" />
                                        </td>
                                        <td class="px-6 py-3.5">
                                            <x-status-badge :status="$report->status" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </section>

            {{-- 4-col Campus Building Hotspots & Spatial Directory Shortcut --}}
            <section class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-4">
                <div class="flex items-start justify-between gap-3 pb-3.5 border-b border-[#E2E8F0]">
                    <div>
                        <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.hotspots.title') }}</h3>
                        <p class="mt-0.5 text-xs text-slate-500">{{ __('dashboard.hotspots.subtitle') }}</p>
                    </div>
                    <a
                        href="{{ route('maps.index') }}"
                        class="text-xs font-semibold text-[#047857] hover:text-[#065F46] shrink-0"
                    >
                        {{ __('dashboard.hotspots.open_map') }}
                    </a>
                </div>

                <div class="space-y-2.5">
                    @foreach ($buildingHotspots as $hotspot)
                        <a
                            href="{{ route('maps.index', ['building' => $hotspot['building']]) }}"
                            class="block rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#047857]/40 hover:bg-white p-3 transition-colors"
                        >
                            <div class="flex items-center justify-between gap-2">
                                <p class="text-xs font-semibold text-slate-900 truncate">{{ $hotspot['building'] }}</p>
                                @if ($hotspot['active_reports'] > 0)
                                    <span class="inline-flex items-center gap-1 rounded-full bg-amber-50 border border-amber-200 px-2 py-0.5 font-mono text-[11px] font-medium text-amber-800 shrink-0">
                                        {{ __('dashboard.hotspots.active_badge', ['count' => $hotspot['active_reports']]) }}
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] px-2 py-0.5 text-[11px] font-medium text-[#047857] shrink-0">
                                        {{ __('dashboard.hotspots.clear_badge') }}
                                    </span>
                                @endif
                            </div>
                            <div class="mt-1.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span>{{ __('dashboard.hotspots.rooms_count', ['count' => $hotspot['rooms_count']]) }}</span>
                                <span class="font-mono">{{ __('dashboard.hotspots.total_caption', ['count' => $hotspot['total_reports']]) }}</span>
                            </div>
                        </a>
                    @endforeach
                </div>

                @if ($user->isAdmin())
                    <div class="pt-3.5 border-t border-[#E2E8F0] grid grid-cols-3 gap-2 text-center">
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] py-2 px-1">
                            <p class="font-mono text-sm font-semibold text-slate-900">{{ $roleSummary['admins'] }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ __('dashboard.metrics_admins') }}</p>
                        </div>
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] py-2 px-1">
                            <p class="font-mono text-sm font-semibold text-[#047857]">{{ $roleSummary['staff'] }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ __('dashboard.metrics_staff') }}</p>
                        </div>
                        <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] py-2 px-1">
                            <p class="font-mono text-sm font-semibold text-slate-900">{{ $roleSummary['reporters'] }}</p>
                            <p class="text-[11px] text-slate-500 truncate">{{ __('dashboard.metrics_reporters') }}</p>
                        </div>
                    </div>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
