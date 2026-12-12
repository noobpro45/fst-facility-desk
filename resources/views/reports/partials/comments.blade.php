@props(['report'])

<section id="comments" class="bg-white border border-[#E2E8F0] rounded-xl p-6 space-y-5">
    <div class="flex items-center justify-between gap-3 pb-3 border-b border-[#E2E8F0]">
        <div class="flex items-center gap-2">
            <x-icon name="message-square" class="w-4 h-4 text-[#047857]" />
            <h3 class="text-sm font-semibold text-slate-900">{{ __('reports.comments.title') }}</h3>
        </div>
        <span class="font-mono text-xs px-2 py-0.5 rounded-md border border-[#E2E8F0] bg-[#F8FAFC] text-slate-700">
            {{ $report->comments->count() }}
        </span>
    </div>

    {{-- Thread Timeline --}}
    <div class="space-y-3">
        @forelse ($report->comments as $comment)
            @if ($comment->is_status_update)
                <div class="flex items-start gap-3 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] px-3.5 py-2.5">
                    <span class="mt-0.5 w-6 h-6 rounded-md bg-[#ECFDF5] border border-[#A7F3D0] text-[#047857] flex items-center justify-center shrink-0">
                        <x-icon name="activity" class="w-3.5 h-3.5" />
                    </span>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center justify-between gap-2">
                            <span class="text-xs font-medium text-slate-800">
                                {{ $comment->author->name }}
                            </span>
                            <span class="font-mono text-[11px] text-slate-400">
                                {{ $comment->created_at->format('d/m/Y H:i') }}
                            </span>
                        </div>
                        <p class="mt-1 text-xs text-slate-600 leading-relaxed whitespace-pre-line">{{ $comment->body }}</p>
                    </div>
                </div>
            @else
                <div class="rounded-lg border border-[#E2E8F0] bg-white p-4 space-y-2.5">
                    <div class="flex items-start justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <div class="w-7 h-7 rounded-md bg-slate-100 border border-[#E2E8F0] text-slate-700 font-mono text-[11px] font-semibold flex items-center justify-center shrink-0">
                                {{ $comment->author->initials() }}
                            </div>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="text-xs font-semibold text-slate-900 truncate">{{ $comment->author->name }}</span>
                                    <x-role-badge :role="$comment->author->role" />
                                </div>
                                <p class="font-mono text-[11px] text-slate-400">
                                    {{ $comment->created_at->translatedFormat('d M Y, H:i') }}
                                </p>
                            </div>
                        </div>

                        @can('delete', $comment)
                            <form
                                method="POST"
                                action="{{ route('reports.comments.destroy', [$report, $comment]) }}"
                                onsubmit="return confirm('{{ __('reports.comments.delete_confirm') }}')"
                            >
                                @csrf
                                @method('DELETE')
                                <button
                                    type="submit"
                                    class="p-1.5 rounded-md text-slate-400 hover:text-rose-600 hover:bg-rose-50 transition-colors"
                                    title="{{ __('reports.actions.delete') }}"
                                >
                                    <x-icon name="trash-2" class="w-3.5 h-3.5" />
                                </button>
                            </form>
                        @endcan
                    </div>

                    <p class="text-sm text-slate-700 leading-relaxed whitespace-pre-line max-w-[75ch]">{{ $comment->body }}</p>
                </div>
            @endif
        @empty
            <div class="rounded-lg border border-dashed border-[#E2E8F0] bg-[#F8FAFC] px-4 py-6 text-center">
                <p class="text-xs font-medium text-slate-600">{{ __('reports.comments.empty') }}</p>
            </div>
        @endforelse
    </div>

    {{-- Composer --}}
    @can('create', [\App\Models\ReportComment::class, $report])
        <form method="POST" action="{{ route('reports.comments.store', $report) }}" class="pt-4 border-t border-[#E2E8F0] space-y-3">
            @csrf
            <div>
                <label for="comment_body" class="block text-xs font-medium text-slate-700 mb-1.5">
                    {{ __('reports.comments.add_label') }}
                </label>
                <textarea
                    id="comment_body"
                    name="body"
                    rows="3"
                    required
                    placeholder="{{ __('reports.comments.placeholder') }}"
                    class="w-full px-3.5 py-2.5 text-sm rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] focus:bg-white focus:border-[#047857] focus:outline-none"
                >{{ old('body') }}</textarea>
                @error('body')
                    <p class="mt-1 text-xs text-rose-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex justify-end">
                <button
                    type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-[#047857] hover:bg-[#065F46] px-4 py-2 text-xs font-semibold text-white transition-colors"
                >
                    <x-icon name="send" class="w-3.5 h-3.5" />
                    <span>{{ __('reports.comments.submit') }}</span>
                </button>
            </div>
        </form>
    @endcan
</section>
