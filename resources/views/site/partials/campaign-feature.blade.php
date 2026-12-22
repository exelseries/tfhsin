@php
    $featureCampaign = $featureCampaign ?? $sections->get('campaign-feature');
    $campaignProgress = (int) ($campaignProgress ?? ($featureCampaign?->contentValue('progress', 35) ?? 35));
    $campaignVideoUrl = $campaignVideoUrl ?? ($featureCampaign?->contentValue('video_url', 'https://www.youtube.com/watch?v=_IlLwfC2dNc') ?? 'https://www.youtube.com/watch?v=_IlLwfC2dNc');
@endphp

<section class="campaigns-section bd-bottom">
    <div class="container">
        <div class="row">
            <div class="col-md-6 xs-padding">
                <div class="campaigns-wrap">
                    <h4>{{ $featureCampaign?->subheading ?? 'Featured Campaigns' }}</h4>
                    <h2>{{ $featureCampaign?->heading ?? 'Build inclusive learning spaces for rural children.' }}</h2>
                    <p>{!! nl2br(e($featureCampaign?->body ?? 'Support school supplies, reading corners, teacher aids, and safe classroom upgrades for underserved communities.')) !!}</p>
                    <div class="progress">
                        <div class="progress-bar" role="progressbar" style="width: {{ $campaignProgress }}%;" aria-valuenow="{{ $campaignProgress }}" aria-valuemin="0" aria-valuemax="100"><span class="wow cssanimation fadeInLeft">{{ $campaignProgress }}%</span></div>
                    </div>
                    <div class="donation-box">
                        <h3><i class="ti-bar-chart"></i>Goal: {{ $featureCampaign?->contentValue('goal', 'NGN 15,000,000') ?? 'NGN 15,000,000' }}</h3>
                        <h3><i class="ti-thumb-up"></i>Raised: {{ $featureCampaign?->contentValue('raised', 'NGN 6,300,000') ?? 'NGN 6,300,000' }}</h3>
                    </div>
                    <a href="{{ $featureCampaign?->linkUrl('/causes') ?? url('/causes') }}" class="default-btn">{{ $featureCampaign?->button_label ?? 'Donate Now' }}</a>
                </div>
            </div>
            <div class="col-md-6 xs-padding">
                <div class="video-wrap">
                    <img src="{{ $featureCampaign?->imageUrl('assets/demo-images/causes/campaign-inclusive-learning.webp') ?? asset('assets/demo-images/causes/campaign-inclusive-learning.webp') }}" alt="Inclusive classroom learning space supported by X-NGO">
                    <div class="play">
                        <a class="img-popup" data-autoplay="true" data-vbtype="video" href="{{ $campaignVideoUrl }}"><i class="ti-control-play"></i></a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section><!-- /Featured Campaigns Section -->
