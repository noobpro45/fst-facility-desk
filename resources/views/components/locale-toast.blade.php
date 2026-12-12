@if (session('locale_switched'))
    <div
        x-data="{ show: true }"
        x-init="setTimeout(() => show = false, 3000)"
        x-show="show"
        x-cloak
        x-transition:enter="transition ease-out duration-200"
        x-transition:enter-start="opacity-0 translate-y-2"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition ease-in duration-150"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2"
        role="status"
        aria-live="polite"
        class="fixed bottom-4 right-4 z-50 max-w-[calc(100vw-2rem)] sm:max-w-sm flex items-center gap-2.5 rounded-xl border border-[#A7F3D0] bg-white px-4 py-3 text-xs sm:text-sm font-medium text-[#065F46] shadow-sm"
    >
        <span class="w-6 h-6 rounded-md bg-[#ECFDF5] text-[#047857] flex items-center justify-center shrink-0">
            <x-icon name="globe" class="w-3.5 h-3.5" />
        </span>
        <span>{{ session('locale_switched') }}</span>
        <button
            type="button"
            @click="show = false"
            class="ml-1 p-1 rounded-md text-slate-400 hover:text-slate-700 transition-colors shrink-0"
            aria-label="{{ __('ui.close') }}"
        >
            <x-icon name="x" class="w-3.5 h-3.5" />
        </button>
    </div>
@endif
