<section class="iteam" aria-label="Our team">
    <ul class="iteam__grid">
        @foreach ($b['members'] as $m)
            <li class="iteam__card">
                <x-img :src="$m['image']" :alt="$m['name']" sizes="(max-width: 767px) 50vw, 250px" class="iteam__img" />
                <div class="iteam__body">
                    <h2 class="iteam__name">{{ $m['name'] }}</h2>
                    <p class="iteam__role">{{ $m['role'] }}</p>
                    @if (! empty($m['bio']))<p class="iteam__bio">{{ $m['bio'] }}</p>@endif
                    <button type="button" class="iteam__btn" @click="$store.modal.open('question')">See More</button>
                </div>
            </li>
        @endforeach
    </ul>
</section>
