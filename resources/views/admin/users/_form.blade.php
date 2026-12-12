@php
    $isEdit = isset($managedUser);
    $isSelf = $isEdit && auth()->id() === $managedUser->id;
    $currentRole = old('role', $managedUser->role->value ?? 'pelapor');
@endphp

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="name" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_name') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    required
                    value="{{ old('name', $managedUser->name ?? '') }}"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('name')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="email" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_email') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="email"
                    name="email"
                    type="email"
                    required
                    value="{{ old('email', $managedUser->email ?? '') }}"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div>
                <label for="role" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_role') }} <span class="text-rose-600">*</span>
                </label>
                <select
                    id="role"
                    name="role"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    @foreach ($roles as $roleOption)
                        <option value="{{ $roleOption->value }}" @selected($currentRole === $roleOption->value)>
                            {{ $roleOption->label() }}
                        </option>
                    @endforeach
                </select>
                @error('role')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="identity_number" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_identity') }}
                </label>
                <input
                    id="identity_number"
                    name="identity_number"
                    type="text"
                    value="{{ old('identity_number', $managedUser->identity_number ?? '') }}"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('identity_number')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="preferred_locale" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_locale') }} <span class="text-rose-600">*</span>
                </label>
                <select
                    id="preferred_locale"
                    name="preferred_locale"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                >
                    <option value="id" @selected(old('preferred_locale', $managedUser->preferred_locale ?? 'id') === 'id')>{{ __('ui.lang_id') }}</option>
                    <option value="en" @selected(old('preferred_locale', $managedUser->preferred_locale ?? 'id') === 'en')>{{ __('ui.lang_en') }}</option>
                </select>
                @error('preferred_locale')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="unit_or_department" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_unit') }}
                </label>
                <input
                    id="unit_or_department"
                    name="unit_or_department"
                    type="text"
                    value="{{ old('unit_or_department', $managedUser->unit_or_department ?? '') }}"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('unit_or_department')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="phone" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_phone') }}
                </label>
                <input
                    id="phone"
                    name="phone"
                    type="text"
                    value="{{ old('phone', $managedUser->phone ?? '') }}"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('phone')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2 border-t border-[#E2E8F0]">
            <div>
                <label for="password" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_password') }} @unless($isEdit)<span class="text-rose-600">*</span>@endunless
                </label>
                <input
                    id="password"
                    name="password"
                    type="password"
                    @unless($isEdit) required @endunless
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @if ($isEdit)
                    <p class="mt-1 text-[11px] text-slate-500">{{ __('master.users.field_password_edit_hint') }}</p>
                @endif
                @error('password')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password_confirmation" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.users.field_password_confirm') }} @unless($isEdit)<span class="text-rose-600">*</span>@endunless
                </label>
                <input
                    id="password_confirmation"
                    name="password_confirmation"
                    type="password"
                    @unless($isEdit) required @endunless
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
            </div>
        </div>

        <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <label class="inline-flex items-center gap-2.5 {{ $isSelf ? 'opacity-60 cursor-not-allowed' : 'cursor-pointer' }}">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $managedUser->is_active ?? true))
                    @if ($isSelf) onclick="return false;" @endif
                    class="w-4 h-4 rounded border-slate-300 text-[#047857] focus:ring-[#047857]"
                >
                <span class="text-sm text-slate-700">{{ __('master.users.field_is_active') }}</span>
            </label>

            <div class="flex items-center justify-end gap-2.5">
                <a
                    href="{{ route('admin.users.index') }}"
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
            <x-icon name="shield-check" class="w-4 h-4" />
        </div>
        <h2 class="text-sm font-semibold text-slate-900">{{ __('master.users.self_guard_title') }}</h2>
        <p class="text-xs leading-relaxed text-slate-600">{{ __('master.users.self_guard_body') }}</p>
    </aside>
</div>
