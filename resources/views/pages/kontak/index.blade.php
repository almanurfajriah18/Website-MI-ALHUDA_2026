{{-- resources/views/pages/kontak/index.blade.php --}}
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ asset('img/logosaja.png') }}" type="image/png">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Newsreader:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <title>Kontak - MI AL-HUDA CITATAH</title>
    <style>
        :root {
            --green-dark: #1f3f28;
            --green-mid: #4e7748;
            --green-accent: #8fe28b;
            --ink: #0f172a;
            --muted: #6b7a70;
            --border: #e6f1ea;
            --shadow: 0 14px 34px rgba(16, 58, 34, 0.12);
        }

        body {
            font-family: "Plus Jakarta Sans", sans-serif;
            background: linear-gradient(180deg, #f4f1ea 0%, #fdfcf9 65%);
            color: var(--ink);
        }

        .contact-hero {
            margin: 28px 0 50px;
            border-radius: 50px;
            background:
                linear-gradient(90deg, rgba(15, 47, 27, 0.92), rgba(31, 90, 53, 0.76)),
                url("{{ asset('img/gedungsekolah.jpeg') }}") center/cover no-repeat;
            color: #eef7f0;
            padding: 46px 48px;
            box-shadow: 0 18px 40px rgba(8, 28, 16, 0.2);
            text-align: center;
        }

        .contact-title {
            font-family: "Newsreader", "Times New Roman", serif;
            font-size: clamp(2rem, 4vw, 3rem);
            font-weight: 700;
            margin-bottom: 10px;
        }

        .contact-subtitle {
            color: #e3efe5;
            max-width: 640px;
            margin: 0 auto;
        }

        .contact-hero-actions {
            display: flex;
            flex-wrap: wrap;
            gap: 12px;
            margin-top: 22px;
            justify-content: center;
        }

        .btn-hero {
            border-radius: 999px;
            padding: 10px 22px;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
        }

        .btn-hero-primary {
            background: #8fe28b;
            color: #1b2f1d;
        }

        .btn-hero-outline {
            border: 1px solid rgba(255, 255, 255, 0.5);
            color: #f7f7f3;
            background: transparent;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));
            gap: 18px;
        }

        .contact-card {
            background: #ffffff;
            border-radius: 16px;
            padding: 18px 20px;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .contact-card h5 {
            font-weight: 700;
            margin-bottom: 4px;
        }

        .contact-label {
            color: var(--muted);
            font-size: 0.92rem;
        }

        .contact-value {
            color: #1f5a35;
            font-size: 1.1rem;
            font-weight: 600;
        }

        .hours-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 6px;
            font-size: 0.92rem;
        }

        .map-card {
            background: #ffffff;
            border-radius: 16px;
            overflow: hidden;
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
        }

        .map-visual {
            position: relative;
            height: 320px;
            background: url("{{ asset('img/gedungsekolah.jpeg') }}") center/cover no-repeat;
        }

        .map-overlay {
            position: absolute;
            left: 24px;
            bottom: 24px;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 16px;
            padding: 16px 18px;
            max-width: 320px;
            box-shadow: 0 12px 24px rgba(16, 58, 34, 0.15);
        }

        .map-overlay h6 {
            margin-bottom: 6px;
            font-weight: 700;
        }

        .map-button {
            background: #1f5a35;
            color: #ffffff;
            border-radius: 10px;
            padding: 8px 14px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            text-decoration: none;
            font-size: 0.9rem;
        }

        .map-info {
            padding: 18px 20px;
        }

        .social-section {
            margin-top: 22px;
        }

        .social-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
            gap: 12px;
        }

        .social-card {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 12px;
            display: flex;
            align-items: center;
            gap: 10px;
            text-decoration: none;
            color: var(--ink);
        }

        .social-icon {
            width: 40px;
            height: 40px;
            border-radius: 10px;
            background: rgba(143, 226, 139, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: #1f5a35;
        }
    </style>
</head>
<body>
    @include('partials.navbar')

    @php
        $defaults = [
            'whatsapp' => '0877 7798 6788',
            'email' => 'misalhudacitatah@gmail.com',
            'address' => 'MI AL-HUDA CITATAH',
            'maps_link' => 'https://maps.app.goo.gl/eHfSEfEs3FS2zf7h8',
            'instagram' => 'https://www.instagram.com/alhuda.galery?igsh=Z2N4ZWYxMmJua2kx',
            'tiktok' => 'https://www.tiktok.com/@alhuda.galery?_r=1&_t=ZS-93ZqxcMDDnB',
            'youtube' => 'https://youtube.com/@misalhudacitatah?si=d54HOekM5Xrdp_KB',
        ];

        $whatsapp = $kontak?->whatsapp ?? $defaults['whatsapp'];
        $email = $kontak?->email ?? $defaults['email'];
        $address = $kontak?->address ?? $defaults['address'];
        $defaultEmbed = 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.4209879427217!2d106.86301117478659!3d-6.468234663243377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c02beec7a133%3A0x6fa6795d6183aa09!2sMadrasah%20Ibtidaiyah%20Swasta%20Al%20Huda!5e0!3m2!1sid!2sid!4v1765900821652!5m2!1sid!2sid';
        $mapsEmbed = $kontak?->maps_embed_url ?: $defaultEmbed;
        $mapsLink = $kontak?->maps_link ?? $defaults['maps_link'];
        $socials = $kontak?->socials ?? [];
        $instagram = $socials['instagram'] ?? $defaults['instagram'];
        $tiktok = $socials['tiktok'] ?? $defaults['tiktok'];
        $youtube = $socials['youtube'] ?? $defaults['youtube'];
        $facebook = $socials['facebook'] ?? 'https://www.facebook.com/MIS.ALHUDA.SMPI.ALANSHOR/';

        $waDigits = preg_replace('/\D+/', '', (string) $whatsapp);
        if (str_starts_with($waDigits, '0')) {
            $waDigits = '62' . substr($waDigits, 1);
        }
        $waLink = $waDigits ? 'https://wa.me/' . $waDigits : null;
    @endphp

    <section class="container">
        <div class="contact-hero text-center">
            <h1 class="contact-title">Hubungi Kami</h1>
            <p class="contact-subtitle">
                Pintu kami selalu terbuka untuk pertanyaan, informasi pendaftaran, atau kunjungan langsung.
                Kami siap membantu Anda.
            </p>
            <div class="contact-hero-actions">
                <a class="btn-hero btn-hero-primary" href="{{ $mapsLink }}" target="_blank" rel="noreferrer">
                    <i class="fas fa-map-marker-alt"></i> Peta Lokasi
                </a>
                @if ($waLink)
                    <a class="btn-hero btn-hero-outline" href="{{ $waLink }}" target="_blank" rel="noreferrer">
                        <i class="fab fa-whatsapp"></i> Hubungi WA
                    </a>
                @endif
            </div>
        </div>
    </section>

    <section class="container pb-5">
        <div class="row g-4">
            <div class="col-lg-5">
                <div class="contact-card mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="social-icon"><i class="fas fa-phone"></i></div>
                        <div>
                            <h5>Layanan WhatsApp</h5>
                            <div class="contact-value">{{ $whatsapp }}</div>
                        </div>
                    </div>
                </div>
                <div class="contact-card mb-3">
                    <div class="d-flex align-items-start gap-3">
                        <div class="social-icon"><i class="fas fa-envelope"></i></div>
                        <div>
                            <h5>Pesan Email</h5>
                            <div class="contact-value">{{ $email }}</div>
                        </div>
                    </div>
                </div>
                <div class="contact-card">
                    <h5 class="mb-2">Jam Operasional Kantor</h5>
                    <div class="hours-row">
                        <span class="contact-label">Senin - Jumat</span>
                        <span class="contact-value" style="font-size: 0.95rem;">07:00 - 15:00</span>
                    </div>
                    <div class="hours-row">
                        <span class="contact-label">Sabtu</span>
                        <span class="contact-value" style="font-size: 0.95rem;">07:00 - 12:00</span>
                    </div>
                    <div class="hours-row">
                        <span class="contact-label">Minggu & Libur Nasional</span>
                        <span class="contact-value" style="font-size: 0.95rem; color: #dc2626;">Tutup</span>
                    </div>
                </div>
            </div>
            <div class="col-lg-7">
                <div class="map-card">
                    <div class="map-visual">
                        <div class="map-overlay">
                            <a class="map-button" href="{{ $mapsLink }}" target="_blank" rel="noreferrer">
                                <i class="fas fa-location-arrow"></i> Navigasi Sekarang
                            </a>
                        </div>
                    </div>
                    <div class="map-info">
                        <h5 class="mb-2">Lokasi MI AL-HUDA CITATAH</h5>
                        <div class="contact-label">Klik tombol navigasi untuk petunjuk arah.</div>
                    </div>
                </div>
            </div>
        </div>

        <div class="social-section">
            <h5 class="mb-3">Ikuti Kami di Media Sosial</h5>
            <div class="social-grid">
                <a class="social-card" href="{{ $facebook }}" target="_blank" rel="noreferrer">
                    <span class="social-icon"><i class="fab fa-facebook-f"></i></span>
                    <div>
                        <div class="fw-semibold">Facebook</div>
                        <div class="contact-label">Yayasan Al-Huda</div>
                    </div>
                </a>
                <a class="social-card" href="{{ $instagram }}" target="_blank" rel="noreferrer">
                    <span class="social-icon"><i class="fab fa-instagram"></i></span>
                    <div>
                        <div class="fw-semibold">Instagram</div>
                        <div class="contact-label">@alhuda.galery</div>
                    </div>
                </a>
                <a class="social-card" href="{{ $tiktok }}" target="_blank" rel="noreferrer">
                    <span class="social-icon"><i class="fab fa-tiktok"></i></span>
                    <div>
                        <div class="fw-semibold">TikTok</div>
                        <div class="contact-label">@alhuda.galery</div>
                    </div>
                </a>
                <a class="social-card" href="{{ $youtube }}" target="_blank" rel="noreferrer">
                    <span class="social-icon"><i class="fab fa-youtube"></i></span>
                    <div>
                        <div class="fw-semibold">YouTube</div>
                        <div class="contact-label">@MISAlHudaCitatah</div>
                    </div>
                </a>
            </div>
        </div>
    </section>

    @include('partials.footer')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>

