@php $teamHeading = $teamHeading ?? $sections->get('team-heading'); @endphp
<section class="team-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $teamHeading?->heading ?? 'Our Leadership' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($teamHeading?->body ?? 'THSIN is led by its Executive Director, supported by technical and non-technical staff, Community Case Managers and volunteers.')) !!}</p>
        </div>
        <div class="row">
            @forelse($teamMembers as $member)
                <div class="col-md-3 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card">
                        @if($member->image_path)
                            <img class="thsin-card-img" src="{{ $member->imageUrl() }}" alt="{{ $member->name }}, {{ $member->role }}">
                        @endif
                        <div class="thsin-card-body text-center">
                            <h3>{{ $member->name }}</h3>
                            <p class="thsin-meta">{{ $member->role }}</p>
                            @if($member->bio)<p>{{ $member->bio }}</p>@endif
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-md-12 xs-padding"><p>Leadership profiles will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
