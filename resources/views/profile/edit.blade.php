<x-app-layout :title="__('profile.page_title')" :heading="__('profile.page_title')">
    <div class="space-y-8">
        <div>
            <p class="text-sm text-slate-600">{{ __('profile.page_subtitle') }}</p>
        </div>

        {{-- Section 1: Identity & Language Preference --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4">
                <h2 class="text-sm font-semibold text-slate-900">{{ __('profile.info_section_title') }}</h2>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">{{ __('profile.info_section_desc') }}</p>

                <div class="mt-4 rounded-lg border border-[#E2E8F0] bg-white p-3.5">
                    <div class="flex items-center justify-between">
                        <span class="text-xs text-slate-500">{{ __('dashboard.field_role') }}</span>
                        <x-role-badge :role="$user->role" />
                    </div>
                    <p class="mt-2 text-[11px] text-slate-500 leading-relaxed">{{ __('profile.readonly_role_note') }}</p>
                </div>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl p-6">
                <form method="POST" action="{{ route('profile.update') }}" class="space-y-4">
                    @csrf
                    @method('PATCH')

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('auth.name_label') }}
                            </label>
                            <input
                                id="name"
                                name="name"
                                type="text"
                                value="{{ old('name', $user->name) }}"
                                required
                                class="w-full rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('name')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('auth.email_label') }}
                            </label>
                            <input
                                id="email"
                                name="email"
                                type="email"
                                value="{{ old('email', $user->email) }}"
                                required
                                class="w-full rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('email')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="identity_number" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('auth.identity_label') }}
                            </label>
                            <input
                                id="identity_number"
                                name="identity_number"
                                type="text"
                                value="{{ old('identity_number', $user->identity_number) }}"
                                class="w-full rounded-lg border {{ $errors->has('identity_number') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm font-mono text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('identity_number')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('auth.phone_label') }}
                            </label>
                            <input
                                id="phone"
                                name="phone"
                                type="text"
                                value="{{ old('phone', $user->phone) }}"
                                class="w-full rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm font-mono text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('phone')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="unit_or_department" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('auth.unit_label') }}
                            </label>
                            <input
                                id="unit_or_department"
                                name="unit_or_department"
                                type="text"
                                value="{{ old('unit_or_department', $user->unit_or_department) }}"
                                class="w-full rounded-lg border {{ $errors->has('unit_or_department') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('unit_or_department')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="preferred_locale" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('profile.locale_label') }}
                            </label>
                            <select
                                id="preferred_locale"
                                name="preferred_locale"
                                class="w-full rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20 bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                                <option value="id" @selected(old('preferred_locale', $user->preferred_locale) === 'id')>
                                    {{ __('ui.lang_id') }} (ID)
                                </option>
                                <option value="en" @selected(old('preferred_locale', $user->preferred_locale) === 'en')>
                                    {{ __('ui.lang_en') }} (EN)
                                </option>
                            </select>
                            @error('preferred_locale')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-2 flex justify-stretch sm:justify-end">
                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 sm:py-2 text-sm font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857] focus-visible:ring-offset-2"
                        >
                            <x-icon name="check-circle-2" class="w-4 h-4" />
                            <span>{{ __('profile.save_profile') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>

        <hr class="border-[#E2E8F0]">

        {{-- Section 2: Password Security --}}
        <section class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-4">
                <h2 class="text-sm font-semibold text-slate-900">{{ __('profile.password_section_title') }}</h2>
                <p class="mt-1 text-xs text-slate-600 leading-relaxed">{{ __('profile.password_section_desc') }}</p>
            </div>

            <div class="lg:col-span-8 bg-white border border-[#E2E8F0] rounded-xl p-6">
                <form method="POST" action="{{ route('profile.password.update') }}" class="space-y-4">
                    @csrf
                    @method('PUT')

                    <div>
                        <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                            {{ __('profile.current_password_label') }}
                        </label>
                        <input
                            id="current_password"
                            name="current_password"
                            type="password"
                            required
                            autocomplete="current-password"
                            class="w-full rounded-lg border {{ $errors->has('current_password') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                        >
                        @error('current_password')
                            <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <label for="new_password" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('profile.new_password_label') }}
                            </label>
                            <input
                                id="new_password"
                                name="password"
                                type="password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                            @error('password')
                                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                                {{ __('profile.confirm_password_label') }}
                            </label>
                            <input
                                id="password_confirmation"
                                name="password_confirmation"
                                type="password"
                                required
                                autocomplete="new-password"
                                class="w-full rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20 bg-white px-3.5 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            >
                        </div>
                    </div>

                    <div class="pt-2 flex justify-stretch sm:justify-end">
                        <button
                            type="submit"
                            class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 sm:py-2 text-sm font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857] focus-visible:ring-offset-2"
                        >
                            <x-icon name="key-round" class="w-4 h-4" />
                            <span>{{ __('profile.save_password') }}</span>
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </div>
</x-app-layout>
