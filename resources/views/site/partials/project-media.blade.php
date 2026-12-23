@php
    // Real photo only. ASWIP/SMILE/STEER have no verified matched photo in the
    // repo yet, so they get an intentional branded panel instead of the logo
    // stretched as a cover image or a wrong-project photo.
    $projectImage = trim((string) ($project->image_path ?? ''));
    if ($projectImage === '' && $project->slug === '4gates-ovc-project') {
        // 4GATES startup-kit presentation, Enugu North 2022 (source report 07).
        $projectImage = 'images/thsin/startup-kits-2022/retirement-presentation--03.jpg';
    }
    $hasProjectPhoto = $projectImage !== '' && ! str_contains($projectImage, 'logo.png');
    $monograms = [
        'aswip-auxiliary-social-work-institutionalization-program' => 'ASWIP',
        'smile-project' => 'SMILE',
        'steer-project' => 'STEER',
        '4gates-ovc-project' => '4GATES',
    ];
    $monogram = $monograms[$project->slug] ?? collect(explode(' ', $project->title))
        ->filter(fn ($word) => ctype_alpha($word[0] ?? ''))
        ->take(2)
        ->map(fn ($word) => strtoupper($word[0]))
        ->implode('');
    $mediaClass = ($variant ?? 'card') === 'hero' ? 'thsin-project-hero-media' : 'thsin-card-media';
@endphp
@if($hasProjectPhoto)
    <div class="{{ $mediaClass }}">
        <img class="thsin-card-img" src="{{ \App\Support\Media::url($projectImage, 'images/thsin/logo.png') }}" alt="{{ $project->title }}" loading="lazy">
    </div>
@else
    <div class="{{ $mediaClass }} thsin-project-placeholder" role="img" aria-label="{{ $project->title }} — {{ $project->program_area }}">
        <span class="thsin-placeholder-icon" aria-hidden="true"><i class="ti-book"></i></span>
        <span class="thsin-placeholder-monogram" aria-hidden="true">{{ $monogram }}</span>
        <span class="thsin-placeholder-area" aria-hidden="true">{{ $project->program_area }}</span>
    </div>
@endif
