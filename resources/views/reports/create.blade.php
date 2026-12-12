<x-app-layout :title="__('reports.create_title')" :heading="__('reports.create_title')">
    <div class="space-y-5">
        <p class="text-sm text-slate-600">{{ __('reports.create_subtitle') }}</p>

        <form method="POST" action="{{ route('reports.store') }}" enctype="multipart/form-data">
            @csrf
            @include('reports._form')
        </form>
    </div>
</x-app-layout>
