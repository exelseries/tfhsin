@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'News'])
<section class="blog-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-8 xs-padding">
                <article>
                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" style="width:100%;max-height:460px;object-fit:cover;border-radius:6px;">
                    <p class="thsin-meta mt-20"><i class="fa fa-clock-o"></i> {{ optional($post->published_at)->format('F d, Y') }} @if($post->author)&middot; {{ $post->author }}@endif</p>
                    <h2>{{ $post->title }}</h2>
                    <span class="heading-border"></span>
                    <p><strong>{{ $post->excerpt }}</strong></p>
                    {!! nl2br(e($post->body)) !!}
                </article>
            </div>
            <div class="col-md-4 xs-padding">
                @include('site.partials.blog-sidebar')
            </div>
        </div>
    </div>
</section>
@include('site.partials.testimonials-section')
@include('site.partials.footer')
