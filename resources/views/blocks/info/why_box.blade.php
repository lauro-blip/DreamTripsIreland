<section class="iwb" aria-labelledby="iwb-{{ $i }}">
    <div class="iwb__box">
        <div class="iwb__body">
            <h2 id="iwb-{{ $i }}">{{ accent($b['title']) }}</h2>
            <ul>@foreach ($b['items'] as $it)<li><strong>{{ $it['title'] }}</strong><span>{{ $it['text'] }}</span></li>@endforeach</ul>
        </div>
        <div class="iwb__media" style="background-image:url('{{ bg_url($b['image'], 960) }}')"></div>
    </div>
</section>
