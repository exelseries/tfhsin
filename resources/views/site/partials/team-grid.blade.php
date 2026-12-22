@php
    $teamHeading = $teamHeading ?? $sections->get('team-heading');
@endphp

<section class="team-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $teamHeading?->heading ?? 'Meet Our Volunteers' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($teamHeading?->body ?? 'Our field volunteers, coordinators, and partners keep community service moving.')) !!}</p>
        </div><!-- /Section Heading -->
        <div class="team-wrapper row">
            <div class="col-lg-12 sm-padding">
                <div class="team-wrap row">
                    @forelse($teamMembers as $member)
                    <div class="col-md-3 xs-padding">
                        <div class="team-details">
                           <img src="{{ \App\Support\Media::url($member->image_path, 'assets/demo-images/defaults/default-portrait.webp') }}" alt="{{ $member->name }}, {{ $member->role }}">
                            <div class="hover">
                                <h3>{{ $member->name }} <span>{{ $member->role }}</span></h3>
                            </div>
                        </div>
                    </div><!-- /Team -->
                    @empty
                    <div class="col-md-12 xs-padding">
                        <p>No team members have been published yet.</p>
                    </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</section><!-- /Team Section -->
