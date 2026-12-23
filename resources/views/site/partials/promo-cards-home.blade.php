@php $promoSections = collect(['promo-1', 'promo-2', 'promo-3'])->map(fn ($key) => $sections->get($key)); @endphp
<section class="promo-section bd-bottom">
    <div class="promo-wrap">
        <div class="container">
            <div class="row">
                @foreach($promoSections as $index => $promo)
                    <div class="col-md-4 col-sm-6 xs-padding">
                        <div class="promo-content">
                            <h3>{{ $promo?->heading ?? ['What We Do', 'Our Projects', 'Partner With Us'][$index] }}</h3>
                            <p>{!! nl2br(e($promo?->body ?? ['Five thematic areas for vulnerable children and families.', 'Funded projects delivered across Nigeria since 2014.', 'Work with THSIN to strengthen health and social services.'][$index])) !!}</p>
                            <a href="{{ $promo?->linkUrl(['/what-we-do', '/projects', '/contact'][$index]) ?? url(['/what-we-do', '/projects', '/contact'][$index]) }}">{{ $promo?->button_label ?? 'Read More' }}</a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
</section>
