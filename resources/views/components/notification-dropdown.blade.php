@php
    $user = auth()->user();
    $unreadCount = $user->unreadNotifications()->count();
    $notifications = $user->notifications()->latest()->limit(10)->get();
@endphp

<div class="relative" x-data="{ open: false }" @keydown.escape.window="open = false">
    <button
        type="button"
        @click="open = !open"
        :aria-expanded="open.toString()"
        aria-label="{{ __('ui.notifications.title') }}"
        class="relative inline-flex items-center justify-center w-9 h-9 rounded-lg border border-[#E2E8F0] bg-white text-slate-600 hover:text-slate-900 hover:bg-slate-50 transition-colors focus:outline-none focus:ring-2 focus:ring-[#047857]/20"
    >
        <x-icon name="bell" class="w-4 h-4" />

        @if ($unreadCount > 0)
            <span
                class="absolute -top-1.5 -right-1.5 min-w-[18px] h-[18px] px-1 rounded-full bg-[#047857] text-white font-mono text-[10px] font-semibold flex items-center justify-center border-2 border-white"
            >
                {{ $unreadCount > 99 ? '99+' : $unreadCount }}
            </span>
        @endif
    </button>

    <div
        x-cloak
        x-show="open"
        x-transition:enter="transition ease-out duration-100"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-75"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        @click.outside="open = false"
        class="fixed inset-x-3 top-16 sm:inset-x-auto sm:top-auto sm:absolute sm:right-0 sm:mt-2 sm:w-96 rounded-xl border border-[#E2E8F0] bg-white shadow-sm z-50 overflow-hidden"
    >
        <div class="px-4 py-3 border-b border-[#E2E8F0] flex items-center justify-between gap-2 bg-[#F8FAFC]">
            <div class="flex items-center gap-2">
                <h2 class="text-xs font-semibold text-slate-900">{{ __('ui.notifications.title') }}</h2>
                @if ($unreadCount > 0)
                    <span class="px-1.5 py-0.5 rounded-md bg-[#ECFDF5] border border-[#A7F3D0] font-mono text-[10px] font-semibold text-[#047857]">
                        {{ $unreadCount }}
                    </span>
                @endif
            </div>

            @if ($unreadCount > 0)
                <form method="POST" action="{{ route('notifications.read-all') }}">
                    @csrf
                    @method('PATCH')
                    <button
                        type="submit"
                        class="inline-flex items-center gap-1 text-[11px] font-medium text-[#047857] hover:text-[#065F46] transition-colors"
                    >
                        <x-icon name="check-check" class="w-3.5 h-3.5" />
                        <span>{{ __('ui.notifications.mark_all_read') }}</span>
                    </button>
                </form>
            @endif
        </div>

        <div class="max-h-96 overflow-y-auto divide-y divide-[#E2E8F0]">
            @forelse ($notifications as $notification)
                @php
                    $data = $notification->data ?? [];
                    $type = $data['type'] ?? 'general';
                    $isUnread = $notification->read_at === null;
                    $ticketCode = $data['ticket_code'] ?? '-';
                    $actorName = $data['actor_name'] ?? '';
                    $statusEnum = isset($data['status']) ? \App\Enums\ReportStatus::tryFrom($data['status']) : null;

                    $iconName = match ($type) {
                        'report_created' => 'clipboard-list',
                        'status_updated' => 'activity',
                        'report_commented' => 'message-square',
                        default => 'bell',
                    };

                    $message = match ($type) {
                        'report_created' => __('ui.notifications.types.report_created', [
                            'actor' => $actorName,
                            'code' => $ticketCode,
                        ]),
                        'status_updated' => __('ui.notifications.types.status_updated', [
                            'code' => $ticketCode,
                            'status' => $statusEnum?->label() ?? ($data['status'] ?? ''),
                        ]),
                        'report_commented' => __('ui.notifications.types.report_commented', [
                            'actor' => $actorName,
                            'code' => $ticketCode,
                        ]),
                        default => $data['title'] ?? '',
                    };
                @endphp

                <div class="px-4 py-3 transition-colors {{ $isUnread ? 'bg-[#ECFDF5]/40' : 'bg-white hover:bg-slate-50/70' }}">
                    <div class="flex items-start gap-3">
                        <span class="mt-0.5 w-7 h-7 rounded-lg border border-[#E2E8F0] bg-white flex items-center justify-center shrink-0 {{ $isUnread ? 'text-[#047857]' : 'text-slate-500' }}">
                            <x-icon :name="$iconName" class="w-3.5 h-3.5" />
                        </span>

                        <div class="min-w-0 flex-1">
                            @if (! empty($data['report_id']))
                                <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="redirect_to_report" value="1">
                                    <button
                                        type="submit"
                                        class="text-left text-xs leading-snug {{ $isUnread ? 'font-semibold text-slate-900' : 'font-normal text-slate-700' }} hover:text-[#047857] transition-colors"
                                    >
                                        {{ $message }}
                                    </button>
                                </form>
                            @else
                                <p class="text-xs leading-snug {{ $isUnread ? 'font-semibold text-slate-900' : 'text-slate-700' }}">
                                    {{ $message }}
                                </p>
                            @endif

                            @if (! empty($data['excerpt']))
                                <p class="mt-1 text-[11px] text-slate-500 line-clamp-2">"{{ $data['excerpt'] }}"</p>
                            @elseif (! empty($data['title']))
                                <p class="mt-1 text-[11px] text-slate-500 truncate">{{ $data['title'] }}</p>
                            @endif

                            <div class="mt-1.5 flex items-center justify-between gap-2">
                                <span class="font-mono text-[10px] text-slate-400">
                                    {{ $notification->created_at->diffForHumans() }}
                                </span>

                                @if ($isUnread)
                                    <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="inline-flex items-center gap-1 text-[11px] font-medium text-slate-500 hover:text-[#047857] transition-colors"
                                        >
                                            <x-icon name="check" class="w-3 h-3" />
                                            <span>{{ __('ui.notifications.mark_read') }}</span>
                                        </button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="px-4 py-8 text-center">
                    <div class="mx-auto w-9 h-9 rounded-lg border border-[#E2E8F0] bg-[#F8FAFC] flex items-center justify-center text-slate-400 mb-2">
                        <x-icon name="bell" class="w-4 h-4" />
                    </div>
                    <p class="text-xs font-medium text-slate-700">{{ __('ui.notifications.empty_title') }}</p>
                    <p class="mt-0.5 text-[11px] text-slate-500">{{ __('ui.notifications.empty_hint') }}</p>
                </div>
            @endforelse
        </div>
    </div>
</div>
