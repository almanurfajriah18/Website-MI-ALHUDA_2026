<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Profil Sekolah - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --green-900: #103a22;
            --green-800: #14532d;
            --green-700: #1c6b39;
            --green-600: #2b8a4a;
            --green-500: #38b05b;
            --green-200: #dff4e6;
            --mint-50: #f2fbf5;
            --shadow-soft: 0 18px 40px rgba(16, 58, 34, 0.12);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: #1f2933;
        }

        h1, h2, h3, h4 {
            font-family: 'Fraunces', serif;
            letter-spacing: -0.02em;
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
            padding: 50px 0 30px;
            margin-top: 5px;
        }

        .hero-card {
            border-radius: 26px;
            padding: 42px 48px;
            color: #f8fff9;
            background: linear-gradient(120deg, rgba(16, 58, 34, 0.9), rgba(32, 97, 52, 0.82)),
                url('{{ isset($sejarah?->image) ? asset('storage/' . $sejarah->image) : asset('img/miAL-HUDA.png') }}') center/cover no-repeat;
            box-shadow: var(--shadow-soft);
            position: relative;
            overflow: hidden;
        }

        .hero-card::after {
            content: '';
            position: absolute;
            inset: auto -40% -60% auto;
            width: 360px;
            height: 360px;
            background: radial-gradient(circle, rgba(56, 176, 91, 0.6), transparent 70%);
            filter: blur(10px);
        }

        .hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 32px;
            position: relative;
            z-index: 1;
        }

        .hero-title {
            font-size: clamp(2.2rem, 4vw, 3.4rem);
            line-height: 1.1;
            margin-top: 16px;
        }

        .hero-title span {
            color: #7ff2a6;
        }

        .hero-text {
            font-size: 1.05rem;
            color: rgba(248, 255, 249, 0.88);
            max-width: 520px;
        }

        .hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 24px;
        }

        .btn-pill {
            border-radius: 999px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-primary-green {
            background: #63d96b;
            color: #0c2c19;
        }

        .btn-ghost {
            background: rgba(255, 255, 255, 0.18);
            color: #f5fff8;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .section {
            padding: 44px 0;
        }

        .sejarah-wrap {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 36px;
            align-items: stretch;
        }

        .photo-slider {
            position: relative;
            background: linear-gradient(135deg, #e4f7ea, #f6fff9);
            border-radius: 18px;
            box-shadow: var(--shadow-soft);
            overflow: hidden;
            height: 320px;
        }

        .photo-slider .slides {
            display: flex;
            width: 100%;
            gap: 0;
            align-items: stretch;
            transition: transform 0.6s ease;
        }

        .photo-slider .slide {
            flex: 0 0 100%;
            width: 100%;
            display: flex;
            position: relative;
            overflow: hidden;
        }
        .photo-slider .slides,
        .photo-slider .slide {
            height: 100%;
        }

        .photo-slider img {
            position: absolute;
            inset: 0;
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
            border-radius: 0;
        }

        .photo-slider .nav-btn {
            position: absolute;
            top: 50%;
            transform: translateY(-50%);
            width: 36px;
            height: 36px;
            border-radius: 50%;
            border: none;
            background: rgba(255, 255, 255, 0.85);
            color: var(--green-700);
            display: grid;
            place-items: center;
            box-shadow: 0 8px 18px rgba(16, 58, 34, 0.2);
        }

        .photo-slider .nav-prev {
            left: 12px;
        }

        .photo-slider .nav-next {
            right: 12px;
        }

        .photo-slider .dots {
            position: absolute;
            bottom: 12px;
            left: 50%;
            transform: translateX(-50%);
            display: flex;
            gap: 6px;
        }

        .photo-slider .dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.5);
        }

        .photo-slider .dot.active {
            background: #ffffff;
            width: 18px;
        }

        .sejarah-card {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: 0 16px 40px rgba(16, 58, 34, 0.12);
            height: 100%;
            min-height: 320px;
        }

        .sejarah-card h2 {
            font-size: 1.9rem;
        }

        .stat-row {
            display: flex;
            gap: 24px;
            margin-top: 18px;
        }

        .stat-item h3 {
            color: var(--green-600);
            font-weight: 700;
        }

        .visi-section {
            background: var(--mint-50);
        }

        .visi-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            margin-top: 28px;
        }

        .visi-card {
            background: #ffffff;
            border-radius: 18px;
            padding: 22px;
            box-shadow: 0 10px 25px rgba(16, 58, 34, 0.1);
            position: relative;
        }

        .misi-list {
            list-style: none;
            padding: 0;
            margin: 12px 0 0;
            display: grid;
            gap: 10px;
        }

        .misi-list li {
            display: flex;
            gap: 10px;
            align-items: flex-start;
            font-size: 0.95rem;
        }

        .misi-dot {
            width: 20px;
            height: 20px;
            border-radius: 50%;
            background: rgba(56, 176, 91, 0.18);
            color: var(--green-700);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
            flex-shrink: 0;
        }

        .facility-grid {
            margin-top: 22px;
        }

        .facility-slider {
            overflow: hidden;
            border-radius: 18px;
            margin: 16px -8px 18px;
            padding: 0 8px 18px;
        }

        .facility-track {
            display: flex;
            gap: 18px;
            transition: transform 0.6s ease;
        }

        .facility-slide {
            flex: 0 0 calc((100% - 54px) / 4);
            min-width: 240px;
        }

        .facility-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            box-shadow:
                0 8px 18px rgba(15, 23, 42, 0.10),
                0 18px 32px rgba(15, 23, 42, 0.08);
            display: flex;
            flex-direction: column;
            min-height: 320px;
            height: 100%;
        }

        .facility-card img {
            width: 100%;
            height: 160px;
            object-fit: cover;
        }

        .facility-card .content {
            padding: 16px;
            display: flex;
            flex-direction: column;
            gap: 10px;
            flex: 1;
        }

        .facility-card .title {
            font-weight: 700;
            font-size: 1.02rem;
            line-height: 1.35;
            display: -webkit-box;
            -webkit-line-clamp: 2;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: calc(1.35em * 2);
        }

        .facility-card .excerpt {
            color: #6b7280;
            font-size: 0.92rem;
            line-height: 1.55;
            display: -webkit-box;
            -webkit-line-clamp: 5;
            -webkit-box-orient: vertical;
            overflow: hidden;
            min-height: calc(1.55em * 5);
        }

        .facility-card .actions {
            margin-top: auto;
        }

        .facility-card .actions .btn {
            width: 100%;
        }

        .facility-card .thumbs {
            display: flex;
            gap: 6px;
            flex-wrap: wrap;
            margin-top: 10px;
        }

        .facility-card .thumbs img {
            width: 32px;
            height: 32px;
            border-radius: 10px;
            object-fit: cover;
        }


        .fade-up {
            opacity: 0;
            transform: translateY(16px);
            animation: fadeUp 0.7s ease forwards;
        }

        @media (max-width: 991.98px) {
            .facility-slide {
                flex: 0 0 calc((100% - 18px) / 2);
            }
        }

        @media (max-width: 575.98px) {
            .facility-slide {
                flex: 0 0 85%;
            }
        }

        @keyframes fadeUp {
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        .footer-tight .footer-green {
            margin-top: 5px;
        }
    </style>
</head>
<body class="footer-tight">
    @include('partials.navbar')

    @php
        $heroTitle = 'MI AL-HUDA Citatah';
        $heroText = 'Madrasah yang berkomitmen mencetak generasi cerdas, berakhlak mulia, dan berdaya saing melalui pendidikan yang berkualitas dan berlandaskan nilai Islami.';
        $gallery = collect($sejarah?->images ?? [])->filter()->values();
        $previewImage = $sejarah?->image ? asset('storage/' . $sejarah->image) : asset('img/miAL-HUDA.png');
        $thumbImage = $gallery->first() ? asset('storage/' . $gallery->first()) : $previewImage;
        $rawMisi = $visiMisi?->misi ?? '';
        $misiItems = collect(preg_split('/\r\n|\r|\n/', $rawMisi))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();
    @endphp

    <section class="hero">
        <div class="container">
            <div class="hero-card fade-up">
                <div class="hero-grid">
                    <div>
                        <h1 class="hero-title">{{ $heroTitle }}</h1>
                        <p class="hero-text">{{ $heroText }}</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="sejarah" class="section">
        <div class="container">
            <div class="sejarah-wrap fade-up">
                <div class="photo-slider" data-slider>
                    <div class="slides">
                        <div class="slide">
                            <img src="{{ $previewImage }}" alt="Sejarah MI AL-HUDA">
                        </div>
                        @foreach ($gallery as $image)
                            <div class="slide">
                                <img src="{{ asset('storage/' . $image) }}" alt="Dokumentasi sekolah">
                            </div>
                        @endforeach
                    </div>
                    <button class="nav-btn nav-prev" type="button" data-prev>
                        <i class="fas fa-chevron-left"></i>
                    </button>
                    <button class="nav-btn nav-next" type="button" data-next>
                        <i class="fas fa-chevron-right"></i>
                    </button>
                    <div class="dots" data-dots></div>
                </div>
                <div class="sejarah-card">
                    <span class="section-label">Sejarah Kami</span>
                    <h2 class="mt-3">Perjalanan Panjang Mengabdi Untuk Negeri</h2>
                    <p class="mt-3">
                        {{ $heroText }}
                    </p>
                    <div class="mt-4">
                        <a href="{{ route('profile-sekolah.sejarah-kami') }}"
                           class="text-decoration-none fw-semibold"
                           style="color: var(--green-600);">
                            Lihat Sejarah Lengkap →
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="visi-misi" class="section visi-section">
        <div class="container">
            <div class="text-center fade-up">
                <span class="section-label">Arah &amp; Tujuan</span>
                <h2 class="mt-3">Visi &amp; Misi Sekolah</h2>
                <p class="text-muted">
                    Landasan kami dalam mendidik dan membimbing siswa menuju masa depan yang gemilang.
                </p>
            </div>
            <div class="visi-grid">
                <div class="visi-card">
                    <h4>Visi Kami</h4>
                    <p class="mt-3 mb-0">
                        {{ $visiMisi?->visi ?? 'Visi sekolah belum diisi.' }}
                    </p>
                </div>
                <div class="visi-card">
                    <h4>Misi Kami</h4>
                    @if ($misiItems->isEmpty())
                        <p class="mt-3 mb-0">Misi sekolah belum diisi.</p>
                    @else
                        <ul class="misi-list">
                            @foreach ($misiItems as $index => $item)
                                <li>
                                    <span class="misi-dot">{{ $index + 1 }}</span>
                                    <span>{{ $item }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <section id="sarana" class="section">
        <div class="container">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <span class="section-label">Fasilitas</span>
                    <h2 class="mt-2">Sarana &amp; Prasarana</h2>
                    <p class="text-muted mb-0">Dukungan fasilitas lengkap untuk kenyamanan dan efektivitas pembelajaran siswa.</p>
                </div>
            </div>
            <div class="facility-grid">
                <div class="facility-slider" data-facility-slider>
                    <div class="facility-track">
                @forelse ($saranaPrasarana as $item)
                    <div class="facility-slide">
                        <div class="facility-card fade-up">
                            <img src="{{ $item->image ? asset('storage/' . $item->image) : asset('img/miAL-HUDA.png') }}" alt="{{ $item->name }}">
                            <div class="content">
                                <div class="title">{{ $item->name }}</div>
                                <p class="excerpt mb-0">
                                    {{ \Illuminate\Support\Str::limit(strip_tags($item->short_description ?: $item->description), 160) }}
                                </p>
                                <div class="actions">
                                    <a class="btn btn-sm btn-outline-success" href="{{ route('profile-sekolah.sarana-detail', $item) }}">
                                        Lihat Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="facility-card">
                        <div class="content">
                            <h5 class="mb-2">Belum ada data sarana</h5>
                            <p class="text-muted mb-0">Silakan isi dari admin Sarana &amp; Prasarana.</p>
                        </div>
                    </div>
                @endforelse
                    </div>
                </div>
            </div>
        </div>
    </section>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    <script>
        document.querySelectorAll('[data-slider]').forEach((slider) => {
            const track = slider.querySelector('.slides');
            const slides = Array.from(slider.querySelectorAll('.slide'));
            const dotsWrap = slider.querySelector('[data-dots]');
            const prev = slider.querySelector('[data-prev]');
            const next = slider.querySelector('[data-next]');
            let index = 0;

            if (slides.length <= 1) {
                if (prev) prev.style.display = 'none';
                if (next) next.style.display = 'none';
            }

            const dots = slides.map((_, i) => {
                const dot = document.createElement('span');
                dot.className = 'dot' + (i === 0 ? ' active' : '');
                dot.addEventListener('click', () => goTo(i));
                dotsWrap.appendChild(dot);
                return dot;
            });

            const goTo = (i) => {
                index = (i + slides.length) % slides.length;
                track.style.transform = `translateX(-${index * 100}%)`;
                dots.forEach((dot, idx) => {
                    dot.classList.toggle('active', idx === index);
                });
            };

            prev?.addEventListener('click', () => goTo(index - 1));
            next?.addEventListener('click', () => goTo(index + 1));

            setInterval(() => {
                if (slides.length > 1) {
                    goTo(index + 1);
                }
            }, 6000);
        });

        (function () {
            const slider = document.querySelector('[data-facility-slider]');
            if (!slider) return;
            const track = slider.querySelector('.facility-track');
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






