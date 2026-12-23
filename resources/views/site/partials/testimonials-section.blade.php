@php $testimonialsHeading = $testimonialsHeading ?? $sections->get('testimonials-heading'); @endphp
<section class="testimonial-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $testimonialsHeading?->heading ?? 'Success Stories & Testimonials' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($testimonialsHeading?->body ?? 'Voices from the frontline workers and communities THSIN serves.')) !!}</p>
        </div>
        <div id="testimonial-carousel" class="testimonial-carousel owl-carousel">
            @forelse($testimonials as $testimonial)
                @php
                    $initials = collect(preg_split('/\s+/', trim(preg_replace('/[^A-Za-z ]/', '', $testimonial->name))))
                        ->filter()->take(2)->map(fn ($word) => strtoupper($word[0]))->implode('');
                @endphp
                <article class="testimonial-item thsin-testimonial-card">
                    <span class="thsin-quote-mark" aria-hidden="true"><i class="ti-quote-left"></i></span>
                    <p>{{ $testimonial->quote }}</p>
                    <div class="testi-footer">
                        @if($testimonial->image_path)
                            <img src="{{ $testimonial->imageUrl() }}" alt="{{ $testimonial->name }}" loading="lazy">
                        @else
                            <span class="thsin-avatar-initials" aria-hidden="true">{{ $initials }}</span>
                        @endif
                        <h4>{{ $testimonial->name }} <span>{{ $testimonial->role }}</span></h4>
                    </div>
                </article>
            @empty
                <div class="testimonial-item thsin-testimonial-card"><p>Stories will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
