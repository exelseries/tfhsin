@php
    $leaderProfile = $leaderProfile ?? $sections->get('leader-profile');
    $historyBlock = $historyBlock ?? $sections->get('history-card');
    $missionBlock = $missionBlock ?? $sections->get('mission-card');
    // Justice Ulunta presenting at the 18-state ASW training (media catalog).
    // Fallback keeps the photo live before a re-seed; staff can swap a proper
    // portrait later via CMS Page Sections > Executive Director Welcome.
    $leaderImage = $leaderProfile?->image_path
        ? $leaderProfile->imageUrl()
        : asset('images/thsin/training-18-states-2024/harmonized-report-traini-01.jpg');
    $leaderBody = $leaderProfile?->body ?? 'Welcome to Twinning for Health Support Initiative Nigeria (THSIN). We partner with government, communities and development partners to strengthen health and social services for vulnerable children and their families.';
    $leaderParagraphs = collect(preg_split('/\R{2,}/', trim($leaderBody)))->filter()->values();
@endphp
<section class="about-section bd-bottom padding">
    <div class="container">
        <div class="row thsin-profile-row">
            <div class="col-md-4 col-sm-12 xs-padding mb-30 thsin-card-col">
                <article class="thsin-card thsin-ed-card">
                    <div class="thsin-card-media thsin-ed-media">
                        <img class="thsin-card-img" src="{{ $leaderImage }}" alt="Justice Ulunta, Executive Director of THSIN, presenting at the National Auxiliary Social Work Training" loading="lazy">
                    </div>
                    <div class="thsin-card-body">
                        <p class="thsin-meta">Executive Director Welcome</p>
                        <h3>{{ $leaderProfile?->heading ?? 'Justice Ulunta' }} <span>{{ $leaderProfile?->subheading ?? 'Executive Director, THSIN' }}</span></h3>
                        <p>{{ $leaderParagraphs->first() }}</p>
                        @if($leaderParagraphs->count() > 1)
                            <div id="ed-welcome-more" class="thsin-collapsible" hidden>
                                @foreach($leaderParagraphs->skip(1) as $paragraph)
                                    <p>{{ $paragraph }}</p>
                                @endforeach
                            </div>
                            <button type="button" class="thsin-pill-btn thsin-read-more-btn" aria-expanded="false" aria-controls="ed-welcome-more" data-read-more>
                                <span data-read-more-label>Read more</span> <i class="ti-arrow-down" aria-hidden="true"></i>
                            </button>
                        @endif
                    </div>
                </article>
            </div>
            <div class="col-md-8 col-sm-12 xs-padding">
                <div class="row thsin-profile-subrow">
                    <div class="col-md-6 col-sm-6 xs-padding mb-30 thsin-card-col">
                        <article class="thsin-card">
                            @if($historyBlock?->image_path)
                                <div class="thsin-card-media"><img class="thsin-card-img" src="{{ $historyBlock->imageUrl() }}" alt="{{ $historyBlock->heading }}" loading="lazy"></div>
                            @endif
                            <div class="thsin-card-body">
                                <h3>{{ $historyBlock?->heading ?? 'Our History' }}</h3>
                                <p>{!! nl2br(e($historyBlock?->body ?? 'THSIN was founded in February 2014 (RC 66993), transitioning from AIHA Nigeria operations begun in Enugu in 2009.')) !!}</p>
                                <a href="{{ $historyBlock?->linkUrl('/about') ?? url('/about') }}" class="thsin-pill-btn">{{ $historyBlock?->button_label ?? 'Read More' }} <i class="ti-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                    <div class="col-md-6 col-sm-6 xs-padding mb-30 thsin-card-col">
                        <article class="thsin-card">
                            @if($missionBlock?->image_path)
                                <div class="thsin-card-media"><img class="thsin-card-img" src="{{ $missionBlock->imageUrl() }}" alt="{{ $missionBlock->heading }}" loading="lazy"></div>
                            @endif
                            <div class="thsin-card-body">
                                <h3>{{ $missionBlock?->heading ?? 'Our Mandate' }}</h3>
                                <p>{!! nl2br(e($missionBlock?->body ?? 'We increase the number and quality of community-level social workers serving vulnerable children, and strengthen health and social service systems across Nigeria.')) !!}</p>
                                <a href="{{ $missionBlock?->linkUrl('/what-we-do') ?? url('/what-we-do') }}" class="thsin-pill-btn">{{ $missionBlock?->button_label ?? 'What We Do' }} <i class="ti-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
