<div class="comments-wrapper">
    <h4>Community responses</h4>
    <ul id="comments-list" class="comments-list">
        @forelse($testimonials as $testimonial)
        <li>
            <div class="comment-main-level">
                <div class="comment-avatar">
                    <img src="{{ \App\Support\Media::url($testimonial->image_path, 'assets/demo-images/defaults/default-portrait.webp') }}" alt="{{ $testimonial->name }} portrait">
                </div>
                <div class="comment-box">
                    <div class="comment-head">
                        <h6 class="comment-name by-author"><a href="{{ url('/blog') }}">{{ $testimonial->name }}</a></h6>
                        <span>{{ $testimonial->role }}</span>
                    </div>
                    <div class="comment-content">
                        {{ $testimonial->quote }}
                    </div>
                </div>
            </div>
        </li>
        @empty
        <li>
            <div class="comment-main-level">
                <div class="comment-box">
                    <div class="comment-content">Publish testimonials in the admin to show community responses here.</div>
                </div>
            </div>
        </li>
        @endforelse
    </ul>
    <div class="comment-form">
        <h4>Send a response</h4>
        <p>Your message will be reviewed by the X-NGO communications team.</p>
        <form action="{{ route('site.contact-submit') }}" method="post" class="form-horizontal">
            @csrf
            <input type="hidden" name="subject" value="Blog response: {{ $post?->title ?? 'Impact story' }}">
            <div class="form-group colum-row row">
                <div class="col-sm-6">
                    <input type="text" id="name" name="name" class="form-control" placeholder="Name" required>
                </div>
                <div class="col-sm-6">
                    <input type="email" id="email" name="email" class="form-control" placeholder="Email" required>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-md-12">
                    <textarea id="message" name="message" cols="30" rows="5" class="form-control message" placeholder="Message" required></textarea>
                </div>
            </div>
            <div class="form-group row">
                <div class="col-md-12">
                    <button id="submit" class="default-btn" type="submit">Send Message</button>
                </div>
            </div>
        </form>
    </div>
</div>
