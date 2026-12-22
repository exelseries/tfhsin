<!doctype html>
<html class="no-js" lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Newsletter | {{ $site['site_name'] ?? 'X-NGO' }}</title>
        <link rel="stylesheet" href="{{ asset('theme/css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ asset('theme/css/main.css') }}">
    </head>
    <body>
        <section class="contact-section padding">
            <div class="container">
                <div class="section-heading text-center mb-40">
                    <h2>Subscribe to {{ $site['site_name'] ?? 'X-NGO' }} Updates</h2>
                    <span class="heading-border"></span>
                    <p>Get campaign updates, volunteer calls, and impact reports from our team.</p>
                </div>

                @if(session('newsletter_status'))
                <div class="alert alert-success">{{ session('newsletter_status') }}</div>
                @endif

                <form method="POST" action="{{ route('newsletter.store') }}" class="contact-form">
                    @csrf
                    <div class="row">
                        <div class="col-md-6">
                            <input type="text" name="name" class="form-control" placeholder="Full name" value="{{ old('name') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="email" name="email" class="form-control" placeholder="Email address" value="{{ old('email') }}" required>
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone') }}">
                        </div>
                        <div class="col-md-6">
                            <input type="text" name="state" class="form-control" placeholder="State" value="{{ old('state') }}">
                        </div>
                        <div class="col-md-12">
                            <select name="email_list_id" class="form-control">
                                <option value="">Newsletter</option>
                                @foreach($lists as $list)
                                <option value="{{ $list->id }}">{{ $list->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <button class="default-btn" type="submit">Subscribe</button>
                            <a class="default-btn" href="{{ url('/') }}">Back Home</a>
                        </div>
                    </div>
                </form>
            </div>
        </section>
    </body>
</html>
