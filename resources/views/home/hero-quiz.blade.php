@php
    $q = 'images/wp/2023/12/';
    $steps = [
        ['type' => 'tiles', 'name' => 'destination_country', 'q' => 'Would you like to visit Scotland or Ireland?', 'options' => [['Ireland', 'ireland'], ['Scotland', 'Scotland']]],
        ['type' => 'tiles', 'name' => 'travel_period', 'q' => 'What time of year do you want to travel?', 'options' => [['Spring', 'flowers'], ['Summer', 'vacations'], ['Autumn', 'leaf-fall-150x150-1'], ['Winter', 'snow-150x150-1']]],
        ['type' => 'tiles', 'name' => 'tour_type', 'q' => 'What is your favourite way to see a new country?', 'options' => [['By coach with other travellers', 'front-of-bus-150x150-1'], ['Driving yourself', 'car-150x150-1'], ['With a tour guide driving', 'steering-wheel-150x150-1'], ['Don\'t know', 'question']]],
        ['type' => 'date', 'name' => 'travel_date', 'q' => 'Preferred Travel dates'],
        ['type' => 'select', 'name' => 'group_size', 'q' => 'How many people are in your group?'],
        ['type' => 'tiles', 'name' => 'quiz[flights_booked]', 'q' => 'Have you flights booked?', 'options' => [['Yes', 'check1'], ['No', 'close1']]],
        ['type' => 'tiles', 'name' => 'quiz[budget]', 'q' => 'Have you a budget in mind for your trip?', 'options' => [['1k pp', '1k'], ['2k pp', '2k'], ['3k pp', '3k']]],
        ['type' => 'tiles', 'name' => 'quiz[likelihood]', 'q' => 'How likely are you to come to Ireland or Scotland?', 'options' => [['I\'m 80% sure I\'m going', '80'], ['I\'m 50/50', '50'], ['Unsure just researching', 'idk']]],
    ];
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

    <div class="eform__summary" role="alert" x-show="summary" x-text="summary" @if (! $err->any()) x-cloak @endif>
        @if ($err->any()) Please correct the highlighted fields below. @endif
    </div>

    @foreach ($steps as $i => $s)
        @php $n = $i + 1; @endphp
        <fieldset class="quiz__step" data-step="{{ $n }}" x-show="step === {{ $n }}" @if ($n > 1) x-cloak @endif>
            <legend class="quiz__q">{{ $s['q'] }}@if ($s['type'] === 'date')<span class="req" aria-hidden="true"> *</span>@endif</legend>
            @if ($s['type'] === 'tiles')
                <ul class="quiz__tiles quiz__tiles--{{ count($s['options']) }}">
                    @foreach ($s['options'] as [$label, $img])
                        <li>
                            <input type="radio" id="{{ $uid }}-{{ $n }}-{{ $loop->index }}" name="{{ $s['name'] }}" value="{{ $label }}"
                                   @change="next()" @checked(old(str_replace(['[', ']'], ['.', ''], $s['name'])) === $label)>
                            <label for="{{ $uid }}-{{ $n }}-{{ $loop->index }}">
                                <x-img :src="$q.$img.'.webp'" alt="" sizes="50px" />
                                <span>{{ $label }}</span>
                            </label>
                        </li>
                    @endforeach
                </ul>
            @elseif ($s['type'] === 'date')
                <label for="{{ $uid }}-travel_date" class="eform__label">Preferred Travel dates</label>
                <input id="{{ $uid }}-travel_date" type="date" name="travel_date" class="quiz__input" min="{{ now()->toDateString() }}" value="{{ old('travel_date') }}">
                <div class="quiz__nav"><button type="button" class="quiz__next" @click="next()">Next</button></div>
            @else
                <label for="{{ $uid }}-group_size" class="eform__label">{{ $s['q'] }}</label>
                <div class="eform__field is-select">
                    <select id="{{ $uid }}-group_size" name="group_size" class="quiz__input">
                        <option value="">Please select...</option>
                        @foreach (config('forms.options.group_size') as $v)
                            <option value="{{ $v }}" @selected(old('group_size') === $v)>{{ $v }}</option>
                        @endforeach
                    </select>
                    <span class="eform__chev" aria-hidden="true"><x-icon name="chevron-down" /></span>
                </div>
                <div class="quiz__nav"><button type="button" class="quiz__next" @click="next()">Next</button></div>
            @endif
        </fieldset>
    @endforeach

    {{-- final step: contact details --}}
    <fieldset class="quiz__step quiz__step--contact" data-step="{{ $total }}" x-show="step === {{ $total }}" @if (! $isOld) x-cloak @endif>
        <legend class="eform__label">Your contact details</legend>
        <div class="eform__grid eform--compact" style="grid-template-columns:1fr">
            <x-form.field name="first_name" label="First Name" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-first_name" name="first_name" type="text" autocomplete="given-name" placeholder="First Name" value="{{ $isOld ? old('first_name') : '' }}" required maxlength="100">
            </x-form.field>
            <x-form.field name="last_name" label="Last Name" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-last_name" name="last_name" type="text" autocomplete="family-name" placeholder="Last Name" value="{{ $isOld ? old('last_name') : '' }}" required maxlength="100">
            </x-form.field>
            <x-form.field name="email" label="Email" :uid="$uid" :err="$err" required>
                <input id="{{ $uid }}-email" name="email" type="email" autocomplete="email" placeholder="Email" value="{{ $isOld ? old('email') : '' }}" required maxlength="190">
            </x-form.field>
            <div class="eform__phone">
                <x-form.field name="phone_country" label="Country Code" :uid="$uid" :err="$err" required select>
                    <select id="{{ $uid }}-phone_country" name="phone_country" required>
                        <option value="">- Country Code -</option>
                        @foreach (config('forms.options.country_codes') as $v => $l)
                            <option value="{{ $v }}" @selected($isOld && old('phone_country') === $v)>{{ $l }}</option>
                        @endforeach
                    </select>
                </x-form.field>
                <x-form.field name="phone" label="Phone" :uid="$uid" :err="$err" required>
                    <input id="{{ $uid }}-phone" name="phone" type="tel" autocomplete="tel-national" placeholder="Phone" value="{{ $isOld ? old('phone') : '' }}" required maxlength="40">
                </x-form.field>
            </div>
            <p class="eform__hint">US &amp; CANADA PLEASE INPUT PHONE NUMBER IN THIS FORMAT +1 456 456 4564</p>
            <x-form.field name="special_requests" label="Special Request" :uid="$uid" :err="$err">
                <textarea id="{{ $uid }}-special_requests" name="special_requests" rows="7" placeholder="Special Request" maxlength="3000">{{ $isOld ? old('special_requests') : '' }}</textarea>
            </x-form.field>
        </div>
        @include('components.form.consent-and-submit', ['uid' => $uid, 'err' => $err, 'submitLabel' => 'Submit'])
    </fieldset>
</form>
