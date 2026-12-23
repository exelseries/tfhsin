@include('site.partials.head')
@include('site.partials.header')
@php
    $heroSlides = collect(['hero-slide-1', 'hero-slide-2', 'hero-slide-3'])
        ->map(fn ($key) => $sections->get($key))
        ->filter();
@endphp
<section class="slider-section">
    <div class="slider-wrapper">
        <div id="main-slider" class="nivoSlider">
            @forelse($heroSlides as $slide)
                <img src="{{ $slide->imageUrl() }}" alt="{{ $slide->heading }}" title="#slider-caption-{{ $loop->iteration }}">
            @empty
                <img src="{{ asset('images/thsin/logo.png') }}" alt="THSIN logo" title="#slider-caption-1">
            @endforelse
        </div>
        @forelse($heroSlides as $slide)
            <div id="slider-caption-{{ $loop->iteration }}" class="nivo-html-caption slider-caption">
                <div class="display-table"><div class="table-cell"><div class="container">
                    <div class="slider-text">
                        @if($slide->subheading)<h5>{{ $slide->subheading }}</h5>@endif
                        <h1>{{ $slide->heading }}</h1>
                        <p>{!! nl2br(e($slide->body)) !!}</p>
                        <a href="{{ $slide->linkUrl('/projects') }}" class="default-btn">{{ $slide->button_label ?? 'Our Projects' }}</a>
                        <a href="{{ url($slide->contentValue('secondary_button_url', '/about')) }}" class="default-btn thsin-btn-gold">{{ $slide->contentValue('secondary_button_label', 'About THSIN') }}</a>
                    </div>
                </div></div></div>
            </div>
        @empty
            <div id="slider-caption-1" class="nivo-html-caption slider-caption">
                <div class="display-table"><div class="table-cell"><div class="container">
                    <div class="slider-text">
                        <h5>RC 66993</h5>
                        <h1>Strengthening Health &amp; Social Services in Nigeria</h1>
                        <p>THSIN supports vulnerable children and their families through community-level social work, health linkage, protection, education and household economic strengthening.</p>
                        <a href="{{ url('/projects') }}" class="default-btn">Our Projects</a>
                        <a href="{{ url('/about') }}" class="default-btn thsin-btn-gold">About THSIN</a>
                    </div>
                </div></div></div>
            </div>
        @endforelse
    </div>
</section>
@include('site.partials.promo-cards-home')
@include('site.partials.about-profile-cards')
@include('site.partials.impact-counters')
@include('site.partials.causes-list')
@include('site.partials.projects-grid')
@include('site.partials.testimonials-section')
@include('site.partials.partners-strip')
@include('site.partials.blog-cards')
@include('site.partials.documents-list')
@include('site.partials.team-cta')
@include('site.partials.footer')
