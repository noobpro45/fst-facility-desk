<x-guest-layout :title="__('auth.register_title')">
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 sm:p-8">
        <div class="mb-5">
            <h2 class="text-xl font-bold text-slate-900">{{ __('auth.register_title') }}</h2>
            <p class="mt-1 text-sm text-slate-600">{{ __('auth.register_subtitle') }}</p>
        </div>

        <div class="mb-5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 flex items-start gap-2.5 text-xs text-slate-600 leading-relaxed">
            <x-icon name="shield-check" class="w-4 h-4 text-[#047857] shrink-0 mt-0.5" />
            <span>{{ __('auth.auto_pelapor_notice') }}</span>
        </div>

        <form method="POST" action="{{ route('register.store') }}" class="space-y-4">
            @csrf

            <div>
                <label for="name" class="block text-sm font-medium text-slate-700 mb-1.5">
                    {{ __('auth.name_label') }}
                </label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="{{ __('auth.name_placeholder') }}"
                    class="w-full rounded-lg border {{ $errors->has('name') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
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
                    value="{{ old('email') }}"
                    required
                    autocomplete="username"
                    placeholder="{{ __('auth.email_placeholder') }}"
                    class="w-full rounded-lg border {{ $errors->has('email') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                >
                @error('email')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="identity_number" class="block text-sm font-medium text-slate-700 mb-1.5 sm:min-h-[2.5rem] sm:flex sm:items-end sm:flex-wrap sm:gap-x-1">
                        <span>{{ __('auth.identity_label') }}</span>
                        <span class="text-xs font-normal text-slate-400">({{ __('ui.optional') }})</span>
                    </label>
                    <input
                        id="identity_number"
                        name="identity_number"
                        type="text"
                        value="{{ old('identity_number') }}"
                        placeholder="{{ __('auth.identity_placeholder') }}"
                        class="w-full rounded-lg border {{ $errors->has('identity_number') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm font-mono text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                    @error('identity_number')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="phone" class="block text-sm font-medium text-slate-700 mb-1.5 sm:min-h-[2.5rem] sm:flex sm:items-end sm:flex-wrap sm:gap-x-1">
                        <span>{{ __('auth.phone_label') }}</span>
                        <span class="text-xs font-normal text-slate-400">({{ __('ui.optional') }})</span>
                    </label>
                    <input
                        id="phone"
                        name="phone"
                        type="text"
                        value="{{ old('phone') }}"
                        placeholder="{{ __('auth.phone_placeholder') }}"
                        class="w-full rounded-lg border {{ $errors->has('phone') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm font-mono text-slate-900 placeholder:font-sans placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                    @error('phone')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div>
                <label for="unit_or_department" class="block text-sm font-medium text-slate-700 mb-1.5">
                    {{ __('auth.unit_label') }}
                    <span class="text-xs font-normal text-slate-400">({{ __('ui.optional') }})</span>
                </label>
                <input
                    id="unit_or_department"
                    name="unit_or_department"
                    type="text"
                    value="{{ old('unit_or_department') }}"
                    placeholder="{{ __('auth.unit_placeholder') }}"
                    class="w-full rounded-lg border {{ $errors->has('unit_or_department') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                >
                @error('unit_or_department')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        {{ __('auth.password_label') }}
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="{{ __('auth.password_placeholder') }}"
                        class="w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-400' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                    @error('password')
                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1.5">
                        {{ __('auth.password_confirm_label') }}
                    </label>
                    <input
                        id="password_confirmation"
                        name="password_confirmation"
                        type="password"
                        required
                        autocomplete="new-password"
                        placeholder="{{ __('auth.password_confirm_placeholder') }}"
                        class="w-full rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20 bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                </div>
            </div>

            <div class="pt-2">
                <button
                    type="submit"
                    class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 text-sm font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857] focus-visible:ring-offset-2"
                >
                    <x-icon name="user-plus" class="w-4 h-4" />
                    <span>{{ __('auth.register_button') }}</span>
                </button>
            </div>
        </form>

        <div class="mt-6 pt-5 border-t border-[#E2E8F0] text-center text-sm text-slate-600">
            <span>{{ __('auth.have_account_prompt') }}</span>
            <a href="{{ route('login') }}" class="ml-1 font-semibold text-[#047857] hover:text-[#065F46] underline-offset-4 hover:underline">
                {{ __('auth.login_link') }}
            </a>
        </div>
    </div>
</x-guest-layout>
