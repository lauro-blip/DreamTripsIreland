<section class="guide sec-pad-x" aria-labelledby="guide-title">
    <div class="wrap-wide">
        <h2 class="h-caps guide__title" id="guide-title">{!! nl2br(e($page->c('blog.title'))) !!}</h2>
        <div class="carousel guide__carousel" x-data="carousel({ autoplay: 6000 })">
            <ul class="carousel__track guide__track" x-ref="track">
                @foreach ($posts as $post)
                    <li class="carousel__slide"><x-post-card :post="$post" /></li>
                @endforeach
            </ul>
            <div class="carousel__dots guide__dots" aria-hidden="true">
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
            </div>
        </div>
    </div>
</section>
