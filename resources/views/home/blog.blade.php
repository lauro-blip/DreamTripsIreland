<section class="guide sec-pad-x" aria-labelledby="guide-title">
    <div class="wrap-wide">
        @if (! empty(($blk['eyebrow'] ?? (isset($page) ? $page->c('blog.eyebrow') : null))))<p class="eyebrow eyebrow--mark">{{ ($blk['eyebrow'] ?? (isset($page) ? $page->c('blog.eyebrow') : null)) }}</p>@endif
        <h2 class="h-caps guide__title" id="guide-title">{{ accent($blk['title'] ?? $page->c('blog.title')) }}</h2>
        <div class="carousel guide__carousel" x-data="carousel({ autoplay: 6000 })">
            <ul class="carousel__track guide__track" x-ref="track">
                @foreach ($posts as $post)
                    <li class="carousel__slide"><x-post-card :post="$post" /></li>
                @endforeach
            </ul>
            <div class="carousel__dots guide__dots" aria-hidden="true">
                <button type="button" class="pg-arrow pg-arrow--prev" tabindex="-1" @click="prev()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M20 11H7.8l5.6-5.6L12 4l-8 8 8 8 1.4-1.4L7.8 13H20z" fill="currentColor"/></svg></button>
                <template x-for="i in pages"><button type="button" tabindex="-1" :class="{ 'is-active': index === i - 1 }" @click="go(i - 1)"></button></template>
                <button type="button" class="pg-arrow pg-arrow--next" tabindex="-1" @click="next()"><svg viewBox="0 0 24 24" width="16" height="16" aria-hidden="true"><path d="M4 11h12.2l-5.6-5.6L12 4l8 8-8 8-1.4-1.4 5.6-5.6H4z" fill="currentColor"/></svg></button>
            </div>
        </div>
    </div>
</section>
