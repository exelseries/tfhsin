@php
    $blogHeading = $blogHeading ?? $sections->get('blog-heading');
@endphp

<section class="blog-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $blogHeading?->heading ?? 'Recent Stories' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($blogHeading?->body ?? 'Read updates from programs, communities, and impact reporting.')) !!}</p>
        </div><!-- /Section Heading -->
        <div class="row">
            <div class="col-lg-12 xs-padding">
                <div class="blog-items grid-list row">
                    @forelse($posts as $post)
                    <div class="col-md-4 padding-15">
                        <div class="blog-post">
                            <img src="{{ \App\Support\Media::url($post->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $post->title }}">
                            <div class="blog-content">
                                <span class="date"><i class="fa fa-clock-o"></i> {{ optional($post->published_at)->format('F d, Y') ?? 'Draft' }}</span>
                                <h3><a href="{{ route('site.blog-single', $post->slug) }}">{{ $post->title }}</a></h3>
                                <p>{{ $post->excerpt }}</p>
                                <a href="{{ route('site.blog-single', $post->slug) }}" class="post-meta">Read More</a>
                            </div>
                        </div>
                    </div><!-- Post -->
                    @empty
                    <div class="col-md-12 padding-15">
                        <p>No stories have been published yet.</p>
                    </div>
                    @endforelse
                </div>
            </div><!-- Blog Posts -->
        </div>
    </div>
</section><!-- Blog Section -->
