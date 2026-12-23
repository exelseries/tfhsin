@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'Projects', 'subheading' => $sections->get('page-header')?->body ?? 'Funded projects delivered with government, community and development partners since 2014'])
<section class="projects-section bd-bottom padding">
    <div class="container">
        <div class="row">
            @forelse($projects as $project)
                <div class="col-md-4 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card">
                        @include('site.partials.project-media', ['project' => $project])
                        <div class="thsin-card-body">
                            <p class="thsin-meta">{{ $project->period_label }}@if($project->coverage) &middot; {{ $project->coverage }}@endif</p>
                            <h3><a href="{{ route('site.project-single', $project->slug) }}">{{ $project->title }}</a></h3>
                            @if($project->funder)<p><strong>Funder / Lead Partner:</strong> {{ $project->funder }}</p>@endif
                            <p>{{ $project->summary }}</p>
                            @if($project->program_area)<span class="thsin-chip">{{ $project->program_area }}</span>@endif
                            <a href="{{ route('site.project-single', $project->slug) }}" class="thsin-pill-btn">View Project <i class="ti-arrow-right" aria-hidden="true"></i></a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-md-12"><p>Projects will be published here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
@include('site.partials.documents-list')
@include('site.partials.team-cta')
@include('site.partials.footer')
