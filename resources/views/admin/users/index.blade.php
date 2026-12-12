<x-app-layout :title="__('master.users.title')" :heading="__('master.users.title')">
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <p class="text-sm text-slate-600">{{ __('master.users.subtitle') }}</p>
            <a
                href="{{ route('admin.users.create') }}"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-sm font-medium text-white transition-colors shrink-0"
            >
                <x-icon name="user-plus" class="w-4 h-4" />
                <span>{{ __('master.users.add_button') }}</span>
            </a>
        </div>

        <div class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            {{-- Filter & search toolbar --}}
            <form method="GET" action="{{ route('admin.users.index') }}" class="p-4 border-b border-[#E2E8F0] flex flex-col md:flex-row gap-3">
                <div class="relative flex-1">
                    <x-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                    <input
                        type="text"
                        name="search"
                        value="{{ $search }}"
                        placeholder="{{ __('master.users.search_placeholder') }}"
                        class="w-full pl-9 pr-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                    >
                </div>
                <select
                    name="role"
                    class="px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    <option value="">{{ __('master.users.all_roles') }}</option>
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption->value }}" @selected($selectedRole === $roleOption->value)>
                            {{ $roleOption->label() }}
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
                    @if ($search !== '' || $selectedRole !== '' || $status !== 'all')
                        <a
                            href="{{ route('admin.users.index') }}"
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
                @forelse ($users as $account)
                    @php $isSelf = auth()->id() === $account->id; @endphp
                    <div class="p-4 space-y-3 hover:bg-[#F8FAFC] transition-colors">
                        <div class="flex items-start justify-between gap-3">
                            <div class="flex items-center gap-3 min-w-0">
                                <span class="w-9 h-9 rounded-md bg-slate-100 border border-[#E2E8F0] text-slate-700 font-mono text-xs font-semibold flex items-center justify-center shrink-0">
                                    {{ $account->initials() }}
                                </span>
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <p class="font-semibold text-slate-900 text-sm truncate">{{ $account->name }}</p>
                                        @if ($isSelf)
                                            <span class="rounded-full bg-[#ECFDF5] border border-emerald-200 px-2 py-0.5 text-[10px] font-medium text-[#047857] shrink-0">
                                                {{ __('master.users.you_badge') }}
                                            </span>
                                        @endif
                                    </div>
                                    <p class="font-mono text-xs text-slate-500 truncate">{{ $account->email }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="flex flex-wrap items-center gap-1.5">
                            <x-role-badge :role="$account->role" />
                            @if ($account->is_active)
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
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-400">{{ __('master.users.col_identity') }}</p>
                                <p class="font-mono text-slate-700 truncate">{{ $account->identity_number ?: '-' }}</p>
                            </div>
                            <div class="min-w-0">
                                <p class="text-[11px] text-slate-400">{{ __('master.users.col_unit') }}</p>
                                <p class="text-slate-700 truncate">{{ $account->unit_or_department ?: '-' }}</p>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-[#E2E8F0] flex flex-wrap items-center justify-end gap-2">
                            <a
                                href="{{ route('admin.users.edit', $account) }}"
                                class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                            >
                                <x-icon name="pencil" class="w-3.5 h-3.5" />
                                <span>{{ __('master.common.edit') }}</span>
                            </a>

                            @if (! $isSelf)
                                <form method="POST" action="{{ route('admin.users.toggle-active', $account) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button
                                        type="submit"
                                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                    >
                                        <x-icon name="power" class="w-3.5 h-3.5" />
                                        <span>{{ $account->is_active ? __('master.users.deactivate') : __('master.users.activate') }}</span>
                                    </button>
                                </form>

                                <form
                                    method="POST"
                                    action="{{ route('admin.users.destroy', $account) }}"
                                    onsubmit="return confirm('{{ __('master.users.delete_confirm') }}')"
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
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="px-6 py-10 text-center text-sm text-slate-500">
                        {{ __('master.users.empty') }}
                    </div>
                @endforelse
            </div>

            {{-- Table (>= lg) --}}
            <div class="hidden lg:block overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-[#F8FAFC] border-b border-[#E2E8F0] text-xs font-medium text-slate-500">
                            <th class="px-4 py-3">{{ __('master.users.col_user') }}</th>
                            <th class="px-3 py-3">{{ __('master.users.col_identity') }}</th>
                            <th class="px-3 py-3">{{ __('master.users.col_unit') }}</th>
                            <th class="px-3 py-3">{{ __('master.users.col_role') }}</th>
                            <th class="px-3 py-3">{{ __('master.users.col_status') }}</th>
                            <th class="px-4 py-3 text-right">{{ __('master.common.actions') }}</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#E2E8F0] text-sm">
                        @forelse ($users as $account)
                            @php $isSelf = auth()->id() === $account->id; @endphp
                            <tr class="hover:bg-[#F8FAFC] transition-colors">
                                <td class="px-4 py-3">
                                    <div class="flex items-center gap-2.5">
                                        <span class="w-8 h-8 rounded-md bg-slate-100 border border-[#E2E8F0] text-slate-700 font-mono text-xs font-semibold flex items-center justify-center shrink-0">
                                            {{ $account->initials() }}
                                        </span>
                                        <div class="min-w-0 max-w-[180px]">
                                            <div class="flex items-center gap-1.5">
                                                <p class="font-semibold text-slate-900 text-xs truncate">{{ $account->name }}</p>
                                                @if ($isSelf)
                                                    <span class="rounded-full bg-[#ECFDF5] border border-emerald-200 px-1.5 py-0.5 text-[10px] font-medium text-[#047857] shrink-0">
                                                        {{ __('master.users.you_badge') }}
                                                    </span>
                                                @endif
                                            </div>
                                            <p class="font-mono text-[11px] text-slate-500 truncate">{{ $account->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-3 py-3 font-mono text-xs text-slate-700 whitespace-nowrap">
                                    {{ $account->identity_number ?: '-' }}
                                </td>
                                <td class="px-3 py-3 text-xs text-slate-600 max-w-[160px] truncate">
                                    {{ $account->unit_or_department ?: '-' }}
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    <x-role-badge :role="$account->role" />
                                </td>
                                <td class="px-3 py-3 whitespace-nowrap">
                                    @if ($account->is_active)
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-200 bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-emerald-600"></span>
                                            {{ __('ui.active_badge') }}
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1.5 rounded-full border border-rose-200 bg-rose-50 px-2 py-0.5 text-xs font-medium text-rose-800">
                                            <span class="w-1.5 h-1.5 rounded-full bg-rose-600"></span>
                                            {{ __('ui.inactive_badge') }}
                                        </span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <div class="inline-flex items-center justify-end gap-1">
                                        <a
                                            href="{{ route('admin.users.edit', $account) }}"
                                            class="inline-flex items-center gap-1 px-2 py-1 rounded-md border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                        >
                                            <x-icon name="pencil" class="w-3.5 h-3.5" />
                                            <span>{{ __('master.common.edit') }}</span>
                                        </a>

                                        @if (! $isSelf)
                                            <form method="POST" action="{{ route('admin.users.toggle-active', $account) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-md border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                                                >
                                                    <x-icon name="power" class="w-3.5 h-3.5" />
                                                    <span>{{ $account->is_active ? __('master.users.deactivate') : __('master.users.activate') }}</span>
                                                </button>
                                            </form>

                                            <form
                                                method="POST"
                                                action="{{ route('admin.users.destroy', $account) }}"
                                                onsubmit="return confirm('{{ __('master.users.delete_confirm') }}')"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button
                                                    type="submit"
                                                    class="inline-flex items-center gap-1 px-2 py-1 rounded-md border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                                                >
                                                    <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                                    <span>{{ __('master.common.delete') }}</span>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-6 py-10 text-center text-sm text-slate-500">
                                    {{ __('master.users.empty') }}
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if ($users->hasPages())
                <div class="px-6 py-3.5 border-t border-[#E2E8F0] bg-[#F8FAFC]">
                    {{ $users->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
