@php
    $record = $getRecord();
    $visi = trim((string) $record->visi);
    $misiText = trim((string) $record->misi);
    $misiLines = array_values(array_filter(array_map('trim', preg_split('/\\r\\n|\\r|\\n/', $misiText))));
    $hasManualNumbers = preg_match('/^\\s*\\d+\\./', $misiText) === 1;
    $showList = ! $hasManualNumbers && count($misiLines) > 1;
@endphp

<div style="padding:16px;">
    <div
        style="
            background: var(--admin-card-bg, #ffffff);
            border: 1px solid var(--admin-card-border, rgba(15,23,42,0.08));
            border-radius:14px;
            padding:16px;
            display:grid;
            gap:16px;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        "
        class="admin-card"
    >
        <div>
            <div style="font-weight:700; font-size:14px; color: var(--admin-accent, #15803d); margin-bottom:8px;">Visi</div>
            <div style="white-space:pre-line; line-height:1.6; color: var(--admin-card-text, #0f172a);">
                {{ $visi }}
            </div>
        </div>
        <div>
            <div style="font-weight:700; font-size:14px; color: var(--admin-accent, #15803d); margin-bottom:8px;">Misi</div>
            @if ($showList)
                <ol style="margin:0; padding-left:18px; line-height:1.6; color: var(--admin-card-text, #0f172a);">
                    @foreach ($misiLines as $line)
                        <li>{{ $line }}</li>
                    @endforeach
                </ol>
            @else
                <div style="white-space:pre-line; line-height:1.6; color: var(--admin-card-text, #0f172a);">
                    {{ $misiText }}
                </div>
            @endif
        </div>
    </div>
</div>
