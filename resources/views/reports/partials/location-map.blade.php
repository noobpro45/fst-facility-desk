@php
    $location = $report->location;
    $googleMapsApiKey = trim((string) config('services.google_maps.api_key', ''));
    $embedUrl = $location->googleMapsEmbedUrl(18);
    $externalUrl = $location->googleMapsUrl();
@endphp

<div
    class="bg-white border border-[#E2E8F0] rounded-xl overflow-hidden"
    x-data="{ jsMapReady: false }"
>
    <div class="px-5 py-3.5 border-b border-[#E2E8F0] flex items-center justify-between gap-2">
        <div class="flex items-center gap-2">
            <x-icon name="map-pin" class="w-4 h-4 text-[#047857]" />
            <h3 class="text-xs font-semibold text-slate-900">{{ __('reports.detail.location_map_title') }}</h3>
        </div>
        <span class="font-mono text-[11px] font-medium text-slate-600">{{ $location->code }}</span>
    </div>

    @if ($location->hasCoordinates() && $embedUrl)
        <div class="relative h-52 bg-[#F8FAFC] border-b border-[#E2E8F0]">
            @if ($googleMapsApiKey !== '')
                <div
                    id="report-detail-google-map"
                    x-show="jsMapReady"
                    class="w-full h-full"
                    data-lat="{{ number_format((float) $location->latitude, 7, '.', '') }}"
                    data-lng="{{ number_format((float) $location->longitude, 7, '.', '') }}"
                    data-title="{{ $location->code }} - {{ $location->room }}"
                ></div>
            @endif

            <iframe
                x-show="!jsMapReady"
                src="{{ $embedUrl }}"
                title="{{ $location->code }} - {{ $location->room }}"
                class="w-full h-full border-0"
                loading="lazy"
                referrerpolicy="no-referrer-when-downgrade"
                allowfullscreen
            ></iframe>
        </div>

        <div class="p-4 space-y-3 text-xs">
            <div class="flex items-center justify-between gap-2">
                <span class="text-slate-500">{{ __('reports.detail.coordinates_label') }}</span>
                <span class="font-mono text-[11px] text-slate-800">{{ $location->formattedCoordinates() }}</span>
            </div>

            <div class="flex flex-wrap items-center gap-2 pt-1">
                <a
                    href="{{ route('maps.index', ['location' => $location->code]) }}"
                    class="flex-1 inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-slate-100 px-3 py-1.5 text-xs font-medium text-slate-800 transition-colors"
                >
                    <x-icon name="map" class="w-3.5 h-3.5 text-[#047857]" />
                    <span>{{ __('reports.actions.view_campus_map') }}</span>
                </a>

                @if ($externalUrl)
                    <a
                        href="{{ $externalUrl }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="inline-flex items-center justify-center gap-1.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-slate-50 px-3 py-1.5 text-xs font-medium text-[#047857] transition-colors"
                    >
                        <x-icon name="external-link" class="w-3.5 h-3.5" />
                        <span>{{ __('reports.actions.open_maps') }}</span>
                    </a>
                @endif
            </div>
        </div>

        @if ($googleMapsApiKey !== '')
            <script>
                window.gm_authFailure = function () {
                    const container = document.getElementById('report-detail-google-map');
                    if (container && container.__x) {
                        container.style.display = 'none';
                    }
                };

                window.initReportDetailGoogleMap = function () {
                    const el = document.getElementById('report-detail-google-map');
                    if (!el || !window.google || !window.google.maps) return;

                    const position = {
                        lat: parseFloat(el.dataset.lat),
                        lng: parseFloat(el.dataset.lng),
                    };

                    const map = new window.google.maps.Map(el, {
                        center: position,
                        zoom: 18,
                        mapTypeControl: false,
                        streetViewControl: false,
                        fullscreenControl: true,
                    });

                    new window.google.maps.Marker({
                        position,
                        map,
                        title: el.dataset.title || '',
                    });

                    const root = el.closest('[x-data]');
                    if (root && window.Alpine) {
                        window.Alpine.$data(root).jsMapReady = true;
                    }
                };
            </script>
            <script
                src="https://maps.googleapis.com/maps/api/js?key={{ urlencode($googleMapsApiKey) }}&callback=initReportDetailGoogleMap"
                async
                defer
            ></script>
        @endif
    @else
        <div class="p-5 text-xs text-slate-500">
            {{ __('reports.detail.map_no_coordinates') }}
        </div>
    @endif
</div>
