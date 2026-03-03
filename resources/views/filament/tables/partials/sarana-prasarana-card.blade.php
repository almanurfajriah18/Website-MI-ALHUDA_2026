@php
    /** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
    $disk = \Illuminate\Support\Facades\Storage::disk('public');

    $imageExists = $record->image && $disk->exists($record->image);
    $imageUrl = $imageExists ? $disk->url($record->image) : null;

    $gallery = collect($record->images ?? [])
        ->filter(fn ($path) => $disk->exists($path))
        ->values();

    $editUrl = \App\Filament\Resources\SaranaPrasaranas\SaranaPrasaranaResource::getUrl('edit', ['record' => $record]);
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
    </div>

    <div style="padding: 16px; display: flex; flex-direction: column; gap: 8px; min-height: 150px;">
        <div style="font-size: 16px; font-weight: 600; line-height: 1.35;">
            {{ $record->name }}
        </div>

        <div style="font-size: 13px; color: var(--admin-muted, #6b7280);">
            {{ \Illuminate\Support\Str::limit((string) ($record->short_description ?: $record->description), 110) }}
        </div>

        @if ($gallery->isNotEmpty())
            <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                @foreach ($gallery->take(4) as $path)
                    <img
                        src="{{ $disk->url($path) }}"
                        alt="{{ $record->name }}"
                        style="height: 36px; width: 36px; border-radius: 10px; object-fit: cover;"
                    >
                @endforeach
            </div>
        @endif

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
