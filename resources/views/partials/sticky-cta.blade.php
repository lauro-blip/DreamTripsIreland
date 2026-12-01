@php $nav = \App\Support\Menus::get(); @endphp
<div class="sticky-cta" x-data="stickyCta" :class="{ 'is-visible': visible }" aria-hidden="false">
    <div class="sticky-cta__inner">
        <h5 class="sticky-cta__title">{{ $nav['sticky_title'] }}</h5>
        <a href="{{ phone_href() }}" class="sticky-cta__phone">{{ setting('phone') }}</a>
        <button type="button" class="sticky-cta__btn" @click="$store.modal.open('quote')">{{ $nav['sticky_button'] }} <i class="icon icon-arrow-right" aria-hidden="true"></i></button>
    </div>
</div>
