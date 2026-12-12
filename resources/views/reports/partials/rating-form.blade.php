@props(['report'])

@if ($report->rating)
    <div class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-3.5">
        <div class="flex items-center justify-between gap-2 pb-3 border-b border-[#E2E8F0]">
            <h3 class="text-xs font-semibold text-slate-900">{{ __('reports.rating.summary_title') }}</h3>
            <span class="font-mono text-xs font-semibold px-2 py-0.5 rounded-md border border-amber-200 bg-amber-50 text-amber-800">
                {{ $report->rating->rating }}.0 / 5
            </span>
        </div>

        <div class="flex items-center gap-1" aria-label="{{ __('reports.rating.score_aria', ['score' => $report->rating->rating]) }}">
            @for ($star = 1; $star <= 5; $star++)
                <x-icon
                    name="star"
                    class="w-4 h-4 {{ $star <= $report->rating->rating ? 'text-amber-500 fill-amber-400' : 'text-slate-300' }}"
                />
            @endfor
        </div>

        @if ($report->rating->feedback)
            <p class="text-xs text-slate-700 leading-relaxed rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] p-3 whitespace-pre-line">
                {{ $report->rating->feedback }}
            </p>
        @else
            <p class="text-xs text-slate-400 italic">{{ __('reports.rating.no_feedback') }}</p>
        @endif

        <div class="flex items-center justify-between text-[11px] text-slate-500 pt-1">
            <span>{{ $report->rating->rater->name }}</span>
            <span class="font-mono">{{ $report->rating->created_at->format('d/m/Y H:i') }}</span>
        </div>
    </div>
@elseif (auth()->user()->can('create', [\App\Models\ReportRating::class, $report]))
    <div
        class="bg-white border border-[#E2E8F0] rounded-xl p-5 space-y-4"
        x-data="{
            selectedRating: {{ (int) old('rating', 0) }},
            hoverRating: 0,
        }"
    >
        <div class="pb-3 border-b border-[#E2E8F0]">
            <h3 class="text-xs font-semibold text-slate-900">{{ __('reports.rating.form_title') }}</h3>
            <p class="mt-1 text-xs text-slate-500 leading-relaxed">{{ __('reports.rating.form_hint') }}</p>
        </div>

        <form method="POST" action="{{ route('reports.ratings.store', $report) }}" class="space-y-4">
            @csrf

            <div>
                <span class="block text-xs font-medium text-slate-700 mb-2">{{ __('reports.rating.score_label') }}</span>
                <div class="flex items-center gap-1.5">
                    @for ($star = 1; $star <= 5; $star++)
                        <button
                            type="button"
                            @click="selectedRating = {{ $star }}"
                            @mouseenter="hoverRating = {{ $star }}"
                            @mouseleave="hoverRating = 0"
                            aria-label="{{ trans_choice('reports.rating.star_label', $star, ['count' => $star]) }}"
                            class="p-1 rounded-md hover:bg-amber-50 transition-colors focus:outline-none focus:ring-2 focus:ring-amber-400/40"
                        >
                            <x-icon
                                name="star"
                                class="w-6 h-6 transition-colors"
                                ::class="(hoverRating || selectedRating) >= {{ $star }} ? 'text-amber-500 fill-amber-400' : 'text-slate-300'"
                            />
                        </button>
                    @endfor
                    <span
                        x-show="selectedRating > 0"
                        class="ml-2 font-mono text-xs font-semibold text-slate-700 whitespace-nowrap shrink-0"
                        x-text="selectedRating + ' / 5'"
                    ></span>
                </div>
                <input type="hidden" name="rating" :value="selectedRating">
                @error('rating')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="rating_feedback" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('reports.rating.feedback_label') }}
                </label>
                <textarea
                    id="rating_feedback"
                    name="feedback"
                    rows="3"
                    placeholder="{{ __('reports.rating.feedback_placeholder') }}"
                    class="w-full px-3 py-2 text-xs rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                >{{ old('feedback') }}</textarea>
                @error('feedback')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <button
                type="submit"
                :disabled="selectedRating < 1"
                class="w-full inline-flex items-center justify-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] disabled:opacity-50 disabled:cursor-not-allowed px-4 py-2 text-xs font-semibold text-white transition-colors"
            >
                <x-icon name="star" class="w-3.5 h-3.5" />
                <span>{{ __('reports.rating.submit') }}</span>
            </button>
        </form>
    </div>
@endif
