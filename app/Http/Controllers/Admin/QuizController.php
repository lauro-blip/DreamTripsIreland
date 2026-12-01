<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\QuizOption;
use App\Models\QuizStep;
use Database\Seeders\QuizSeeder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Admin > Quiz (from the GoAustriaTours admin): the homepage quiz steps (CRUD + reorder) and the options of each step. */
class QuizController extends Controller
{
    public function index(): View
    {
        if (! QuizStep::exists()) {
            (new QuizSeeder)->run(); // first visit: load the current quiz so it can be edited
        }

        return view('admin.quiz.index', ['steps' => QuizStep::withCount('options')->orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.quiz.form', ['step' => new QuizStep(['kind' => 'tiles', 'is_active' => true])]);
    }

    public function edit(QuizStep $quiz): View
    {
        return view('admin.quiz.form', ['step' => $quiz]);
    }

    public function store(Request $request): RedirectResponse
    {
        $step = new QuizStep(['sort_order' => (int) QuizStep::max('sort_order') + 1]);
        $this->save($request, $step);

        return redirect()->route('admin.quiz.options', $step)->with('status', 'Step added. Now add its answers.');
    }

    public function update(Request $request, QuizStep $quiz): RedirectResponse
    {
        $this->save($request, $quiz);

        return redirect()->route('admin.quiz.index')->with('status', 'Step saved.');
    }

    protected function save(Request $request, QuizStep $step): void
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:255'],
            'help' => ['nullable', 'string', 'max:255'],
            'key' => ['required', 'string', 'max:40', 'regex:/^[a-z0-9_]+$/', Rule::unique('quiz_steps', 'key')->ignore($step->id)],
            'kind' => ['required', Rule::in(array_keys(QuizStep::KINDS))],
            'is_active' => ['boolean'],
        ], ['key.regex' => 'Use lowercase letters, numbers and underscores only (e.g. budget).']);
        if ($data['kind'] === 'date' && $data['key'] !== 'travel_date' && array_key_exists($data['key'], QuizStep::CORE_KEYS)) {
            back()->withInput()->withErrors(['kind' => 'Only the travel date (or a custom answer) can use the date picker.'])->throwResponse();
        }
        $step->fill($data + ['is_active' => $request->boolean('is_active')])->save();
    }

    public function destroy(QuizStep $quiz): RedirectResponse
    {
        $quiz->delete();

        return redirect()->route('admin.quiz.index')->with('status', 'Step deleted.');
    }

    public function move(QuizStep $quiz, string $dir): RedirectResponse
    {
        $ids = QuizStep::orderBy('sort_order')->pluck('id')->all();
        $i = array_search($quiz->id, $ids, true);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $n => $id) {
                QuizStep::whereKey($id)->update(['sort_order' => $n + 1]);
            }
        }

        return back();
    }

    public function toggle(QuizStep $quiz): RedirectResponse
    {
        $quiz->update(['is_active' => ! $quiz->is_active]);

        return back()->with('status', $quiz->is_active ? 'Step shown.' : 'Step hidden.');
    }

    public function reset(): RedirectResponse
    {
        QuizStep::query()->delete();
        (new QuizSeeder)->run();

        return redirect()->route('admin.quiz.index')->with('status', 'Quiz reset to the original questions.');
    }

    public function options(QuizStep $quiz): View
    {
        $quiz->load('options');

        return view('admin.quiz.options', [
            'step' => $quiz,
            'images' => \App\Models\Media::latest()->limit(200)->pluck('path')
                ->merge(collect(glob(public_path('images/wp/2023/12/*.webp')) ?: [])->reject(fn ($f) => preg_match('/-\d+w\.webp$/', $f))->map(fn ($f) => 'images/wp/2023/12/'.basename($f)))
                ->unique()->values()->all(),
        ]);
    }

    public function saveOption(Request $request, QuizStep $quiz, ?QuizOption $option = null): RedirectResponse
    {
        $data = $request->validate([
            'label' => ['required', 'string', 'max:120'],
            'value' => ['nullable', 'string', 'max:120'],
            'icon' => ['nullable', 'string', 'max:190', 'regex:#^images/[A-Za-z0-9/_.\-]+\.(webp|png|jpe?g|svg)$#'],
        ], ['icon.regex' => 'Pick an image path from the list (images/...webp).']);
        $data['value'] = filled($data['value'] ?? null) ? $data['value'] : $data['label'];
        $data['is_active'] = $request->boolean('is_active');

        if ($option && $option->quiz_step_id === $quiz->id) {
            $option->update($data);
        } else {
            $quiz->options()->create($data + ['sort_order' => (int) $quiz->options()->max('sort_order') + 1]);
        }

        return back()->with('status', 'Saved.');
    }

    public function deleteOption(QuizStep $quiz, QuizOption $option): RedirectResponse
    {
        abort_unless($option->quiz_step_id === $quiz->id, 404);
        $option->delete();

        return back()->with('status', 'Answer removed.');
    }

    public function moveOption(QuizStep $quiz, QuizOption $option, string $dir): RedirectResponse
    {
        $ids = $quiz->options()->pluck('id')->all();
        $i = array_search($option->id, $ids, true);
        $j = $dir === 'up' ? $i - 1 : $i + 1;
        if ($i !== false && isset($ids[$j])) {
            [$ids[$i], $ids[$j]] = [$ids[$j], $ids[$i]];
            foreach ($ids as $n => $id) {
                QuizOption::whereKey($id)->update(['sort_order' => $n + 1]);
            }
        }

        return back();
    }
}
