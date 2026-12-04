<section class="icontact" aria-labelledby="icontact-{{ $i }}">
    <div class="icontact__grid">
        <div>
            <h2 class="icontact__title" id="icontact-{{ $i }}">{{ accent('Contact Information') }}</h2>
            @if (! empty($b['text']))<p class="icontact__text">{{ $b['text'] }}</p>@endif
            <ul class="icontact__cards">
                <li><span class="icontact__ico"><i class="icon icon-envelope2" aria-hidden="true"></i></span><div><strong>Email:</strong><a href="mailto:{{ setting('email') }}">{{ setting('email') }}</a></div></li>
                <li><span class="icontact__ico"><i class="icon icon-phone-handset" aria-hidden="true"></i></span><div><strong>Telephone:</strong><a href="{{ phone_href() }}">{{ setting('phone') }}</a></div></li>
                <li><span class="icontact__ico"><i class="icon icon-map-marker1" aria-hidden="true"></i></span><div><strong>Location:</strong><address>{{ setting('address') }}</address></div></li>
            </ul>
        </div>
        <div><x-enquiry-form form="contact" /></div>
    </div>
</section>
<section class="imap" aria-labelledby="imap-{{ $i }}">
    <h2 id="imap-{{ $i }}">{{ accent('Find Us on Google Maps') }}</h2>
    <iframe title="Map: {{ setting('address') }}" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
            src="https://www.google.com/maps?q={{ urlencode(setting('address')) }}&output=embed"></iframe>
</section>
