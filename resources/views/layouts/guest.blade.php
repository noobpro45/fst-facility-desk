<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ isset($title) ? $title . ' - ' : '' }}{{ __('ui.app_name') }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@400;500;600&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 font-sans antialiased">
    <div class="min-h-screen flex flex-col lg:grid lg:grid-cols-12">
        {{-- Left institutional column --}}
        <aside class="order-2 lg:order-none lg:col-span-5 bg-white border-b lg:border-b-0 lg:border-r border-[#E2E8F0] px-6 py-8 sm:px-10 lg:px-12 lg:py-12 flex flex-col justify-between">
            <div>
                <div class="flex items-center gap-3">
                    <div class="w-9 h-9 rounded-lg bg-[#047857] text-white flex items-center justify-center shrink-0">
                        <x-icon name="building-2" class="w-5 h-5" />
                    </div>
                    <div>
                        <p class="text-sm font-semibold text-slate-900 leading-tight">{{ __('ui.app_name') }}</p>
                        <p class="text-xs text-slate-500">{{ __('auth.brand_faculty') }}</p>
                    </div>
                </div>

                <div class="mt-8 lg:mt-12">
                    <h1 class="text-2xl sm:text-[26px] font-bold text-slate-900 leading-snug">
                        {{ __('auth.brand_system') }}
                    </h1>
                    <p class="mt-3 text-sm text-slate-600 leading-relaxed max-w-md">
                        {{ __('auth.brand_summary') }}
                    </p>
                </div>

                {{-- Authentic 3-step handling workflow --}}
                <ol class="mt-8 lg:mt-10 space-y-5 border-l border-[#E2E8F0] ml-3 pl-6">
                    <li class="relative">
                        <span class="absolute -left-[33px] top-0.5 w-4 h-4 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] font-mono text-[11px] font-semibold flex items-center justify-center">1</span>
                        <p class="text-sm font-semibold text-slate-900">{{ __('auth.flow_step_1_title') }}</p>
                        <p class="mt-0.5 text-xs text-slate-600 leading-relaxed">{{ __('auth.flow_step_1_desc') }}</p>
                    </li>
                    <li class="relative">
                        <span class="absolute -left-[33px] top-0.5 w-4 h-4 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] font-mono text-[11px] font-semibold flex items-center justify-center">2</span>
                        <p class="text-sm font-semibold text-slate-900">{{ __('auth.flow_step_2_title') }}</p>
                        <p class="mt-0.5 text-xs text-slate-600 leading-relaxed">{{ __('auth.flow_step_2_desc') }}</p>
                    </li>
                    <li class="relative">
                        <span class="absolute -left-[33px] top-0.5 w-4 h-4 rounded-full bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] font-mono text-[11px] font-semibold flex items-center justify-center">3</span>
                        <p class="text-sm font-semibold text-slate-900">{{ __('auth.flow_step_3_title') }}</p>
                        <p class="mt-0.5 text-xs text-slate-600 leading-relaxed">{{ __('auth.flow_step_3_desc') }}</p>
                    </li>
                </ol>
            </div>

            <div class="hidden lg:flex items-center justify-between pt-8 mt-8 border-t border-[#E2E8F0] text-xs text-slate-500">
                <span>{{ __('auth.brand_faculty') }}</span>
                <span class="font-mono">FST-SERVICE-DESK</span>
            </div>
        </aside>

        {{-- Right workspace form column --}}
        <div class="order-1 lg:order-none lg:col-span-7 flex flex-col">
            <header class="px-6 py-4 sm:px-10 flex items-center justify-end">
                <x-language-switcher />
            </header>

            <main class="flex-1 flex items-center justify-center px-4 pb-10 sm:px-8">
                <div class="w-full max-w-lg">
                    @if (session('status'))
                        <div class="mb-4 flex items-center gap-2.5 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm text-[#065F46]">
                            <x-icon name="check-circle-2" class="w-4 h-4 shrink-0" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
