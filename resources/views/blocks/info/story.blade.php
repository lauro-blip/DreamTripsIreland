<section class="ist" aria-label="Our story">
    <div class="ist__grid">
        <div class="ist__col">
            @foreach (array_slice($b['paragraphs'], 0, 2) as $p)<p>{{ $p }}</p>@endforeach
            @if (! empty($b['image']))<x-img :src="$b['image']" alt="Irish coastline" sizes="(max-width: 767px) 100vw, 500px" class="ist__img" />@endif
        </div>
        <div class="ist__col">
            <div class="ist__welcome" style="background-image:url('{{ bg_url($b['welcome_image'] ?? null, 960) }}')"><h2>{{ $b['welcome_title'] }}</h2></div>
            @foreach (array_slice($b['paragraphs'], 2) as $p)<p>{{ $p }}</p>@endforeach
        </div>
    </div>
</section>
