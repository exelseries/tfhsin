<section id="counter" class="counter-section">
    <div class="container">
        <ul class="row counters">
            @foreach($impactStats as $impactStat)
            <li class="col-md-3 col-sm-6 sm-padding">
                <div class="counter-content">
                    <i class="{{ $impactStat['icon'] }}"></i>
                    <h3 class="counter">{{ $impactStat['value'] }}</h3>
                    <h4 class="text-white">{{ $impactStat['label'] }}</h4>
                </div>
            </li>
            @endforeach
        </ul>
    </div>
</section><!-- Counter Section -->
