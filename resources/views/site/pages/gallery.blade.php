@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'Gallery', 'subheading' => $sections->get('page-header')?->body ?? 'Real THSIN programme photography, matched to the projects where it was taken'])
<section class="gallery-section bd-bottom padding">
    <div class="container">
        <div class="row thsin-gallery-grid">
            @forelse($galleryItems as $item)
                <div class="col-md-4 col-sm-6 xs-padding mb-30">
                    <figure class="thsin-gallery-card">
                        <a href="{{ $item->imageUrl() }}" class="venobox" data-gall="thsin-gallery" title="{{ $item->caption ?: $item->title }}">
                            <img src="{{ $item->imageUrl() }}" alt="{{ $item->caption ?: $item->title }}">
                        </a>
                        <figcaption>
                            @if($item->category)<span class="thsin-chip">{{ $item->category }}</span>@endif
                            {{ $item->caption ?: $item->title }}
                        </figcaption>
                    </figure>
                </div>
            @empty
                <div class="col-md-12"><p>Gallery photos will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
@include('site.partials.footer')
