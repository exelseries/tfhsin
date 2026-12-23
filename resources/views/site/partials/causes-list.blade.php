@php $causesHeading = $causesHeading ?? $sections->get('causes-heading'); @endphp
<section class="causes-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $causesHeading?->heading ?? 'What We Do' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($causesHeading?->body ?? 'Five thematic areas guiding THSIN programmes for vulnerable children and their families.')) !!}</p>
        </div>
        <div class="row">
            @forelse($causes as $cause)
                <div class="col-md-4 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card">
                        <img class="thsin-card-img" src="{{ $cause->imageUrl() }}" alt="{{ $cause->title }}">
                        <div class="thsin-card-body">
                            <h3>{{ $cause->title }}</h3>
                            <p>{{ $cause->excerpt }}</p>
                            <a href="{{ url('/what-we-do') }}#{{ $cause->slug }}" class="thsin-pill-btn">Learn More <i class="ti-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-md-12 xs-padding"><p>Thematic areas will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
