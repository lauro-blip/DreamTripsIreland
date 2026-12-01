<section class="iir {{ ($b['variant'] ?? '') === 'dark' ? 'iir--dark' : '' }}" aria-label="Why travel with us">
    <ul class="iir__grid">
        @foreach ($b['items'] as $ic)
            <li><x-img :src="$ic['image']" alt="" sizes="60px" class="iir__img" /><h2>{{ $ic['title'] }}</h2><p>{{ $ic['text'] }}</p></li>
        @endforeach
    </ul>
</section>
