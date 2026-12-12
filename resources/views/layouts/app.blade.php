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
<body class="min-h-screen bg-[#F8FAFC] text-slate-900 font-sans antialiased" x-data="{ sidebarOpen: false }">
    @php
        $authUser = auth()->user();
    @endphp

    {{-- Mobile off-canvas backdrop --}}
    <div
        x-cloak
        x-show="sidebarOpen"
        x-transition.opacity
        @click="sidebarOpen = false"
        class="fixed inset-0 z-40 bg-slate-900/30 lg:hidden"
        aria-hidden="true"
    ></div>

    <div class="min-h-screen flex">
        {{-- Institutional sidebar --}}
        <aside
            :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full invisible lg:visible lg:translate-x-0'"
            class="fixed inset-y-0 left-0 z-50 w-64 bg-white border-r border-[#E2E8F0] flex flex-col justify-between transition-transform duration-150 ease-out lg:sticky lg:top-0 lg:h-screen lg:shrink-0 overflow-y-auto"
        >
            <div>
                {{-- Brand header --}}
                <div class="h-14 px-5 border-b border-[#E2E8F0] flex items-center justify-between">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 focus:outline-none">
                        <span class="w-8 h-8 rounded-lg bg-[#047857] text-white flex items-center justify-center shrink-0">
                            <x-icon name="building-2" class="w-4 h-4" />
                        </span>
                        <span class="leading-tight">
                            <span class="block text-sm font-semibold text-slate-900">{{ __('ui.app_name') }}</span>
                            <span class="block text-[11px] text-slate-500">{{ __('ui.faculty_short') }}</span>
                        </span>
                    </a>

                    <button
                        type="button"
                        @click="sidebarOpen = false"
                        class="lg:hidden p-1.5 rounded-md text-slate-500 hover:text-slate-900 hover:bg-slate-100"
                        aria-label="{{ __('ui.close_menu') }}"
                    >
                        <x-icon name="x" class="w-4 h-4" />
                    </button>
                </div>

                {{-- Navigation --}}
                <nav class="p-3 space-y-6" aria-label="{{ __('ui.sidebar_label') }}">
                    <div>
                        <p class="px-3 mb-1.5 text-xs font-medium text-slate-500">{{ __('ui.nav_group_workspace') }}</p>
                        <ul class="space-y-0.5">
                            <li>
                                @php $isDashboard = request()->routeIs('dashboard'); @endphp
                                <a
                                    href="{{ route('dashboard') }}"
                                    class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isDashboard ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                >
                                    @if ($isDashboard)
                                        <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                    @endif
                                    <x-icon name="layout-dashboard" class="w-4 h-4 shrink-0" />
                                    <span>{{ __('ui.nav_dashboard') }}</span>
                                </a>
                            </li>

                            @if ($authUser->hasRole('admin', 'petugas'))
                                <li>
                                    @php $isReportsList = request()->routeIs('reports.index', 'reports.show') && request('scope') !== 'mine'; @endphp
                                    <a
                                        href="{{ route('reports.index') }}"
                                        class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isReportsList ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >
                                        @if ($isReportsList)
                                            <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                        @endif
                                        <x-icon name="clipboard-list" class="w-4 h-4 shrink-0" />
                                        <span>{{ __('ui.nav_reports') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if ($authUser->isPetugas())
                                <li>
                                    @php $isMyTasks = request()->routeIs('reports.index') && request('scope') === 'mine'; @endphp
                                    <a
                                        href="{{ route('reports.index', ['scope' => 'mine']) }}"
                                        class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isMyTasks ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >
                                        @if ($isMyTasks)
                                            <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                        @endif
                                        <x-icon name="user-check" class="w-4 h-4 shrink-0" />
                                        <span>{{ __('ui.nav_my_tasks') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if ($authUser->isPelapor())
                                <li>
                                    @php $isHistory = request()->routeIs('reports.history', 'reports.index', 'reports.show', 'reports.edit'); @endphp
                                    <a
                                        href="{{ route('reports.history') }}"
                                        class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isHistory ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >
                                        @if ($isHistory)
                                            <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                        @endif
                                        <x-icon name="history" class="w-4 h-4 shrink-0" />
                                        <span>{{ __('ui.nav_report_history') }}</span>
                                    </a>
                                </li>
                            @endif

                            @if ($authUser->hasRole('admin', 'pelapor'))
                                <li>
                                    @php $isCreateReport = request()->routeIs('reports.create'); @endphp
                                    <a
                                        href="{{ route('reports.create') }}"
                                        class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isCreateReport ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >
                                        @if ($isCreateReport)
                                            <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                        @endif
                                        <x-icon name="plus" class="w-4 h-4 shrink-0" />
                                        <span>{{ __('ui.nav_create_report') }}</span>
                                    </a>
                                </li>
                            @endif

                            <li>
                                @php $isFacilityMap = request()->routeIs('maps.*'); @endphp
                                <a
                                    href="{{ route('maps.index') }}"
                                    class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isFacilityMap ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                >
                                    @if ($isFacilityMap)
                                        <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                    @endif
                                    <x-icon name="map" class="w-4 h-4 shrink-0" />
                                    <span>{{ __('ui.nav_facility_map') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    @if ($authUser->hasRole('admin', 'petugas'))
                        <div>
                            <p class="px-3 mb-1.5 text-xs font-medium text-slate-500">{{ __('ui.nav_group_operations') }}</p>
                            <ul class="space-y-0.5">
                                <li>
                                    @php $isOps = request()->routeIs('operations.*'); @endphp
                                    <a
                                        href="{{ route('operations.desk') }}"
                                        class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isOps ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                    >
                                        @if ($isOps)
                                            <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                        @endif
                                        <x-icon name="wrench" class="w-4 h-4 shrink-0" />
                                        <span>{{ __('ui.nav_operations_desk') }}</span>
                                    </a>
                                </li>

                                @if ($authUser->isAdmin())
                                    <li>
                                        @php $isAdminOverview = request()->routeIs('admin.overview'); @endphp
                                        <a
                                            href="{{ route('admin.overview') }}"
                                            class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isAdminOverview ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                        >
                                            @if ($isAdminOverview)
                                                <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                            @endif
                                            <x-icon name="shield-check" class="w-4 h-4 shrink-0" />
                                            <span>{{ __('ui.nav_admin_overview') }}</span>
                                        </a>
                                    </li>
                                @endif
                            </ul>
                        </div>

                        @if ($authUser->isAdmin())
                            <div>
                                <p class="px-3 mb-1.5 text-xs font-medium text-slate-500">{{ __('ui.nav_group_master') }}</p>
                                <ul class="space-y-0.5">
                                    <li>
                                        @php $isCategories = request()->routeIs('admin.categories.*'); @endphp
                                        <a
                                            href="{{ route('admin.categories.index') }}"
                                            class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isCategories ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                        >
                                            @if ($isCategories)
                                                <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                            @endif
                                            <x-icon name="tag" class="w-4 h-4 shrink-0" />
                                            <span>{{ __('ui.nav_master_categories') }}</span>
                                        </a>
                                    </li>
                                    <li>
                                        @php $isLocations = request()->routeIs('admin.locations.*'); @endphp
                                        <a
                                            href="{{ route('admin.locations.index') }}"
                                            class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isLocations ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                        >
                                            @if ($isLocations)
                                                <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                            @endif
                                            <x-icon name="map-pin" class="w-4 h-4 shrink-0" />
                                            <span>{{ __('ui.nav_master_locations') }}</span>
                                        </a>
                                    </li>
                                    <li>
                                        @php $isUsers = request()->routeIs('admin.users.*'); @endphp
                                        <a
                                            href="{{ route('admin.users.index') }}"
                                            class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isUsers ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                        >
                                            @if ($isUsers)
                                                <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                            @endif
                                            <x-icon name="users" class="w-4 h-4 shrink-0" />
                                            <span>{{ __('ui.nav_master_users') }}</span>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        @endif
                    @endif

                    <div>
                        <p class="px-3 mb-1.5 text-xs font-medium text-slate-500">{{ __('ui.nav_group_account') }}</p>
                        <ul class="space-y-0.5">
                            <li>
                                @php $isProfile = request()->routeIs('profile.*'); @endphp
                                <a
                                    href="{{ route('profile.edit') }}"
                                    class="relative flex items-center gap-2.5 px-3 py-2 rounded-md text-sm transition-colors {{ $isProfile ? 'bg-[#ECFDF5] text-[#047857] font-semibold' : 'text-slate-700 hover:bg-slate-100 hover:text-slate-900' }}"
                                >
                                    @if ($isProfile)
                                        <span class="absolute left-0 inset-y-1.5 w-0.5 bg-[#047857] rounded-r" aria-hidden="true"></span>
                                    @endif
                                    <x-icon name="user-cog" class="w-4 h-4 shrink-0" />
                                    <span>{{ __('ui.nav_profile') }}</span>
                                </a>
                            </li>
                        </ul>
                    </div>
                </nav>
            </div>

            {{-- Sidebar bottom user card --}}
            <div class="p-3 border-t border-[#E2E8F0] shrink-0">
                <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-md bg-[#047857] text-white font-mono text-xs font-semibold flex items-center justify-center shrink-0">
                            {{ $authUser->initials() }}
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-xs font-semibold text-slate-900 truncate">{{ $authUser->name }}</p>
                            <p class="text-[11px] font-mono text-slate-500 truncate">{{ $authUser->email }}</p>
                        </div>
                    </div>
                    <div class="mt-2.5 flex items-center justify-between">
                        <x-role-badge :role="$authUser->role" />
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button
                                type="submit"
                                class="inline-flex items-center gap-1 text-xs font-medium text-slate-600 hover:text-rose-700 transition-colors"
                            >
                                <x-icon name="log-out" class="w-3.5 h-3.5" />
                                <span>{{ __('ui.logout') }}</span>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </aside>

        {{-- Main content area --}}
        <div class="flex-1 flex flex-col min-w-0">
            <header class="sticky top-0 z-30 h-14 bg-white/95 backdrop-blur border-b border-slate-200 px-3 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">
                <div class="flex items-center gap-2.5 sm:gap-3 min-w-0 flex-1">
                    <button
                        type="button"
                        @click="sidebarOpen = true"
                        class="lg:hidden p-1.5 rounded-md border border-[#E2E8F0] text-slate-600 hover:text-slate-900 hover:bg-slate-50 shrink-0"
                        aria-label="{{ __('ui.open_menu') }}"
                    >
                        <x-icon name="menu" class="w-4 h-4" />
                    </button>
                    <h1 class="text-sm sm:text-base font-semibold text-slate-900 truncate">
                        {{ $heading ?? __('dashboard.page_title') }}
                    </h1>
                </div>

                <div class="flex items-center gap-2 sm:gap-3 shrink-0">
                    <x-notification-dropdown />
                    <x-language-switcher />
                </div>
            </header>

            <main class="flex-1 px-4 sm:px-6 lg:px-8 py-6 sm:py-8">
                <div class="max-w-6xl mx-auto">
                    @if (session('status'))
                        <div class="mb-6 flex items-center gap-2.5 rounded-lg border border-[#A7F3D0] bg-[#ECFDF5] px-4 py-3 text-sm text-[#065F46]">
                            <x-icon name="check-circle-2" class="w-4 h-4 shrink-0" />
                            <span>{{ session('status') }}</span>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-6 flex items-center gap-2.5 rounded-lg border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                            <x-icon name="alert-circle" class="w-4 h-4 shrink-0" />
                            <span>{{ session('error') }}</span>
                        </div>
                    @endif

                    {{ $slot }}
                </div>
            </main>

            <footer class="border-t border-[#E2E8F0] bg-white px-4 sm:px-6 lg:px-8 py-3">
                <div class="max-w-6xl mx-auto flex flex-col sm:flex-row sm:items-center sm:justify-between gap-1 text-[11px] text-slate-500">
                    <span class="font-medium text-slate-600">{{ __('auth.brand_faculty') }}</span>
                    <span>{{ __('ui.institutional_address') }}</span>
                </div>
            </footer>
        </div>
    </div>
    <x-locale-toast />
</body>
</html>
