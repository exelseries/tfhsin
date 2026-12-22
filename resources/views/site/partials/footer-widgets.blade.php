<section class="widget-section padding">
    <div class="container">
        <div class="widget-wrap row">
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <h2 class="x-ngo-footer-logo">{{ $site['site_name'] ?? 'X-NGO' }}</h2>
                    <p>{{ $site['footer_summary'] ?? 'X-NGO Foundation mobilizes volunteers, donors, and partners to deliver accountable programs across Nigeria.' }}</p>
                    <ul class="social-icon">
                        @include('site.partials.social-links')
                    </ul>
                </div>
            </div>
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <h3>{{ $site['footer_campaigns_heading'] ?? 'Recent Campaigns' }}</h3>
                    <ul class="widget-link">
                        @forelse($footerCauses as $cause)
                        <li><a href="{{ url('/causes') }}">{{ $cause->title }} <span>-{{ optional($cause->published_at)->diffForHumans() ?? 'Recently' }}</span></a></li>
                        @empty
                        <li><a href="{{ url('/causes') }}">Publish active causes in the admin. <span>-Now</span></a></li>
                        @endforelse
                    </ul>
                </div>
            </div>
            <div class="col-md-4 xs-padding">
                <div class="widget-content">
                    <h3>{{ $site['footer_contact_heading'] ?? (($site['site_name'] ?? 'X-NGO').' Location') }}</h3>
                    <ul class="address">
                        <li><i class="ti-email"></i> {{ $site['site_email'] ?? 'info@xngo.org.ng' }}</li>
                        <li><i class="ti-mobile"></i> {{ $site['site_phone'] ?? '+234 803 000 1200' }}</li>
                        <li><i class="ti-world"></i> {{ $site['site_website'] ?? (parse_url(config('app.url'), PHP_URL_HOST) ?? 'xngo.org.ng') }}</li>
                        <li><i class="ti-location-pin"></i> {{ $site['site_address'] ?? 'Plot 18, Community Impact Close, Abuja, Nigeria' }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</section><!-- ./Widget Section -->
