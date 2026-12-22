@php
    $teamHeading = $teamHeading ?? $sections->get('team-heading');
    $volunteerCta = $volunteerCta ?? $sections->get('volunteer-cta');
    $volunteerBullets = $volunteerBullets ?? collect(range(1, 5))
        ->map(fn ($index) => $volunteerCta?->contentValue("bullet_{$index}"))
        ->filter()
        ->values();
@endphp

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
                        @forelse($volunteerBullets as $bullet)
                        <li><i class="fa fa-check"></i>{{ $bullet }}</li>
                        @empty
                        <li><i class="fa fa-check"></i>Community-first orientation and safeguarding guidance.</li>
                        <li><i class="fa fa-check"></i>Training and clear task ownership before deployment.</li>
                        <li><i class="fa fa-check"></i>Opportunities across education, health, livelihood, and outreach.</li>
                        <li><i class="fa fa-check"></i>No joining fee. Service is open to committed volunteers.</li>
                        @endforelse
                    </ul>
                    <a href="{{ $volunteerCta?->linkUrl('/volunteers') ?? url('/volunteers') }}" class="default-btn">{{ $volunteerCta?->button_label ?? 'Join With Us' }}</a>
                </div>
            </div>
        </div>
    </div>
</section><!-- /Team Section -->
