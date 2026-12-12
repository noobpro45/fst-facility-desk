<x-app-layout :title="__('reports.edit_title')" :heading="__('reports.edit_title')">
    <div class="space-y-5">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <p class="text-sm text-slate-600">{{ __('reports.edit_subtitle') }}</p>
            <span class="inline-flex items-center px-2.5 py-1 rounded-md border border-[#E2E8F0] bg-white font-mono text-xs font-semibold text-slate-800 self-start">
                {{ $report->ticket_code }}
            </span>
        </div>

        <form method="POST" action="{{ route('reports.update', $report) }}" enctype="multipart/form-data">
            @csrf
            @method('PUT')
            @include('reports._form', ['report' => $report])
        </form>
    </div>
</x-app-layout>
