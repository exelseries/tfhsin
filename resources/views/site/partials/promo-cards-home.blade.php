@php
    $promoSections = collect(['promo-1', 'promo-2', 'promo-3'])->map(fn ($key) => $sections->get($key));
@endphp

<section class="promo-section bd-bottom">
    <div class="promo-wrap">
       <div class="container">
            <div class="row">
                @foreach($promoSections as $index => $promo)
                <div class="col-md-4 col-sm-6 xs-padding">
                    <div class="promo-content">
                        <img src="{{ asset('theme/img/icon-'.($index + 1).'.png') }}" alt="{{ $promo?->heading ?? 'Program icon' }}">
                        <h3>{{ $promo?->heading ?? ['Make Donation', 'Fundraising', 'Become A Volunteer'][$index] }}</h3>
                        <p>{!! nl2br(e($promo?->body ?? ['Support transparent Nigerian causes through the CMS.', 'Organize donor-backed campaigns and community appeals.', 'Join field activities with clear tasks and safeguarding.'][$index])) !!}</p>
                        <a href="{{ $promo?->linkUrl('/causes') ?? url('/causes') }}">{{ $promo?->button_label ?? 'Read More' }}</a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</section><!-- /Promo Section -->
