<header id="header" class="header-section">
    <div class="top-header">
        <div class="container">
            <div class="top-content-wrap row">
                <div class="col-sm-8">
                    <ul class="left-info">
                        <li><a href="mailto:{{ $site['site_email'] ?? 'info@tfhsin.org' }}"><i class="ti-email"></i>{{ $site['site_email'] ?? 'info@tfhsin.org' }}</a></li>
                        <li><a href="tel:+2348034312049"><i class="ti-mobile"></i>{{ $site['site_phone'] ?? '+234 803 431 2049' }}</a></li>
                        <li class="d-none d-md-inline"><a href="{{ url('/about') }}"><i class="ti-id-badge"></i>{{ $site['site_registration'] ?? 'RC 66993' }}</a></li>
                    </ul>
                </div>
                <div class="col-sm-4 d-none d-md-block">
                    <ul class="right-info">
                        @include('site.partials.social-links')
                    </ul>
                </div>
            </div>
        </div>
    </div>
    <div class="bottom-header">
        <div class="container">
            <div class="bottom-content-wrap row">
                <div class="col-sm-3">
                    <div class="site-branding">
                        <a href="{{ url('/') }}" class="thsin-logo" aria-label="THSIN — Twinning for Health Support Initiative Nigeria">
                            <img src="{{ asset('images/thsin/logo.png') }}" alt="Twinning for Health Support Initiative Nigeria (THSIN) logo">
                        </a>
                    </div>
                </div>
                <div class="col-sm-9 text-right thsin-nav-wrap">
                    <ul id="mainmenu" class="nav navbar-nav nav-menu">
                        @forelse($primaryNavigation as $item)
                            @php $itemPath = trim($item->url, '/'); @endphp
                            <li class="{{ (($itemPath === '' && request()->path() === '/') || ($itemPath !== '' && request()->is($itemPath.'*'))) ? 'active' : '' }}">
                                <a href="{{ $item->url === '#' ? '#' : url($item->url) }}" target="{{ $item->target }}">{{ $item->label }}</a>
                                @if($item->children->isNotEmpty())
                                    <ul>
                                        @foreach($item->children as $child)
                                            <li><a href="{{ $child->url === '#' ? '#' : url($child->url) }}" target="{{ $child->target }}">{{ $child->label }}</a></li>
                                        @endforeach
                                    </ul>
                                @endif
                            </li>
                        @empty
                            <li class="{{ request()->path() === '/' ? 'active' : '' }}"><a href="{{ url('/') }}">Home</a></li>
                            <li class="{{ request()->is('about*') ? 'active' : '' }}"><a href="{{ url('/about') }}">About Us</a></li>
                            <li class="{{ request()->is('what-we-do*') ? 'active' : '' }}"><a href="{{ url('/what-we-do') }}">What We Do</a></li>
                            <li class="{{ request()->is('projects*') ? 'active' : '' }}"><a href="{{ url('/projects') }}">Projects</a></li>
                            <li class="{{ request()->is('gallery*') ? 'active' : '' }}"><a href="{{ url('/gallery') }}">Gallery</a></li>
                            <li class="{{ request()->is('blog*') ? 'active' : '' }}"><a href="{{ url('/blog') }}">News</a></li>
                            <li class="{{ request()->is('events*') ? 'active' : '' }}"><a href="{{ url('/events') }}">Events</a></li>
                            <li class="{{ request()->is('contact*') ? 'active' : '' }}"><a href="{{ url('/contact') }}">Contact</a></li>
                        @endforelse
                    </ul>
                    <a href="{{ url($site['donate_button_url'] ?? '/contact') }}" class="default-btn">{{ $site['donate_button_label'] ?? 'Partner With Us' }}</a>
                </div>
            </div>
        </div>
    </div>
</header>
<div class="header-height"></div>
