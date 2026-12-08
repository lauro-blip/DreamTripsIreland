<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/** Stat wording, FAQ review wording and "Dream Trips Ireland" spelling (client documents, 2026-12-04). */
return new class extends Migration
{
    public function up(): void
    {
        foreach (DB::table('pages')->get() as $page) {
            $update = [];
            $content = json_decode($page->content ?? '', true);
            if (is_array($content)) {
                $new = $this->walk($content);
                if ($new !== $content) {
                    $update['content'] = json_encode($new, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
                }
            }
            foreach (['title', 'seo_title', 'meta_description'] as $column) {
                if (isset($page->$column) && $this->brand($page->$column) !== $page->$column) {
                    $update[$column] = $this->brand($page->$column);
                }
            }
            if ($update) {
                DB::table('pages')->where('id', $page->id)->update($update);
            }
        }

        foreach (DB::table('faqs')->get(['id', 'question', 'answer']) as $faq) {
            $question = $this->brand($faq->question);
            $answer = $this->brand(str_replace('213+ five-star reviews', '213+ Google Reviews', $faq->answer));
            if ($question !== $faq->question || $answer !== $faq->answer) {
                DB::table('faqs')->where('id', $faq->id)->update(compact('question', 'answer'));
            }
        }
    }

    public function down(): void
    {
    }

    /** Domain names ("DreamTripsIreland.com") are left alone. */
    private function brand(string $text): string
    {
        return preg_replace('/DreamTrips ?Ireland(?!\.com)/', 'Dream Trips Ireland', $text);
    }

    private function walk(array $node): array
    {
        $label = $node['label'] ?? null;
        $value = $node['value'] ?? null;

        if ($label === 'Private Tours' && (string) $value === '149') {
            $node['label'] = 'Tours';
        } elseif ($label === 'Popular Routes') {
            $node['label'] = 'Routes Available';
        } elseif ((string) $value === '5' && ($node['suffix'] ?? null) === '-star') {
            $node = array_merge($node, ['value' => 'Bespoke', 'suffix' => '', 'label' => 'Handpicked Stays']);
        }

        foreach ($node as $key => $child) {
            if (is_array($child)) {
                $node[$key] = $this->walk($child);
            } elseif (is_string($child)) {
                $node[$key] = $this->brand($child);
            }
        }

        return $node;
    }
};
