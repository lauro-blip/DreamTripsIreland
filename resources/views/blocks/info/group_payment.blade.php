{{--
    Group Payment page body (reference: /group-payment/ at 1440). Two of the reference's icon circles are empty
    because their icon font fails to load there; they are reproduced empty (see CONTENT_TO_CONFIRM).
    The reference shows "Toll Free Number 1-800-686-5645"; the configured site phone is used instead (CONFIRM).
--}}
<section class="gp" aria-labelledby="gp-{{ $i }}">
    <div class="gp__wrap">
        @foreach ($b['intro'] as $k => $sec)
            <h2 class="gp__h2" @if ($k === 0) id="gp-{{ $i }}" @endif>{{ accent($sec['title']) }}</h2>
            @foreach ($sec['paras'] as $para)<p class="gp__p">{{ $para }}</p>@endforeach
        @endforeach

        <x-img :src="$b['banner_image']" alt="Dream Trips Ireland customer support" sizes="(max-width: 1279px) 100vw, 1240px" class="gp__banner" />
        <p class="gp__p gp__p--after-banner">{{ $b['banner_text'] }}</p>

        <div class="gp__steps">
            <h2 class="gp__steps-title">{{ accent($b['steps_title']) }}</h2>
            <ol class="gp__steps-list">
                @foreach ($b['steps'] as $s)<li>{{ $s }}</li>@endforeach
            </ol>
            <x-img :src="$b['steps_image']" alt="Paying online for a group trip" sizes="(max-width: 1023px) 100vw, 1000px" class="gp__steps-img" />
        </div>

        <h2 class="gp__h2 gp__h2--account">{{ accent($b['account_title']) }}</h2>
        <ul class="gp__icons gp__icons--4">
            @foreach ($b['account_items'] as $it)
                <li><span class="gp__circle">@if ($it['icon'])<x-icon :name="$it['icon']" />@endif</span><p>{{ $it['text'] }}</p></li>
            @endforeach
        </ul>

        <h2 class="gp__h2 gp__h2--invitees">{{ accent($b['invitees_title']) }}</h2>
        @foreach ($b['invitees_paras'] as $para)<p class="gp__p">{{ $para }}</p>@endforeach
        <ul class="gp__icons gp__icons--3">
            @foreach ($b['invitee_items'] as $it)
                <li><span class="gp__circle">@if ($it['icon'])<x-icon :name="$it['icon']" />@endif</span><p>{{ $it['text'] }}</p></li>
            @endforeach
        </ul>

        <figure class="gp__quote"><blockquote>{!! nl2br(e($b['quote'])) !!}</blockquote></figure>

        <div class="gp__cta">
            <x-img :src="$b['cta_image']" alt="Dream Trips Ireland travel team" sizes="316px" class="gp__cta-img" />
            <div>
                <p class="gp__p">{{ $b['cta_text'] }}</p>
                <p class="gp__phone">{{ $b['cta_label'] }} <a href="{{ phone_href() }}">{{ setting('phone') }}</a></p>
            </div>
        </div>
    </div>
</section>
