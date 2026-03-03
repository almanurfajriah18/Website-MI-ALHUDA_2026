<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Ekstrakurikuler - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --bg: #f8fafc;
            --card: #ffffff;
            --accent: #16a34a;
            --ring: rgba(15, 23, 42, 0.08);
        }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
        }

        .page-header {
            margin: 28px 0 24px;
            text-align: center;
        }

        .page-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: -0.02em;
            text-align: center;
        }

        .page-subtitle {
            color: var(--muted);
            margin-left: auto;
            margin-right: auto;
            text-align: center;
            margin-bottom: 32px;
        }

        .page-eyebrow {
            font-size: 12px;
            letter-spacing: 0.18em;
            text-transform: uppercase;
            color: #2f6b4a;
            font-weight: 700;
            margin-bottom: 8px;
            text-align: center;
        }

        .page-underline {
            width: 52px;
            height: 3px;
            background: #2f6b4a;
            border-radius: 999px;
            margin-top: 10px;
        }

        .ek-grid {
            display: flex;
            flex-direction: column;
            gap: 26px;
            margin: 50px 0 60px;
        }

        .ek-card {
            background: var(--card);
            border-radius: 18px;
            overflow: hidden;
            box-shadow: 0 12px 24px -18px rgba(15, 23, 42, 0.45);
            border: 1px solid rgba(15, 23, 42, 0.06);
            display: grid;
            grid-template-columns: minmax(0, 1fr) minmax(0, 1fr);
            gap: 0;
            align-items: stretch;
            min-height: 100%;
            background: #ffffff;
        }

        .ek-image {
            position: relative;
            height: 320px;
            background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
        }

        .ek-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .ek-carousel {
            position: relative;
            height: 320px;
            overflow: hidden;
        }

        .ek-track {
            display: flex;
            height: 100%;
            transition: transform 300ms ease;
        }

        .ek-slide {
            min-width: 100%;
            height: 100%;
        }

        .ek-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 32px;
            height: 32px;
            border-radius: 999px;
            border: 0;
            background: rgba(15, 23, 42, 0.45);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .ek-nav.prev {
            left: 10px;
        }

        .ek-nav.next {
            right: 10px;
        }

        .ek-badge {
            position: absolute;
            top: 12px;
            left: 12px;
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 12px;
            font-weight: 600;
            letter-spacing: 0.02em;
            background: rgba(22, 163, 74, 0.12);
            color: #15803d;
            backdrop-filter: blur(6px);
            border: 1px solid rgba(22, 163, 74, 0.25);
        }

        .ek-badge-libur,
        .ek-badge-nonaktif {
            background: rgba(220, 38, 38, 0.12);
            color: #b91c1c;
            border: 1px solid rgba(220, 38, 38, 0.25);
        }

        .ek-content {
            padding: 22px 24px 20px;
            display: flex;
            flex-direction: column;
            gap: 12px;
            flex: 1;
            min-height: 220px;
        }

        .ek-title {
            font-weight: 700;
            font-size: 18px;
            text-transform: capitalize;
        }

        .ek-desc {
            color: var(--muted);
            font-size: 14px;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 6;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .ek-desc p {
            margin: 0 0 10px;
        }

        .ek-desc p:last-child {
            margin-bottom: 0;
        }

        .ek-card.is-expanded .ek-desc {
            display: block;
            -webkit-line-clamp: unset;
            overflow: visible;
        }

        .ek-more {
            align-self: flex-start;
            border: 0;
            background: transparent;
            color: #1d4ed8;
            font-weight: 600;
            font-size: 13px;
            padding: 0;
            cursor: pointer;
        }

        .ek-meta {
            margin-top: auto;
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            font-size: 12px;
            color: var(--muted);
        }

        .ek-pill {
            background: #f1f5f9;
            border-radius: 999px;
            padding: 4px 10px;
            display: inline-flex;
            align-items: center;
            gap: 6px;
        }

        .ek-link {
            text-decoration: none;
            color: #2563eb;
            font-weight: 600;
        }

        @media (max-width: 992px) {
            .ek-card {
                grid-template-columns: 1fr;
            }

            .ek-image {
                order: 1;
            }

            .ek-content {
                order: 2;
            }
        }
    </style>
</head>
<body>
    
    <!-- PAKAI BLADE INCLUDE -->
    @include('partials.navbar')
    
    <div class="page-header">
        <div class="page-eyebrow">Kegiatan Sekolah</div>
        <h1 class="page-title">Ekstrakurikuler</h1>
        <div class="page-underline mx-auto"></div>
        <p class="page-subtitle mt-3">
            Kegiatan pengembangan minat, bakat, dan karakter siswa di MI AL-HUDA CITATAH.
        </p>
    </div>

    <div class="container">
        <div class="ek-grid">
            @php
                $dayLabels = [
                    'senin' => 'Senin',
                    'selasa' => 'Selasa',
                    'rabu' => 'Rabu',
                    'kamis' => 'Kamis',
                    'jumat' => 'Jumat',
                    'sabtu' => 'Sabtu',
                    'minggu' => 'Minggu',
                ];
            @endphp

            @forelse ($ekstrakurikulers as $ekskul)
                @php
                    $days = is_array($ekskul->days ?? null) ? $ekskul->days : ($ekskul->day ? [$ekskul->day] : []);
                    $daysText = collect($days)
                        ->map(fn ($day) => $dayLabels[$day] ?? ucfirst((string) $day))
                        ->implode(', ');
                    $imageUrl = $ekskul->image ? asset('storage/' . ltrim($ekskul->image, '/')) : null;
                    $galleryImages = is_array($ekskul->images ?? null) ? $ekskul->images : [];
                    $carouselImages = array_values(array_filter(array_unique(array_merge([$ekskul->image], $galleryImages))));
                    $statusClass = match ($ekskul->status) {
                        'libur', 'nonaktif' => 'ek-badge-libur',
                        default => '',
                    };
                @endphp

                <article class="ek-card" data-card>
                    <div class="ek-content">
                        <div class="ek-title">{{ $ekskul->name }}</div>
                        <div class="ek-desc">{!! (string) $ekskul->description !!}</div>
                        <button class="ek-more" type="button" data-more>Lihat selengkapnya</button>
                        <div class="ek-meta">
                            @if ($daysText !== '')
                                <span class="ek-pill">Jadwal: {{ $daysText }}</span>
                            @endif
                            @if (! empty($ekskul->instagram_link))
                                <a class="ek-pill ek-link" href="{{ $ekskul->instagram_link }}" target="_blank" rel="noreferrer">
                                    Instagram
                                </a>
                            @endif
                        </div>
                    </div>
                    <div class="ek-image">
                        <div class="ek-carousel" data-carousel>
                            <div class="ek-track">
                                @forelse ($carouselImages as $carouselImage)
                                    @php
                                        $carouselUrl = asset('storage/' . ltrim($carouselImage, '/'));
                                    @endphp
                                    <div class="ek-slide">
                                        <img src="{{ $carouselUrl }}" alt="{{ $ekskul->name }}">
                                    </div>
                                @empty
                                    <div class="ek-slide"></div>
                                @endforelse
                            </div>
                            @if (count($carouselImages) > 1)
                                <button class="ek-nav prev" type="button" data-prev>&lsaquo;</button>
                                <button class="ek-nav next" type="button" data-next>&rsaquo;</button>
                            @endif
                        </div>
                        <span class="ek-badge {{ $statusClass }}">{{ ucfirst((string) $ekskul->status) }}</span>
                    </div>
                </article>
            @empty
                <div class="text-muted">Belum ada data ekstrakurikuler.</div>
            @endforelse
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
            var track = carousel.querySelector('.ek-track');
            var slides = carousel.querySelectorAll('.ek-slide');
            var total = slides.length;
            if (!track || total <= 1) {
                return;
            }

            var index = 0;
            var prev = carousel.querySelector('[data-prev]');
            var next = carousel.querySelector('[data-next]');

            function update() {
                track.style.transform = 'translateX(' + (-index * 100) + '%)';
            }

            function goNext() {
                index = (index + 1) % total;
                update();
            }

            function goPrev() {
                index = (index - 1 + total) % total;
                update();
            }

            if (prev) {
                prev.addEventListener('click', goPrev);
            }

            if (next) {
                next.addEventListener('click', goNext);
            }

            setInterval(goNext, 4500);
        });

        document.querySelectorAll('[data-card]').forEach(function (card) {
            var button = card.querySelector('[data-more]');
            if (!button) {
                return;
            }

            button.addEventListener('click', function () {
                var expanded = card.classList.toggle('is-expanded');
                button.textContent = expanded ? 'Tutup' : 'Lihat selengkapnya';
            });
        });
    </script>
    @include('partials.footer')

</body>
</html>






