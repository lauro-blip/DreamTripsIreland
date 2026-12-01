<?php

namespace Database\Seeders;

use App\Models\QuizStep;
use Illuminate\Database\Seeder;

/** Loads the original homepage quiz into Admin > Quiz (only when it is empty, so admin edits are never overwritten). */
class QuizSeeder extends Seeder
{
    public function run(): void
    {
        if (QuizStep::exists()) {
            return;
        }
        foreach (QuizStep::defaults() as $i => $s) {
            $step = QuizStep::create(['key' => $s['key'], 'question' => $s['question'], 'help' => $s['help'], 'kind' => $s['kind'], 'is_active' => true, 'sort_order' => $i + 1]);
            foreach ($s['options'] as $j => $o) {
                $step->options()->create($o + ['is_active' => true, 'sort_order' => $j + 1]);
            }
        }
    }
}
