<div class="sidebar-wrap">
    <div class="sidebar-widget mb-50">
        <h4>Explore</h4>
        <ul class="cat-list">
            <li><a href="{{ url('/what-we-do') }}">What We Do</a></li>
            <li><a href="{{ url('/projects') }}">Projects</a></li>
            <li><a href="{{ url('/gallery') }}">Gallery</a></li>
            <li><a href="{{ url('/events') }}">Events</a></li>
        </ul>
    </div>
    <div class="sidebar-widget mb-50">
        <h4>Recent News</h4>
        <ul class="recent-posts">
            @forelse($posts->take(5) as $recentPost)
                <li>
                    <img src="{{ $recentPost->imageUrl() }}" alt="{{ $recentPost->title }}">
                    <div>
                        <h4><a href="{{ route('site.blog-single', $recentPost->slug) }}">{{ $recentPost->title }}</a></h4>
                        <span class="date"><i class="fa fa-clock-o"></i> {{ optional($recentPost->published_at)->format('F d, Y') ?? '' }}</span>
                    </div>
                </li>
            @empty
                <li>News will be published here shortly.</li>
            @endforelse
        </ul>
    </div>
</div>
