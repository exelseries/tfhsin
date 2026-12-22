@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => $project->title, 'subheading' => trim(($project->period_label ?? '').' '.($project->coverage ? '· '.$project->coverage : ''))])
<section class="project-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-8 xs-padding">
                <img src="{{ $project->imageUrl() }}" alt="{{ $project->title }}" style="width:100%;max-height:460px;object-fit:cover;border-radius:6px;">
                <h2 class="mt-30">About This Project</h2>
                <span class="heading-border"></span>
                <p><strong>{{ $project->summary }}</strong></p>
                {!! nl2br(e($project->description)) !!}
                @if(!empty($project->achievements))
                    <h3 class="mt-30">Key Achievements</h3>
                    <ul class="check-list">
                        @foreach($project->achievements as $achievement)
                            <li><i class="fa fa-check"></i>{{ $achievement }}</li>
                        @endforeach
                    </ul>
                @endif
                @if(!empty($project->galleryItems()))
                    <h3 class="mt-30">Project Gallery</h3>
                    <div class="row thsin-gallery-grid">
                        @foreach($project->galleryItems() as $item)
                            <div class="col-md-6 xs-padding">
                                <figure>
                                    <img src="{{ \App\Support\Media::url($item['path'], 'images/thsin/logo.png') }}" alt="{{ $item['caption'] ?: $project->title }}">
                                    @if($item['caption'])<figcaption>{{ $item['caption'] }}</figcaption>@endif
                                </figure>
                            </div>
                        @endforeach
                    </div>
                @endif
            </div>
            <div class="col-md-4 xs-padding">
                <dl class="thsin-project-facts">
                    @if($project->funder)<dt>Funder / Lead Partner</dt><dd>{{ $project->funder }}</dd>@endif
                    @if($project->partners)<dt>Partners</dt><dd>{{ $project->partners }}</dd>@endif
                    @if($project->coverage)<dt>Geographic Coverage</dt><dd>{{ $project->coverage }}</dd>@endif
                    @if($project->period_label)<dt>Period</dt><dd>{{ $project->period_label }}</dd>@endif
                    @if($project->program_area)<dt>Thematic Area</dt><dd>{{ $project->program_area }}</dd>@endif
                    <dt>Status</dt><dd>{{ ucfirst($project->status) }}</dd>
                </dl>
                <a href="{{ url('/projects') }}" class="default-btn mt-20">All Projects</a>
                <a href="{{ url('/contact') }}" class="default-btn thsin-btn-gold mt-20">Partner With Us</a>
            </div>
        </div>
    </div>
</section>
@if($projects->isNotEmpty())
    @include('site.partials.projects-grid')
@endif
@include('site.partials.footer')
