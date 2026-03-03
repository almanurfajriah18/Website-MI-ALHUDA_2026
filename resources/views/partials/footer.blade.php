{{-- resources/views/partials/footer.blade.php --}}
<footer class="footer-green pt-4 pb-3">
    <div class="container">
        <div class="row">
            <!-- Logo dan Deskripsi -->
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="d-flex align-items-center mb-4">
                    <div class="rounded-circle d-flex align-items-center justify-content-center me-3" 
                         style="width: 60px; height: 60px; background: #ffffff;">
                        <img src="{{ asset('img/logosaja.png') }}" alt="MI AL-HUDA CITATAH" style="width: 44px; height: 44px; object-fit: contain;">
                    </div>
                    <div>
                        <h3 class="h4 mb-0 fw-bold">MI AL-HUDA</h3>
                        <small class="text-muted">CITATAH</small>
                    </div>
                </div>
                <p class="mb-4" style="color: #555; line-height: 1.6;">
                    Membentuk Generasi Islam yang Berilmu, Beriman, dan Berakhlak Mulia. 
                    Bergabunglah bersama kami untuk masa depan buah hati Anda.
                </p>
                <!-- Social Media -->
                <div class="social-icons">
                    <a href="https://www.facebook.com/MIS.ALHUDA.SMPI.ALANSHOR/" 
                       class="btn btn-sm footer-social-btn me-2 footer-facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://www.instagram.com/alhuda.galery?igsh=Z2N4ZWYxMmJua2kx" 
                       class="btn btn-sm footer-social-btn me-2 footer-instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://youtube.com/@misalhudacitatah?si=d54HOekM5Xrdp_KB" 
                       class="btn btn-sm footer-social-btn me-2 footer-youtube">
                        <i class="fab fa-youtube"></i>
                    </a>
                    <!-- TAMBAHAN TIKTOK -->
                    <a href="https://www.tiktok.com/@alhuda.galery?_r=1&_t=ZS-93ZqxcMDDnB" 
                       class="btn btn-sm footer-social-btn footer-tiktok">
                        <i class="fab fa-tiktok"></i>
                    </a>
                </div>
            </div>

            <!-- Tautan Cepat -->
            <div class="col-lg-2 col-md-6 mb-4">
                <h5 class="fw-bold mb-4" style="color: #1b5e20; position: relative; padding-bottom: 10px;">
                    Tautan Cepat
                    <div style="position: absolute; bottom: 0; left: 0; width: 40px; height: 2px; background: #2e7d32;"></div>
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <a href="{{ route('beranda') }}" class="text-decoration-none d-flex align-items-center" style="color: #555; transition: all 0.3s;">
                            <i class="fas fa-chevron-right me-2" style="color: #2e7d32; font-size: 0.8rem;"></i>
                            <span>Beranda</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('profile-sekolah.index') }}" class="text-decoration-none d-flex align-items-center" style="color: #555; transition: all 0.3s;">
                            <i class="fas fa-chevron-right me-2" style="color: #2e7d32; font-size: 0.8rem;"></i>
                            <span>Profile Sekolah</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('profile-guru.index') }}" class="text-decoration-none d-flex align-items-center" style="color: #555; transition: all 0.3s;">
                            <i class="fas fa-chevron-right me-2" style="color: #2e7d32; font-size: 0.8rem;"></i>
                            <span>Profile Guru</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('ppdb') }}" class="text-decoration-none d-flex align-items-center" style="color: #555; transition: all 0.3s;">
                            <i class="fas fa-chevron-right me-2" style="color: #2e7d32; font-size: 0.8rem;"></i>
                            <span>Informasi PPDB</span>
                        </a>
                    </li>
                    <li class="mb-3">
                        <a href="{{ route('berita') }}" class="text-decoration-none d-flex align-items-center" style="color: #555; transition: all 0.3s;">
                            <i class="fas fa-chevron-right me-2" style="color: #2e7d32; font-size: 0.8rem;"></i>
                            <span>Berita & Artikel</span>
                        </a>
                    </li>
                </ul>
            </div>

            <!-- Hubungi Kami -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fw-bold mb-4" style="color: #1b5e20; position: relative; padding-bottom: 10px;">
                    Hubungi Kami
                    <div style="position: absolute; bottom: 0; left: 0; width: 40px; height: 2px; background: #2e7d32;"></div>
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3 d-flex">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 contact-icon" 
                             style="width: 36px; height: 36px; background: #ffffff;">
                            <i class="fas fa-map-marker-alt fa-sm contact-icon-i"></i>
                        </div>
                        <div>
                            <p class="mb-0" style="color: #555; font-size: 0.9rem;">
                                Jl. Kebun Kawung, Citatah Dalam<br>
                                Kec. Cibinong, Kab. Bogor, Jawa Barat 16918
                            </p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 contact-icon" 
                             style="width: 36px; height: 36px; background: #ffffff;">
                            <i class="fas fa-phone fa-sm contact-icon-i"></i>
                        </div>
                        <div>
                            <p class="mb-0" style="color: #555; font-size: 0.9rem;">0877-7798-6788</p>
                        </div>
                    </li>
                    <li class="mb-3 d-flex align-items-center">
                        <div class="rounded-circle d-flex align-items-center justify-content-center me-3 contact-icon" 
                             style="width: 36px; height: 36px; background: #ffffff;">
                            <i class="fas fa-envelope fa-sm contact-icon-i"></i>
                        </div>
                        <div>
                            <p class="mb-0" style="color: #555; font-size: 0.9rem;">misalhudacitatah@gmail.com</p>
                        </div>
                    </li>
                </ul>
            </div>

            <!-- Lokasi -->
            <div class="col-lg-3 col-md-6 mb-4">
                <h5 class="fw-bold mb-4" style="color: #1b5e20; position: relative; padding-bottom: 10px;">
                    Lokasi Kami
                    <div style="position: absolute; bottom: 0; left: 0; width: 40px; height: 2px; background: #2e7d32;"></div>
                </h5>
                <!-- Google Maps Embed -->
                <div class="rounded overflow-hidden mb-3" style="border: 1px solid #e0e0e0;">
                    <div class="ratio ratio-16x9">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3964.4209879427217!2d106.86301117478659!3d-6.468234663243377!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e69c02beec7a133%3A0x6fa6795d6183aa09!2sMadrasah%20Ibtidaiyah%20Swasta%20Al%20Huda!5e0!3m2!1sid!2sid!4v1765900821652!5m2!1sid!2sid" 
                            style="border:0;" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade"
                            title="Lokasi MI AL-HUDA">
                        </iframe>
                    </div>
                </div>
                <div>
                    <a href="https://maps.app.goo.gl/eHfSEfEs3FS2zf7h8" 
                       target="_blank" 
                       class="btn btn-sm d-inline-flex align-items-center"
                       style="background: #2e7d32; color: white; border: none;">
                        <i class="fas fa-directions me-2"></i>
                        Buka di Google Maps
                    </a>
                </div>
            </div>
        </div>

        <hr class="mt-0 mb-4" style="border-color: rgba(255, 255, 255, 0.15);">

    </div>
</footer>

<style>
    .footer-green {
        background: linear-gradient(180deg, #12361f 0%, #0f2a19 100%);
        border-top: 3px solid #1f6a36;
        color: #ffffff;
        margin-top: 72px;
    }

    .footer-green,
    .footer-green h3,
    .footer-green h5,
    .footer-green p,
    .footer-green span,
    .footer-green small,
    .footer-green a,
    .footer-green i {
        color: #ffffff !important;
    }

    .footer-social-btn {
        border: 1px solid rgba(255, 255, 255, 0.2);
        color: #ffffff;
        background: rgba(255, 255, 255, 0.08);
        transition: all 0.25s ease;
    }

    .footer-green .contact-icon i {
        color: #2e7d32 !important;
    }

    .footer-social-btn:hover {
        color: #ffffff;
        border-color: transparent;
        transform: translateY(-1px);
        box-shadow: 0 10px 20px rgba(27, 94, 32, 0.18);
    }

    .footer-facebook:hover { background: #1877f2; }
    .footer-instagram:hover { background: linear-gradient(45deg, #833AB4, #C13584, #E1306C); }
    .footer-youtube:hover { background: #ff0000; }
    .footer-tiktok:hover { background: #000000; }

    /* Hover effects */
    footer a:hover span {
        color: #ffffff !important;
        transform: translateX(3px);
        transition: all 0.3s ease;
    }
    
    footer a:hover {
        text-decoration: none;
    }
    
    /* Smooth transitions */
    .footer-green .contact-icon {
        background: #ffffff !important;
        width: 40px !important;
        height: 40px !important;
        min-width: 40px;
        min-height: 40px;
        border-radius: 50% !important;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .footer-green .contact-icon i,
    .footer-green .contact-icon-i {
        color: #2e7d32 !important;
        line-height: 1;
    }
</style>



