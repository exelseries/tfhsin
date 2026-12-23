@include('site.partials.head')
@include('site.partials.header')
@include('site.partials.page-header', ['heading' => 'Contact Us', 'subheading' => $sections->get('page-header')?->body ?? 'Partnerships, referrals, training and general enquiries'])
@php $intro = $sections->get('contact-intro'); @endphp
<section class="contact-section bd-bottom padding">
    <div class="container">
        <div class="row">
            <div class="col-md-5 xs-padding">
                <h2>{{ $intro?->heading ?? 'Get in Touch' }}</h2>
                <span class="heading-border"></span>
                <p>{!! nl2br(e($intro?->body ?? 'Speak with THSIN about partnerships, community referrals, training programmes or project collaboration in Nigeria.')) !!}</p>
                <ul class="address">
                    <li><i class="ti-location-pin"></i> {{ $site['site_address'] ?? '112 Ogui Road, Asata, Enugu State, Nigeria' }}</li>
                    <li><i class="ti-email"></i> <a href="mailto:{{ $site['site_email'] ?? 'info@tfhsin.org' }}">{{ $site['site_email'] ?? 'info@tfhsin.org' }}</a></li>
                    <li><i class="ti-mobile"></i> {{ $site['site_phone'] ?? '+234 803 431 2049' }} | {{ $site['site_phone_2'] ?? '+234 806 623 3694' }}</li>
                    <li><i class="ti-id-badge"></i> Registration: {{ $site['site_registration'] ?? 'RC 66993' }}</li>
                </ul>
            </div>
            <div class="col-md-7 xs-padding">
                <div class="contact-form">
                    @if(session('contact_status'))
                        <div class="alert alert-success">{{ session('contact_status') }}</div>
                    @endif
                    @if($errors->any())
                        <div class="alert alert-danger">Please check the form and try again.</div>
                    @endif
                    <form action="{{ route('site.contact-submit') }}" method="post" class="form-horizontal">
                        @csrf
                        <div class="form-group row">
                            <div class="col-md-6"><input type="text" name="name" class="form-control" placeholder="Name" value="{{ old('name') }}" required></div>
                            <div class="col-md-6"><input type="email" name="email" class="form-control" placeholder="Email" value="{{ old('email') }}" required></div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-6"><input type="text" name="phone" class="form-control" placeholder="Phone" value="{{ old('phone') }}"></div>
                            <div class="col-md-6"><input type="text" name="subject" class="form-control" placeholder="Subject" value="{{ old('subject') }}"></div>
                        </div>
                        <div class="form-group row">
                            <div class="col-md-12"><textarea name="message" cols="30" rows="5" class="form-control" placeholder="Message" required>{{ old('message') }}</textarea></div>
                        </div>
                        <button type="submit" class="default-btn">Send Message</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</section>
@include('site.partials.footer')
