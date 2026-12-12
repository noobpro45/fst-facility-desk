<x-app-layout :title="__('maps.title')" :heading="__('maps.title')">
    <div
        class="space-y-5"
        x-data="{
            locations: @js($mapLocations),
            search: '',
            selectedBuilding: @js($initialBuilding),
            onlyActive: false,
            selectedCode: @js($initialLocationCode),
            jsMapReady: false,

            get filteredLocations() {
                const q = this.search.trim().toLowerCase();
                return this.locations.filter((loc) => {
                    if (this.selectedBuilding && loc.building !== this.selectedBuilding) {
                        return false;
                    }
                    if (this.onlyActive && loc.active_reports_count === 0) {
                        return false;
                    }
                    if (q !== '') {
                        const haystack = `${loc.code} ${loc.building} ${loc.floor} ${loc.room}`.toLowerCase();
                        return haystack.includes(q);
                    }
                    return true;
                });
            },

            get selectedLocation() {
                return this.locations.find((loc) => loc.code === this.selectedCode)
                    || this.filteredLocations[0]
                    || this.locations[0]
                    || null;
            },

            selectLocation(code) {
                this.selectedCode = code;
                const loc = this.locations.find((item) => item.code === code);
                if (loc && window.__campusGoogleMapInstance && loc.has_coordinates) {
                    const pos = { lat: Number(loc.latitude), lng: Number(loc.longitude) };
                    window.__campusGoogleMapInstance.panTo(pos);
                    window.__campusGoogleMapInstance.setZoom(18);
                    if (window.__campusGoogleMapOpenInfo) {
                        window.__campusGoogleMapOpenInfo(code);
                    }
                }
            }
        }"
        @campus-map-select.window="selectedCode = $event.detail.code"
    >
        {{-- Top Spatial Header & Integrated 4-Cell Monospace Ledger --}}
        <section class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
            <div class="p-6 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h2 class="text-lg sm:text-xl font-bold text-slate-900">{{ __('maps.title') }}</h2>
                    <p class="mt-1 text-sm text-slate-600 max-w-2xl">{{ __('maps.subtitle') }}</p>
                </div>

                <div class="shrink-0">
                    @if ($googleMapsApiKey !== '')
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-3 py-1 text-xs font-medium text-[#047857]">
                            <span class="w-1.5 h-1.5 rounded-full bg-[#047857]"></span>
                            {{ __('maps.mode_js_api') }}
                        </span>
                    @else
                        <span class="inline-flex items-center gap-1.5 rounded-full border border-[#E2E8F0] bg-[#F8FAFC] px-3 py-1 text-xs font-medium text-slate-700">
                            <x-icon name="navigation" class="w-3.5 h-3.5 text-[#047857]" />
                            {{ __('maps.mode_embed_fallback') }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="border-t border-[#E2E8F0] bg-[#F8FAFC] grid grid-cols-2 md:grid-cols-4 divide-y md:divide-y-0 md:divide-x divide-[#E2E8F0]">
                <div class="px-5 py-3.5">
                    <p class="text-xs text-slate-500">{{ __('maps.summary.total_locations') }}</p>
                    <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $summary['total_locations'] }}</p>
                </div>
                <div class="px-5 py-3.5">
                    <p class="text-xs text-slate-500">{{ __('maps.summary.buildings') }}</p>
                    <p class="mt-1 text-xl font-mono font-semibold text-slate-900">{{ $summary['buildings_count'] }}</p>
                </div>
                <div class="px-5 py-3.5">
                    <p class="text-xs text-slate-500">{{ __('maps.summary.locations_with_active') }}</p>
                    <p class="mt-1 text-xl font-mono font-semibold text-amber-700">{{ $summary['locations_with_active'] }}</p>
                </div>
                <div class="px-5 py-3.5">
                    <p class="text-xs text-slate-500">{{ __('maps.summary.active_reports') }}</p>
                    <p class="mt-1 text-xl font-mono font-semibold text-[#047857]">{{ $summary['active_reports_total'] }}</p>
                </div>
            </div>
        </section>

        {{-- Asymmetric 5-col Spatial Directory + 7-col Interactive Map Viewport --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
            {{-- Left 5-col: Searchable Building & Room Directory --}}
            <section class="lg:col-span-5 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <div class="p-4 border-b border-[#E2E8F0] space-y-3 bg-[#F8FAFC]">
                    <div class="relative">
                        <x-icon name="search" class="w-4 h-4 text-slate-400 absolute left-3 top-1/2 -translate-y-1/2 pointer-events-none" />
                        <input
                            type="text"
                            x-model="search"
                            placeholder="{{ __('maps.filters.search_placeholder') }}"
                            class="w-full pl-9 pr-3 py-2 text-xs rounded-lg border border-[#E2E8F0] bg-white text-slate-900 focus:border-[#047857] focus:outline-none"
                        >
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <select
                            x-model="selectedBuilding"
                            aria-label="{{ __('maps.filters.all_buildings') }}"
                            class="flex-1 min-w-[160px] px-3 py-1.5 text-xs rounded-lg border border-[#E2E8F0] bg-white text-slate-800 focus:border-[#047857] focus:outline-none"
                        >
                            <option value="">{{ __('maps.filters.all_buildings') }}</option>
                            @foreach ($buildings as $building)
                                <option value="{{ $building }}">{{ $building }}</option>
                            @endforeach
                        </select>

                        <label class="inline-flex items-center gap-2 px-2.5 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs text-slate-700 cursor-pointer select-none">
                            <input
                                type="checkbox"
                                x-model="onlyActive"
                                class="rounded border-slate-300 text-[#047857] focus:ring-[#047857]"
                            >
                            <span>{{ __('maps.filters.only_active') }}</span>
                        </label>
                    </div>
                </div>

                <div class="max-h-72 lg:max-h-[540px] overflow-y-auto divide-y divide-[#E2E8F0]">
                    <template x-if="filteredLocations.length === 0">
                        <div class="p-8 text-center text-xs text-slate-500">
                            <x-icon name="search" class="w-5 h-5 text-slate-400 mx-auto mb-2" />
                            <p>{{ __('maps.directory.empty') }}</p>
                            <button type="button" @click="search = ''; selectedBuilding = ''; onlyActive = false" class="mt-3 inline-flex items-center gap-1.5 rounded-lg border border-[#E2E8F0] bg-white px-3 py-1.5 text-xs font-medium text-slate-700 hover:border-[#047857] hover:text-[#047857]">
                                <x-icon name="rotate-ccw" class="w-3.5 h-3.5" />
                                {{ __('maps.filters.reset') }}
                            </button>
                        </div>
                    </template>

                    <template x-for="loc in filteredLocations" :key="loc.code">
                        <button
                            type="button"
                            @click="selectLocation(loc.code)"
                            :class="selectedLocation && selectedLocation.code === loc.code ? 'bg-[#ECFDF5]/65' : 'bg-white hover:bg-[#F8FAFC]'"
                            class="w-full text-left p-4 transition-colors relative block focus:outline-none"
                        >
                            <span
                                x-show="selectedLocation && selectedLocation.code === loc.code"
                                class="absolute left-0 inset-y-2 w-1 bg-[#047857] rounded-r"
                                aria-hidden="true"
                            ></span>

                            <div class="flex items-start justify-between gap-2">
                                <div class="min-w-0">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono text-xs font-semibold text-slate-900" x-text="loc.code"></span>
                                        <span class="text-[11px] text-slate-500" x-text="loc.floor"></span>
                                    </div>
                                    <p class="mt-0.5 text-sm font-semibold text-slate-900 leading-snug" x-text="loc.room"></p>
                                    <p class="text-xs text-slate-500 truncate" x-text="loc.building"></p>
                                </div>

                                <div class="shrink-0 text-right">
                                    <span
                                        x-show="loc.active_reports_count > 0"
                                        class="inline-flex items-center gap-1 rounded-full border border-amber-200 bg-amber-50 px-2.5 py-0.5 font-mono text-[11px] font-semibold text-amber-800"
                                    >
                                        <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                        <span x-text="loc.active_reports_count"></span>
                                        <span>{{ __('maps.directory.active_short') }}</span>
                                    </span>

                                    <span
                                        x-show="loc.active_reports_count === 0"
                                        class="inline-flex items-center gap-1 rounded-full border border-[#A7F3D0] bg-[#ECFDF5] px-2.5 py-0.5 font-mono text-[11px] font-medium text-[#047857]"
                                    >
                                        {{ __('maps.directory.clear') }}
                                    </span>
                                </div>
                            </div>

                            <div class="mt-2.5 flex items-center justify-between text-[11px] text-slate-500">
                                <span
                                    class="font-mono"
                                    x-text="loc.has_coordinates ? loc.coordinates_label : @js(__('maps.directory.no_coordinates'))"
                                ></span>
                                <span class="font-mono" x-text="`${loc.total_reports_count} total`"></span>
                            </div>
                        </button>
                    </template>
                </div>
            </section>

            {{-- Right 7-col: Interactive Map Canvas (JS API + Embed Fallback) & Facility Dossier --}}
            <section class="lg:col-span-7 bg-white border border-[#E2E8F0] rounded-xl overflow-hidden">
                <template x-if="selectedLocation">
                    <div>
                        {{-- Selected Location Top Bar --}}
                        <div class="px-6 py-4 border-b border-[#E2E8F0] flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <div class="flex items-center gap-2">
                                    <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded border border-[#E2E8F0] bg-[#F8FAFC] text-slate-900" x-text="selectedLocation.code"></span>
                                    <span class="text-xs text-slate-500" x-text="`${selectedLocation.building} - ${selectedLocation.floor}`"></span>
                                </div>
                                <h3 class="mt-1 text-base font-semibold text-slate-900" x-text="selectedLocation.room"></h3>
                            </div>

                            <div class="text-right">
                                <p class="text-[11px] text-slate-500">{{ __('maps.viewport.coordinates') }}</p>
                                <p class="font-mono text-xs font-medium text-slate-800" x-text="selectedLocation.coordinates_label || '-'"></p>
                            </div>
                        </div>

                        {{-- Google Maps Viewport (Multi-marker JS API when configured, automatic Embed iframe fallback) --}}
                        <div class="relative h-72 sm:h-96 bg-[#F8FAFC] border-b border-[#E2E8F0]">
                            @if ($googleMapsApiKey !== '')
                                <div
                                    id="campus-facility-google-map"
                                    x-show="jsMapReady"
                                    class="w-full h-full"
                                ></div>
                            @endif

                            <template x-if="!jsMapReady && selectedLocation.has_coordinates && selectedLocation.embed_url">
                                <iframe
                                    :src="selectedLocation.embed_url"
                                    :title="`${selectedLocation.code} - ${selectedLocation.room}`"
                                    class="w-full h-full border-0"
                                    loading="lazy"
                                    referrerpolicy="no-referrer-when-downgrade"
                                    allowfullscreen
                                ></iframe>
                            </template>

                            <template x-if="!jsMapReady && !selectedLocation.has_coordinates">
                                <div class="w-full h-full flex flex-col items-center justify-center p-6 text-center">
                                    <x-icon name="map-pin" class="w-8 h-8 text-slate-400" />
                                    <p class="mt-2 text-sm font-semibold text-slate-900">{{ __('maps.viewport.no_coordinates_title') }}</p>
                                    <p class="mt-1 text-xs text-slate-500 max-w-sm">{{ __('maps.viewport.no_coordinates_hint') }}</p>
                                </div>
                            </template>
                        </div>

                        {{-- Selected Facility Dossier & Active Ticket Summary --}}
                        <div class="p-6 space-y-4">
                            <template x-if="selectedLocation.description">
                                <p class="text-xs text-slate-600 leading-relaxed" x-text="selectedLocation.description"></p>
                            </template>

                            <div class="space-y-2">
                                <div class="flex items-center justify-between">
                                    <h4 class="text-xs font-semibold text-slate-900">
                                        {{ $user->isPelapor() ? __('maps.viewport.my_active_issues') : __('maps.viewport.active_issues') }}
                                    </h4>
                                    <span class="font-mono text-xs font-semibold text-[#047857]" x-text="selectedLocation.active_reports_count"></span>
                                </div>

                                <template x-if="selectedLocation.visible_tickets.length === 0">
                                    <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5 text-xs text-slate-500">
                                        {{ __('maps.viewport.no_active_issues') }}
                                    </div>
                                </template>

                                <div class="space-y-2" x-show="selectedLocation.visible_tickets.length > 0">
                                    <template x-for="ticket in selectedLocation.visible_tickets" :key="ticket.ticket_code">
                                        <a
                                            :href="ticket.url"
                                            class="flex items-center justify-between gap-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:border-[#047857]/40 hover:bg-white px-3.5 py-2.5 transition-colors"
                                        >
                                            <div class="min-w-0">
                                                <span class="font-mono text-xs font-semibold text-[#047857]" x-text="ticket.ticket_code"></span>
                                                <p class="text-xs font-medium text-slate-900 truncate" x-text="ticket.title"></p>
                                            </div>
                                            <span class="shrink-0 rounded-full border border-[#E2E8F0] bg-white px-2.5 py-0.5 text-[11px] font-medium text-slate-700" x-text="ticket.status_label"></span>
                                        </a>
                                    </template>
                                </div>
                            </div>

                            <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-2.5">
                                @if ($user->hasRole('admin', 'pelapor'))
                                    <a
                                        :href="selectedLocation.create_report_url"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-white transition-colors"
                                    >
                                        <x-icon name="plus" class="w-3.5 h-3.5" />
                                        <span>{{ __('maps.viewport.report_here') }}</span>
                                    </a>
                                @endif

                                @if ($user->hasRole('admin', 'petugas'))
                                    <a
                                        :href="selectedLocation.filter_reports_url"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-slate-100 px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-slate-800 transition-colors"
                                    >
                                        <x-icon name="clipboard-list" class="w-3.5 h-3.5 text-[#047857]" />
                                        <span>{{ __('maps.viewport.filter_reports') }}</span>
                                    </a>
                                @endif

                                <template x-if="selectedLocation.external_url">
                                    <a
                                        :href="selectedLocation.external_url"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="w-full sm:w-auto inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-[#F8FAFC] px-3.5 py-2.5 sm:py-2 text-xs font-semibold text-[#047857] transition-colors"
                                    >
                                        <x-icon name="external-link" class="w-3.5 h-3.5" />
                                        <span>{{ __('maps.viewport.open_external') }}</span>
                                    </a>
                                </template>
                            </div>
                        </div>
                    </div>
                </template>
            </section>
        </div>
    </div>

    @if ($googleMapsApiKey !== '')
        <script id="campus-map-locations-json" type="application/json">@json($mapLocations)</script>
        <script>
            window.gm_authFailure = function () {
                const mapEl = document.getElementById('campus-facility-google-map');
                if (mapEl) {
                    const root = mapEl.closest('[x-data]');
                    if (root && window.Alpine) {
                        window.Alpine.$data(root).jsMapReady = false;
                    }
                }
            };

            window.initCampusFacilityGoogleMap = function () {
                const mapEl = document.getElementById('campus-facility-google-map');
                const dataEl = document.getElementById('campus-map-locations-json');
                if (!mapEl || !dataEl || !window.google || !window.google.maps) return;

                const locations = JSON.parse(dataEl.textContent || '[]').filter((item) => item.has_coordinates);
                if (locations.length === 0) return;

                const defaultCenter = {
                    lat: Number(locations[0].latitude),
                    lng: Number(locations[0].longitude),
                };

                const map = new window.google.maps.Map(mapEl, {
                    center: defaultCenter,
                    zoom: 17,
                    mapTypeControl: false,
                    streetViewControl: false,
                    fullscreenControl: true,
                });

                window.__campusGoogleMapInstance = map;
                const infoWindow = new window.google.maps.InfoWindow();
                const markersByCode = {};

                locations.forEach((loc) => {
                    const marker = new window.google.maps.Marker({
                        position: { lat: Number(loc.latitude), lng: Number(loc.longitude) },
                        map,
                        title: `${loc.code} - ${loc.room}`,
                        icon: {
                            path: window.google.maps.SymbolPath.CIRCLE,
                            scale: loc.active_reports_count > 0 ? 9 : 7,
                            fillColor: loc.active_reports_count > 0 ? '#D97706' : '#047857',
                            fillOpacity: 0.95,
                            strokeColor: '#FFFFFF',
                            strokeWeight: 2,
                        },
                    });

                    markersByCode[loc.code] = { marker, loc };

                    marker.addListener('click', () => {
                        window.dispatchEvent(new CustomEvent('campus-map-select', { detail: { code: loc.code } }));
                        window.__campusGoogleMapOpenInfo(loc.code);
                    });
                });

                window.__campusGoogleMapOpenInfo = function (code) {
                    const entry = markersByCode[code];
                    if (!entry) return;
                    const div = document.createElement('div');
                    div.style.fontFamily = "'Plus Jakarta Sans', sans-serif";
                    div.style.padding = '2px 4px';
                    const strong = document.createElement('strong');
                    strong.textContent = `${entry.loc.code} - ${entry.loc.room}`;
                    const sub = document.createElement('div');
                    sub.style.fontSize = '12px';
                    sub.style.color = '#475569';
                    sub.textContent = `${entry.loc.building} (${entry.loc.floor})`;
                    div.appendChild(strong);
                    div.appendChild(sub);
                    infoWindow.setContent(div);
                    infoWindow.open(map, entry.marker);
                };

                const root = mapEl.closest('[x-data]');
                if (root && window.Alpine) {
                    window.Alpine.$data(root).jsMapReady = true;
                }
            };
        </script>
        <script
            src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsApiKey) }}&callback=initCampusFacilityGoogleMap"
            async
            defer
        ></script>
    @endif
</x-app-layout>
