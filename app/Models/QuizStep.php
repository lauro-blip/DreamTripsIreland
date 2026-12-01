<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Schema;

/**
 * Homepage quiz steps (Admin > Quiz, from the GoAustriaTours admin). `key` is a standard enquiry field
 * (CORE_KEYS) or a custom answer stored in enquiries.quiz_answers. The contact step is always last and fixed.
 */
class QuizStep extends Model
{
    /** Enquiry fields a step may fill directly (others go to quiz_answers). */
    public const CORE_KEYS = [
        'destination_country' => 'Destination (Ireland / Scotland)',
        'travel_period' => 'Time of year',
        'tour_type' => 'Tour type',
        'travel_date' => 'Preferred travel date (date picker)',
        'group_size' => 'Group size',
    ];

    public const KINDS = ['tiles' => 'Picture tiles (advance on click)', 'dropdown' => 'Dropdown + Next button', 'date' => 'Date picker + Next button'];

    protected $fillable = ['key', 'question', 'help', 'kind', 'is_active', 'sort_order'];

    protected $casts = ['is_active' => 'boolean'];

    public function options(): HasMany
    {
        return $this->hasMany(QuizOption::class)->orderBy('sort_order');
    }

    /** Form field name for this step's answer. */
    public static function fieldName(string $key): string
    {
        return array_key_exists($key, self::CORE_KEYS) ? $key : 'quiz['.$key.']';
    }

    /**
     * Active steps with active options, as plain arrays for the quiz. Falls back to the original quiz when the table
     * is empty or missing, so the homepage never loses its quiz.
     */
    public static function forQuiz(): array
    {
        $attrs = request()->attributes; // memo per request (never stale after an admin edit)
        if ($attrs->has('quiz_steps')) {
            return $attrs->get('quiz_steps');
        }
        try {
            $steps = static::where('is_active', true)->orderBy('sort_order')->with(['options' => fn ($q) => $q->where('is_active', true)])->get();
        } catch (\Throwable) {
            $steps = collect();
        }
        $out = $steps->isEmpty() ? self::defaults() : $steps->map(fn ($s) => [
            'key' => $s->key, 'question' => $s->question, 'help' => $s->help, 'kind' => $s->kind,
            'options' => $s->options->map(fn ($o) => ['label' => $o->label, 'value' => $o->value, 'icon' => $o->icon])->values()->all(),
        ])->all();
        $attrs->set('quiz_steps', $out);

        return $out;
    }

    /** Allowed answer values per key (for server-side validation). */
    public static function allowedValues(): array
    {
        $out = [];
        foreach (self::forQuiz() as $s) {
            $out[$s['key']] = array_column($s['options'], 'value');
        }

        return $out;
    }

    /** The original Dream Trips Ireland quiz (seeded into Admin > Quiz; also the fallback). */
    public static function defaults(): array
    {
        $img = fn (string $f) => 'images/wp/2023/12/'.$f.'.webp';
        $opt = fn (string $label, ?string $icon = null) => ['label' => $label, 'value' => $label, 'icon' => $icon ? $img($icon) : null];

        return [
            ['key' => 'destination_country', 'question' => 'Would you like to visit Scotland or Ireland?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('Ireland', 'ireland'), $opt('Scotland', 'Scotland')]],
            ['key' => 'travel_period', 'question' => 'What time of year do you want to travel?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('Spring', 'flowers'), $opt('Summer', 'vacations'), $opt('Autumn', 'leaf-fall-150x150-1'), $opt('Winter', 'snow-150x150-1')]],
            ['key' => 'tour_type', 'question' => 'What is your favourite way to see a new country?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('By coach with other travellers', 'front-of-bus-150x150-1'), $opt('Driving yourself', 'car-150x150-1'), $opt('With a tour guide driving', 'steering-wheel-150x150-1')]],
            ['key' => 'travel_date', 'question' => 'Preferred Travel dates', 'help' => null, 'kind' => 'date', 'options' => []],
            ['key' => 'group_size', 'question' => 'How many people are in your group?', 'help' => null, 'kind' => 'dropdown', 'options' => array_map(fn ($v) => $opt($v), config('forms.options.group_size'))],
            ['key' => 'flights_booked', 'question' => 'Have you flights booked?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('Yes', 'check1'), $opt('No', 'close1')]],
            ['key' => 'budget', 'question' => 'Have you a budget in mind for your trip?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('1k pp', '1k'), $opt('2k pp', '2k'), $opt('3k pp', '3k')]],
            ['key' => 'likelihood', 'question' => 'How likely are you to come to Ireland or Scotland?', 'help' => null, 'kind' => 'tiles', 'options' => [$opt('I\'m 80% sure I\'m going', '80'), $opt('I\'m 50/50', '50'), $opt('Unsure just researching', 'idk')]],
        ];
    }
}
