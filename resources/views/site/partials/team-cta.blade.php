@php $volunteerCta = $volunteerCta ?? $sections->get('volunteer-cta'); @endphp
<section class="cta-section bd-bottom padding">
    <div class="container text-center">
        <h2>{{ $volunteerCta?->heading ?? 'Partner With THSIN' }}</h2>
        <p>{!! nl2br(e($volunteerCta?->body ?? 'Government agencies, institutions, communities and development partners — work with us to strengthen health and social services for vulnerable children across Nigeria.')) !!}</p>
        <a href="{{ $volunteerCta?->linkUrl('/contact') ?? url('/contact') }}" class="default-btn">{{ $volunteerCta?->button_label ?? 'Contact Us' }}</a>
    </div>
</section>
