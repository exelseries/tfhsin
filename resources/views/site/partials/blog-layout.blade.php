@php
    $sidebarPosition = $sidebarPosition ?? 'right';
@endphp

<section class="blog-section bg-grey padding">
    <div class="container">
        <div class="row {{ $sidebarPosition === 'left' ? 'left-sidebar' : '' }}">
            @if($sidebarPosition === 'left')
            <div class="col-lg-3 xs-padding">
                @include('site.partials.blog-sidebar')
            </div>
            @endif

            <div class="col-lg-9 xs-padding">
                <div class="blog-items row">
                    @forelse($posts as $post)
                    <div class="col-md-6 padding-15">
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

            @if($sidebarPosition !== 'left')
            <div class="col-lg-3 xs-padding">
                @include('site.partials.blog-sidebar')
            </div>
            @endif
        </div>
    </div>
</section><!-- /Blog Section -->
