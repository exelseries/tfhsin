<section class="pager-header padding">
    <div class="container">
        <div class="page-content text-center">
            <h1>{{ $heading ?? $pageTitle ?? 'THSIN' }}</h1>
            @if(!empty($subheading))
                <p>{{ $subheading }}</p>
            @endif
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="{{ url('/') }}">Home</a></li>
                <li class="breadcrumb-item active">{{ $heading ?? $pageTitle ?? 'THSIN' }}</li>
            </ol>
        </div>
    </div>
</section>
