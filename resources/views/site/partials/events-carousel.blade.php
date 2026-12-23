@php
    $eventsHeading = $eventsHeading ?? $sections->get('events-heading');
    $upcomingEvents = $events->filter(fn ($event) => $event->starts_at && $event->starts_at->isFuture());
    $pastEvents = $events->filter(fn ($event) => ! $event->starts_at || $event->starts_at->isPast());
@endphp
<section class="events-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $eventsHeading?->heading ?? 'Events & Programme Highlights' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($eventsHeading?->body ?? 'Trainings, advocacy meetings and programme milestones.')) !!}</p>
        </div>
        @if($upcomingEvents->isEmpty())
            <p class="text-center mb-40">No upcoming public events are currently scheduled. Please contact us for partnership and training enquiries.</p>
        @endif
        <div class="row">
            @foreach($events as $event)
                <div class="col-md-4 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card">
                        <img class="thsin-card-img" src="{{ $event->imageUrl() }}" alt="{{ $event->title }}">
                        <div class="thsin-card-body">
                            <p class="thsin-meta"><i class="ti-calendar"></i> {{ optional($event->starts_at)->format('M d, Y') ?? 'Date to be announced' }}</p>
                            <h3>{{ $event->title }}</h3>
                            <p><i class="ti-location-pin"></i> {{ trim(($event->venue ? $event->venue.', ' : '').($event->state ?? '')) ?: 'Nigeria' }}</p>
                            <p>{{ $event->description }}</p>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
