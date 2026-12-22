@php
    $eventsHeading = $eventsHeading ?? $sections->get('events-heading');
@endphp

<section class="events-section bg-grey bd-bottom padding">
   <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $eventsHeading?->heading ?? 'Upcoming Events' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($eventsHeading?->body ?? 'Join our outreaches, orientations, and public accountability sessions.')) !!}</p>
        </div><!-- /Section Heading -->
        <div id="event-carousel" class="events-wrap owl-Carousel">
            @forelse($events as $event)
            <div class="events-item">
                <div class="event-thumb">
                   <img src="{{ \App\Support\Media::url($event->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $event->title }}">
                </div>
                <div class="event-details">
                    <h3>{{ $event->title }}</h3>
                    <div class="event-info">
                        <p><i class="ti-calendar"></i>Started On: {{ optional($event->starts_at)->format('M d, Y h:i A') ?? 'To be announced' }}.</p>
                        <p><i class="ti-location-pin"></i>{{ trim(($event->venue ? $event->venue.', ' : '').($event->state ?? '')) ?: 'Location to be announced' }}.</p>
                    </div>
                    <p>{{ $event->description }}</p>
                    <a href="{{ url('/events') }}" class="default-btn">Read More</a>
                </div>
            </div><!-- Event -->
            @empty
            <div class="events-item">
                <div class="event-details">
                    <h3>No upcoming events yet.</h3>
                    <p>Publish an event in the admin panel to show it here.</p>
                </div>
            </div>
            @endforelse
        </div>
   </div>
</section><!-- Events Section -->
