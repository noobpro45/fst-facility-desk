@php
    $currentLocale = app()->getLocale();
@endphp

<div class="inline-flex items-center gap-1 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-0.5" role="group" aria-label="{{ __('ui.language_label') }}">
    @foreach (['id' => 'ID', 'en' => 'EN'] as $code => $shortLabel)
        <form method="POST" action="{{ route('locale.switch', $code) }}" class="inline">
            @csrf
            <button
                type="submit"
                class="px-2.5 py-1 text-xs font-mono font-medium rounded-md transition-colors focus:outline-none focus-visible:ring-2 focus-visible:ring-[#047857] {{ $currentLocale === $code ? 'bg-white text-[#047857] border border-[#E2E8F0] font-semibold' : 'text-slate-600 hover:text-slate-900' }}"
                aria-pressed="{{ $currentLocale === $code ? 'true' : 'false' }}"
            >
                {{ $shortLabel }}
            </button>
        </form>
    @endforeach
</div>
