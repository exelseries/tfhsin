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
            $heroSlideOne = $sections->get('hero-slide-1');
            $heroSlideTwo = $sections->get('hero-slide-2');
            $heroSlideThree = $sections->get('hero-slide-3');
            $causesHeading = $sections->get('causes-heading');
            $featureCampaign = $sections->get('campaign-feature');
            $campaignProgress = (int) ($featureCampaign?->contentValue('progress', 35) ?? 35);
            $campaignVideoUrl = $featureCampaign?->contentValue('video_url', 'https://www.youtube.com/watch?v=_IlLwfC2dNc') ?? 'https://www.youtube.com/watch?v=_IlLwfC2dNc';
            $teamHeading = $sections->get('team-heading');
            $volunteerCta = $sections->get('volunteer-cta');
            $volunteerBullets = collect(range(1, 4))
                ->map(fn ($index) => $volunteerCta?->contentValue("bullet_{$index}"))
                ->filter()
                ->values();
            $eventsHeading = $sections->get('events-heading');
            $testimonialsHeading = $sections->get('testimonials-heading');
            $blogHeading = $sections->get('blog-heading');
        @endphp
        
        <section class="slider-section">
            <div class="slider-wrapper">
                <div id="main-slider" class="nivoSlider">
                    <img src="{{ $heroSlideOne?->imageUrl('assets/demo-images/hero/hero-school-kits.webp') ?? asset('assets/demo-images/hero/hero-school-kits.webp') }}" alt="Volunteers distributing school kits to pupils in Nigeria" title="#slider-caption-1"/>
                    <img src="{{ $heroSlideTwo?->imageUrl('assets/demo-images/hero/hero-clean-water-outreach.webp') ?? asset('assets/demo-images/hero/hero-clean-water-outreach.webp') }}" alt="Community members gathering at a clean water outreach" title="#slider-caption-2"/>
                    <img src="{{ $heroSlideThree?->imageUrl('assets/demo-images/hero/hero-volunteer-team.webp') ?? asset('assets/demo-images/hero/hero-volunteer-team.webp') }}" alt="Volunteer team preparing community support supplies" title="#slider-caption-3"/>
                </div><!-- /#main-slider -->

                <div id="slider-caption-1" class="nivo-html-caption slider-caption">
                    <div class="display-table">
                        <div class="table-cell">
                            <div class="container">
                               <div class="slider-text">
                                   <h5 class="wow cssanimation fadeInBottom">{{ $heroSlideOne?->subheading ?? 'Join Us Today' }}</h5>
                                   <h1 class="wow cssanimation leFadeInRight sequence">{{ $heroSlideOne?->heading ?? 'Better Life for People' }}</h1>
                                    <p class="wow cssanimation fadeInTop" data-wow-delay="1s">{!! nl2br(e($heroSlideOne?->body ?? 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.')) !!}</p>
                                    <a href="{{ $heroSlideOne?->linkUrl('/volunteers') ?? url('/volunteers') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideOne?->button_label ?? 'Join With Us' }}</a>
                                    <a href="{{ url($heroSlideOne?->contentValue('secondary_button_url', '/causes') ?? '/causes') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideOne?->contentValue('secondary_button_label', 'Donate Now') ?? 'Donate Now' }}</a>
                                </div>
                           </div>
                        </div>
                    </div>
                </div> <!-- /#slider-caption-1 -->
                <div id="slider-caption-2" class="nivo-html-caption slider-caption">
                    <div class="display-table">
                        <div class="table-cell">
                            <div class="container">
                               <div class="slider-text">
                                    <h1 class="wow cssanimation fadeInTop" data-wow-delay="1s" data-wow-duration="800ms">{{ $heroSlideTwo?->heading ?? 'Together we can make a Difference' }}</h1>
                                    <p class="wow cssanimation fadeInBottom" data-wow-delay="1s">{!! nl2br(e($heroSlideTwo?->body ?? 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.')) !!}</p>
                                    <a href="{{ $heroSlideTwo?->linkUrl('/volunteers') ?? url('/volunteers') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideTwo?->button_label ?? 'Join With Us' }}</a>
                                    <a href="{{ url($heroSlideTwo?->contentValue('secondary_button_url', '/causes') ?? '/causes') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideTwo?->contentValue('secondary_button_label', 'Donate Now') ?? 'Donate Now' }}</a>
                                </div>
                           </div>
                        </div>
                    </div>
                </div> <!-- /#slider-caption-2 -->
                <div id="slider-caption-3" class="nivo-html-caption slider-caption">
                    <div class="display-table">
                        <div class="table-cell">
                            <div class="container">
                               <div class="slider-text">
                                    <h5 class="wow cssanimation fadeInBottom">{{ $heroSlideThree?->subheading ?? 'Join Us Today' }}</h5>
                                    <h1 class="wow cssanimation lePushReleaseFrom sequence" data-wow-delay="1s">{{ $heroSlideThree?->heading ?? 'Give a little. Change a lot.' }}</h1>
                                    <p class="wow cssanimation fadeInTop" data-wow-delay="1s">{!! nl2br(e($heroSlideThree?->body ?? 'Help today because tomorrow you may be the one who needs helping!'.PHP_EOL.'Forget what you can get and see what you can give.')) !!}</p>
                                    <a href="{{ $heroSlideThree?->linkUrl('/volunteers') ?? url('/volunteers') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideThree?->button_label ?? 'Join With Us' }}</a>
                                    <a href="{{ url($heroSlideThree?->contentValue('secondary_button_url', '/causes') ?? '/causes') }}" class="default-btn wow cssanimation fadeInBottom" data-wow-delay="0.8s">{{ $heroSlideThree?->contentValue('secondary_button_label', 'Donate Now') ?? 'Donate Now' }}</a>
                                </div>
                           </div>
                        </div>
                    </div>
                </div> <!-- /#slider-caption-3 -->
            </div>
        </section><!-- /#slider-Section -->
        
        @include('site.partials.promo-cards-home')
        
        <section class="causes-section bg-grey bd-bottom padding">
            <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>{{ $causesHeading?->heading ?? 'Recent Causes' }}</h2>
                    <span class="heading-border"></span>
                    <p>{!! nl2br(e($causesHeading?->body ?? 'Nigeria-focused campaigns you can support through transparent giving and field reporting.')) !!}</p>
                </div><!-- /Section Heading -->
                <div class="causes-wrap row">
                    @forelse($causes as $cause)
                    @php
                        $goal = (float) $cause->goal_amount;
                        $raised = (float) $cause->raised_amount;
                        $progress = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;
                    @endphp
                    <div class="col-md-4 xs-padding">
                        <div class="causes-content">
                           <div class="causes-thumb">
                                <img src="{{ \App\Support\Media::url($cause->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $cause->title }}">
                                <a href="{{ url('/causes') }}" class="donate-btn">Donate Now<i class="ti-plus"></i></a>
                                <div class="progress">
                                    <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span class="wow cssanimation fadeInLeft">{{ $progress }}%</span></div>
                                </div>
                           </div>
                            <div class="causes-details">
                                <h3>{{ $cause->title }}</h3>
                                <p>{{ $cause->excerpt }}</p>
                                <div class="donation-box">
                                    <p><i class="ti-bar-chart"></i>Goal: {{ $cause->currency }} {{ number_format($goal) }}</p>
                                    <p><i class="ti-thumb-up"></i>Raised: {{ $cause->currency }} {{ number_format($raised) }}</p>
                                </div>
                                <a href="{{ url('/causes') }}" class="read-more">Read More</a>
                            </div>
                        </div>
                    </div><!-- /Causes -->
                    @empty
                    <div class="col-md-12 xs-padding">
                        <p>No active causes have been published yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section><!-- /Causes Section -->
        
        @include('site.partials.about-profile-cards')
        
        <section class="campaigns-section bd-bottom">
            <div class="container">
                <div class="row">
                    <div class="col-md-6 xs-padding">
                        <div class="campaigns-wrap">
                            <h4>{{ $featureCampaign?->subheading ?? 'Featured Campaigns' }}</h4>
                            <h2>{{ $featureCampaign?->heading ?? 'Build inclusive learning spaces for rural children.' }}</h2>
                            <p>{!! nl2br(e($featureCampaign?->body ?? 'Support school supplies, reading corners, teacher aids, and safe classroom upgrades for underserved communities.')) !!}</p>
                            <div class="progress">
                                <div class="progress-bar" role="progressbar" style="width: {{ $campaignProgress }}%;" aria-valuenow="{{ $campaignProgress }}" aria-valuemin="0" aria-valuemax="100"><span class="wow cssanimation fadeInLeft">{{ $campaignProgress }}%</span></div>
                            </div>
                            <div class="donation-box">
                                <h3><i class="ti-bar-chart"></i>Goal: {{ $featureCampaign?->contentValue('goal', '$450000') ?? '$450000' }}</h3>
                                <h3><i class="ti-thumb-up"></i>Raised: {{ $featureCampaign?->contentValue('raised', '$55000') ?? '$55000' }}</h3>
                            </div>
                            <a href="{{ $featureCampaign?->linkUrl('/causes') ?? url('/causes') }}" class="default-btn">{{ $featureCampaign?->button_label ?? 'Donate Now' }}</a>
                        </div>
                    </div>
                    <div class="col-md-6 xs-padding">
                        <div class="video-wrap">
                            <img src="{{ $featureCampaign?->imageUrl('assets/demo-images/causes/campaign-inclusive-learning.webp') ?? asset('assets/demo-images/causes/campaign-inclusive-learning.webp') }}" alt="Inclusive classroom learning space supported by X-NGO">
                            <div class="play">
                                <a class="img-popup" data-autoplay="true" data-vbtype="video" href="{{ $campaignVideoUrl }}"><i class="ti-control-play"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Featured Campaigns Section -->
        
        <section class="team-section bg-grey bd-bottom circle shape padding">
            <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>{{ $teamHeading?->heading ?? 'Meet Our Volunteers' }}</h2>
                    <span class="heading-border"></span>
                    <p>{!! nl2br(e($teamHeading?->body ?? 'Our field volunteers, coordinators, and partners keep community service moving.')) !!}</p>
                </div><!-- /Section Heading -->
                <div class="team-wrapper row">
                    <div class="col-lg-6 sm-padding">
                        <div class="team-wrap row">
                            @forelse($teamMembers as $member)
                            <div class="col-md-6">
                                <div class="team-details">
                                   <img src="{{ \App\Support\Media::url($member->image_path, 'assets/demo-images/defaults/default-portrait.webp') }}" alt="{{ $member->name }}, {{ $member->role }}">
                                    <div class="hover">
                                        <h3>{{ $member->name }} <span>{{ $member->role }}</span></h3>
                                    </div>
                                </div>
                            </div><!-- /Team -->
                            @empty
                            <div class="col-md-12">
                                <p>No team members have been published yet.</p>
                            </div>
                            @endforelse
                        </div>
                    </div>
                    <div class="col-lg-6 sm-padding">
                        <div class="team-content">
                            <h2>{{ $volunteerCta?->heading ?? 'Become a Volunteer?' }}</h2>
                            <h3>{{ $volunteerCta?->subheading ?? 'Join hands with us for a better life and beautiful future.' }}</h3>
                            <p>{!! nl2br(e($volunteerCta?->body ?? 'Your time, skill, and local knowledge can help X-NGO reach communities with dignity and accountability.')) !!}</p>
                            <ul class="check-list">
                                @foreach($volunteerBullets as $bullet)
                                <li><i class="fa fa-check"></i>{{ $bullet }}</li>
                                @endforeach
                            </ul>
                            <a href="{{ $volunteerCta?->linkUrl('/volunteers') ?? url('/volunteers') }}" class="default-btn">{{ $volunteerCta?->button_label ?? 'Join With Us' }}</a>
                        </div>
                    </div>
                </div>
            </div>
        </section><!-- /Team Section -->
        
        @include('site.partials.impact-counters')
       
        <section class="events-section bg-grey bd-bottom padding">
           <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>{{ $eventsHeading?->heading ?? 'Upcoming Events' }}</h2>
                    <span class="heading-border"></span>
                    <p>{!! nl2br(e($eventsHeading?->body ?? 'Join our outreaches, orientations, and public accountability sessions.')) !!}</p>
                </div><!-- /Section Heading -->
                <div id="event-carousel" class="events-wrap owl-Carousel">
                    @forelse($events as $event)
                    <div class="events-item">
                        <div class="event-thumb">
                           <img src="{{ \App\Support\Media::url($event->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $event->title }}">
                        </div>
                        <div class="event-details">
                            <h3>{{ $event->title }}</h3>
                            <div class="event-info">
                                <p><i class="ti-calendar"></i>Started On: {{ optional($event->starts_at)->format('M d, Y h:i A') ?? 'To be announced' }}.</p>
                                <p><i class="ti-location-pin"></i>{{ trim(($event->venue ? $event->venue.', ' : '').($event->state ?? '')) ?: 'Location to be announced' }}.</p>
                            </div>
                            <p>{{ $event->description }}</p>
                            <a href="{{ url('/events') }}" class="default-btn">Read More</a>
                        </div>
                    </div><!-- Event -->
                    @empty
                    <div class="events-item">
                        <div class="event-details">
                            <h3>No upcoming events yet.</h3>
                            <p>Publish an event in the admin panel to show it here.</p>
                        </div>
                    </div>
                    @endforelse
                </div>
           </div>
        </section><!-- Events Section -->
        
        <section class="testimonial-section bd-bottom padding">
            <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>{{ $testimonialsHeading?->heading ?? 'What People Say' }}</h2>
                    <span class="heading-border"></span>
                    <p>{!! nl2br(e($testimonialsHeading?->body ?? 'Help today because tomorrow you may be the one who needs more helping!')) !!}</p>
                </div><!-- /Section Heading -->
                <div id="testimonial-carousel" class="testimonial-carousel owl-carousel">
                    @forelse($testimonials as $testimonial)
                    <div class="testimonial-item">
                        <p>{{ $testimonial->quote }}</p>
                        <div class="testi-footer">
                           <img src="{{ \App\Support\Media::url($testimonial->image_path, 'assets/demo-images/defaults/default-portrait.webp') }}" alt="{{ $testimonial->name }}, {{ $testimonial->role }}">
                            <h4>{{ $testimonial->name }} <span>{{ $testimonial->role }}</span></h4>
                        </div>
                    </div>
                    @empty
                    <div class="testimonial-item">
                        <p>No testimonials have been published yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </section><!-- Testimonial Section -->
        
        <section class="blog-section bg-grey bd-bottom padding">
            <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>{{ $blogHeading?->heading ?? 'Recent Stories' }}</h2>
                    <span class="heading-border"></span>
                    <p>{!! nl2br(e($blogHeading?->body ?? 'Help today because tomorrow you may be the one who needs more helping!')) !!}</p>
                </div><!-- /Section Heading -->
                <div class="row">
                    <div class="col-lg-12 xs-padding">
                        <div class="blog-items grid-list row">
                            @forelse($posts as $post)
                            <div class="col-md-4 padding-15">
                                <div class="blog-post">
                                    <img src="{{ \App\Support\Media::url($post->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $post->title }}">
                                    <div class="blog-content">
                                        <span class="date"><i class="fa fa-clock-o"></i> {{ optional($post->published_at)->format('F d, Y') ?? 'Draft' }}</span>
                                        <h3><a href="{{ route('site.blog-single', $post->slug) }}">{{ $post->title }}</a></h3>
                                        <p>{{ $post->excerpt }}</p>
                                        <a href="{{ route('site.blog-single', $post->slug) }}" class="post-meta">Read More</a>
                                    </div>
                                </div>
                            </div><!-- Post -->
                            @empty
                            <div class="col-md-12 padding-15">
                                <p>No stories have been published yet.</p>
                            </div>
                            @endforelse
                        </div>
                    </div><!-- Blog Posts -->
                </div>
            </div>
        </section><!-- Blog Section -->
        
        <div class="sponsor-section bd-bottom">
            <div class="container">
                <ul id="sponsor-carousel" class="sponsor-items owl-carousel">
                    @forelse($sponsors as $sponsor)
                    <li class="sponsor-item">
                        <a href="{{ $sponsor->website_url ?: '#' }}" target="{{ $sponsor->website_url ? '_blank' : '_self' }}">
                            <img src="{{ \App\Support\Media::url($sponsor->logo_path, 'theme/img/sponsor-1.png') }}" alt="{{ $sponsor->name }} logo">
                        </a>
                    </li>
                    @empty
                    <li class="sponsor-item">
                        <img src="{{ asset('theme/img/sponsor-1.png') }}" alt="X-NGO partner logo">
                    </li>
                    @endforelse
                </ul>
            </div>
        </div><!-- ./Sponsor Section -->
        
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
