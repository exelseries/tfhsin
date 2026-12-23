<section class="widget-section footer-section padding">
    <div class="container">
        <div class="widget-wrap row">
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <a href="{{ url('/') }}" class="thsin-footer-logo" aria-label="THSIN home">
                        <img src="{{ asset('images/thsin/logo.png') }}" alt="Twinning for Health Support Initiative Nigeria (THSIN) logo">
                    </a>
                    <p>{{ $site['footer_summary'] ?? 'Twinning for Health Support Initiative Nigeria (THSIN), RC 66993, strengthens health and social services for vulnerable children and their families across Nigeria.' }}</p>
                    <ul class="social-icon">
                        @include('site.partials.social-links')
                    </ul>
                </div>
            </div>
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <h4>{{ $site['footer_campaigns_heading'] ?? 'What We Do' }}</h4>
                    <ul class="widget-link">
                        @forelse($footerCauses as $cause)
                            <li><a href="{{ url('/what-we-do') }}">{{ $cause->title }}</a></li>
                        @empty
                            <li><a href="{{ url('/what-we-do') }}">Our thematic areas</a></li>
                            <li><a href="{{ url('/projects') }}">Our projects</a></li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <h4>{{ $site['footer_contact_heading'] ?? 'Head Office' }}</h4>
                    <ul class="address">
                        <li><i class="ti-location-pin"></i> {{ $site['site_address'] ?? '112 Ogui Road, Asata, Enugu State, Nigeria' }}</li>
                        <li><i class="ti-email"></i> <a href="mailto:{{ $site['site_email'] ?? 'info@tfhsin.org' }}">{{ $site['site_email'] ?? 'info@tfhsin.org' }}</a></li>
                        <li><i class="ti-mobile"></i> {{ $site['site_phone'] ?? '+234 803 431 2049' }} | {{ $site['site_phone_2'] ?? '+234 806 623 3694' }}</li>
                        <li><i class="ti-world"></i> {{ $site['site_website'] ?? 'tfhsin.org' }}</li>
                        <li><i class="ti-id-badge"></i> Registration: {{ $site['site_registration'] ?? 'RC 66993' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section>
