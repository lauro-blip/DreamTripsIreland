<?php

namespace App\Http\Requests;

use App\Services\Recaptcha;
use App\Support\Phone;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class EnquiryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // Strip tags / control characters from every free-text input.
        $clean = [];
        foreach ($this->except(['g-recaptcha-response', '_token']) as $k => $v) {
            if (is_string($v)) {
                // drop script/style blocks together with their contents before stripping the remaining tags
                $v = preg_replace('#<(script|style)\b[^>]*>.*?</\1\s*>#is', '', $v);
                $v = trim(preg_replace('/[\x00-\x08\x0B\x0C\x0E-\x1F\x7F]/u', '', strip_tags($v)));
            }
            $clean[$k] = $v;
        }
        $clean['email'] = isset($clean['email']) ? mb_strtolower($clean['email']) : null;
        $this->merge($clean);
    }

    public function rules(): array
    {
        $o = config('forms.options');
        // Homepage quiz answers (Admin > Quiz): standard fields accept the form options plus the quiz options;
        // custom quiz answers must belong to a configured step.
        $quiz = \App\Models\QuizStep::forQuiz();
        $quizValues = \App\Models\QuizStep::allowedValues();
        $core = fn (string $key) => array_values(array_unique(array_merge($o[$key] ?? [], $quizValues[$key] ?? [])));
        $custom = array_values(array_filter($quiz, fn ($st) => ! array_key_exists($st['key'], \App\Models\QuizStep::CORE_KEYS)));

        $rules = [
            'form_key' => ['required', 'string', Rule::in(array_keys(config('forms.forms')))],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone_country' => ['required', Rule::in(array_keys($o['country_codes']))],
            'phone' => ['required', 'string', 'max:40'],
            'travel_date' => ['nullable', 'date', 'after_or_equal:today', 'before:+5 years'],
            'group_size' => ['nullable', Rule::in($core('group_size'))],
            'tour_type' => ['nullable', Rule::in($core('tour_type'))],
            'travel_period' => ['nullable', Rule::in($core('travel_period'))],
            'destination_country' => ['nullable', Rule::in($core('destination_country'))],
            'nights' => ['nullable', Rule::in($o['nights'])],
            'budget' => ['nullable', Rule::in($o['budget'])],
            'second_quote' => ['nullable', Rule::in($o['second_quote'])],
            // which button opened the popup (set by the page script; free text, shown in the admin and sent to the CRM as a tag)
            'cta_button' => ['nullable', 'string', 'max:120'],
            'cta_location' => ['nullable', 'string', 'max:120'],
            'special_requests' => ['nullable', 'string', 'max:3000'],
            'quiz' => $custom ? ['nullable', 'array:'.implode(',', array_column($custom, 'key'))] : ['prohibited'],
        ];
        foreach ($custom as $st) {
            $rules['quiz.'.$st['key']] = $st['kind'] === 'date'
                ? ['nullable', 'date', 'after_or_equal:today', 'before:+5 years']
                : ['nullable', Rule::in(array_column($st['options'], 'value'))];
        }

        return $rules + [
            'package_id' => ['nullable', 'integer', 'exists:packages,id'],
            'page_url' => ['nullable', 'string', 'max:1000'],
            'consent' => ['accepted'],
            // honeypot: must stay empty
            'website' => ['prohibited'],
        ];
    }

    public function messages(): array
    {
        return [
            'consent.accepted' => 'Please tick the box to agree to the Terms and Conditions and Privacy Policy.',
            'website.prohibited' => 'Your submission could not be accepted.',
            'phone_country.required' => 'Please choose your country code.',
            'travel_date.after_or_equal' => 'Please choose a travel date in the future.',
        ];
    }

    public function attributes(): array
    {
        return ['first_name' => 'first name', 'last_name' => 'last name', 'phone_country' => 'country code', 'phone' => 'phone number', 'special_requests' => 'special requests'];
    }

    public function after(): array
    {
        return [
            function (Validator $v) {
                if ($v->errors()->isNotEmpty()) {
                    return;
                }
                if (! Phone::toE164($this->input('phone'), $this->input('phone_country'))) {
                    $v->errors()->add('phone', 'Please enter a valid phone number (US & Canada format: +1 456 456 4564).');
                }
                $recaptcha = app(Recaptcha::class);
                if (! $recaptcha->verify($this->input('g-recaptcha-response'), $this->ip())) {
                    $v->errors()->add('recaptcha', 'Please confirm you are not a robot.');
                }
            },
        ];
    }
}
