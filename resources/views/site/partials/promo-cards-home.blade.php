@php
    $promoSections = collect(['promo-1', 'promo-2', 'promo-3'])->map(fn ($key) => $sections->get($key));
    // Fallback photos are already-seeded, project-matched images so the cards
    // look right even before a re-seed writes image_path for the promos.
    $promoDefaults = [
        ['heading' => 'What We Do', 'body' => 'Five thematic areas for vulnerable children and families.', 'button' => 'Read More', 'url' => '/what-we-do', 'icon' => 'ti-heart', 'image' => 'images/thsin/training-18-states-2024/harmonized-report-traini-04.jpg', 'alt' => 'Participants at the National Auxiliary Social Work Training across 18 states, 2024'],
        ['heading' => 'Our Projects', 'body' => 'Funded projects delivered across Nigeria since 2014.', 'button' => 'Read More', 'url' => '/projects', 'icon' => 'ti-briefcase', 'image' => 'images/thsin/borno-stresw2-advocacy/report-stakeholders-foru-01.jpg', 'alt' => 'STRES-W2 stakeholders forum group photograph, Borno State'],
        ['heading' => 'Partner With Us', 'body' => 'Work with THSIN to strengthen health and social services.', 'button' => 'Contact Us', 'url' => '/contact', 'icon' => 'ti-comments', 'image' => 'images/thsin/borno-stresw2-advocacy/report-advocacy-meeting--06.jpg', 'alt' => 'Advocacy meeting with government partners under STRES-W2, Borno State'],
    ];
@endphp
<section class="promo-section bd-bottom">
    <div class="container">
        <div class="row thsin-promo-row">
            @foreach($promoSections as $index => $promo)
                @php $default = $promoDefaults[$index]; @endphp
                <div class="col-md-4 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card thsin-promo-card">
                        <div class="thsin-card-media">
                            <img class="thsin-card-img" src="{{ $promo?->image_path ? $promo->imageUrl() : asset($default['image']) }}" alt="{{ $default['alt'] }}" loading="lazy">
                            <span class="thsin-icon-chip" aria-hidden="true"><i class="{{ $default['icon'] }}"></i></span>
                        </div>
                        <div class="thsin-card-body">
                            <h3>{{ $promo?->heading ?? $default['heading'] }}</h3>
                            <p>{!! nl2br(e($promo?->body ?? $default['body'])) !!}</p>
                            <a href="{{ $promo?->linkUrl($default['url']) ?? url($default['url']) }}" class="thsin-pill-btn">{{ $promo?->button_label ?? $default['button'] }} <i class="ti-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
