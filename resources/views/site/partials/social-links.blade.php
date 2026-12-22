@foreach($socialLinks as $socialLink)
<li>
    <a href="{{ $socialLink['url'] }}" aria-label="{{ $socialLink['label'] }}">
        <i class="fa fa-{{ $socialLink['icon'] }}"></i>
    </a>
</li>
@endforeach
