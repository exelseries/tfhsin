@include('site.partials.head')
@include('site.partials.header')
<section class="error-section bd-bottom padding">
    <div class="container text-center">
        <img src="{{ asset('images/thsin/logo.png') }}" alt="THSIN logo" style="height:72px;">
        <h1>404</h1>
        <h2>Page Not Found</h2>
        <p>The page you were looking for could not be found.</p>
        <a href="{{ url('/') }}" class="default-btn">Back to Home</a>
        <a href="{{ url('/projects') }}" class="default-btn thsin-btn-gold">Our Projects</a>
    </div>
</section>
@include('site.partials.footer')
