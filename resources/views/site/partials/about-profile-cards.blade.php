@php
    $leaderProfile = $leaderProfile ?? $sections->get('leader-profile');
    $historyBlock = $historyBlock ?? $sections->get('history-card');
    $missionBlock = $missionBlock ?? $sections->get('mission-card');
@endphp
<section class="about-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-4 xs-padding">
                <div class="profile-wrap">
                    @if($leaderProfile?->image_path)
                        <img class="profile" src="{{ $leaderProfile->imageUrl() }}" alt="{{ $leaderProfile->heading }}">
                    @else
                        <img class="profile" src="{{ asset('images/thsin/logo.png') }}" alt="THSIN logo" style="background:#fff;padding:24px;">
                    @endif
                    <h3>{{ $leaderProfile?->heading ?? 'Justice Ulunta' }} <span>{{ $leaderProfile?->subheading ?? 'Executive Director, THSIN' }}</span></h3>
                    <p>{!! nl2br(e($leaderProfile?->body ?? 'Welcome to Twinning for Health Support Initiative Nigeria (THSIN). We partner with government, communities and development partners to strengthen health and social services for vulnerable children and their families.')) !!}</p>
                </div>
            </div>
            <div class="col-md-8 xs-padding">
                <div class="about-wrap row">
                    <div class="col-md-6 xs-padding">
                        @if($historyBlock?->image_path)<img src="{{ $historyBlock->imageUrl() }}" alt="{{ $historyBlock->heading }}">@endif
                        <h3>{{ $historyBlock?->heading ?? 'Our History' }}</h3>
                        <p>{!! nl2br(e($historyBlock?->body ?? 'THSIN was founded in February 2014 (RC 66993), transitioning from AIHA Nigeria operations begun in Enugu in 2009.')) !!}</p>
                        <a href="{{ $historyBlock?->linkUrl('/about') ?? url('/about') }}" class="default-btn">{{ $historyBlock?->button_label ?? 'Read More' }}</a>
                    </div>
                    <div class="col-md-6 xs-padding">
                        @if($missionBlock?->image_path)<img src="{{ $missionBlock->imageUrl() }}" alt="{{ $missionBlock->heading }}">@endif
                        <h3>{{ $missionBlock?->heading ?? 'Our Mandate' }}</h3>
                        <p>{!! nl2br(e($missionBlock?->body ?? 'We increase the number and quality of community-level social workers serving vulnerable children, and strengthen health and social service systems across Nigeria.')) !!}</p>
                        <a href="{{ $missionBlock?->linkUrl('/what-we-do') ?? url('/what-we-do') }}" class="default-btn">{{ $missionBlock?->button_label ?? 'What We Do' }}</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
