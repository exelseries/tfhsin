<footer class="footer-section">
    <div class="container">
        <div class="row">
            <div class="col-md-6 sm-padding">
                <div class="copyright">&copy; {{ date('Y') }} {{ $site['site_name'] ?? config('app.name') }}. All Rights Reserved</div>
            </div>
            <div class="col-md-6 sm-padding">
                <ul class="footer-social">
                    <li><a href="{{ url($site['footer_link_1_url'] ?? '/privacy') }}">{{ $site['footer_link_1_label'] ?? 'Privacy' }}</a></li>
                    <li><a href="{{ url($site['footer_link_2_url'] ?? '/terms') }}">{{ $site['footer_link_2_label'] ?? 'Terms' }}</a></li>
                    <li><a href="{{ url($site['footer_link_3_url'] ?? '/contact') }}">{{ $site['footer_link_3_label'] ?? 'Report Problem' }}</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer><!-- /Footer Section -->
