<x-app-layout :title="__('dashboard.operations_desk_title')" :heading="__('dashboard.operations_desk_title')">
    <div class="space-y-5">
        <p class="text-sm text-slate-600">{{ __('dashboard.operations_desk_subtitle') }}</p>

        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="px-6 py-4 border-b border-[#E2E8F0]">
                <h2 class="text-sm font-semibold text-slate-900">{{ __('dashboard.operations_roster_title') }}</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-6 py-3">{{ __('dashboard.col_name') }}</th>
                            <th class="px-4 py-3">{{ __('dashboard.col_identity') }}</th>
                            <th class="px-4 py-3">{{ __('dashboard.col_unit') }}</th>
                            <th class="px-6 py-3">{{ __('dashboard.col_role') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-sm">
                        @foreach ($staffMembers as $staff)
                            <tr class="hover:bg-[#F8FAFC]">
                                <td class="px-6 py-3.5">
                                    <p class="font-semibold text-slate-900 text-xs">{{ $staff->name }}</p>
                                    <p class="font-mono text-[11px] text-slate-500">{{ $staff->email }}</p>
                                </td>
                                <td class="px-4 py-3.5 font-mono text-xs text-slate-700">
                                    {{ $staff->identity_number ?: '-' }}
                                </td>
                                <td class="px-4 py-3.5 text-xs text-slate-600">
                                    {{ $staff->unit_or_department ?: '-' }}
                                </td>
                                <td class="px-6 py-3.5">
                                    <x-role-badge :role="$staff->role" />
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
