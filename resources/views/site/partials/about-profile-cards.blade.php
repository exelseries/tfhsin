@php
    $leaderProfile = $leaderProfile ?? $sections->get('leader-profile');
    $historyBlock = $historyBlock ?? $sections->get('history-card');
    $missionBlock = $missionBlock ?? $sections->get('mission-card');
@endphp

<section class="about-section bd-bottom shape circle padding">
    <div class="container">
        <div class="row">
           <div class="col-md-4 xs-padding">
                <div class="profile-wrap">
                    <img class="profile" src="{{ $leaderProfile?->imageUrl('assets/demo-images/team/team-executive-director.webp') ?? asset('assets/demo-images/team/team-executive-director.webp') }}" alt="{{ $leaderProfile?->heading ?? 'Executive director portrait' }}">
                    <h3>{{ $leaderProfile?->heading ?? 'Amina Bello' }} <span>{{ $leaderProfile?->subheading ?? 'Executive Director of '.($site['site_name'] ?? 'X-NGO').'.' }}</span></h3>
                    <p>{!! nl2br(e($leaderProfile?->body ?? 'We coordinate community programs with transparency, volunteer care, and measurable impact for Nigerian families.')) !!}</p>
                    <img src="{{ asset('theme/img/sign.png') }}" alt="signature">
                </div>
            </div>
            <div class="col-md-8 xs-padding">
                <div class="about-wrap row">
                    <div class="col-md-6 xs-padding">
                        <img src="{{ $historyBlock?->imageUrl('assets/demo-images/about/about-history-outreach.webp') ?? asset('assets/demo-images/about/about-history-outreach.webp') }}" alt="{{ $historyBlock?->heading ?? 'Community outreach planning materials' }}">
                        <h3>{{ $historyBlock?->heading ?? 'Our History' }}</h3>
                        <p>{!! nl2br(e($historyBlock?->body ?? 'X-NGO began as a volunteer-led response to community education and health needs.')) !!}</p>
                        <a href="{{ $historyBlock?->linkUrl('/about') ?? url('/about') }}" class="default-btn">{{ $historyBlock?->button_label ?? 'Read More' }}</a>
                    </div>
                    <div class="col-md-6 xs-padding">
                        <img src="{{ $missionBlock?->imageUrl('assets/demo-images/about/about-mission-planning.webp') ?? asset('assets/demo-images/about/about-mission-planning.webp') }}" alt="{{ $missionBlock?->heading ?? 'NGO staff planning project locations' }}">
                        <h3>{{ $missionBlock?->heading ?? 'Our Mission' }}</h3>
                        <p>{!! nl2br(e($missionBlock?->body ?? 'We connect people, funding, and local knowledge to practical community projects.')) !!}</p>
                        <a href="{{ $missionBlock?->linkUrl('/about') ?? url('/about') }}" class="default-btn">{{ $missionBlock?->button_label ?? 'Read More' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- /About Cards Section -->
