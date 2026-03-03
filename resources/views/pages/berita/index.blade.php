{{-- resources/views/pages/berita/index.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <title>Berita - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --bg: #f4f1ea;
            --ink: #1f2a20;
            --muted: #55615a;
            --accent: #3dbb6d;
            --card: #ffffff;
            --shadow: 0 18px 40px rgba(26, 29, 27, 0.12);
        }
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: var(--ink);
        }
        h1, h2, h3 {
            font-family: "Fraunces", serif;
        }
        .page-hero {
            padding: 54px 0 28px;
            margin-top: 28px;
        }
        .page-hero .title {
            font-size: clamp(2rem, 3vw, 2.8rem);
        }
        .page-hero .subtitle {
            color: var(--muted);
            max-width: 640px;
        }
        .news-slider {
            overflow: hidden;
            border-radius: 18px;
            margin: 24px -8px 40px;
            padding: 0 8px 28px;
        }
        .news-track {
            display: flex;
            gap: 18px;
            transition: transform 0.6s ease;
        }
        .news-slide {
            flex: 0 0 calc((100% - 54px) / 4);
            min-width: 240px;
        }
        .news-card {
            background: var(--card);
            border-radius: 18px;
            box-shadow:
                0 8px 18px rgba(15, 23, 42, 0.10),
                0 18px 32px rgba(15, 23, 42, 0.08);
            overflow: hidden;
            display: flex;
            flex-direction: column;
            min-height: 320px;
        }
        .news-media {
            height: 160px;
            background-size: cover;
            background-position: center;
        }
        .news-media.is-empty {
            background: linear-gradient(135deg, #d9d0b7, #f5f1e5);
        }
        .news-body {
            padding: 20px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }
        .news-excerpt {
            color: #6b7280;
            font-size: 0.92rem;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: calc(1.55em * 5);
        }
        .news-thumbs {
            display: flex;
            gap: 6px;
            padding: 0 20px 18px;
            flex-wrap: wrap;
        }
        .news-thumbs img {
            width: 34px;
            height: 34px;
            border-radius: 10px;
            object-fit: cover;
        }
        .news-pill {
            display: inline-block;
            background: #eef6f0;
            color: #2b7b4f;
            border-radius: 999px;
            padding: 4px 10px;
            font-size: 0.75rem;
            font-weight: 600;
        }
        .news-title {
            font-weight: 700;
            font-size: 1.05rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: calc(1.35em * 2);
        }
        .news-meta {
            color: #7a847e;
            font-size: 0.85rem;
        }
        .news-actions {
            margin-top: auto;
        }
        .news-actions .btn {
            width: 100%;
        }
        .news-meta {
            min-height: 1.2em;
        }
        .news-link {
            color: #2b8d52;
            font-weight: 600;
            text-decoration: none;
        }
        @media (max-width: 991.98px) {
            .news-slide {
                flex: 0 0 calc((100% - 18px) / 2);
            }
        }
        @media (max-width: 575.98px) {
            .news-slide {
                flex: 0 0 85%;
            }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    <main class="container">
        <section class="page-hero text-center">
            <h1 class="title">Artikel &amp; Berita</h1>
            <p class="subtitle mx-auto">
                Ikuti update terbaru seputar kegiatan, agenda, dan prestasi MI AL-HUDA.
            </p>
        </section>

        <section>
            <div class="news-slider" data-news-slider>
                <div class="news-track">
                    @forelse ($beritas as $berita)
                        @php
                            $gallery = collect($berita->images ?? [])->filter()->values();
                            $imageUrl = $berita->image ? \Illuminate\Support\Facades\Storage::url($berita->image) : ($gallery->first() ? \Illuminate\Support\Facades\Storage::url($gallery->first()) : null);
                            $categoryLabel = match ($berita->category) {
                                'utama' => 'Berita Utama',
                                'sekolah' => 'Informasi Sekolah',
                                'agenda' => 'Agenda Kegiatan',
                                'prestasi' => 'Prestasi Siswa',
                                default => 'Berita',
                            };
                        @endphp
                        <div class="news-slide">
                            <article class="news-card">
                                <div class="news-media {{ $imageUrl ? '' : 'is-empty' }}"
                                     style="{{ $imageUrl ? "background-image: url('{$imageUrl}');" : '' }}">
                                </div>
                                <div class="news-body">
                                    <span class="news-pill">{{ $categoryLabel }}</span>
                                    <div class="news-title">{{ $berita->title }}</div>
                                    <div class="news-meta">
                                        {{ $berita->published_at ? $berita->published_at->format('d M Y') : 'Tanpa tanggal' }}
                                    </div>
                                    <p class="news-excerpt mb-0">
                                        {{ \Illuminate\Support\Str::limit(strip_tags($berita->excerpt ?: $berita->content), 160) }}
                                    </p>
                                    <div class="news-actions">
                                        <a class="btn btn-sm btn-outline-success" href="{{ route('berita.detail', $berita->slug) }}">Selengkapnya</a>
                                    </div>
                                </div>
                            </article>
                        </div>
                    @empty
                        <div class="news-card">
                            <div class="news-body text-center">
                                <h3>Belum ada berita terbaru</h3>
                                <p class="text-muted mb-0">Silakan kembali lagi untuk update kegiatan sekolah.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const slider = document.querySelector('[data-news-slider]');
            if (!slider) return;
            const track = slider.querySelector('.news-track');
            const slides = Array.from(track.children);
            if (slides.length <= 4) return;
            let index = 0;
            const step = () => {
                const visible = window.innerWidth < 576 ? 1 : window.innerWidth < 992 ? 2 : 4;
                const maxIndex = Math.max(0, slides.length - visible);
                index = index >= maxIndex ? 0 : index + 1;
                const slideWidth = slides[0].getBoundingClientRect().width;
                const gap = parseFloat(getComputedStyle(track).columnGap || getComputedStyle(track).gap || 0);
                const offset = index * (slideWidth + gap);
                track.style.transform = `translateX(-${offset}px)`;
            };
            setInterval(step, 3500);
            window.addEventListener('resize', () => {
                track.style.transform = 'translateX(0)';
                index = 0;
            });
        })();
    </script>
    @include('partials.footer')

</body>
</html>



