<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>{{ $title }} | {{ $site['site_name'] ?? 'X-NGO' }}</title>
        <link rel="stylesheet" href="{{ asset('theme/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('theme/css/main.css') }}">
    </head>
    <body>
        <section class="error-section padding">
            <div class="container">
                <div class="error-content text-center">
                    <h2>{{ $title }}</h2>
                    <p>{{ $message }}</p>
                    <a href="{{ url('/') }}" class="default-btn">Back to Home</a>
                </div>
            </div>
        </section>
    </body>
</html>
