<div class="sidebar-wrap">
    <div class="sidebar-widget mb-50">
        <h4>Search Posts</h4>
        <form action="{{ route('site.blog') }}" class="search-form">
            <input type="text" name="q" class="form-control" placeholder="Type here">
            <button class="search-btn" type="submit"><i class="fa fa-search"></i></button>
        </form>
    </div>
    <div class="sidebar-widget mb-50">
        <h4>Program Areas</h4>
        <ul class="cat-list">
            <li><a href="{{ url('/causes') }}">Education</a><span>{{ $footerCauses->count() }}</span></li>
            <li><a href="{{ url('/causes') }}">Health</a><span>{{ $footerCauses->count() }}</span></li>
            <li><a href="{{ url('/gallery') }}">Field Gallery</a><span>{{ $sponsors->count() }}</span></li>
            <li><a href="{{ url('/events') }}">Events</a><span>{{ $posts->count() }}</span></li>
        </ul>
    </div><!-- Categories -->
    <div class="sidebar-widget mb-50">
        <h4>Recent Posts</h4>
        <ul class="recent-posts">
            @forelse($posts->take(5) as $recentPost)
            <li>
                <img src="{{ \App\Support\Media::url($recentPost->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $recentPost->title }} thumbnail">
                <div>
                    <h4><a href="{{ route('site.blog-single', $recentPost->slug) }}">{{ $recentPost->title }}</a></h4>
                    <span class="date"><i class="fa fa-clock-o"></i> {{ optional($recentPost->published_at)->format('F d, Y') ?? 'Draft' }}</span>
                </div>
            </li>
            @empty
            <li>Publish stories in the admin.</li>
            @endforelse
        </ul>
    </div><!-- Recent Posts -->
    <div class="sidebar-widget mb-50">
        <h4>Tags</h4>
        <ul class="tags">
            <li><a href="{{ url('/blog') }}">Impact</a></li>
            <li><a href="{{ url('/blog') }}">Donors</a></li>
            <li><a href="{{ url('/blog') }}">Volunteers</a></li>
            <li><a href="{{ url('/blog') }}">Education</a></li>
            <li><a href="{{ url('/blog') }}">Nigeria</a></li>
            <li><a href="{{ url('/blog') }}">Reports</a></li>
        </ul>
    </div><!-- Tag -->
</div><!-- /Sidebar Wrapper -->
