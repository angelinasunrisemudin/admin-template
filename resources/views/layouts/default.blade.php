<x-app>
    <x-slot:title>{{ $tittle }}</x-slot:title>

    <div class="dash-card fw-bold">{{ $tittle }}</div>

    @push('modals')
    @endpush

    @push('scripts')
    @endpush
</x-app>
