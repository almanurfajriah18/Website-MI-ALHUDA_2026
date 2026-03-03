@php
    /** @var \Illuminate\Support\Collection|\Illuminate\Contracts\Pagination\Paginator $records */
@endphp

<div
    style="
        display: grid;
        grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
        gap: 16px;
        padding: 16px;
    "
>
    @foreach ($records as $record)
        @include('filament.tables.partials.sarana-prasarana-card', ['record' => $record])
    @endforeach
</div>
