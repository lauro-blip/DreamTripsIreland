{{-- Enquiry modals. Open with $store.modal.open('<key>', { id: packageId, name: packageName }). --}}
@php
    $reopen = old('form_key') && in_array(old('form_key'), config('forms.modals'), true) ? old('form_key') : null;
    $renderTitle = function (string $t) {
        $t = e($t);
        $t = preg_replace('/\[\[(.+?)\]\]/', '<span class="hl">$1</span>', $t);

        return str_replace('|', '<br>', $t);
    };
@endphp
<div x-data x-init="@if ($reopen) $store.modal.open('{{ $reopen }}') @endif">
    @foreach (config('forms.modals') as $key)
        @php $cfg = config('forms.forms.'.$key); @endphp
        {{-- rendered only while open: keeps ~10 hidden forms out of the initial Alpine/DOM work --}}
        <template x-if="$store.modal.current === '{{ $key }}'">
        <div class="qmodal" x-show="$store.modal.current === '{{ $key }}'" x-cloak
             role="dialog" aria-modal="true" aria-labelledby="qm-{{ $key }}-title"
             @keydown.escape.window="$store.modal.close()" x-trap.noscroll.inert="$store.modal.current === '{{ $key }}'">
            <div class="qmodal__overlay" @click="$store.modal.close()" x-show="$store.modal.current === '{{ $key }}'" x-transition.opacity></div>
            <div class="qmodal__box" x-data="popupFit" x-show="$store.modal.current === '{{ $key }}'" x-transition.scale.95.opacity>
                <button type="button" class="qmodal__close" @click="$store.modal.close()" aria-label="Close">&times;</button>
                <div class="qmodal__head" tabindex="-1" autofocus>
                    <span class="qmodal__pill">{{ $cfg['label'] }}</span>
                    <h3 class="qmodal__title" id="qm-{{ $key }}-title">{!! $renderTitle($cfg['title']) !!}</h3>
                </div>
                <x-popup-form :form="$key" />
            </div>
        </div>
        </template>
    @endforeach
</div>
