@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'About Us', 'subheading' => $sections->get('page-header')?->body ?? 'Twinning for Health Support Initiative Nigeria (THSIN), RC 66993'])
@php
    $intro = $sections->get('about-intro');
    $vision = $sections->get('vision');
    $values = $sections->get('core-values');
    $structure = $sections->get('structure');
    $universities = $sections->get('partner-universities');
@endphp
<section class="about-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-6 xs-padding">
                @if($intro?->image_path)<img src="{{ $intro->imageUrl() }}" alt="{{ $intro->heading }}" style="width:100%;border-radius:6px;">@endif
            </div>
            <div class="col-md-6 xs-padding">
                <h2>{{ $intro?->heading ?? 'Who We Are' }}</h2>
                <span class="heading-border"></span>
                <p>{!! nl2br(e($intro?->body ?? 'Twinning for Health Support Initiative Nigeria (THSIN) is a registered Nigerian non-profit organisation (RC 66993) founded in February 2014, transitioning from AIHA Nigeria operations begun in Enugu in 2009.')) !!}</p>
                <h3>{{ $vision?->heading ?? 'Our Vision' }}</h3>
                <p>{!! nl2br(e($vision?->body ?? 'To collaborate with the Nigerian government to establish a sustainable health and social service system that increases the number and quality of health professionals at the community level.')) !!}</p>
            </div>
        </div>
        <div class="row mt-40">
            <div class="col-md-4 xs-padding">
                <h3>{{ $values?->heading ?? 'Core Values' }}</h3>
                <p>{!! nl2br(e($values?->body ?? "Accountability\nProfessionalism, Teamwork and Excellence\nGender and Diversity\nSocial Justice and Equity")) !!}</p>
            </div>
            <div class="col-md-4 xs-padding">
                <h3>{{ $structure?->heading ?? 'Our Structure' }}</h3>
                <p>{!! nl2br(e($structure?->body ?? 'Board of Directors → Executive Director (Justice Ulunta) → Project Manager → departmental leads for Programme, M&E, HR & Admin, Finance/Compliance and Internal Audit, supported by 16 technical staff, 3 non-technical staff, Community Case Managers and volunteers. THSIN is a member of CS-SUNN and AONN.')) !!}</p>
            </div>
            <div class="col-md-4 xs-padding">
                <h3>{{ $universities?->heading ?? 'Partner Universities' }}</h3>
                <p>{!! nl2br(e($universities?->body ?? 'THSIN has engaged 14 universities in national social-work curriculum advocacy, alongside the University of Nigeria, Nsukka, Federal School of Social Work Emene, Benue State University and Ramat Polytechnic.')) !!}</p>
            </div>
        </div>
    </div>
</section>
@include('site.partials.about-profile-cards')
@include('site.partials.impact-counters')
@include('site.partials.team-grid')
@include('site.partials.partners-strip')
@include('site.partials.team-cta')
@include('site.partials.footer')
