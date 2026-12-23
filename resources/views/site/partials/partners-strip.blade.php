<section class="thsin-partners bd-bottom padding">
    <div class="container">
        <div class="section-heading text-center mb-40">
            <h2>Donors &amp; Partners</h2>
            <span class="heading-border"></span>
            <p>We work with government, institutions and development partners to strengthen health and social services.</p>
        </div>
        <div class="row">
            @forelse($sponsors as $sponsor)
                <div class="col-md-3 col-sm-6 col-xs-6 xs-padding">
                    <div class="thsin-partner-name">
                        @if($sponsor->logo_path)
                            <img src="{{ $sponsor->imageUrl() }}" alt="{{ $sponsor->name }}" style="max-height:56px;max-width:100%;">
                        @else
                            {{ $sponsor->name }}
                        @endif
                    </div>
                </div>
            @empty
                <div class="col-md-12 text-center"><p>Partner organisations will be listed here shortly.</p></div>
            @endforelse
        </div>
    </div>
</section>
