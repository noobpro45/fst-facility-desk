<x-guest-layout :title="__('ui.app_name')">
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 sm:p-8 space-y-5">
        <div class="space-y-2">
            <h2 class="text-xl font-bold text-slate-900">{{ __('auth.brand_system') }}</h2>
            <p class="text-sm text-slate-600 leading-relaxed">{{ __('auth.brand_summary') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-3 pt-2">
            @auth
                <a
                    href="{{ route('dashboard') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 text-xs font-semibold text-white transition-colors"
                >
                    <x-icon name="layout-dashboard" class="w-4 h-4" />
                    <span>{{ __('ui.nav_dashboard') }}</span>
                </a>
            @else
                <a
                    href="{{ route('login') }}"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 text-xs font-semibold text-white transition-colors"
                >
                    <x-icon name="log-in" class="w-4 h-4" />
                    <span>{{ __('auth.login_button') }}</span>
                </a>
                <a
                    href="{{ route('register') }}"
                    class="inline-flex items-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-4 py-2.5 text-xs font-semibold text-slate-700 transition-colors"
                >
                    <x-icon name="user-plus" class="w-4 h-4 text-[#047857]" />
                    <span>{{ __('auth.register_link') }}</span>
                </a>
            @endauth
        </div>
    </div>
</x-guest-layout>
