@include('site.partials.head', ['pageTitle' => $title])
@include('site.partials.header')
<section class="error-section bd-bottom padding">
    <div class="container text-center">
        <img src="{{ asset('images/thsin/logo.png') }}" alt="THSIN logo" style="height:72px;">
        <h2>{{ $title }}</h2>
        <p>{{ $message }}</p>
        <a href="{{ url('/') }}" class="default-btn">Back to Home</a>
    </div>
</section>
@include('site.partials.footer')
