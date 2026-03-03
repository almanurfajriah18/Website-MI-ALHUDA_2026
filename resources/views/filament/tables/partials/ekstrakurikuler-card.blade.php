@php
    $statusLabel = [
        'aktif' => 'Aktif',
        'libur' => 'Libur',
        'nonaktif' => 'Nonaktif',
    ][$record->status] ?? ucfirst((string) $record->status);

    $statusColor = match ($record->status) {
        'aktif' => 'success',
        'libur' => 'warning',
        default => 'gray',
    };

    $dayLabels = [
        'senin' => 'Senin',
        'selasa' => 'Selasa',
        'rabu' => 'Rabu',
        'kamis' => 'Kamis',
        'jumat' => 'Jumat',
        'sabtu' => 'Sabtu',
        'minggu' => 'Minggu',
    ];

    $days = is_array($record->days ?? null)
        ? $record->days
        : ($record->day ? [$record->day] : []);

    $daysText = collect($days)
        ->map(fn ($day) => $dayLabels[$day] ?? ucfirst((string) $day))
        ->implode(', ');

    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = \Illuminate\Support\Facades\Storage::disk('public');

    $imageExists = $record->image && $disk->exists($record->image);
    $imageUrl = $imageExists ? $disk->url($record->image) : null;

    $editUrl = \App\Filament\Resources\Ekstrakurikulers\EkstrakurikulerResource::getUrl('edit', ['record' => $record]);
@endphp

<article
    style="
        overflow: hidden;
        border: 1px solid var(--admin-card-border, #e5e7eb);
        border-radius: 14px;
        background: var(--admin-card-bg, #ffffff);
        box-shadow: 0 1px 2px rgba(16, 24, 40, 0.06);
        color: var(--admin-card-text, #0f172a);
    "
    class="admin-card"
>
    <div style="position: relative;">
        @if ($imageUrl)
            <img
                src="{{ $imageUrl }}"
                alt="{{ $record->name }}"
                style="display: block; height: 160px; width: 100%; object-fit: cover;"
            >
        @else
            <div
                style="
                    height: 160px;
                    width: 100%;
                    background: linear-gradient(135deg, #f3f4f6, #e5e7eb);
                "
            ></div>
        @endif

        <div style="position: absolute; left: 12px; top: 12px;">
            <x-filament::badge color="{{ $statusColor }}">
                {{ $statusLabel }}
            </x-filament::badge>
        </div>
    </div>

    <div style="padding: 16px; display: flex; flex-direction: column; gap: 8px; min-height: 150px;">
        <div style="font-size: 16px; font-weight: 600; line-height: 1.35;">
            {{ $record->name }}
        </div>

        <div style="font-size: 13px; color: var(--admin-muted, #6b7280);">
            {{ \Illuminate\Support\Str::limit(strip_tags((string) $record->description), 160) }}
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 8px; font-size: 12px; color: var(--admin-muted, #6b7280);">
            @if ($daysText !== '')
                <div style="display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; background: var(--admin-pill-bg, #f9fafb); padding: 4px 8px;">
                    <x-filament::icon icon="heroicon-o-calendar-days" style="height: 14px; width: 14px;" />
                    <span>{{ $daysText }}</span>
                </div>
            @endif

            @if (! empty($record->instagram_link))
                <a
                    style="display: inline-flex; align-items: center; gap: 6px; border-radius: 999px; background: var(--admin-pill-bg, #f9fafb); padding: 4px 8px; text-decoration: none; color: var(--admin-card-text, #0f172a);"
                    href="{{ $record->instagram_link }}"
                    target="_blank"
                    rel="noreferrer"
                >
                    <x-filament::icon icon="heroicon-o-link" style="height: 14px; width: 14px;" />
                    <span>Instagram</span>
                </a>
            @endif
        </div>

        <div style="margin-top: auto; display: flex; gap: 12px;">
            <a style="font-size: 12px; font-weight: 600; color: #2563eb; text-decoration: none;" href="{{ $editUrl }}">
                Edit
            </a>
            <button
                type="button"
                style="font-size: 12px; font-weight: 600; color: #dc2626; text-decoration: none; background: transparent; border: 0; padding: 0;"
                wire:click.prevent.stop="mountTableAction('delete', '{{ $record->getKey() }}')"
            >
                Delete
            </button>
        </div>
    </div>
</article>
