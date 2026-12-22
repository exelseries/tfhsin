@php
    $causesHeading = $causesHeading ?? $sections->get('causes-heading');
@endphp

<section class="causes-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>{{ $causesHeading?->heading ?? 'Recent Causes' }}</h2>
            <span class="heading-border"></span>
            <p>{!! nl2br(e($causesHeading?->body ?? 'Nigeria-focused campaigns you can support through transparent giving and field reporting.')) !!}</p>
        </div><!-- /Section Heading -->
        <div class="causes-wrap row">
            @forelse($causes as $cause)
            @php
                $goal = (float) $cause->goal_amount;
                $raised = (float) $cause->raised_amount;
                $progress = $goal > 0 ? min(100, round(($raised / $goal) * 100)) : 0;
            @endphp
            <div class="col-md-4 xs-padding">
                <div class="causes-content">
                   <div class="causes-thumb">
                        <img src="{{ \App\Support\Media::url($cause->image_path, 'assets/demo-images/defaults/default-card-image.webp') }}" alt="{{ $cause->title }}">
                        <a href="{{ url('/causes') }}" class="donate-btn">{{ $site['donate_button_label'] ?? 'Donate Now' }}<i class="ti-plus"></i></a>
                        <div class="progress">
                            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100"><span class="wow cssanimation fadeInLeft">{{ $progress }}%</span></div>
                        </div>
                   </div>
                    <div class="causes-details">
                        <h3>{{ $cause->title }}</h3>
                        <p>{{ $cause->excerpt }}</p>
                        <div class="donation-box">
                            <p><i class="ti-bar-chart"></i>Goal: {{ $cause->currency }} {{ number_format($goal) }}</p>
                            <p><i class="ti-thumb-up"></i>Raised: {{ $cause->currency }} {{ number_format($raised) }}</p>
                        </div>
                        <a href="{{ url('/causes') }}" class="read-more">Read More</a>
                    </div>
                </div>
            </div><!-- /Causes -->
            @empty
            <div class="col-md-12 xs-padding">
                <p>No active causes have been published yet.</p>
            </div>
            @endforelse
        </div>
    </div>
</section><!-- /Causes Section -->
