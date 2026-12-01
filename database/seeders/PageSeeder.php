<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

/**
 * Seeds every page from database/seeders/content/<slug>.php.
 * A content file returns either the section array (homepage) or
 * ['page' => [title, template, seo_title, ...], 'content' => [...], 'body' => '<html>'].
 */
class PageSeeder extends Seeder
{
    public function run(): void
    {
        foreach (array_merge(glob(database_path('seeders/content/*.php')), glob(database_path('seeders/content/*.json'))) as $file) {
            $slug = pathinfo($file, PATHINFO_FILENAME);
            $data = str_ends_with($file, '.json') ? json_decode(file_get_contents($file), true) : require $file;

            if ($slug === 'home') {
                $data = ['page' => ['title' => 'Home', 'template' => 'home'], 'content' => $data];
            }

            Page::updateOrCreate(['slug' => $slug], array_merge(
                ['template' => 'text', 'noindex' => false, 'is_published' => true, 'is_system' => true],
                $data['page'],
                ['content' => $data['content'] ?? null, 'body' => $data['body'] ?? null],
            ));
        }
    }
}
