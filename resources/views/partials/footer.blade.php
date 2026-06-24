<footer class="footer-marine pt-5 pb-3">
    <div class="container">
        <div class="row g-4">
            <div class="col-lg-3 col-md-6">
                <div class="footer-brand mb-3">
                    <i class="bi bi-water fs-2 text-teak"></i>
                    <h5 class="text-white mt-2 mb-3">Island Square Boat Builders</h5>
                </div>
                <p class="footer-text">{{ __('site.footer.about') }}</p>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading text-white mb-3">{{ __('site.footer.quick_links') }}</h6>
                <ul class="footer-links list-unstyled">
                    <li><a href="{{ route('home') }}">{{ __('site.nav.home') }}</a></li>
                    <li><a href="{{ route('about') }}">{{ __('site.nav.about') }}</a></li>
                    <li><a href="{{ route('projects') }}">{{ __('site.nav.projects') }}</a></li>
                    <li><a href="{{ route('journey') }}">{{ __('site.nav.journey') }}</a></li>
                    <li><a href="{{ route('news') }}">{{ __('site.nav.news') }}</a></li>
                    <li><a href="{{ route('quotation.track') }}">{{ __('site.nav.track') }}</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading text-white mb-3">{{ __('site.footer.our_services') }}</h6>
                <ul class="footer-links list-unstyled">
                    <li><a href="{{ route('services') }}">Fiberglass Boat Construction</a></li>
                    <li><a href="{{ route('services') }}">Wooden Boat Building</a></li>
                    <li><a href="{{ route('services') }}">Marine Repairs & Refits</a></li>
                    <li><a href="{{ route('services') }}">Custom Design & Engineering</a></li>
                    <li><a href="{{ route('services') }}">Maintenance Services</a></li>
                </ul>
            </div>

            <div class="col-lg-3 col-md-6">
                <h6 class="footer-heading text-white mb-3">{{ __('site.footer.contact_info') }}</h6>
                <ul class="footer-contact list-unstyled">
                    <li>
                        <i class="bi bi-geo-alt-fill text-teak me-2"></i>
                        {{ env('COMPANY_ADDRESS', 'Industrial Zone, Malé, Maldives') }}
                    </li>
                    <li>
                        <i class="bi bi-telephone-fill text-teak me-2"></i>
                        <a href="tel:{{ env('COMPANY_PHONE', '+960 000 0000') }}">{{ env('COMPANY_PHONE', '+960 000 0000') }}</a>
                    </li>
                    <li>
                        <i class="bi bi-envelope-fill text-teak me-2"></i>
                        <a href="mailto:{{ env('COMPANY_EMAIL', 'info@islandsquareboats.mv') }}">{{ env('COMPANY_EMAIL', 'info@islandsquareboats.mv') }}</a>
                    </li>
                    <li>
                        <i class="bi bi-clock-fill text-teak me-2"></i>
                        {{ env('COMPANY_HOURS', 'Sun–Thu: 8:00 AM – 5:00 PM') }}
                    </li>
                </ul>

                <h6 class="footer-heading text-white mt-4 mb-3">{{ __('site.footer.follow_us') }}</h6>
                <div class="footer-social d-flex gap-2">
                    <a href="https://facebook.com" target="_blank" rel="noopener noreferrer" aria-label="Facebook">
                        <i class="bi bi-facebook"></i>
                    </a>
                    <a href="https://instagram.com" target="_blank" rel="noopener noreferrer" aria-label="Instagram">
                        <i class="bi bi-instagram"></i>
                    </a>
                    <a href="https://youtube.com" target="_blank" rel="noopener noreferrer" aria-label="YouTube">
                        <i class="bi bi-youtube"></i>
                    </a>
                </div>
            </div>
        </div>

        <hr class="footer-divider my-4">

        <div class="row align-items-center">
            <div class="col-md-6 text-center text-md-start">
                <p class="footer-copyright mb-0">
                    &copy; {{ date('Y') }} Island Square Boat Builders. {{ __('site.footer.rights') }}
                </p>
            </div>
            <div class="col-md-6 text-center text-md-end mt-2 mt-md-0">
                <a href="{{ route('contact') }}" class="footer-link-inline">{{ __('site.nav.contact') }}</a>
                <span class="text-muted mx-2">|</span>
                <a href="{{ route('quotation') }}" class="footer-link-inline">{{ __('site.nav.quotation') }}</a>
            </div>
        </div>
    </div>
</footer>
