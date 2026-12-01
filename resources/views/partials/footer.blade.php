<footer class="site-footer">
    <div class="site-footer__grid">
        <div class="f-col1">
            <div class="f-h">Call Now</div>
            <a href="{{ phone_href() }}" class="f-txt">{{ setting('phone') }}</a>
            <div class="f-h">Email</div>
            <a href="mailto:{{ setting('email') }}" class="f-txt">{{ setting('email') }}</a>
            <div class="f-h">Address</div>
            <address class="f-txt" style="font-style:normal">{{ setting('address') }}</address>
        </div>
        <div>
            <div class="f-h">Quick Links</div>
            <nav aria-label="Quick links">
                <ul class="f-links">
                    @foreach (\App\Support\Menus::get()['footer_quick_links'] as $l)
                        <li><a href="{{ u($l['url']) }}">{{ $l['label'] }}</a></li>
                    @endforeach
                </ul>
            </nav>
        </div>
        <div class="f-col3">
            <x-img :src="setting('logo')" alt="{{ setting('brand_name') }}" sizes="252px" class="f-logo" />
            <p class="f-blurb">{{ setting('footer_blurb') }}</p>
        </div>
    </div>
</footer>
<div class="subfooter">
    <div class="subfooter__inner">
        <p class="subfooter__copy">{{ str_replace('{year}', date('Y'), setting('copyright')) }}</p>
        <div class="subfooter__social">
            @foreach (['facebook', 'instagram'] as $net)
                @if ($u = setting($net.'_url'))
                    <a href="{{ $u }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($net) }}"><x-icon :name="$net" /></a>
                @else
                    <span aria-hidden="true"><x-icon :name="$net" /></span>
                @endif
            @endforeach
        </div>
    </div>
</div>
