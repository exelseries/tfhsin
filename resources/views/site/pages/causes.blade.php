@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'What We Do', 'subheading' => $sections->get('page-header')?->body ?? 'Five thematic areas guiding THSIN programmes'])
<section class="causes-section bd-bottom padding">
    <div class="container">
        @forelse($causes as $cause)
            <article id="{{ $cause->slug }}" class="row mb-40">
                <div class="col-md-5 xs-padding">
                    <img src="{{ $cause->imageUrl() }}" alt="{{ $cause->title }}" style="width:100%;height:300px;object-fit:cover;border-radius:6px;">
                </div>
                <div class="col-md-7 xs-padding">
                    <h2>{{ $cause->title }}</h2>
                    <span class="heading-border"></span>
                    <p><strong>{{ $cause->excerpt }}</strong></p>
                    {!! nl2br(e($cause->body)) !!}
                </div>
            </article>
        @empty
            <p>Thematic areas will be published here shortly.</p>
        @endforelse
    </div>
</section>
@include('site.partials.testimonials-section')
@include('site.partials.blog-cards')
@include('site.partials.footer')
