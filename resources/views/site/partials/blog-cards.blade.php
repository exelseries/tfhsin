@php $blogHeading = $blogHeading ?? $sections->get('blog-heading'); @endphp
<section class="blog-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $blogHeading?->heading ?? 'Latest News' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($blogHeading?->body ?? 'Programme milestones and updates from THSIN.')) !!}</p>
        </div>
        <div class="row">
            @forelse($posts as $post)
                <div class="col-md-4 col-sm-6 padding-15 mb-30 thsin-card-col">
                    <article class="thsin-card">
                        <img class="thsin-card-img" src="{{ $post->imageUrl() }}" alt="{{ $post->title }}">
                        <div class="thsin-card-body">
                            <p class="thsin-meta"><i class="fa fa-clock-o"></i> {{ optional($post->published_at)->format('F d, Y') ?? '' }}</p>
                            <h3><a href="{{ route('site.blog-single', $post->slug) }}">{{ $post->title }}</a></h3>
                            <p>{{ $post->excerpt }}</p>
                            <a href="{{ route('site.blog-single', $post->slug) }}" class="thsin-pill-btn">Read More <i class="ti-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-md-12 padding-15"><p>News will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
