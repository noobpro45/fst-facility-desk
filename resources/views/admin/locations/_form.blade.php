@php
    $isEdit = isset($location);
    $initialLat = old('latitude', $location->latitude ?? '');
    $initialLng = old('longitude', $location->longitude ?? '');
@endphp

<div
    class="grid grid-cols-1 lg:grid-cols-3 gap-6"
    x-data="{
        lat: @js((string) $initialLat),
        lng: @js((string) $initialLng),
        hasCoords() {
            return this.lat !== '' && this.lng !== '' && !isNaN(Number(this.lat)) && !isNaN(Number(this.lng));
        }
    }"
>
    <div class="lg:col-span-2 bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="code" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_code') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="code"
                    name="code"
                    type="text"
                    required
                    value="{{ old('code', $location->code ?? '') }}"
                    placeholder="PLT-201"
                    class="w-full px-3 py-2 text-sm font-mono uppercase rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                <p class="mt-1 text-[11px] text-slate-500">{{ __('master.locations.field_code_hint') }}</p>
                @error('code')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="building" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_building') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="building"
                    name="building"
                    type="text"
                    required
                    value="{{ old('building', $location->building ?? '') }}"
                    placeholder="Gedung Pusat Laboratorium Terpadu (PLT)"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('building')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="floor" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_floor') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="floor"
                    name="floor"
                    type="text"
                    required
                    value="{{ old('floor', $location->floor ?? '') }}"
                    placeholder="Lantai 2"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('floor')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="room" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_room') }} <span class="text-rose-600">*</span>
                </label>
                <input
                    id="room"
                    name="room"
                    type="text"
                    required
                    value="{{ old('room', $location->room ?? '') }}"
                    placeholder="Lab Komputasi & Pemrograman TI"
                    class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('room')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="latitude" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_latitude') }}
                </label>
                <input
                    id="latitude"
                    name="latitude"
                    type="number"
                    step="0.0000001"
                    x-model="lat"
                    placeholder="-6.3061000"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('latitude')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="longitude" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('master.locations.field_longitude') }}
                </label>
                <input
                    id="longitude"
                    name="longitude"
                    type="number"
                    step="0.0000001"
                    x-model="lng"
                    placeholder="106.7528000"
                    class="w-full px-3 py-2 text-sm font-mono rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
                >
                @error('longitude')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div>
            <label for="description" class="block text-xs font-medium text-slate-700 mb-1.5">
                {{ __('master.locations.field_description') }}
            </label>
            <textarea
                id="description"
                name="description"
                rows="3"
                class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] focus:border-[#047857] focus:outline-none"
            >{{ old('description', $location->description ?? '') }}</textarea>
            @error('description')
                <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
            @enderror
        </div>

        <div class="pt-3 border-t border-[#E2E8F0] flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <label class="inline-flex items-center gap-2.5 cursor-pointer">
                <input
                    type="checkbox"
                    name="is_active"
                    value="1"
                    @checked(old('is_active', $location->is_active ?? true))
                    class="w-4 h-4 rounded border-slate-300 text-[#047857] focus:ring-[#047857]"
                >
                <span class="text-sm text-slate-700">{{ __('master.common.active_option') }}</span>
            </label>

            <div class="flex items-center justify-end gap-2.5">
                <a
                    href="{{ route('admin.locations.index') }}"
                    class="px-4 py-2 text-sm font-medium rounded-lg border border-[#E2E8F0] text-slate-700 hover:bg-slate-50 transition-colors"
                >
                    {{ __('master.common.cancel') }}
                </a>
                <button
                    type="submit"
                    class="px-4 py-2 text-sm font-medium rounded-lg bg-[#047857] hover:bg-[#065F46] text-white transition-colors"
                >
                    {{ $isEdit ? __('master.common.save') : __('master.common.create') }}
                </button>
            </div>
        </div>
    </div>

    <aside class="bg-white border border-[#E2E8F0] rounded-xl p-5 h-fit space-y-4">
        <div class="w-9 h-9 rounded-lg bg-[#ECFDF5] text-[#047857] flex items-center justify-center">
            <x-icon name="map-pin" class="w-4 h-4" />
        </div>
        <h2 class="text-sm font-semibold text-slate-900">{{ __('master.locations.coord_helper_title') }}</h2>
        <p class="text-xs leading-relaxed text-slate-600">{{ __('master.locations.coord_helper_body') }}</p>

        <template x-if="hasCoords()">
            <div class="pt-3 border-t border-[#E2E8F0] space-y-2">
                <p class="font-mono text-xs text-slate-700" x-text="`${lat}, ${lng}`"></p>
                <a
                    :href="`https://www.google.com/maps?q=${lat},${lng}`"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="inline-flex items-center gap-1.5 text-xs font-medium text-[#047857] hover:text-[#065F46]"
                >
                    <x-icon name="external-link" class="w-3.5 h-3.5" />
                    <span>{{ __('master.locations.open_maps') }}</span>
                </a>
            </div>
        </template>
    </aside>
</div>
