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
        foreach (glob(database_path('seeders/content/*.php')) as $file) {
            $slug = basename($file, '.php');
            $data = require $file;

            if ($slug === 'home') {
                $data = ['page' => ['title' => 'Home', 'template' => 'home'], 'content' => $data];
            }

            Page::updateOrCreate(['slug' => $slug], array_merge(
                ['template' => 'text', 'noindex' => false, 'is_published' => true],
                $data['page'],
                ['content' => $data['content'] ?? null, 'body' => $data['body'] ?? null],
            ));
        }
    }
}
