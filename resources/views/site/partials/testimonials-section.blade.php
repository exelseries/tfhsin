@php
    $testimonialsHeading = $testimonialsHeading ?? $sections->get('testimonials-heading');
@endphp

<section class="testimonial-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $testimonialsHeading?->heading ?? 'What People Say' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($testimonialsHeading?->body ?? 'Partners, donors, and volunteers share how organized field work builds trust.')) !!}</p>
        </div><!-- /Section Heading -->
        <div id="testimonial-carousel" class="testimonial-carousel owl-carousel">
            @forelse($testimonials as $testimonial)
            <div class="testimonial-item">
                <p>{{ $testimonial->quote }}</p>
                <div class="testi-footer">
                   <img src="{{ \App\Support\Media::url($testimonial->image_path, 'assets/demo-images/defaults/default-portrait.webp') }}" alt="{{ $testimonial->name }}, {{ $testimonial->role }}">
                    <h4>{{ $testimonial->name }} <span>{{ $testimonial->role }}</span></h4>
                </div>
            </div>
            @empty
            <div class="testimonial-item">
                <p>No testimonials have been published yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section><!-- Testimonial Section -->
