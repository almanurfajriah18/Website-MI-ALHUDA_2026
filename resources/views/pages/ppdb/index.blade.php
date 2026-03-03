{{-- resources/views/pages/ppdb/index.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <title>PPDB MI AL-HUDA CITATAH</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:opsz,wght@6..72,500;6..72,700&family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --green: #63d96b;
            --green-strong: #52c963;
            --green-soft: rgba(99, 217, 107, 0.18);
            --ppdb-dark-1: #0f2f1b;
            --ppdb-dark-2: #1f5a35;
            --ppdb-pill-text: #b8f3c8;
            --ink: #10251a;
            --muted: #6b7a70;
            --border: #e6f1ea;
            --shadow: 0 12px 30px rgba(16, 58, 34, 0.08);
        }
        body {
            font-family: "Poppins", sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: var(--ink);
        }
        .ppdb-section-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        .ppdb-section {
            padding: 24px 0;
        }
        .ppdb-hero {
            margin: 0 0 8px;
            border-radius: 32px;
            overflow: hidden;
            background:
                radial-gradient(circle at 75% 35%, rgba(99, 217, 107, 0.25), transparent 55%),
                linear-gradient(120deg, var(--ppdb-dark-1), var(--ppdb-dark-2));
            box-shadow: 0 20px 50px rgba(8, 28, 16, 0.25);
            color: #e7f6ec;
        }
        .ppdb-hero-content {
            padding: 56px 60px;
        }
        .ppdb-hero h1 {
            font-family: "Fraunces", serif;
            font-size: clamp(2.3rem, 4vw, 3.6rem);
            margin-bottom: 14px;
            line-height: 1.05;
        }
        .ppdb-hero p {
            color: #cfe9d7;
            margin-bottom: 0;
        }
        .ppdb-hero-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 36px;
            align-items: center;
        }
        .ppdb-badge {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            padding: 8px 14px;
            border-radius: 999px;
            background: var(--green-soft);
            color: var(--ppdb-pill-text);
            font-weight: 700;
            font-size: 12px;
            letter-spacing: 0.08em;
            text-transform: uppercase;
        }
        .ppdb-badge-dot {
            width: 8px;
            height: 8px;
            border-radius: 999px;
            background: var(--green);
        }
        .ppdb-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
        }
        .ppdb-hero-card {
            position: relative;
            border-radius: 22px;
            background: #ffffff;
            padding: 12px;
            box-shadow: 0 16px 38px rgba(16, 58, 34, 0.18);
            transform: rotate(-1.5deg);
        }
        .ppdb-hero-image {
            width: 100%;
            height: 320px;
            object-fit: cover;
            border-radius: 18px;
            display: block;
        }
        .ppdb-hero-tag {
            position: absolute;
            bottom: 16px;
            right: 16px;
            background: #ffffff;
            border-radius: 16px;
            padding: 10px 14px;
            box-shadow: 0 10px 24px rgba(16, 58, 34, 0.15);
            display: inline-flex;
            align-items: center;
            gap: 10px;
            font-weight: 600;
            color: #1c6b39;
        }
        .ppdb-hero-tag span {
            font-size: 12px;
            color: #7a8a80;
            display: block;
        }
        @media (max-width: 768px) {
            .ppdb-hero-content {
                padding: 40px 24px;
            }
            .ppdb-hero-image {
                height: 240px;
            }
        }
        .ppdb-card {
            background: #fff;
            border-radius: 26px;
            box-shadow: var(--shadow);
            padding: 22px;
            border: 1px solid var(--border);
        }
        .ppdb-step {
            display: inline-flex;
            align-items: center;
            gap: 12px;
            font-weight: 700;
            margin-bottom: 16px;
        }
        .ppdb-step .num {
            width: 42px;
            height: 42px;
            border-radius: 50%;
            background: var(--green-soft);
            color: var(--green);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
        }
        .ppdb-muted {
            color: var(--muted);
        }
        .ppdb-brochure {
            width: 100%;
            border-radius: 20px;
            border: 1px solid var(--border);
            object-fit: contain;
            height: auto;
            max-height: 760px;
            background: #fff;
        }
        .ppdb-wave {
            border: 1px solid var(--border);
            border-radius: 24px;
            padding: 20px;
            background: #fff;
            box-shadow: 0 10px 24px rgba(16, 58, 34, 0.05);
        }
        .ppdb-wave.inactive {
            opacity: 0.55;
        }
        .ppdb-btn {
            background: var(--green);
            color: #0f2a19;
            font-weight: 700;
            border-radius: 999px;
            border: none;
            padding: 10px 18px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .ppdb-btn-disabled {
            opacity: 1;
            cursor: not-allowed;
        }
        .ppdb-btn-outline {
            border: 1px solid rgba(255, 255, 255, 0.6);
            color: #ffffff;
            border-radius: 999px;
            padding: 10px 18px;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }
        .ppdb-list {
            padding-left: 18px;
            margin: 0;
        }
        .ppdb-list li {
            margin-bottom: 6px;
        }
        .ppdb-block {
            margin-top: 18px;
            padding-top: 14px;
            border-top: 1px dashed var(--border);
        }
        .ppdb-closed {
            border: 1px solid #f0d6d6;
            background: #fff7f7;
            border-radius: 26px;
            padding: 24px;
        }
        .ppdb-closed h4 {
            color: #c2413b;
            font-weight: 700;
        }
        .ppdb-note {
            border: 1px solid var(--border);
            background: #f8faf7;
            border-radius: 14px;
            padding: 10px 12px;
            color: #536258;
            font-size: 0.92rem;
        }
        .ppdb-note.closed {
            border-color: #f0d6d6;
            background: #fff7f7;
            color: #8b3b34;
        }
        .ppdb-paths {
            padding-top: 8px;
        }
        .ppdb-paths-head {
            text-align: center;
            max-width: 720px;
            margin: 0 auto 16px;
        }
        .ppdb-paths-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 20px;
        }
        .ppdb-path-card {
            background: #ffffff;
            border-radius: 22px;
            padding: 24px;
            box-shadow: var(--shadow);
            border: 1px solid var(--border);
            position: relative;
            overflow: hidden;
        }
        .ppdb-path-card::after {
            content: "";
            position: absolute;
            top: -40px;
            right: -40px;
            width: 120px;
            height: 120px;
            border-radius: 50%;
            background: rgba(99, 217, 107, 0.12);
        }
        .ppdb-path-icon {
            width: 48px;
            height: 48px;
            border-radius: 14px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            background: rgba(99, 217, 107, 0.18);
            color: #1f5a35;
            font-weight: 700;
            margin-bottom: 14px;
        }
        .ppdb-path-title {
            font-weight: 700;
            margin-bottom: 8px;
            font-size: 18px;
        }
        .ppdb-path-text {
            color: var(--muted);
            margin-bottom: 16px;
        }
        .ppdb-path-list {
            list-style: none;
            padding: 0;
            margin: 0 0 18px;
            display: grid;
            gap: 8px;
        }
        .ppdb-path-list li {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 14px;
            color: #34423b;
        }
        .ppdb-path-dot {
            width: 18px;
            height: 18px;
            border-radius: 50%;
            background: #63d96b;
            color: #0c2c19;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 12px;
            font-weight: 700;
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
<body>
    @include('partials.navbar')
    <div id="ppdb-toast" class="ppdb-toast" role="status" aria-live="polite"></div>

    @php
        $brochureUrl = $ppdbSetting?->brochure
            ? \Illuminate\Support\Facades\Storage::url($ppdbSetting->brochure)
            : null;
        $requirementsOnlineRaw = $ppdbSetting->requirements_online ?? null;
        $requirementsOfflineRaw = $ppdbSetting->requirements_offline ?? null;
        $stepsOnlineRaw = $ppdbSetting->steps_online ?? null;
        $stepsOfflineRaw = $ppdbSetting->steps_offline ?? null;
        $googleFormLink = $ppdbSetting?->google_form_link;

        $requirements = collect(preg_split('/\r\n|\r|\n/', (string) ($ppdbSetting->requirements ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();
        $steps = collect(preg_split('/\r\n|\r|\n/', (string) ($ppdbSetting->steps ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();

        $requirementsOnline = collect(preg_split('/\r\n|\r|\n/', (string) ($requirementsOnlineRaw ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();
        $requirementsOffline = collect(preg_split('/\r\n|\r|\n/', (string) ($requirementsOfflineRaw ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();
        $stepsOnline = collect(preg_split('/\r\n|\r|\n/', (string) ($stepsOnlineRaw ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();
        $stepsOffline = collect(preg_split('/\r\n|\r|\n/', (string) ($stepsOfflineRaw ?? '')))
            ->map(fn ($item) => trim($item))
            ->filter()
            ->values();

        $onlineOpen = $ppdbSetting?->online_open ?? true;
        $offlineOpen = $ppdbSetting?->offline_open ?? true;
        $onlineClosed = ! $onlineOpen;
        $offlineClosed = ! $offlineOpen;
        $legacyClosed = (bool) ($ppdbSetting?->closing_active);
        $showGlobalClosed = $legacyClosed || ($onlineClosed && $offlineClosed);
        $globalTitle = $ppdbSetting?->closing_title_both
            ?: ($ppdbSetting?->closing_title ?: 'Pendaftaran PPDB Ditutup');
        $globalMessage = $ppdbSetting?->closing_message_both
            ?: ($ppdbSetting?->closing_message ?: 'Mohon maaf, pendaftaran PPDB sementara ditutup.');
    @endphp

    <section class="ppdb-section">
        <div class="container">
            <div class="ppdb-hero">
                <div class="ppdb-hero-content">
                    <div class="ppdb-hero-grid">
                        <div>
                            <h1 class="mt-3">
                                <span style="color:#61dd74;">MI AL-HUDA</span>
                                Membangun Generasi
                                Sejak Dini
                            </h1>
                            <p>
                                Bergabunglah bersama kami dalam pendidikan Islami yang berkualitas untuk 
                                menumbuhkan generasi beriman, berilmu, dan berakhlak mulia, 
                                siap meraih prestasi dan menghadapi masa depan.
                            </p>
                            <div class="ppdb-hero-actions">
                                @if (! $legacyClosed && $onlineOpen && $googleFormLink)
                                    <a class="ppdb-btn" href="{{ $googleFormLink }}" target="_blank" rel="noreferrer">
                                        Daftar Online
                                    </a>
                                @elseif (! $legacyClosed)
                                    <button
                                        class="ppdb-btn ppdb-btn-disabled"
                                        type="button"
                                        onclick="showPpdbNotice('{{ $onlineClosed ? ($ppdbSetting?->closing_title_online ?: 'Pendaftaran Online Ditutup') : 'Pendaftaran online tidak tersedia' }}')"
                                    >
                                        Daftar Online
                                    </button>
                                @endif
                                <a class="ppdb-btn-outline" href="{{ route('profile-sekolah.index') }}">
                                    Lihat Profile Sekolah
                                </a>
                            </div>
                        </div>
                        <div class="ppdb-hero-card">
                            <img class="ppdb-hero-image" src="{{ asset('img/gedungsekolah.jpeg') }}" alt="MI AL-HUDA Citatah">
                            <div class="ppdb-hero-tag">
                                <div>
                                    <span>Terakreditasi</span>
                                    Grade A (Unggul)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @if ($showGlobalClosed)
        <section class="ppdb-section">
            <div class="container">
                <div class="ppdb-closed">
                    <h4>{{ $globalTitle }}</h4>
                    <p class="ppdb-muted mb-0">{{ $globalMessage }}</p>
                </div>
            </div>
        </section>
    @endif

    @if (! $showGlobalClosed)
    <section class="ppdb-section" id="brosur">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="mb-2 ppdb-section-title">Brosur MI AL-HUDA CITATAH</h2>
                <p class="ppdb-muted mb-0">Unduh brosur resmi untuk informasi lengkap PPDB.</p>
            </div>
            <div class="ppdb-card">
                @if ($brochureUrl)
                    <img class="ppdb-brochure" src="{{ $brochureUrl }}" alt="Brosur MI AL-HUDA CITATAH">
                    <a class="ppdb-btn mt-3" href="{{ $brochureUrl }}" download>
                        Download Brosur
                    </a>
                @else
                    <div class="ppdb-muted">Belum ada brosur yang diunggah.</div>
                @endif
            </div>
        </div>
    </section>

    <section class="ppdb-section">
        <div class="container">
            <div class="text-center mb-4">
                <h2 class="mb-2 ppdb-section-title">Persyaratan & Alur Pendaftaran</h2>
                <p class="ppdb-muted mb-0">Panduan dokumen dan langkah pendaftaran online maupun offline.</p>
            </div>
            <div class="row g-4">
                <div class="col-lg-6">
                    <div class="ppdb-card h-100">
                        <h5 class="fw-bold">Pendaftaran Online</h5>
                        @if ($onlineClosed)
                            <div class="ppdb-note closed mb-3">
                                <strong>{{ $ppdbSetting?->closing_title_online ?: 'Pendaftaran Online Ditutup' }}</strong><br>
                                {{ $ppdbSetting?->closing_message_online ?: 'Mohon maaf, pendaftaran online sementara ditutup.' }}
                            </div>
                        @endif
                        @if (! $onlineClosed)
                            <div class="ppdb-muted fw-semibold mb-2">Daftar Dokumen Wajib</div>
                            @php
                                $onlineRequirements = $requirementsOnline->isNotEmpty() ? $requirementsOnline : $requirements;
                                $onlineSteps = $stepsOnline->isNotEmpty() ? $stepsOnline : $steps;
                            @endphp
                            @if ($onlineRequirements->isNotEmpty())
                                <ol class="ppdb-list mt-2">
                                    @foreach ($onlineRequirements as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="ppdb-muted mt-2 mb-3">Belum ada daftar persyaratan online.</p>
                            @endif
                            <div class="ppdb-block">
                                <div class="ppdb-muted fw-semibold mb-2">Langkah Pendaftaran</div>
                            @if ($onlineSteps->isNotEmpty())
                                <ol class="ppdb-list mt-2">
                                    @foreach ($onlineSteps as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="ppdb-muted mt-2 mb-0">Belum ada langkah pendaftaran online.</p>
                            @endif
                            </div>
                        @endif
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="ppdb-card h-100">
                        <h5 class="fw-bold">Pendaftaran Offline</h5>
                        @if ($offlineClosed)
                            <div class="ppdb-note closed mb-3">
                                <strong>{{ $ppdbSetting?->closing_title_offline ?: 'Pendaftaran Offline Ditutup' }}</strong><br>
                                {{ $ppdbSetting?->closing_message_offline ?: 'Mohon maaf, pendaftaran offline sementara ditutup.' }}
                            </div>
                        @endif
                        @if (! $offlineClosed)
                            <div class="ppdb-muted fw-semibold mb-2">Daftar Dokumen Wajib</div>
                            @if ($requirementsOffline->isNotEmpty())
                                <ol class="ppdb-list mt-2">
                                    @foreach ($requirementsOffline as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="ppdb-muted mt-2 mb-3">Belum ada daftar persyaratan offline.</p>
                            @endif
                            <div class="ppdb-block">
                                <div class="ppdb-muted fw-semibold mb-2">Langkah Pendaftaran</div>
                            @if ($stepsOffline->isNotEmpty())
                                <ol class="ppdb-list mt-2">
                                    @foreach ($stepsOffline as $item)
                                        <li>{{ $item }}</li>
                                    @endforeach
                                </ol>
                            @else
                                <p class="ppdb-muted mt-2 mb-0">Belum ada langkah pendaftaran offline.</p>
                            @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </section>

     <section class="ppdb-section ppdb-paths" id="ppdb-jalur">
          <div class="container">
            <div class="ppdb-paths-head">
                <h2 class="mb-2 ppdb-section-title">Pilih Jalur Pendaftaran</h2>
                <p class="ppdb-muted mb-0">
                    Kami menyediakan beberapa pilihan pendaftaran yang dapat disesuaikan dengan kenyamanan Bapak/Ibu Orang Tua/Wali.
                </p>
            </div>
            <div class="ppdb-paths-grid">
                <div class="ppdb-path-card">
                    <div class="ppdb-path-title">Pendaftaran Online</div>
                    <p class="ppdb-path-text">
                        Pendaftaran dapat dilakukan dari rumah dengan mudah melalui sistem online yang telah disediakan.
                    </p>
                    <ul class="ppdb-path-list">
                        <li><span class="ppdb-path-dot">✓</span> Dapat diakses kapan saja melalui smartphone</li>
                        <li><span class="ppdb-path-dot">✓</span> Pembayaran biaya pendaftaran melalui transfer</li>
                    </ul>
                    @if ($googleFormLink && $onlineOpen)
                        <a class="ppdb-btn w-100 justify-content-center" href="{{ $googleFormLink }}" target="_blank" rel="noreferrer">
                            Mulai Daftar Online
                        </a>
                    @else
                        <button
                            class="ppdb-btn ppdb-btn-disabled w-100 justify-content-center"
                            type="button"
                            onclick="showPpdbNotice('{{ $onlineClosed ? ($ppdbSetting?->closing_title_online ?: 'Pendaftaran Online Ditutup') : 'Pendaftaran online tidak tersedia' }}')"
                        >
                            Mulai Daftar Online
                        </button>
                    @endif
                </div>
                <div class="ppdb-path-card">
                    <div class="ppdb-path-title">Pendaftaran Langsung</div>
                    <p class="ppdb-path-text">
                        Bagi Bapak/Ibu yang ingin mendaftar secara langsung, 
                        silakan datang ke MI AL-HUDA Citatah untuk mendapatkan bantuan dari panitia PPDB.
                    </p>
                    <ul class="ppdb-path-list">
                        <li><span class="ppdb-path-dot">✓</span> Konsultasi langsung dengan panitia</li>
                        <li><span class="ppdb-path-dot">✓</span> Melihat fasilitas sekolah</li>
                    </ul>
                    <a class="ppdb-btn w-100 justify-content-center" href="https://maps.app.goo.gl/eHfSEfEs3FS2zf7h8">
                        Lihat Lokasi Sekolah
                    </a>
                </div>
            </div>
        </div>
    </section>


    @endif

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
    </script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @include('partials.footer')
</body>
</html>
