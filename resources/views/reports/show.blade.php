<x-app-layout :title="$report->ticket_code . ' - ' . __('reports.detail_title')" :heading="__('reports.detail_title')">
    @php
        $authUser = auth()->user();
        $validNextStatuses = collect(\App\Enums\ReportStatus::cases())
            ->filter(fn ($s) => $report->status->canTransitionTo($s))
            ->values();
        $defaultNextStatus = old('status', $validNextStatuses->first()?->value ?? '');
    @endphp

    <div
        class="space-y-6"
        x-data="{ lightboxSrc: null, lightboxAlt: '' }"
    >
        {{-- Top Header Bar --}}
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div class="flex flex-wrap items-center gap-2.5">
                <a
                    href="{{ $authUser->isPelapor() ? route('reports.history') : route('reports.index') }}"
                    class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                >
                    <x-icon name="arrow-left" class="w-3.5 h-3.5" />
                    <span>{{ $authUser->isPelapor() ? __('reports.actions.back_history') : __('reports.actions.back') }}</span>
                </a>
                <span class="font-mono text-xs font-semibold px-2.5 py-1 rounded-md border border-[#E2E8F0] bg-white text-slate-900">
                    {{ $report->ticket_code }}
                </span>
                <x-status-badge :status="$report->status" />
                <x-priority-badge :priority="$report->priority" />
            </div>

            <div class="flex items-center gap-2">
                @can('update', $report)
                    <a
                        href="{{ route('reports.edit', $report) }}"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-[#E2E8F0] bg-white text-xs font-medium text-slate-700 hover:bg-slate-50 transition-colors"
                    >
                        <x-icon name="pencil" class="w-3.5 h-3.5" />
                        <span>{{ __('reports.actions.edit') }}</span>
                    </a>
                @endcan

                @can('delete', $report)
                    <form
                        method="POST"
                        action="{{ route('reports.destroy', $report) }}"
                        onsubmit="return confirm('{{ __('reports.actions.delete_confirm') }}')"
                    >
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-rose-200 bg-rose-50 text-xs font-medium text-rose-700 hover:bg-rose-100 transition-colors"
                        >
                            <x-icon name="trash-2" class="w-3.5 h-3.5" />
                            <span>{{ __('reports.actions.delete') }}</span>
                        </button>
                    </form>
                @endcan
            </div>
        </div>

        {{-- Asymmetric 2/3 + 1/3 Dossier Grid --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
            {{-- Left 2/3: Title, Description, Evidence & Resolution Photos --}}
            <div class="lg:col-span-8 space-y-6">
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
                    <div>
                        <h2 class="text-lg sm:text-xl font-semibold text-slate-900 leading-snug">
                            {{ $report->title }}
                        </h2>
                        <p class="mt-1.5 text-xs font-mono text-slate-500">
                            {{ __('reports.detail.created_at') }}: {{ $report->created_at->translatedFormat('d M Y, H:i') }}
                        </p>
                    </div>

                    <div class="pt-4 border-t border-[#E2E8F0]">
                        <h3 class="text-xs font-semibold text-slate-700 mb-2">{{ __('reports.detail.description') }}</h3>
                        <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line max-w-[75ch]">{{ $report->description }}</p>
                    </div>

                    {{-- Evidence Photo --}}
                    <div class="pt-4 border-t border-[#E2E8F0]">
                        <h3 class="text-xs font-semibold text-slate-700 mb-3">{{ __('reports.detail.evidence_photo') }}</h3>
                        <button
                            type="button"
                            @click="lightboxSrc = '{{ $report->photoUrl() }}'; lightboxAlt = '{{ addslashes($report->ticket_code) }}'"
                            class="group relative block w-full overflow-hidden rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:outline-none"
                        >
                            <img
                                src="{{ $report->photoUrl() }}"
                                alt="{{ $report->ticket_code }}"
                                class="w-full max-h-[420px] object-contain mx-auto"
                            >
                        </button>
                    </div>
                </div>

                {{-- Status Note & Resolution Proof --}}
                @if ($report->status_note || $report->resolution_photo_path)
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="text-sm font-semibold text-slate-900">{{ __('reports.detail.status_note') }}</h3>
                            <x-status-badge :status="$report->status" />
                        </div>

                        @if ($report->status_note)
                            <div class="rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-4 text-sm text-slate-700 leading-relaxed whitespace-pre-line">
                                {{ $report->status_note }}
                            </div>
                        @endif

                        @if ($report->resolution_photo_path)
                            <div>
                                <h4 class="text-xs font-semibold text-slate-700 mb-2">{{ __('reports.detail.resolution_photo') }}</h4>
                                <button
                                    type="button"
                                    @click="lightboxSrc = '{{ $report->resolutionPhotoUrl() }}'; lightboxAlt = '{{ __('reports.detail.resolution_photo') }}'"
                                    class="block w-full overflow-hidden rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:outline-none"
                                >
                                    <img
                                        src="{{ $report->resolutionPhotoUrl() }}"
                                        alt="{{ __('reports.detail.resolution_photo') }}"
                                        class="w-full max-h-[360px] object-contain mx-auto"
                                    >
                                </button>
                            </div>
                        @endif
                    </div>
                @endif

                {{-- Discussion & Status Log Thread --}}
                @include('reports.partials.comments', ['report' => $report])
            </div>

            {{-- Right 1/3: Metadata Rail & Role Action Panels --}}
            <div class="lg:col-span-4 space-y-5">
                {{-- Metadata Card --}}
                <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-4">
                    <h3 class="text-xs font-semibold text-slate-900 pb-3 border-b border-[#E2E8F0]">
                        {{ __('reports.detail.metadata') }}
                    </h3>

                    <dl class="space-y-3.5 text-xs">
                        <div>
                            <dt class="text-slate-500">{{ __('reports.detail.category') }}</dt>
                            <dd class="mt-1 flex items-center gap-2 font-medium text-slate-900">
                                <span class="w-6 h-6 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-center shrink-0">
                                    <x-icon :name="$report->category->icon ?: 'tag'" class="w-3.5 h-3.5 text-[#047857]" />
                                </span>
                                <span>{{ $report->category->localizedName() }}</span>
                            </dd>
                        </div>

                        <div>
                            <dt class="text-slate-500">{{ __('reports.detail.location') }}</dt>
                            <dd class="mt-1 space-y-1">
                                <p class="font-mono text-[11px] font-semibold text-slate-700">{{ $report->location->code }}</p>
                                <p class="font-medium text-slate-900">{{ $report->location->building }}</p>
                                <p class="text-slate-600">{{ $report->location->floor }} - {{ $report->location->room }}</p>
                                @if ($report->location->googleMapsUrl())
                                    <a
                                        href="{{ $report->location->googleMapsUrl() }}"
                                        target="_blank"
                                        rel="noopener noreferrer"
                                        class="inline-flex items-center gap-1 text-[11px] font-medium text-[#047857] hover:underline pt-0.5"
                                    >
                                        <x-icon name="external-link" class="w-3 h-3" />
                                        <span>{{ __('reports.actions.open_maps') }}</span>
                                    </a>
                                @endif
                            </dd>
                        </div>

                        <div class="pt-3 border-t border-[#E2E8F0]">
                            <dt class="text-slate-500">{{ __('reports.detail.reporter') }}</dt>
                            <dd class="mt-1">
                                <p class="font-medium text-slate-900">{{ $report->reporter->name }}</p>
                                @if ($report->reporter->unit_or_department)
                                    <p class="text-slate-500">{{ $report->reporter->unit_or_department }}</p>
                                @endif
                            </dd>
                        </div>

                        <div>
                            <dt class="text-slate-500">{{ __('reports.detail.assignee') }}</dt>
                            <dd class="mt-1">
                                @if ($report->assignee)
                                    <p class="font-medium text-slate-900">{{ $report->assignee->name }}</p>
                                    @if ($report->assignee->unit_or_department)
                                        <p class="text-slate-500">{{ $report->assignee->unit_or_department }}</p>
                                    @endif
                                @else
                                    <p class="text-slate-400 italic">{{ __('reports.detail.unassigned') }}</p>
                                @endif
                            </dd>
                        </div>

                        <div class="pt-3 border-t border-[#E2E8F0] space-y-2">
                            <dt class="text-slate-500">{{ __('reports.detail.timeline') }}</dt>
                            <dd class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">{{ __('reports.detail.created_at') }}</span>
                                <span class="font-mono text-slate-800">{{ $report->created_at->format('d/m/Y H:i') }}</span>
                            </dd>
                            <dd class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">{{ __('reports.detail.processed_at') }}</span>
                                <span class="font-mono text-slate-800">{{ $report->processed_at?->format('d/m/Y H:i') ?? '-' }}</span>
                            </dd>
                            <dd class="flex items-center justify-between text-[11px]">
                                <span class="text-slate-500">{{ __('reports.detail.resolved_at') }}</span>
                                <span class="font-mono text-slate-800">{{ $report->resolved_at?->format('d/m/Y H:i') ?? '-' }}</span>
                            </dd>
                        </div>
                    </dl>
                </div>

                {{-- Facility Location Pin Map (Google Maps JS API + Coordinate Embed Fallback) --}}
                @include('reports.partials.location-map', ['report' => $report])

                {{-- Petugas Self-Claim Card --}}
                @can('claim', $report)
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-3">
                        <h3 class="text-xs font-semibold text-slate-900">{{ __('reports.detail.claim_title') }}</h3>
                        <p class="text-xs text-slate-600 leading-relaxed">{{ __('reports.detail.claim_hint') }}</p>
                        <form method="POST" action="{{ route('reports.claim', $report) }}">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#1E3A8A] hover:bg-blue-900 px-4 py-2 text-xs font-semibold text-white transition-colors"
                            >
                                <x-icon name="user-check" class="w-4 h-4" />
                                <span>{{ __('reports.actions.claim') }}</span>
                            </button>
                        </form>
                    </div>
                @endcan

                {{-- Admin Assign Officer Card --}}
                @can('assign', $report)
                    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-3">
                        <h3 class="text-xs font-semibold text-slate-900">{{ __('reports.detail.admin_assign_title') }}</h3>
                        <form method="POST" action="{{ route('reports.assign', $report) }}" class="space-y-3">
                            @csrf
                            @method('PATCH')
                            <select
                                name="assigned_to"
                                required
                                class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                            >
                                <option value="">{{ __('reports.detail.select_officer') }}</option>
                                @foreach ($officers as $officer)
                                    <option value="{{ $officer->id }}" @selected((int) old('assigned_to', $report->assigned_to) === $officer->id)>
                                        {{ $officer->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('assigned_to')
                                <p class="text-xs text-rose-600">{{ $message }}</p>
                            @enderror
                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center gap-2 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] hover:bg-slate-100 px-4 py-2 text-xs font-semibold text-slate-800 transition-colors"
                            >
                                <x-icon name="user-check" class="w-3.5 h-3.5" />
                                <span>{{ __('reports.actions.assign') }}</span>
                            </button>
                        </form>
                    </div>
                @endcan

                {{-- Status Transition Form (Admin / Assigned or Unassigned Petugas) --}}
                @can('updateStatus', $report)
                    @if ($validNextStatuses->isNotEmpty())
                        <div
                            class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-4"
                            x-data="{
                                nextStatus: @js($defaultNextStatus),
                                resolutionPreview: '',
                                onResolutionPhotoChange(event) {
                                    const file = event.target.files[0];
                                    if (!file) return;
                                    const reader = new FileReader();
                                    reader.onload = (e) => { this.resolutionPreview = e.target.result; };
                                    reader.readAsDataURL(file);
                                }
                            }"
                        >
                            <h3 class="text-xs font-semibold text-slate-900 pb-3 border-b border-[#E2E8F0]">
                                {{ __('reports.detail.status_form_title') }}
                            </h3>

                            <form
                                method="POST"
                                action="{{ route('reports.status.update', $report) }}"
                                enctype="multipart/form-data"
                                class="space-y-4"
                            >
                                @csrf
                                @method('PATCH')

                                <div>
                                    <label for="status" class="block text-xs font-medium text-slate-700 mb-1.5">
                                        {{ __('reports.detail.next_status') }}
                                    </label>
                                    <select
                                        id="status"
                                        name="status"
                                        x-model="nextStatus"
                                        required
                                        class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] bg-white focus:border-[#047857] focus:outline-none"
                                    >
                                        @foreach ($validNextStatuses as $nextStatus)
                                            <option value="{{ $nextStatus->value }}">
                                                {{ $nextStatus->label() }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('status')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="status_note" class="block text-xs font-medium text-slate-700 mb-1.5">
                                        {{ __('reports.detail.status_note_label') }}
                                        <span x-show="nextStatus === 'rejected'" class="text-rose-600">*</span>
                                    </label>
                                    <textarea
                                        id="status_note"
                                        name="status_note"
                                        rows="3"
                                        :required="nextStatus === 'rejected'"
                                        placeholder="{{ __('reports.detail.status_note_placeholder') }}"
                                        class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                                    >{{ old('status_note') }}</textarea>
                                    <p x-show="nextStatus === 'rejected'" class="mt-1 text-[11px] text-rose-600">
                                        {{ __('reports.detail.rejection_required_hint') }}
                                    </p>
                                    @error('status_note')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div x-show="nextStatus === 'resolved'" class="space-y-2">
                                    <label for="resolution_photo" class="block text-xs font-medium text-slate-700">
                                        {{ __('reports.detail.resolution_photo_label') }}
                                    </label>
                                    <input
                                        id="resolution_photo"
                                        type="file"
                                        name="resolution_photo"
                                        accept=".jpg,.jpeg,.png,image/jpeg,image/png"
                                        @change="onResolutionPhotoChange($event)"
                                        class="block w-full text-xs text-slate-600 file:mr-3 file:py-1.5 file:px-3 file:rounded-md file:border file:border-[#E2E8F0] file:text-xs file:font-medium file:bg-[#F8FAFC] file:text-slate-700 hover:file:bg-slate-100"
                                    >
                                    <template x-if="resolutionPreview">
                                        <img :src="resolutionPreview" alt="{{ __('ui.resolution_preview') }}" class="mt-2 w-full h-32 object-cover rounded-lg border border-[#E2E8F0]">
                                    </template>
                                    @error('resolution_photo')
                                        <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button
                                    type="submit"
                                    class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-xs font-semibold text-white transition-colors"
                                >
                                    <x-icon name="check-circle-2" class="w-4 h-4" />
                                    <span>{{ __('reports.actions.update_status') }}</span>
                                </button>
                            </form>
                        </div>
                    @endif
                @elseif ($authUser->hasRole('admin', 'petugas') && ($report->isResolved() || $report->isRejected()))
                    <div class="bg-[#F8FAFC] border border-[#E2E8F0] rounded-xl p-4 text-xs text-slate-600">
                        {{ __('reports.detail.final_state_notice') }}
                    </div>
                @endcan

                {{-- Service Quality Rating Form / Summary --}}
                @include('reports.partials.rating-form', ['report' => $report])
            </div>
        </div>

        {{-- Photo Lightbox Modal --}}
        <div
            x-cloak
            x-show="lightboxSrc !== null"
            x-transition.opacity
            @click.self="lightboxSrc = null"
            @keydown.escape.window="lightboxSrc = null"
            class="fixed inset-0 z-50 bg-slate-900/75 flex items-center justify-center p-4"
        >
            <div class="relative max-w-4xl w-full bg-white rounded-xl border border-[#E2E8F0] p-2">
                <button
                    type="button"
                    @click="lightboxSrc = null"
                    class="absolute top-3 right-3 p-1.5 rounded-lg bg-white/90 border border-[#E2E8F0] text-slate-700 hover:text-slate-900"
                    aria-label="{{ __('ui.close') }}"
                >
                    <x-icon name="x" class="w-4 h-4" />
                </button>
                <img :src="lightboxSrc" :alt="lightboxAlt" class="w-full max-h-[82vh] object-contain rounded-lg">
            </div>
        </div>
    </div>
</x-app-layout>
