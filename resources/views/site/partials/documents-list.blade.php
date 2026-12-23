@if(!empty($documents) && $documents->isNotEmpty())
<section class="documents-section bg-grey bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Public Documents</h2>
            <span class="heading-border"></span>
            <p>Approved public profiles and reports available for download.</p>
        </div>
        <div class="row">
            @foreach($documents as $document)
                <div class="col-md-4 col-sm-6 xs-padding mb-30 thsin-card-col">
                    <article class="thsin-card">
                        <div class="thsin-card-body">
                            <span class="thsin-doc-icon" aria-hidden="true"><i class="ti-folder"></i></span>
                            @if($document->category)<p class="thsin-meta">{{ $document->category }}</p>@endif
                            <h3>{{ $document->title }}</h3>
                            <p>{{ $document->description }}</p>
                            @if($document->fileUrl())
                                <a href="{{ $document->fileUrl() }}" class="default-btn" target="_blank" rel="noopener">Download PDF</a>
                            @endif
                        </div>
                    </article>
                </div>
            @endforeach
        </div>
    </div>
</section>
@endif
