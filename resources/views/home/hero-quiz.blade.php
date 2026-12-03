@php
    // Steps come from Admin > Quiz (App\Models\QuizStep), falling back to the original quiz.
    $steps = array_map(fn ($st) => $st + ['name' => \App\Models\QuizStep::fieldName($st['key'])], \App\Models\QuizStep::forQuiz());
    $total = count($steps) + 1;
    $isOld = old('form_key') === 'hero_quiz';
    $err = $isOld ? $errors : new \Illuminate\Support\ViewErrorBag;
    $uid = 'hq';
@endphp
<form method="POST" action="{{ route('enquiries.store') }}" novalidate class="quiz eform"
      x-data="heroQuizForm({{ $total }}, {{ $isOld ? 'true' : 'false' }})" @submit.prevent="submit($event)" data-form="hero_quiz">
    @csrf
    <input type="hidden" name="form_key" value="hero_quiz">
    <input type="hidden" name="page_url" value="{{ url()->current() }}" x-init="$el.value = location.href">

    {{-- progress bar, step count and Back link sit in the card's top padding, so they add no height --}}
    <div class="quiz__bar" role="progressbar" aria-label="Quiz progress" aria-valuemin="1" aria-valuemax="{{ $total }}" :aria-valuenow="step"><span :style="`width:${Math.round(step / total * 100)}%`"></span></div>
    <button type="button" class="quiz__back" x-show="step > 1" x-cloak @click="back()"><span aria-hidden="true">&lsaquo;</span> Back</button>
    <span class="quiz__count" x-text="`Step ${step} of ${total}`" aria-live="polite">Step 1 of {{ $total }}</span>

    {{-- optional heading and reassurance points inside the quiz box (homepage-style hero passes them) --}}
    @if (! empty($quizHead))<p class="quiz__head">{{ $quizHead }}</p>@endif

    <div class="eform__summary" role="alert" x-show="summary" x-text="summary" @if (! $err->any()) x-cloak @endif>
        @if ($err->any()) Please correct the highlighted fields below. @endif
    </div>

    @foreach ($steps as $i => $s)
        @php $n = $i + 1; @endphp
        <fieldset class="quiz__step" data-step="{{ $n }}" x-show="step === {{ $n }}" @if ($n > 1) x-cloak @endif>
            <legend class="quiz__q">{{ $s['question'] }}@if ($s['kind'] === 'date')<span class="req" aria-hidden="true"> *</span>@endif</legend>
            @if (! empty($s['help']))<p class="quiz__help">{{ $s['help'] }}</p>@endif
            @if ($s['kind'] === 'tiles')
                <ul class="quiz__tiles quiz__tiles--{{ count($s['options']) }}">
                    @foreach ($s['options'] as $o)
                        <li>
                            <input type="radio" id="{{ $uid }}-{{ $n }}-{{ $loop->index }}" name="{{ $s['name'] }}" value="{{ $o['value'] }}"
                                   @change="next()" @checked(old(str_replace(['[', ']'], ['.', ''], $s['name'])) === $o['value'])>
                            <label for="{{ $uid }}-{{ $n }}-{{ $loop->index }}">
                                @if ($o['icon'])<x-img :src="$o['icon']" alt="" sizes="50px" />@endif
                                <span>{{ $o['label'] }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            @elseif ($s['kind'] === 'date')
                <label for="{{ $uid }}-{{ $s['key'] }}" class="eform__label">{{ $s['question'] }}</label>
                <input id="{{ $uid }}-{{ $s['key'] }}" type="date" @pointerdown="markInput($event)" @keydown="markInput($event)" @change="autoNext($event)" @keydown.enter.prevent="next()" name="{{ $s['name'] }}" class="quiz__input" min="{{ now()->toDateString() }}" value="{{ old(str_replace(['[', ']'], ['.', ''], $s['name'])) }}">
            @else
                <label for="{{ $uid }}-{{ $s['key'] }}" class="eform__label">{{ $s['question'] }}</label>
                <div class="eform__field is-select">
                    <select id="{{ $uid }}-{{ $s['key'] }}" @pointerdown="markInput($event)" @keydown="markInput($event)" @change="autoNext($event)" @keydown.enter.prevent="next()" name="{{ $s['name'] }}" class="quiz__input">
                        <option value="">Please select...</option>
                        @foreach ($s['options'] as $o)
                            <option value="{{ $o['value'] }}" @selected(old(str_replace(['[', ']'], ['.', ''], $s['name'])) === $o['value'])>{{ $o['label'] }}</option>
                        @endforeach
                    </select>
                    <span class="eform__chev" aria-hidden="true"><x-icon name="chevron-down" /></span>
                </div>
            @endif
        </fieldset>
    @endforeach

    {{-- final step: contact details --}}
    <fieldset class="quiz__step quiz__step--contact" data-step="{{ $total }}" x-show="step === {{ $total }}" @if (! $isOld) x-cloak @endif>
        <legend class="eform__label">Your contact details</legend>
        <div class="eform__grid quiz__contact">
            <x-form.field name="first_name" label="First Name" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First Name" value="{{ $isOld ? old('first_name') : '' }}" required maxlength="100">
            </x-form.field>
            <x-form.field name="last_name" label="Last Name" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last Name" value="{{ $isOld ? old('last_name') : '' }}" required maxlength="100">
            </x-form.field>
            <x-form.field name="email" label="Email" :uid="$uid" :err="$err" required class="span-2">
                <input id="{{ $uid }}-email" name="email" type="email" autocomplete="email" placeholder="Email" value="{{ $isOld ? old('email') : '' }}" required maxlength="190">
            </x-form.field>
            <div class="eform__phone span-2">
                <x-form.field name="phone_country" label="Country Code" :uid="$uid" :err="$err" required select>
                    <select id="{{ $uid }}-phone_country" name="phone_country" autocomplete="tel-country-code" required @change="onCountry($event)">
                        <option value="">- Country Code -</option>
                        @foreach (config('forms.options.country_codes') as $v => $l)
                            <option value="{{ $v }}" @selected($isOld && old('phone_country') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </x-form.field>
                <x-form.field name="phone" label="Phone" :uid="$uid" :err="$err" required>
                    <input id="{{ $uid }}-phone" name="phone" type="tel" inputmode="tel" autocomplete="tel" placeholder="Phone" @blur="checkPhone()" value="{{ $isOld ? old('phone') : '' }}" required maxlength="40">
                </x-form.field>
            </div>
            <x-form.field name="special_requests" label="Special Request" :uid="$uid" :err="$err" class="span-2">
                <textarea id="{{ $uid }}-special_requests" name="special_requests" rows="2" placeholder="Special request (optional)" maxlength="3000">{{ $isOld ? old('special_requests') : '' }}</textarea>
            </x-form.field>
        </div>
        @include('components.form.consent-and-submit', ['uid' => $uid, 'err' => $err, 'submitLabel' => 'Submit'])
    </fieldset>

    @if (! empty($quizPoints))
        <ul class="quiz__points">
            @foreach ($quizPoints as $m)
                <li><x-ico :name="$m['icon']" />{{ $m['text'] }}</li>
            @endforeach
        </ul>
    @endif
</form>
