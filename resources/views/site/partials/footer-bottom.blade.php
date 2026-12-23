<footer class="footer-section footer-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-6 sm-padding">
                <div class="copyright">&copy; {{ date('Y') }} Twinning for Health Support Initiative Nigeria (THSIN), {{ $site['site_registration'] ?? 'RC 66993' }}. All Rights Reserved</div>
            </div>
            <div class="col-md-6 sm-padding">
                <ul class="footer-social">
                    <li><a href="{{ url($site['footer_link_1_url'] ?? '/about') }}">{{ $site['footer_link_1_label'] ?? 'About Us' }}</a></li>
                    <li><a href="{{ url($site['footer_link_2_url'] ?? '/projects') }}">{{ $site['footer_link_2_label'] ?? 'Projects' }}</a></li>
                    <li><a href="{{ url($site['footer_link_3_url'] ?? '/contact') }}">{{ $site['footer_link_3_label'] ?? 'Contact' }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
