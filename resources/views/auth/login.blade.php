<x-guest-layout :title="__('auth.login_title')">
    <div
        x-data="{ email: @js(old('email', '')), password: '', demoModalOpen: false }"
        @keydown.escape.window="demoModalOpen = false"
    >
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 sm:p-8">
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">{{ __('auth.login_title') }}</h2>
                <p class="mt-1 text-sm text-slate-600">{{ __('auth.login_subtitle') }}</p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="email" class="block text-sm font-medium text-slate-700 mb-1.5">
                        {{ __('auth.email_label') }}
                    </label>
                    <input
                        id="email"
                        name="email"
                        type="email"
                        x-model="email"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="{{ __('auth.email_placeholder') }}"
                        class="w-full rounded-lg border {{ $errors->has('email') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                    @error('email')
                        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1">
                            <x-icon name="alert-circle" class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-slate-700 mb-1.5">
                        {{ __('auth.password_label') }}
                    </label>
                    <input
                        id="password"
                        name="password"
                        type="password"
                        x-model="password"
                        required
                        autocomplete="current-password"
                        placeholder="{{ __('auth.password_placeholder') }}"
                        class="w-full rounded-lg border {{ $errors->has('password') ? 'border-rose-400 focus:border-rose-500 focus:ring-rose-500/20' : 'border-[#E2E8F0] focus:border-[#047857] focus:ring-[#047857]/20' }} bg-white px-3.5 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:outline-none focus:ring-2"
                    >
                    @error('password')
                        <p class="mt-1.5 text-xs text-rose-600 flex items-center gap-1">
                            <x-icon name="alert-circle" class="w-3.5 h-3.5 shrink-0" />
                            <span>{{ $message }}</span>
                        </p>
                    @enderror
                </div>

                <div class="flex items-center justify-between pt-1">
                    <label for="remember" class="inline-flex items-center gap-2 text-sm text-slate-600 cursor-pointer select-none">
                        <input
                            id="remember"
                            name="remember"
                            type="checkbox"
                            value="1"
                            {{ old('remember') ? 'checked' : '' }}
                            class="w-4 h-4 rounded border-[#E2E8F0] text-[#047857] focus:ring-[#047857]"
                        >
                        <span>{{ __('auth.remember_me') }}</span>
                    </label>
                </div>

                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 text-sm font-semibold text-white transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857] focus-visible:ring-offset-2"
                    >
                        <x-icon name="log-in" class="w-4 h-4" />
                        <span>{{ __('auth.login_button') }}</span>
                    </button>
                </div>
            </form>

            @if (! empty($demoAccounts))
                <div class="mt-3">
                    <button
                        type="button"
                        @click="demoModalOpen = true"
                        class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-slate-100 px-3.5 py-2 text-xs font-medium text-slate-700 transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857]"
                    >
                        <x-icon name="key-round" class="w-3.5 h-3.5 text-[#047857]" />
                        <span>{{ __('auth.demo_modal_trigger') }}</span>
                    </button>
                </div>
            @endif

            <div class="mt-6 pt-5 border-t border-[#E2E8F0] text-center text-sm text-slate-600">
                <span>{{ __('auth.no_account_prompt') }}</span>
                <a href="{{ route('register') }}" class="ml-1 font-semibold text-[#047857] hover:text-[#065F46] underline-offset-4 hover:underline">
                    {{ __('auth.register_link') }}
                </a>
            </div>
        </div>

        {{-- Demo credentials pop-up modal --}}
        @if (! empty($demoAccounts))
            <div
                x-cloak
                x-show="demoModalOpen"
                x-transition.opacity
                @click.self="demoModalOpen = false"
                role="dialog"
                aria-modal="true"
                aria-labelledby="demo-modal-title"
                class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-900/50 backdrop-blur-[1px]"
            >
                <div
                    x-show="demoModalOpen"
                    x-transition:enter="transition ease-out duration-150"
                    x-transition:enter-start="opacity-0 scale-95"
                    x-transition:enter-end="opacity-100 scale-100"
                    x-transition:leave="transition ease-in duration-100"
                    x-transition:leave-start="opacity-100 scale-100"
                    x-transition:leave-end="opacity-0 scale-95"
                    class="w-full max-w-md bg-white border border-[#E2E8F0] rounded-xl overflow-hidden shadow-sm"
                >
                    <div class="px-5 py-4 bg-[#F8FAFC] border-b border-[#E2E8F0] flex items-start justify-between gap-3">
                        <div>
                            <h3 id="demo-modal-title" class="text-sm font-semibold text-slate-900">
                                {{ __('auth.demo_panel_title') }}
                            </h3>
                            <p class="text-xs text-slate-500 mt-0.5">{{ __('auth.demo_panel_hint') }}</p>
                        </div>
                        <button
                            type="button"
                            @click="demoModalOpen = false"
                            class="p-1.5 rounded-lg border border-[#E2E8F0] bg-white text-slate-500 hover:text-slate-900 hover:bg-slate-50 transition-colors shrink-0"
                            aria-label="{{ __('ui.close') }}"
                        >
                            <x-icon name="x" class="w-4 h-4" />
                        </button>
                    </div>

                    <div class="max-h-[70vh] overflow-y-auto divide-y divide-[#E2E8F0]">
                        @foreach ($demoAccounts as $demo)
                            <button
                                type="button"
                                @click="email = @js($demo['email']); password = 'password'; demoModalOpen = false"
                                class="w-full px-5 py-3 flex items-center justify-between gap-3 text-left hover:bg-[#F8FAFC] transition-colors focus:outline-none focus-visible:bg-[#ECFDF5]"
                            >
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <x-role-badge :role="$demo['role_key']" />
                                        <span class="text-xs font-medium text-slate-800 truncate">{{ $demo['name'] }}</span>
                                    </div>
                                    <p class="mt-1 text-xs font-mono text-slate-500 truncate">{{ $demo['email'] }}</p>
                                </div>
                                <span class="shrink-0 inline-flex items-center px-2.5 py-1 rounded-md border border-[#A7F3D0] bg-[#ECFDF5] text-xs font-semibold text-[#047857]">
                                    {{ __('auth.demo_fill_action') }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>
</x-guest-layout>
