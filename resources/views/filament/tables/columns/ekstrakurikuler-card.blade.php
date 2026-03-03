@php
    $record = $getRecord();
@endphp

@include('filament.tables.partials.ekstrakurikuler-card', ['record' => $record])
