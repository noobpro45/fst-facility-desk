<x-app-layout :title="__('dashboard.page_title')" :heading="__('dashboard.page_title')">
    <div class="space-y-5">
        {{-- Top Asymmetric Bento Row: 8-col operational brief + 4-col campus identity --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
            {{-- 8-col Main Operational Card --}}
            <section class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl flex flex-col justify-between overflow-hidden">
                <div class="p-6">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <x-role-badge :role="$user->role" />
                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#047857] bg-[#ECFDF5] border border-[#A7F3D0] px-2.5 py-0.5 rounded-full">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                            {{ __('dashboard.workspace_ready_badge') }}
                        </span>
                    </div>

                    <h2 class="mt-4 text-xl sm:text-2xl font-bold text-slate-900">
                        {{ $user->isPelapor() ? __('dashboard.greeting_reporter', ['name' => $user->name]) : __('dashboard.greeting', ['name' => $user->name]) }}
                    </h2>

                    <p class="mt-2 text-sm text-slate-600 leading-relaxed max-w-2xl">
                        {{ $user->role->description() }}
                    </p>

                    <div class="mt-5 flex flex-wrap items-center gap-2.5">
                        <a
                            href="{{ route('profile.edit') }}"
                            class="inline-flex items-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-3.5 py-2 text-xs font-semibold text-white transition-colors"
                        >
                            <x-icon name="user-cog" class="w-3.5 h-3.5" />
                            <span>{{ __('dashboard.action_edit_profile') }}</span>
                        </a>

                        @if ($user->hasRole('admin', 'petugas'))
                            <a
                                href="{{ route('operations.desk') }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2 text-xs font-semibold text-slate-700 transition-colors"
                            >
                                <x-icon name="wrench" class="w-3.5 h-3.5 text-[#047857]" />
                                <span>{{ __('dashboard.action_operations_desk') }}</span>
                            </a>
                        @endif

                        @if ($user->isAdmin())
                            <a
                                href="{{ route('admin.overview') }}"
                                class="inline-flex items-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2 text-xs font-semibold text-slate-700 transition-colors"
                            >
                                <x-icon name="users" class="w-3.5 h-3.5 text-[#047857]" />
                                <span>{{ __('dashboard.action_admin_overview') }}</span>
                            </a>
                        @endif
                    </div>
                </div>

                {{-- Integrated bottom metric ledger strip (monospaced digits, hairline dividers) --}}
                <div class="border-t border-[#E2E8F0] bg-[#F8FAFC] grid grid-cols-2 sm:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#E2E8F0]">
                    <div class="px-5 py-3.5">
                        <p class="text-xs text-slate-500">{{ __('dashboard.metrics_total_accounts') }}</p>
                        <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $roleSummary['total_users'] }}</p>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-xs text-slate-500">{{ __('dashboard.metrics_admins') }}</p>
                        <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $roleSummary['admins'] }}</p>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-xs text-slate-500">{{ __('dashboard.metrics_staff') }}</p>
                        <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $roleSummary['staff'] }}</p>
                    </div>
                    <div class="px-5 py-3.5">
                        <p class="text-xs text-slate-500">{{ __('dashboard.metrics_reporters') }}</p>
                        <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $roleSummary['reporters'] }}</p>
                    </div>
                </div>
            </section>

            {{-- 4-col Registered Campus Identity Card --}}
            <section class="lg:col-span-4 bg-white border border-[#E2E8F0] rounded-xl p-6 flex flex-col justify-between">
                <div>
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-[#E2E8F0]">
                        <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.identity_card_title') }}</h3>
                        <x-icon name="id-card" class="w-4 h-4 text-slate-400" />
                    </div>

                    <dl class="mt-4 space-y-3 text-sm">
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs text-slate-500">{{ __('dashboard.field_identity') }}</dt>
                            <dd class="font-mono text-xs font-medium text-slate-900">
                                {{ $user->identity_number ?: __('dashboard.not_filled') }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs text-slate-500">{{ __('dashboard.field_unit') }}</dt>
                            <dd class="text-xs font-medium text-slate-900 text-right truncate max-w-[180px]">
                                {{ $user->unit_or_department ?: __('dashboard.not_filled') }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs text-slate-500">{{ __('dashboard.field_phone') }}</dt>
                            <dd class="font-mono text-xs text-slate-800">
                                {{ $user->phone ?: __('dashboard.not_filled') }}
                            </dd>
                        </div>
                        <div class="flex items-center justify-between gap-3">
                            <dt class="text-xs text-slate-500">{{ __('dashboard.field_locale') }}</dt>
                            <dd class="font-mono text-xs font-semibold text-[#047857]">
                                {{ strtoupper(app()->getLocale()) }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <div class="mt-5 pt-3.5 border-t border-[#E2E8F0] flex items-center justify-between text-xs">
                    <span class="text-slate-500">{{ __('dashboard.col_status') }}</span>
                    <span class="inline-flex items-center gap-1.5 font-medium text-[#047857]">
                        <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                        {{ __('ui.active_badge') }}
                    </span>
                </div>
            </section>
        </div>

        {{-- Second Bento Row --}}
        @if ($user->isAdmin())
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                {{-- 7-col Recent Accounts Table --}}
                <section class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                    <div class="px-6 py-4 border-b border-[#E2E8F0] flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.recent_accounts_title') }}</h3>
                        <a href="{{ route('admin.overview') }}" class="text-xs font-semibold text-[#047857] hover:text-[#065F46]">
                            {{ __('ui.nav_admin_overview') }}
                        </a>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                                    <th class="px-6 py-2.5">{{ __('dashboard.col_name') }}</th>
                                    <th class="px-4 py-2.5">{{ __('dashboard.col_identity') }}</th>
                                    <th class="px-6 py-2.5">{{ __('dashboard.col_role') }}</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-[#E2E8F0] text-sm">
                                @foreach ($recentUsers as $item)
                                    <tr class="hover:bg-[#F8FAFC]">
                                        <td class="px-6 py-3">
                                            <p class="font-medium text-slate-900 text-xs">{{ $item->name }}</p>
                                            <p class="font-mono text-[11px] text-slate-500">{{ $item->email }}</p>
                                        </td>
                                        <td class="px-4 py-3 font-mono text-xs text-slate-600">
                                            {{ $item->identity_number ?: '-' }}
                                        </td>
                                        <td class="px-6 py-3">
                                            <x-role-badge :role="$item->role" />
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>

                {{-- 5-col Ticket Status Workflow Reference --}}
                <section class="lg:col-span-5 bg-white border border-[#E2E8F0] rounded-xl p-6">
                    <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.status_legend_title') }}</h3>
                    <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ __('dashboard.status_legend_subtitle') }}</p>

                    <div class="mt-4 space-y-3">
                        <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-start justify-between gap-3">
                            <p class="text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_pending_desc') }}</p>
                            <x-status-badge status="pending" class="shrink-0" />
                        </div>
                        <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-start justify-between gap-3">
                            <p class="text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_in_progress_desc') }}</p>
                            <x-status-badge status="in_progress" class="shrink-0" />
                        </div>
                        <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-start justify-between gap-3">
                            <p class="text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_resolved_desc') }}</p>
                            <x-status-badge status="resolved" class="shrink-0" />
                        </div>
                        <div class="p-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-start justify-between gap-3">
                            <p class="text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_rejected_desc') }}</p>
                            <x-status-badge status="rejected" class="shrink-0" />
                        </div>
                    </div>
                </section>
            </div>
        @else
            <section class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="px-6 py-4 border-b border-[#E2E8F0]">
                    <h3 class="text-sm font-semibold text-slate-900">{{ __('dashboard.status_legend_title') }}</h3>
                    <p class="mt-0.5 text-xs text-slate-500">{{ __('dashboard.status_legend_subtitle') }}</p>
                </div>
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 divide-y sm:divide-y-0 sm:divide-x divide-[#E2E8F0]">
                    <div class="p-5">
                        <x-status-badge status="pending" />
                        <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_pending_desc') }}</p>
                    </div>
                    <div class="p-5">
                        <x-status-badge status="in_progress" />
                        <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_in_progress_desc') }}</p>
                    </div>
                    <div class="p-5">
                        <x-status-badge status="resolved" />
                        <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_resolved_desc') }}</p>
                    </div>
                    <div class="p-5">
                        <x-status-badge status="rejected" />
                        <p class="mt-2.5 text-xs text-slate-600 leading-relaxed">{{ __('dashboard.status_rejected_desc') }}</p>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
