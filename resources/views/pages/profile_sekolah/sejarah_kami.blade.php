<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Fraunces:wght@600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Sejarah Kami - MI AL-HUDA CITATAH</title>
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

        .hero-card {
            border-radius: 26px;
            padding: 32px 36px;
            color: #f8fff9;
            background: linear-gradient(120deg, rgba(16, 58, 34, 0.9), rgba(32, 97, 52, 0.82)),
                url('{{ isset($sejarah?->image) ? asset('storage/' . $sejarah->image) : asset('img/miAL-HUDA.png') }}') center/cover no-repeat;
            box-shadow: var(--shadow-soft);
        }

        .content-wrap {
            background: #ffffff;
            border-radius: 20px;
            padding: 28px;
            box-shadow: var(--shadow-soft);
        }

        .gallery {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 14px;
        }

        .gallery img {
            width: 100%;
            height: 160px;
            object-fit: cover;
            border-radius: 14px;
        }

        .content-wrap .rich-content h2,
        .content-wrap .rich-content h3 {
            margin-top: 1.5rem;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    @php
        $title = $sejarah?->title ?: 'Sejarah MI AL-HUDA';
        $content = $sejarah?->content ?: 'Konten sejarah belum tersedia. Silakan isi dari admin Sejarah Singkat.';
        $images = collect($sejarah?->images ?? [])->filter()->values();
        $cover = $sejarah?->image ? asset('storage/' . $sejarah->image) : asset('img/miAL-HUDA.png');
    @endphp

    <section class="hero">
        <div class="container">
            <div class="hero-card">
                <span class="section-label">Sejarah Kami</span>
                <h1 class="mt-3 mb-2">{{ $title }}</h1>
            </div>
        </div>
    </section>

    <section class="py-4">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-5">
                    <div class="content-wrap">
                        <h3 class="mb-3">Dokumentasi Sejarah</h3>
                        <div class="gallery">
                            <img src="{{ $cover }}" alt="Sejarah MI AL-HUDA">
                            @forelse ($images as $img)
                                <img src="{{ asset('storage/' . $img) }}" alt="Dokumentasi sekolah">
                            @empty
                                <img src="{{ asset('img/miAL-HUDA.png') }}" alt="Dokumentasi sekolah">
                            @endforelse
                        </div>
                    </div>
                </div>
                <div class="col-lg-7">
                    <div class="content-wrap">
                        <h3 class="mb-3">Cerita Lengkap</h3>
                        <div class="rich-content">
                            {!! $content !!}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/js/all.min.js"></script>
    @include('partials.footer')

</body>
</html>






