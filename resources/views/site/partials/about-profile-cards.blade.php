@php
    $leaderProfile = $leaderProfile ?? $sections->get('leader-profile');
    $historyBlock = $historyBlock ?? $sections->get('history-card');
    $missionBlock = $missionBlock ?? $sections->get('mission-card');
    // Colour portrait of Justice Ulunta supplied by Faithful (2026-12-23).
    // The old seeded group/training photo is overridden so the portrait shows
    // immediately on deploy; any other staff CMS upload is respected.
    $leaderPortrait = asset('images/thsin/justice-ulunta-executive-director.jpg');
    $leaderImage = ($leaderProfile?->image_path && !str_contains($leaderProfile->image_path, 'harmonized-report-traini-01'))
        ? $leaderProfile->imageUrl()
        : $leaderPortrait;
    $leaderBody = $leaderProfile?->body ?? 'Welcome to Twinning for Health Support Initiative Nigeria (THSIN). We partner with government, communities and development partners to strengthen health and social services for vulnerable children and their families.';
    $leaderParagraphs = collect(preg_split('/\R{2,}/', trim($leaderBody)))->filter()->values();
@endphp
<section class="about-section bd-bottom padding">
    <div class="container">
        <div class="row thsin-profile-row">
            <div class="col-md-4 col-sm-12 xs-padding mb-30 thsin-card-col">
                <article class="thsin-card thsin-ed-card">
                    <div class="thsin-card-media thsin-ed-media">
                        <img class="thsin-card-img" src="{{ $leaderImage }}" alt="Justice Ulunta, Executive Director of THSIN" loading="lazy">
                    </div>
                    <div class="thsin-card-body">
                        <p class="thsin-meta">Executive Director Welcome</p>
                        <h3>{{ $leaderProfile?->heading ?? 'Justice Ulunta' }} <span>{{ $leaderProfile?->subheading ?? 'Executive Director, THSIN' }}</span></h3>
                        <p>{{ $leaderParagraphs->first() }}</p>
                        @if($leaderParagraphs->count() > 1)
                            {{-- Native details/summary: works even if theme JS fails or is cached --}}
                            <details class="thsin-ed-details">
                                <summary class="thsin-pill-btn thsin-read-more-btn">
                                    <span class="thsin-read-more-open">Read more</span><span class="thsin-read-more-close">Read less</span> <i class="ti-arrow-down" aria-hidden="true"></i>
                                </summary>
                                <div class="thsin-collapsible">
                                    @foreach($leaderParagraphs->skip(1) as $paragraph)
                                        <p>{{ $paragraph }}</p>
                                    @endforeach
                                </div>
                            </details>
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
                                <a href="{{ $historyBlock?->linkUrl('/about') ?? url('/about') }}" class="thsin-pill-btn thsin-card-footer-link">{{ $historyBlock?->button_label ?? 'Read More' }} <i class="ti-arrow-right" aria-hidden="true"></i></a>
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
                                <a href="{{ $missionBlock?->linkUrl('/what-we-do') ?? url('/what-we-do') }}" class="thsin-pill-btn thsin-card-footer-link">{{ $missionBlock?->button_label ?? 'What We Do' }} <i class="ti-arrow-right" aria-hidden="true"></i></a>
                            </div>
                        </article>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
