<footer class="footer-section footer-bottom">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-md-8 sm-padding">
                <div class="copyright">
                    &copy; {{ date('Y') }} Twinning for Health Support Initiative Nigeria (THSIN), {{ $site['site_registration'] ?? 'RC 66993' }}. All Rights Reserved.
                    <span class="thsin-dev-credit">Developed with love by <a href="https://www.jexeltech.com" target="_blank" rel="noopener noreferrer">Jexel Core Technologies</a></span>
                </div>
            </div>
            <div class="col-md-4 sm-padding">
                <ul class="footer-social">
                    <li><a href="{{ url($site['footer_link_1_url'] ?? '/about') }}">{{ $site['footer_link_1_label'] ?? 'About Us' }}</a></li>
                    <li><a href="{{ url($site['footer_link_2_url'] ?? '/projects') }}">{{ $site['footer_link_2_label'] ?? 'Projects' }}</a></li>
                    <li><a href="{{ url($site['footer_link_3_url'] ?? '/contact') }}">{{ $site['footer_link_3_label'] ?? 'Contact' }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>
