{{-- resources/views/pages/beranda.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700&family=Poppins:wght@300;400;500;600;700&family=Sora:wght@300;400;600;700&display=swap" rel="stylesheet">
    <title>MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --bg: #f2efe9;
            --ink: #1f2a20;
            --muted: #55615a;
            --accent: #3dbb6d;
            --accent-strong: #2b8d52;
            --sand: #e3dbc8;
            --card: #ffffff;
            --shadow: 0 18px 40px rgba(26, 29, 27, 0.12);
            --radius: 20px;
        }
        body {
            font-family: "Sora", sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: var(--ink);
        }
        h1, h2, h3, .headline {
            font-family: "Fraunces", serif;
        }
        .hero {
            position: relative;
            min-height: 420px;
            border-radius: 28px;
            overflow: hidden;
            box-shadow: var(--shadow);
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
            margin-top: 28px;
        }
        .hero::before {
            content: "";
            position: absolute;
            inset: 0;
            background: linear-gradient(120deg, rgba(16, 24, 20, 0.82), rgba(16, 24, 20, 0.55));
        }
        .hero-content {
            position: relative;
            z-index: 2;
            padding: 70px 56px;
            color: #f7f7f3;
            max-width: 760px;
        }
        .hero-title {
            font-size: clamp(2rem, 4vw, 3.5rem);
            line-height: 1.18;
            margin-bottom: 24px;
        }
        .hero-text {
            font-size: 1.05rem;
            color: rgba(255, 255, 255, 0.85);
            margin-top: 6px;
        }
        .hero-cta {
            margin-top: 26px;
            display: flex;
            flex-wrap: wrap;
            gap: 14px;
        }
        .btn-ppdb {
            background: var(--accent);
            color: #062314;
            border-radius: 999px;
            padding: 12px 22px;
            font-weight: 600;
            box-shadow: 0 14px 24px rgba(61, 187, 109, 0.25);
        }
        .btn-ppdb:hover {
            background: var(--accent-strong);
            color: #f3fff8;
        }
        .btn-outline-lightish {
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #f7f7f3;
            border-radius: 999px;
            padding: 12px 22px;
        }
        .section {
            padding: 44px 0;
        }
        .section-title {
            font-size: clamp(1.6rem, 3vw, 2.4rem);
            margin-bottom: 10px;
        }
        .section-subtitle {
            color: var(--muted);
            max-width: 640px;
        }
        .welcome-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 32px;
            box-shadow: var(--shadow);
        }
        .sambutan-card {
            background: var(--card);
            border-radius: var(--radius);
            padding: 32px 36px;
            box-shadow: var(--shadow);
            font-family: "Poppins", sans-serif;
        }
        .sambutan-header {
            display: flex;
            align-items: center;
            gap: 16px;
            margin-bottom: 18px;
        }
        .sambutan-avatar {
            width: 84px;
            height: 84px;
            border-radius: 50%;
            border: 3px solid #7ed79a;
            overflow: hidden;
            background: #f2efe9;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .sambutan-avatar img {
            width: 100%;
            height: 100%;
            object-fit: cover;
            display: block;
        }
        .sambutan-name {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .sambutan-role {
            color: #3c8a57;
            font-weight: 600;
            font-size: 1.1rem;
        }
        .sambutan-quote {
            position: relative;
            color: #33443b;
        }
        .sambutan-quote::after {
            content: "“";
            position: absolute;
            top: -10px;
            right: 0;
            font-size: 3rem;
            color: rgba(61, 187, 109, 0.25);
        }
        .sambutan-body {
            color: #43554b;
            line-height: 1.7;
        }
        .sambutan-footer {
            margin-top: 18px;
        }
        .sambutan-link {
            color: var(--accent-strong);
            font-weight: 600;
            text-decoration: none;
        }
        .news-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
            gap: 22px;
        }
        .news-slider {
            overflow: hidden;
            border-radius: 18px;
            margin: 16px -8px 18px;
            padding: 0 8px 18px;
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
            min-height: 1.2em;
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
        .news-actions {
            margin-top: auto;
        }
        .news-actions .btn {
            width: 100%;
        }
        .news-link {
            color: var(--accent-strong);
            font-weight: 600;
            text-decoration: none;
        }
        .ppdb-cta {
            background: linear-gradient(120deg, #0f2f1b, #1f5a35);
            color: #e7f6ec;
            border-radius: 24px;
            padding: 40px;
            box-shadow: 0 20px 50px rgba(8, 28, 16, 0.25);
            position: relative;
            overflow: hidden;
        }
        .ppdb-cta::after {
            content: "";
            position: absolute;
            inset: auto -60px -80px auto;
            width: 220px;
            height: 220px;
            background: radial-gradient(circle, rgba(99, 217, 107, 0.4), transparent 70%);
        }
        .ppdb-cta-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 24px;
            align-items: center;
        }
        .ppdb-cta-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-size: clamp(2rem, 4vw, 2.8rem);
            line-height: 1.1;
            margin-bottom: 16px;
        }
        .ppdb-cta-title span {
            color: #63d96b;
            display: inline-block;
        }
        .ppdb-cta-text {
            color: rgba(231, 246, 236, 0.92);
            max-width: 520px;
        }
        .ppdb-cta-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }
        .ppdb-cta-btn {
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }
        .ppdb-cta-btn.primary {
            background: #63d96b;
            color: #0c2c19;
        }
        .ppdb-cta-btn.outline {
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #ffffff;
            background: transparent;
        }
        .ppdb-cta-card {
            position: relative;
            background: #ffffff;
            border-radius: 20px;
            padding: 10px;
            box-shadow: 0 16px 36px rgba(8, 28, 16, 0.25);
            transform: rotate(-1.5deg);
        }
        .ppdb-cta-card img {
            width: 100%;
            height: 260px;
            object-fit: cover;
            border-radius: 16px;
            display: block;
        }
        .ppdb-cta-badge {
            position: absolute;
            right: 14px;
            bottom: 14px;
            background: #ffffff;
            border-radius: 14px;
            padding: 10px 12px;
            box-shadow: 0 10px 20px rgba(8, 28, 16, 0.18);
            font-weight: 600;
            color: #1f5a35;
        }
        .ppdb-cta-badge span {
            display: block;
            font-size: 12px;
            color: #7a8a80;
            font-weight: 600;
        }
        @media (max-width: 768px) {
            .ppdb-cta-card img {
                height: 220px;
            }
        }
        .ppdb-pill {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 6px 14px;
            border-radius: 999px;
            background: rgba(99, 217, 107, 0.18);
            color: #b8f3c8;
            font-weight: 600;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.08em;
        }
        .ppdb-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(220px, 1fr));
            gap: 18px;
            margin-top: 20px;
        }
        .ppdb-card {
            background: rgba(255, 255, 255, 0.08);
            border-radius: 16px;
            padding: 18px;
            border: 1px solid rgba(255, 255, 255, 0.12);
        }
        .btn-ppdb-pill {
            border-radius: 999px;
            padding: 10px 20px;
            font-weight: 600;
            border: none;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            background: #63d96b;
            color: #0c2c19;
        }
        @media (max-width: 768px) {
            .hero-content {
                padding: 48px 28px;
            }
            .sambutan-card {
                grid-template-columns: 1fr;
            }
            .sambutan-avatar {
                width: 84px;
                height: 84px;
            }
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
        .footer-tight .footer-green {
            margin-top: 5px;
        }
        .ppdb-toast {
            position: fixed;
            right: 24px;
            top: 24px;
            z-index: 9999;
            background: #fef2f2;
            color: #b91c1c;
            border: 1px solid #fecaca;
            border-left: 6px solid #ef4444;
            border-radius: 12px;
            padding: 12px 14px;
            box-shadow: 0 10px 24px rgba(185, 28, 28, 0.18);
            font-weight: 600;
            font-size: 0.95rem;
            opacity: 0;
            transform: translateY(-8px);
            pointer-events: none;
            transition: opacity 0.2s ease, transform 0.2s ease;
            max-width: min(360px, 90vw);
        }
        .ppdb-toast.is-show {
            opacity: 1;
            transform: translateY(0);
            pointer-events: auto;
        }
    </style>
</head>
<body class="footer-tight">
    @include('partials.navbar')
    @php
        $googleFormLink = $ppdbSetting?->google_form_link;
        $onlineOpen = $ppdbSetting?->online_open ?? true;
        $onlineClosed = ! $onlineOpen;
    @endphp
    <div id="ppdb-toast" class="ppdb-toast" role="status" aria-live="polite"></div>

    <main class="container">
        <section class="hero" style="background-image: url('{{ asset('img/gedungsekolah.jpeg') }}');">
            <div class="hero-content">
                <h1 class="hero-title">Selamat Datang<br>di MI AL-HUDA Citatah</h1>
                <p class="hero-text">
                    Mencetak generasi Qurani yang berprestasi, berkarakter, dan mandiri dengan lingkungan belajar yang hangat.
                </p>
                <div class="hero-cta">
                    <a class="btn btn-ppdb" href="{{ route('ppdb') }}">Penerimaan Peserta Didik Baru</a>
                </div>
            </div>
        </section>

        <section class="section">
            <div class="text-center mb-5">
                <h2 class="section-title">Sambutan Kepala Sekolah</h2>
                <p class="section-subtitle mx-auto">
                    Pesan hangat kepala sekolah untuk seluruh keluarga besar MI AL-HUDA.
                </p>
            </div>
            <div class="sambutan-card">
                @php
                    $sambutanFoto = $sepatahKata?->foto
                        ? \Illuminate\Support\Facades\Storage::url($sepatahKata->foto)
                        : asset('img/logosaja.png');
                @endphp
                <div class="sambutan-header">
                    <div class="sambutan-avatar">
                        <img src="{{ $sambutanFoto }}" alt="{{ $sepatahKata->nama ?? 'Kepala Sekolah' }}">
                    </div>
                    <div>
                        <div class="sambutan-name">{{ $sepatahKata->nama ?? 'Kepala Sekolah' }}</div>
                        <div class="sambutan-role">{{ $sepatahKata->jabatan ?? 'Kepala Sekolah MI AL-HUDA' }}</div>
                    </div>
                </div>
                <div class="sambutan-body sambutan-quote">
                    {!! $sepatahKata?->isi ?: 'Sambutan kepala sekolah akan segera ditampilkan di sini.' !!}
                </div>
            </div>
        </section>

          <section class="section">
             <div class="ppdb-cta">
                 <div class="ppdb-cta-grid">
                     <div>
                         <h2 class="ppdb-cta-title">
                             <span>MI AL-HUDA</span><br>
                             Membangun Generasi<br>
                             Sejak Dini
                         </h2>
                         <p class="ppdb-cta-text">
                             Bergabunglah bersama kami dalam pendidikan Islami yang berkualitas untuk
                             menumbuhkan generasi beriman, berilmu, dan berakhlak mulia, siap meraih prestasi
                             dan menghadapi masa depan.
                         </p>
                         <div class="ppdb-cta-actions">
                             @if ($googleFormLink && $onlineOpen)
                                 <a class="ppdb-cta-btn primary" href="{{ $googleFormLink }}" target="_blank" rel="noreferrer">Daftar Online</a>
                             @else
                                 <button
                                     class="ppdb-cta-btn primary"
                                     type="button"
                                     onclick="showPpdbNotice('{{ $onlineClosed ? ($ppdbSetting?->closing_title_online ?: 'Pendaftaran Online Ditutup') : 'Pendaftaran online tidak tersedia' }}')"
                                 >
                                     Daftar Online
                                 </button>
                             @endif
                             <a class="ppdb-cta-btn outline" href="{{ route('profile-sekolah.index') }}">Lihat Profile Sekolah</a>
                         </div>
                     </div>
                     <div class="ppdb-cta-card">
                         <img src="{{ asset('img/gedungsekolah.jpeg') }}" alt="Gedung MI AL-HUDA">
                         <div class="ppdb-cta-badge">
                             <span>Terakreditasi</span>
                             Grade A (Unggul)
                         </div>
                     </div>
                 </div>
             </div>
          </section>

        <section class="section">
            <div class="text-center mb-5">
                <h2 class="section-title">Artikel & Berita</h2>
                <p class="section-subtitle mx-auto">
                    Ikuti update terbaru seputar kegiatan dan informasi sekolah.
                </p>
            </div>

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
                            <article class="news-card fade-up">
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
                            <div class="news-body">
                                <h3 class="headline">Belum ada berita terbaru</h3>
                                <p class="section-subtitle">Silakan kembali lagi untuk update kegiatan sekolah.</p>
                            </div>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>

    @include('partials.footer')

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        let ppdbToastTimer;
        function showPpdbNotice(message) {
            const toast = document.getElementById('ppdb-toast');
            if (!toast) return;
            toast.textContent = message;
            toast.classList.add('is-show');
            clearTimeout(ppdbToastTimer);
            ppdbToastTimer = setTimeout(() => {
                toast.classList.remove('is-show');
            }, 2600);
        }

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
</body>
</html>
