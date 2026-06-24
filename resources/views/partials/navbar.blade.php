<nav class="navbar navbar-expand-lg navbar-marine sticky-top shadow-sm">
    <div class="container">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('home') }}">
            <i class="bi bi-water fs-3 text-teak"></i>
            <span class="brand-text">
                <span class="brand-title d-block">Island Square</span>
                <span class="brand-subtitle d-block">Boat Builders</span>
            </span>
        </a>

        <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#mainNavbar" aria-controls="mainNavbar" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="mainNavbar">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">{{ __('site.nav.home') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('about') ? 'active' : '' }}" href="{{ route('about') }}">{{ __('site.nav.about') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('services*') ? 'active' : '' }}" href="{{ route('services') }}">{{ __('site.nav.services') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('projects*') ? 'active' : '' }}" href="{{ route('projects') }}">{{ __('site.nav.projects') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('journey') ? 'active' : '' }}" href="{{ route('journey') }}">{{ __('site.nav.journey') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('news*') ? 'active' : '' }}" href="{{ route('news') }}">{{ __('site.nav.news') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('testimonials') ? 'active' : '' }}" href="{{ route('testimonials') }}">{{ __('site.nav.testimonials') }}</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('contact') ? 'active' : '' }}" href="{{ route('contact') }}">{{ __('site.nav.contact') }}</a>
                </li>
                <li class="nav-item dropdown lang-switcher ms-lg-2">
                    <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <i class="bi bi-globe2 me-1"></i>
                        {{ app()->getLocale() === 'dv' ? 'DV' : 'EN' }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li>
                            <a class="dropdown-item {{ app()->getLocale() === 'en' ? 'active' : '' }}" href="{{ route('locale.switch', 'en') }}">English (EN)</a>
                        </li>
                        <li>
                            <a class="dropdown-item {{ app()->getLocale() === 'dv' ? 'active' : '' }}" href="{{ route('locale.switch', 'dv') }}">Dhivehi (DV)</a>
                        </li>
                    </ul>
                </li>
                <li class="nav-item ms-lg-2">
                    <a class="btn btn-teak btn-sm px-3" href="{{ route('quotation') }}">{{ __('site.nav.quotation') }}</a>
                </li>
            </ul>
        </div>
    </div>
</nav>
