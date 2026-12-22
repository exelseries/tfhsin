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
                <div class="testimonial-item">
                    <p>{{ $testimonial->quote }}</p>
                    <div class="testi-footer">
                        @if($testimonial->image_path)
                            <img src="{{ $testimonial->imageUrl() }}" alt="{{ $testimonial->name }}">
                        @endif
                        <h4>{{ $testimonial->name }} <span>{{ $testimonial->role }}</span></h4>
                    </div>
                </div>
            @empty
                <div class="testimonial-item"><p>Stories will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
