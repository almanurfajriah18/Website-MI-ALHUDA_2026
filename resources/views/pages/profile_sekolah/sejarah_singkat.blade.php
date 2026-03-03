<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Sejarah Singkat - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --ink: #0f172a;
            --muted: #64748b;
            --bg: #f8fafc;
            --card: #ffffff;
            --accent: #16a34a;
        }

        body {
            font-family: "Plus Jakarta Sans", "Segoe UI", Arial, sans-serif;
            color: var(--ink);
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
        }

        .page-header {
            margin: 36px 0 18px;
        }

        .page-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }

        .page-subtitle {
            color: var(--muted);
        }

        .history-card {
            background: var(--card);
            border-radius: 18px;
            border: 1px solid rgba(15, 23, 42, 0.08);
            box-shadow: 0 18px 30px -24px rgba(15, 23, 42, 0.4);
            overflow: hidden;
        }

        .history-carousel {
            position: relative;
            height: 320px;
            overflow: hidden;
            background: linear-gradient(135deg, #e2e8f0, #f1f5f9);
        }

        .history-track {
            display: flex;
            height: 100%;
            transition: transform 350ms ease;
        }

        .history-slide {
            min-width: 100%;
            height: 100%;
        }

        .history-slide img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }

        .history-nav {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 999px;
            border: 0;
            background: rgba(15, 23, 42, 0.45);
            color: #ffffff;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            cursor: pointer;
        }

        .history-nav.prev {
            left: 14px;
        }

        .history-nav.next {
            right: 14px;
        }

        .history-body {
            padding: 24px 26px 30px;
        }

        .history-title {
            font-weight: 700;
            font-size: 20px;
            margin-bottom: 12px;
        }

        .history-content {
            color: var(--ink);
            line-height: 1.8;
        }
    </style>
</head>
<body>
    
    <!-- PAKAI BLADE INCLUDE -->
    @include('partials.navbar')
    
    <div class="container page-header">
        <div class="row align-items-end">
            <div class="col-lg-7">
                <h1 class="page-title">Sejarah Singkat</h1>
                <p class="page-subtitle">
                    Cerita berdirinya dan perkembangan MI AL-HUDA CITATAH dari masa ke masa.
                </p>
            </div>
        </div>
    </div>

    <div class="container">
        @if ($sejarah)
            @php
                $galleryImages = is_array($sejarah->images ?? null) ? $sejarah->images : [];
                $carouselImages = array_values(array_filter(array_unique(array_merge([$sejarah->image], $galleryImages))));
            @endphp

            <div class="history-card">
                <div class="history-carousel" data-carousel>
                    <div class="history-track">
                        @forelse ($carouselImages as $carouselImage)
                            @php
                                $carouselUrl = Storage::disk('public')->url($carouselImage);
                            @endphp
                            <div class="history-slide">
                                <img src="{{ $carouselUrl }}" alt="{{ $sejarah->title }}">
                            </div>
                        @empty
                            <div class="history-slide"></div>
                        @endforelse
                    </div>
                    @if (count($carouselImages) > 1)
                        <button class="history-nav prev" type="button" data-prev>&lsaquo;</button>
                        <button class="history-nav next" type="button" data-next>&rsaquo;</button>
                    @endif
                </div>

                <div class="history-body">
                    <div class="history-title">{{ $sejarah->title }}</div>
                    <div class="history-content">{!! $sejarah->content !!}</div>
                </div>
            </div>
        @else
            <div class="text-muted">Belum ada data sejarah singkat.</div>
        @endif
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.querySelectorAll('[data-carousel]').forEach(function (carousel) {
            var track = carousel.querySelector('.history-track');
            var slides = carousel.querySelectorAll('.history-slide');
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

            setInterval(goNext, 5000);
        });
    </script>
    @include('partials.footer')

</body>
</html>






