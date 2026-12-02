@php $x = $page->c('experience'); @endphp
<section class="experience sec-pad-x" aria-labelledby="exp-title">
    <div class="wrap-wide experience__inner">
        <h2 class="h-caps experience__title" id="exp-title">{{ $x['title'] }}</h2>
        <p class="lead experience__text">{{ $x['text'] }}</p>
        <div class="experience__grid">
            @foreach ($x['cards'] as $c)
                <article class="xcard reveal" data-delay="{{ $loop->index * 150 }}">
                    <div class="xcard__media" style="background-image:url('{{ bg_url($c['image'], 480) }}')">
                        <div class="xcard__head">
                            <span class="xcard__icon"><x-ico :name="$c['icon']" /></span>
                            <div>
                                <h3 class="xcard__title">{{ $c['title'] }}</h3>
                                <p class="xcard__tag">{{ $c['tagline'] }}</p>
                            </div>
                        </div>
                    </div>
                    <div class="xcard__body">
                        <p class="xcard__text">{{ $c['text'] }}</p>
                        <a href="{{ u($c['url']) }}" class="link-arrow">More Info<span class="sr-only"> about {{ $c['title'] }}</span> <i class="icon icon-right-arrow2" aria-hidden="true"></i></a>
                        <div class="xcard__btns">
                            <button type="button" class="btn btn-card" @click="$store.modal.open('{{ $c['quote_modal'] }}')">Get A Quote</button>
                            <button type="button" class="btn btn-outline-gold" @click="$store.modal.open('{{ $c['question_modal'] }}')">Ask Us A Question</button>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </div>
</section>
