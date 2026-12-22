<!doctype html>
<!--[if lt IE 7]>      <html class="no-js lt-ie9 lt-ie8 lt-ie7" lang=""> <![endif]-->
<!--[if IE 7]>         <html class="no-js lt-ie9 lt-ie8" lang=""> <![endif]-->
<!--[if IE 8]>         <html class="no-js lt-ie9" lang=""> <![endif]-->
<!--[if gt IE 8]><!--> <html class="no-js" lang="en"> <!--<![endif]-->
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
		<meta name="description" content="">
        <meta name="author" content="DynamicLayers">
       
        <title>{{ $pageTitle ?? ($site['site_name'] ?? config('app.name')) }}</title>
        
		<link rel="shortcut icon" type="image/x-icon" href="{{ asset('theme/img/favicon.png') }}">

        <!-- Font Awesome Icons CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/font-awesome.min.css') }}">
        <!-- Themify Icons CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/themify-icons.css') }}">
        <!-- Elegant Font Icons CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/elegant-font-icons.css') }}">
        <!-- Elegant Line Icons CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/elegant-line-icons.css') }}">
		<!-- Bootstrap CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/bootstrap.min.css') }}">
		<!-- Venobox CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/venobox/venobox.css') }}">
		<!-- OWL-Carousel CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/owl.carousel.css') }}">
        <!-- Slick Nav CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/slicknav.min.css') }}">
        <!-- Css Animation CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/css-animation.min.css') }}">
        <!-- Nivo Slider CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/nivo-slider.css') }}">
		<!-- Main CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/main.css') }}">
		<!-- Responsive CSS -->
        <link rel="stylesheet" href="{{ asset('theme/css/responsive.css') }}">

        <script src="{{ asset('theme/js/vendor/modernizr-2.8.3-respond-1.4.2.min.js') }}"></script>
    </head>
    <body>
        <!--[if lt IE 8]>
            <p class="browserupgrade">You are using an <strong>outdated</strong> browser. Please <a href="http://browsehappy.com/">upgrade your browser</a> to improve your experience.</p>
        <![endif]-->
        
        <div class="site-preloader-wrap">
            <div class="spinner"></div>
        </div><!-- Preloader -->
        
        <header id="header" class="header-section">
            <div class="top-header">
                <div class="container">
                    <div class="top-content-wrap row">
                        <div class="col-sm-8">
                            <ul class="left-info">
                                <li><a href="#"><i class="ti-email"></i>{{ $site['site_email'] ?? 'info@xngo.org.ng' }}</a></li>
                                <li><a href="#"><i class="ti-mobile"></i>{{ $site['site_phone'] ?? '+234 803 000 1200' }}</a></li>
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
                        <div class="col-sm-4">
                            <div class="site-branding">
                                <a href="{{ url('/') }}" class="x-ngo-logo">{{ $site['site_name'] ?? 'X-NGO' }}</a>
                            </div>
                        </div>
                       <div class="col-sm-8 text-right">
                           <ul id="mainmenu" class="nav navbar-nav nav-menu">
                                @forelse($primaryNavigation as $item)
                                @php
                                    $itemPath = trim($item->url, '/');
                                @endphp
                                <li class="{{ (($itemPath === '' && request()->path() === '/') || ($itemPath !== '' && request()->is($itemPath))) ? 'active' : '' }}">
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
                                <li class="active"><a href="{{ url('/') }}">Home</a></li>
                                <li><a href="{{ url('/about') }}">About</a></li>
                                <li><a href="{{ url('/causes') }}">Causes</a></li>
                                <li><a href="{{ url('/events') }}">Events</a></li>
                                <li><a href="{{ url('/blog') }}">Blog</a></li>
                                <li><a href="{{ url('/contact') }}">Contact</a></li>
                                @endforelse
                            </ul>
                            <a href="{{ url($site['donate_button_url'] ?? '/causes') }}" class="default-btn">{{ $site['donate_button_label'] ?? 'Donate Now' }}</a>
                       </div>
                    </div>
                </div>
            </div>
        </header><!-- /Header Section -->
        
        <div class="header-height"></div>

        @php
            $pageHeader = $sections->get('page-header');
            $contactIntro = $sections->get('contact-intro');
            $contactForm = $sections->get('contact-form');
        @endphp
        
        <div class="pager-header">
            <div class="container">
                <div class="page-content">
                    <h2>{{ $pageHeader?->heading ?? 'Contact With Us' }}</h2>
                    <p>{!! nl2br(e($pageHeader?->body ?? 'Help today because tomorrow you may be the one who needs more helping!')) !!}</p>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Contact</li>
                    </ol>
                </div>
            </div>
        </div><!-- /Page Header -->
        
        <section class="contact-section padding">
            <div id="google_map"></div><!-- /#google_map -->
            <div class="container">
                <div class="row contact-wrap">
                    <div class="col-md-6 xs-padding">
                        <div class="contact-info">
                            <h3>{{ $contactIntro?->heading ?? 'Get in touch' }}</h3>
                            <p>{!! nl2br(e($contactIntro?->body ?? 'Speak with X-NGO about partnerships, donations, volunteer deployment, community referrals, or project collaboration in Nigeria.')) !!}</p>
                            <p>{{ $contactIntro?->subheading ?? 'Messages submitted here are saved in the admin inbox for follow-up.' }}</p>
                            <ul>
                                <li><i class="ti-location-pin"></i> {{ $site['site_address'] ?? 'Plot 18, Community Impact Close, Abuja, Nigeria' }}</li>
                                <li><i class="ti-mobile"></i> {{ $site['site_phone'] ?? '+234 803 000 1200' }}</li>
                                <li><i class="ti-email"></i> {{ $site['site_email'] ?? 'info@xngo.org.ng' }}</li>
                            </ul>
                        </div>
                    </div>
                    <div class="col-md-6 xs-padding">
                        <div class="contact-form">
                            <h3>{{ $contactForm?->heading ?? 'Drop us a line' }}</h3>
                            <p>{!! nl2br(e($contactForm?->body ?? 'Send a clear message and the right X-NGO team member will follow up.')) !!}</p>
                            @if(session('contact_status'))
                            <div class="alert alert-success">{{ session('contact_status') }}</div>
                            @endif
                            @if($errors->any())
                            <div class="alert alert-danger">Please check the form and try again.</div>
                            @endif
                            <form action="{{ route('site.contact-submit') }}" method="post" class="form-horizontal">
                                @csrf
                                <div class="form-group colum-row row">
                                    <div class="col-sm-6">
                                        <input type="text" id="name" name="name" class="form-control" placeholder="Name" required>
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                                    </div>
                                </div>
                                <div class="form-group colum-row row">
                                    <div class="col-sm-6">
                                        <input type="text" id="phone" name="phone" class="form-control" placeholder="Phone">
                                    </div>
                                    <div class="col-sm-6">
                                        <input type="text" id="subject" name="subject" class="form-control" placeholder="Subject">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <textarea id="message" name="message" cols="30" rows="5" class="form-control message" placeholder="Message" required></textarea>
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-md-12">
                                        <button id="submit" class="default-btn" type="submit">{{ $contactForm?->button_label ?? 'Send Message' }}</button>
                                    </div>
                                </div>
                                <div id="form-messages" class="alert" role="alert"></div>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Contact Section -->

        @include('site.partials.footer-widgets')
        
        @include('site.partials.footer-bottom')
        
		<a data-scroll href="#header" id="scroll-to-top"><i class="arrow_up"></i></a>
	
		<!-- jQuery Lib -->
		<script src="{{ asset('theme/js/vendor/jquery-1.12.4.min.js') }}"></script>
		<!-- Bootstrap JS -->
		<script src="{{ asset('theme/js/vendor/bootstrap.min.js') }}"></script>
		<!-- Tether JS -->
		<script src="{{ asset('theme/js/vendor/tether.min.js') }}"></script>
        <!-- Imagesloaded JS -->
        <script src="{{ asset('theme/js/vendor/imagesloaded.pkgd.min.js') }}"></script>
		<!-- OWL-Carousel JS -->
		<script src="{{ asset('theme/js/vendor/owl.carousel.min.js') }}"></script>
		<!-- isotope JS -->
		<script src="{{ asset('theme/js/vendor/jquery.isotope.v3.0.2.js') }}"></script>
		<!-- Smooth Scroll JS -->
		<script src="{{ asset('theme/js/vendor/smooth-scroll.min.js') }}"></script>
		<!-- venobox JS -->
		<script src="{{ asset('theme/js/vendor/venobox.min.js') }}"></script>
        <!-- ajaxchimp JS -->
        <script src="{{ asset('theme/js/vendor/jquery.ajaxchimp.min.js') }}"></script>
        <!-- Counterup JS -->
		<script src="{{ asset('theme/js/vendor/jquery.counterup.min.js') }}"></script>
        <!-- waypoints js -->
		<script src="{{ asset('theme/js/vendor/jquery.waypoints.v2.0.3.min.js') }}"></script>
        <!-- Slick Nav JS -->
        <script src="{{ asset('theme/js/vendor/jquery.slicknav.min.js') }}"></script>
        <!-- Nivo Slider JS -->
        <script src="{{ asset('theme/js/vendor/jquery.nivo.slider.pack.js') }}"></script>
        <!-- Letter Animation JS -->
		<script src="{{ asset('theme/js/vendor/letteranimation.min.js') }}"></script>
        <!-- Wow JS -->
		<script src="{{ asset('theme/js/vendor/wow.min.js') }}"></script>
		<!-- Contact JS -->
		<script src="{{ asset('theme/js/contact.js') }}"></script>
		<!-- Google Map JS -->
        <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyBGm_weV-pxqGWuW567g78KhUd7n0p97RY"></script>
		<!-- Main JS -->
		<script src="{{ asset('theme/js/main.js') }}"></script>
    
        <script>

        (function($){ "use strict";

        /*=========================================================================
            Google Map Settings
        =========================================================================*/
                         
            google.maps.event.addDomListener(window, 'load', init);

            function init() {

                var mapOptions = {
                    zoom: 11,
                    center: new google.maps.LatLng(40.6700, -73.9400), 
                    scrollwheel: false,
                    navigationControl: false,
                    mapTypeControl: false,
                    scaleControl: false,
                    draggable: false,
                    styles: [{"featureType":"administrative","elementType":"all","stylers":[{"saturation":"-100"}]},{"featureType":"administrative.province","elementType":"all","stylers":[{"visibility":"off"}]},{"featureType":"landscape","elementType":"all","stylers":[{"saturation":-100},{"lightness":65},{"visibility":"on"}]},{"featureType":"poi","elementType":"all","stylers":[{"saturation":-100},{"lightness":"50"},{"visibility":"simplified"}]},{"featureType":"road","elementType":"all","stylers":[{"saturation":"-100"}]},{"featureType":"road.highway","elementType":"all","stylers":[{"visibility":"simplified"}]},{"featureType":"road.arterial","elementType":"all","stylers":[{"lightness":"30"}]},{"featureType":"road.local","elementType":"all","stylers":[{"lightness":"40"}]},{"featureType":"transit","elementType":"all","stylers":[{"saturation":-100},{"visibility":"simplified"}]},{"featureType":"water","elementType":"geometry","stylers":[{"hue":"#ffff00"},{"lightness":-25},{"saturation":-97}]},{"featureType":"water","elementType":"labels","stylers":[{"lightness":-25},{"saturation":-100}]}]
                };

                var mapElement = document.getElementById('google_map');

                var map = new google.maps.Map(mapElement, mapOptions);

                var marker = new google.maps.Marker({
                    position: new google.maps.LatLng(40.6700, -73.9400),
                    map: map,
                    title: 'Location!'
                });
            }

        })(jQuery);

        </script>

    </body>
</html>
