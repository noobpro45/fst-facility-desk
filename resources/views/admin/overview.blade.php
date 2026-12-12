<x-app-layout :title="__('dashboard.admin_overview_title')" :heading="__('dashboard.admin_overview_title')">
    <div class="space-y-5">
        <p class="text-sm text-slate-600">{{ __('dashboard.admin_overview_subtitle') }}</p>

        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-6 py-3">{{ __('dashboard.col_name') }}</th>
                            <th class="px-4 py-3">{{ __('dashboard.col_identity') }}</th>
                            <th class="px-4 py-3">{{ __('dashboard.col_unit') }}</th>
                            <th class="px-4 py-3">{{ __('dashboard.col_role') }}</th>
                            <th class="px-6 py-3">{{ __('dashboard.col_status') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-sm">
                        @foreach ($users as $account)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-slate-900 text-xs">{{ $account->name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $account->email }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-slate-700">
                                    {{ $account->identity_number ?: '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    {{ $account->unit_or_department ?: '-' }}
                                </td>
                                <td class="px-4 py-3.5">
                                    <x-role-badge :role="$account->role" />
                                </td>
                                <td class="px-6 py-3.5">
                                    @if ($account->is_active)
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-[#047857]">
                                            <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                                            {{ __('ui.active_badge') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 text-xs font-medium text-rose-700">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            {{ __('ui.inactive_badge') }}
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
