@php $projectsHeading = $projectsHeading ?? $sections->get('projects-heading'); @endphp
<section class="projects-section bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $projectsHeading?->heading ?? 'Featured Projects' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($projectsHeading?->body ?? 'Funded projects delivered with government, community and development partners since 2014.')) !!}</p>
        </div>
        <div class="row">
            @forelse($projects as $project)
                <div class="col-md-4 xs-padding mb-30">
                    <article class="thsin-card">
                        <img class="thsin-card-img" src="{{ $project->imageUrl() }}" alt="{{ $project->title }}">
                        <div class="thsin-card-body">
                            <p class="thsin-meta">{{ $project->period_label }}@if($project->coverage) &middot; {{ $project->coverage }}@endif</p>
                            <h3><a href="{{ route('site.project-single', $project->slug) }}">{{ $project->title }}</a></h3>
                            <p>{{ $project->summary }}</p>
                            @if($project->program_area)<span class="thsin-chip">{{ $project->program_area }}</span>@endif
                            <a href="{{ route('site.project-single', $project->slug) }}" class="read-more">View Project</a>
                        </div>
                    </article>
                </div>
            @empty
                <div class="col-md-12 xs-padding"><p>Projects will be published here shortly.</p></div>
            @endforelse
        </div>
        <div class="text-center mt-20">
            <a href="{{ url('/projects') }}" class="default-btn">All Projects</a>
        </div>
    </div>
</section>
