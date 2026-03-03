<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Detail Sarana Prasarana - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --green-900: #103a22;
            --green-700: #1c6b39;
            --green-600: #2b8a4a;
            --mint-50: #f2fbf5;
            --shadow-soft: 0 16px 36px rgba(16, 58, 34, 0.14);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: #1f2933;
        }

        h1, h2, h3 {
            font-family: 'Fraunces', serif;
        }

        .section-label {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(56, 176, 91, 0.18);
            color: var(--green-700);
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }

        .hero {
            padding: 40px 0 20px;
        }

        .hero-top {
            text-align: center;
            margin-bottom: 28px;
        }

        .hero-subtitle {
            letter-spacing: 0.18em;
            text-transform: uppercase;
            font-size: 12px;
            font-weight: 600;
            color: var(--green-700);
        }

        .hero-title {
            margin-top: 12px;
            position: relative;
            display: inline-block;
        }

        .hero-title::after {
            content: "";
            display: block;
            width: 46px;
            height: 3px;
            margin: 10px auto 0;
            border-radius: 999px;
            background: var(--green-600);
        }

        .content-wrap {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: var(--shadow-soft);
        }

        .gallery {
            overflow: hidden;
            border-radius: 18px;
            background: #ffffff;
            box-shadow: var(--shadow-soft);
            margin-bottom: 24px;
        }

        .gallery-track {
            display: flex;
            gap: 0;
            transition: transform 0.6s ease;
            scroll-snap-type: x mandatory;
        }

        .gallery-item {
            flex: 0 0 100%;
            scroll-snap-align: start;
        }

        .gallery-item img {
            width: 100%;
            height: 420px;
            object-fit: cover;
            border-radius: 0;
        }

        .detail-text {
            color: #455260;
            line-height: 1.8;
            font-size: 16px;
        }

        @media (max-width: 991.98px) {
            .hero-top {
                text-align: left;
            }

            .gallery-item img {
                height: 300px;
            }
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    @php
        $title = $saranaPrasarana?->name ?: 'Detail Sarana Prasarana';
        $content = $saranaPrasarana?->description ?: 'Deskripsi fasilitas belum tersedia.';
        $images = collect($saranaPrasarana?->images ?? [])->filter()->values();
        $cover = $saranaPrasarana?->image ? asset('storage/' . $saranaPrasarana->image) : asset('img/miAL-HUDA.png');
    @endphp

    <section class="hero">
        <div class="container">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <span class="section-label">Sarana Prasarana</span>
                <a class="btn btn-outline-success d-none d-lg-inline-flex" href="{{ route('profile-sekolah.sarana') }}">
                    Kembali
                </a>
            </div>
            <div class="hero-top">
                <div class="hero-subtitle">Fasilitas Sekolah</div>
                <h1 class="hero-title">{{ $title }}</h1>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="gallery" data-gallery>
                <div class="gallery-track">
                    <div class="gallery-item">
                        <img src="{{ $cover }}" alt="{{ $title }}">
                    </div>
                    @forelse ($images as $img)
                        <div class="gallery-item">
                            <img src="{{ asset('storage/' . $img) }}" alt="{{ $title }}">
                        </div>
                    @empty
                        <div class="gallery-item">
                            <img src="{{ asset('img/miAL-HUDA.png') }}" alt="{{ $title }}">
                        </div>
                    @endforelse
                </div>
            </div>
            <div class="content-wrap">
                <h3 class="mb-3">Deskripsi Lengkap</h3>
                <div class="detail-text">
                    {!! nl2br(e($content)) !!}
                </div>
            </div>
            <a class="btn btn-outline-success mt-3 d-lg-none" href="{{ route('profile-sekolah.sarana') }}">
                Kembali
            </a>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        (function () {
            const gallery = document.querySelector('[data-gallery]');
            if (!gallery) return;
            const track = gallery.querySelector('.gallery-track');
            const items = Array.from(track.children);
            if (items.length <= 1) return;
            let index = 0;
            setInterval(() => {
                index = (index + 1) % items.length;
                track.style.transform = `translateX(-${index * 100}%)`;
            }, 3500);
        })();
    </script>
    @include('partials.footer')

</body>
</html>






