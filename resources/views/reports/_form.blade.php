@php
    $isEdit = isset($report);
    $locationsData = $locations->map(fn ($loc) => [
        'id' => $loc->id,
        'building' => $loc->building,
        'floor' => $loc->floor,
        'room' => $loc->room,
        'code' => $loc->code,
    ])->values();

    $selectedLocationId = old('location_id', $isEdit ? $report->location_id : request('location_id', ''));
    $selectedLocation = $locations->firstWhere('id', (int) $selectedLocationId);
    $initialBuilding = $selectedLocation?->building ?? '';
    $initialFloor = $selectedLocation?->floor ?? '';
    $initialPhotoUrl = $isEdit ? $report->photoUrl() : '';
@endphp

<div
    class="grid grid-cols-1 lg:grid-cols-12 gap-6"
    x-data="{
        locations: @js($locationsData),
        building: @js($initialBuilding),
        floor: @js($initialFloor),
        locationId: @js((string) $selectedLocationId),
        previewUrl: @js($initialPhotoUrl),
        fileName: '',
        get buildings() {
            return [...new Set(this.locations.map(l => l.building))];
        },
        get floors() {
            if (!this.building) return [];
            return [...new Set(this.locations.filter(l => l.building === this.building).map(l => l.floor))];
        },
        get rooms() {
            if (!this.building || !this.floor) return [];
            return this.locations.filter(l => l.building === this.building && l.floor === this.floor);
        },
        onBuildingChange() {
            this.floor = '';
            this.locationId = '';
        },
        onFloorChange() {
            this.locationId = '';
        },
        onPhotoSelected(event) {
            const file = event.target.files[0];
            if (!file) return;
            this.fileName = file.name;
            const reader = new FileReader();
            reader.onload = (e) => {
                this.previewUrl = e.target.result;
            };
            reader.readAsDataURL(file);
        }
    }"
>
    {{-- Left 2/3: Structured Report Fields --}}
    <div class="lg:col-span-8 space-y-5">
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
            {{-- Category & Priority --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="category_id" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ __('reports.form.category') }} <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                    >
                        <option value="">{{ __('reports.form.select_category') }}</option>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" @selected((string) old('category_id', $isEdit ? $report->category_id : '') === (string) $category->id)>
                                {{ $category->localizedName() }}
                            </option>
                        @endforeach
                    </select>
                    @error('category_id')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="priority" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ __('reports.form.priority') }} <span class="text-rose-600">*</span>
                    </label>
                    <select
                        id="priority"
                        name="priority"
                        required
                        class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                    >
                        @php $currentPriority = old('priority', $isEdit ? $report->priority->value : 'medium'); @endphp
                        @foreach ($priorities as $priority)
                            <option value="{{ $priority->value }}" @selected($currentPriority === $priority->value)>
                                {{ $priority->label() }}
                            </option>
                        @endforeach
                    </select>
                    @error('priority')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Cascading Location: Building -> Floor -> Room --}}
            <div class="pt-4 border-t border-[#E2E8F0]">
                <p class="text-xs font-semibold text-slate-700 mb-3">
                    {{ __('reports.form.location_section') }} <span class="text-rose-600">*</span>
                </p>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="building_select" class="block text-xs text-slate-500 mb-1">
                            {{ __('reports.form.building') }}
                        </label>
                        <select
                            id="building_select"
                            x-model="building"
                            @change="onBuildingChange()"
                            class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                        >
                            <option value="">{{ __('reports.form.select_building') }}</option>
                            <template x-for="b in buildings" :key="b">
                                <option :value="b" x-text="b" :selected="b === building"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="floor_select" class="block text-xs text-slate-500 mb-1">
                            {{ __('reports.form.floor') }}
                        </label>
                        <select
                            id="floor_select"
                            x-model="floor"
                            @change="onFloorChange()"
                            :disabled="!building"
                            class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none disabled:opacity-50"
                        >
                            <option value="">{{ __('reports.form.select_floor') }}</option>
                            <template x-for="f in floors" :key="f">
                                <option :value="f" x-text="f" :selected="f === floor"></option>
                            </template>
                        </select>
                    </div>

                    <div>
                        <label for="location_id" class="block text-xs text-slate-500 mb-1">
                            {{ __('reports.form.room') }}
                        </label>
                        <select
                            id="location_id"
                            name="location_id"
                            x-model="locationId"
                            :disabled="!floor"
                            required
                            class="w-full px-3 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none disabled:opacity-50"
                        >
                            <option value="">{{ __('reports.form.select_room') }}</option>
                            <template x-for="r in rooms" :key="r.id">
                                <option :value="r.id" x-text="`${r.room} (${r.code})`" :selected="String(r.id) === String(locationId)"></option>
                            </template>
                        </select>
                    </div>
                </div>
                @error('location_id')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            {{-- Title & Description --}}
            <div class="pt-4 border-t border-[#E2E8F0] space-y-4">
                <div>
                    <label for="title" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ __('reports.form.title') }} <span class="text-rose-600">*</span>
                    </label>
                    <input
                        id="title"
                        type="text"
                        name="title"
                        maxlength="160"
                        required
                        value="{{ old('title', $isEdit ? $report->title : '') }}"
                        placeholder="{{ __('reports.form.title_placeholder') }}"
                        class="w-full px-3.5 py-2 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                    >
                    @error('title')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-semibold text-slate-700 mb-1.5">
                        {{ __('reports.form.description') }} <span class="text-rose-600">*</span>
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                        placeholder="{{ __('reports.form.description_placeholder') }}"
                        class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                    >{{ old('description', $isEdit ? $report->description : '') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                    @enderror
                </div>
            </div>
        </div>
    </div>

    {{-- Right 1/3: Evidence Photo Upload + Live Preview --}}
    <div class="lg:col-span-4 space-y-4">
        <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-4">
            <div>
                <label for="photo" class="block text-xs font-semibold text-slate-700">
                    {{ __('reports.form.photo') }}
                    @unless ($isEdit)
                        <span class="text-rose-600">*</span>
                    @endunless
                </label>
                <p class="mt-1 text-xs text-slate-500">
                    {{ $isEdit ? __('reports.form.photo_replace_help') : __('reports.form.photo_help') }}
                </p>
            </div>

            {{-- Live preview container --}}
            <div class="aspect-[4/3] w-full rounded-lg border border-dashed border-[#CBD5E1] bg-[#F8FAFC] overflow-hidden flex items-center justify-center relative">
                <template x-if="previewUrl">
                    <img
                        :src="previewUrl"
                        alt="{{ __('reports.form.preview_label') }}"
                        class="w-full h-full object-cover"
                    >
                </template>
                <template x-if="!previewUrl">
                    <div class="p-4 text-center space-y-2">
                        <div class="w-10 h-10 mx-auto rounded-lg bg-white border border-[#E2E8F0] text-slate-400 flex items-center justify-center">
                            <x-icon name="image" class="w-5 h-5" />
                        </div>
                        <p class="text-xs text-slate-500 leading-relaxed">
                            {{ __('reports.form.preview_empty') }}
                        </p>
                    </div>
                </template>
            </div>

            <div>
                <label
                    for="photo"
                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg border border-[#E2E8F0] bg-white hover:bg-slate-50 text-xs font-semibold text-slate-700 cursor-pointer transition-colors"
                >
                    <x-icon name="upload-cloud" class="w-4 h-4 text-[#047857]" />
                    <span x-text="previewUrl ? '{{ __('reports.actions.change_photo') }}' : '{{ __('reports.actions.choose_photo') }}'"></span>
                </label>
                <input
                    id="photo"
                    type="file"
                    name="photo"
                    accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                    class="sr-only"
                    @change="onPhotoSelected($event)"
                    @unless ($isEdit) required @endunless
                >
                <p x-show="fileName" x-text="fileName" class="mt-2 text-xs font-mono text-slate-600 truncate"></p>
                @error('photo')
                    <p class="mt-1.5 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <div class="flex flex-col gap-2.5">
            <button
                type="submit"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2.5 text-sm font-semibold text-white transition-colors"
            >
                <x-icon name="check-circle-2" class="w-4 h-4" />
                <span>{{ $isEdit ? __('reports.actions.save_changes') : __('reports.actions.submit') }}</span>
            </button>
            <a
                href="{{ $isEdit ? route('reports.show', $report) : (auth()->user()->isPelapor() ? route('reports.history') : route('reports.index')) }}"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-white hover:bg-slate-50 px-4 py-2 text-sm font-medium text-slate-700 transition-colors"
            >
                <x-icon name="arrow-left" class="w-4 h-4" />
                <span>{{ auth()->user()->isPelapor() ? __('reports.actions.back_history') : __('reports.actions.back') }}</span>
            </a>
        </div>
    </div>
</div>
