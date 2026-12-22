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
        @endphp
        
        <div class="pager-header">
            <div class="container">
                <div class="page-content">
                    <h2>{{ $pageHeader?->heading ?? 'Blog Single' }}</h2>
                    <p>{!! nl2br(e($pageHeader?->body ?? 'Help today because tomorrow you may be the one who needs more helping!')) !!}</p>
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                        <li class="breadcrumb-item active">Blog</li>
                    </ol>
                </div>
            </div>
        </div><!-- /Page Header -->
        
        <section class="blog-section bg-grey padding">
            <div class="container">
                <div class="row">
                    <div class="col-lg-9 sm-padding">
                        <div class="blog-items single-post row">
                            <img src="{{ \App\Support\Media::url($post?->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $post?->title ?? 'X-NGO impact story' }}">
                            <h2>{{ $post?->title ?? 'Blog Post' }}</h2>
                            <div class="meta-info">
                                <span>
                                    <i class="ti-user"></i> Written By <a href="{{ url('/blog') }}">{{ $post?->author ?? 'Communications Team' }}</a>
                                </span>
                                <span>
                                    <i class="ti-bookmark"></i> Published <a href="{{ url('/blog') }}">{{ optional($post?->published_at)->format('F d, Y') ?? 'Draft' }}</a>
                                </span>
                            </div><!-- Meta Info -->
                            <p>{{ $post?->excerpt }}</p>
                            {!! nl2br(e($post?->body)) !!}
                            
                            <div class="share-wrap">
                                <h4>Share This Article</h4>
                                <ul class="share-icon">
                                    <li><a href="{{ $site['social_facebook_url'] ?? '#' }}"><i class="ti-facebook"></i> Facebook</a></li>
                                    <li><a href="{{ $site['social_twitter_url'] ?? '#' }}"><i class="ti-twitter"></i> Twitter</a></li>
                                    <li><a href="{{ $site['social_pinterest_url'] ?? '#' }}"><i class="ti-google"></i> Pinterest</a></li>
                                    <li><a href="{{ $site['social_instagram_url'] ?? '#' }}"><i class="ti-instagram"></i> Instagram</a></li>
                                    <li><a href="{{ $site['social_linkedin_url'] ?? '#' }}"><i class="ti-linkedin"></i> Linkedin</a></li>
                                </ul>
                            </div><!-- Share Wrap -->
                            
                            @include('site.partials.blog-response-section')
                        </div>
                    </div><!-- Blog Posts -->
                    <div class="col-lg-3 sm-padding">
                        @include('site.partials.blog-sidebar')
                    </div>
                </div>
            </div>
        </section><!-- /Blog Section -->
        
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
		<!-- Main JS -->
		<script src="{{ asset('theme/js/main.js') }}"></script>

    </body>
</html>
