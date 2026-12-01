<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\PostCategory;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PostController extends Controller
{
    public function index(): View
    {
        return view('posts.index', [
            'posts' => Post::published()->with('categories')->paginate(12),
            'categories' => PostCategory::has('posts')->orderBy('name')->get(),
            'activeCategory' => null,
            'seo' => [
                'title' => 'Ireland Travel Blog & Guides | '.setting('brand_name'),
                'description' => 'Travel guides, tips and inspiration for your Ireland vacation from the local experts at '.setting('brand_name').'.',
                'canonical' => u('/blogs'),
            ],
            'breadcrumbs' => [['Home', '/'], ['Blog', '/blogs/']],
        ]);
    }

    public function category(string $path): View
    {
        $slug = Str::afterLast(trim($path, '/'), '/');
        $category = PostCategory::where('slug', $slug)->firstOrFail();

        return view('posts.index', [
            'posts' => $category->posts()->published()->with('categories')->paginate(12),
            'categories' => PostCategory::has('posts')->orderBy('name')->get(),
            'activeCategory' => $category,
            'seo' => [
                'title' => $category->name.' | '.setting('brand_name').' Blog',
                'description' => $category->name.' articles and travel guides from '.setting('brand_name').'.',
                'canonical' => u('/category/'.trim($path, '/')),
            ],
            'breadcrumbs' => [['Home', '/'], ['Blog', '/blogs/'], [$category->name, '/category/'.trim($path, '/').'/']],
        ]);
    }

    public function show(Post $post): View
    {
        $post->load('categories');

        return view('posts.show', [
            'post' => $post,
            'related' => Post::published()->where('id', '!=', $post->id)->with('categories')->limit(3)->get(),
            'seo' => [
                'title' => $post->seo_title ?: $post->title.' - '.setting('brand_name'),
                'description' => $post->meta_description ?: Str::limit($post->excerpt, 155),
                'canonical' => $post->url(),
                'image' => $post->featured_image,
                'type' => 'article',
            ],
            'breadcrumbs' => [['Home', '/'], ['Blog', '/blogs/'], [$post->title, '/'.$post->slug.'/']],
        ]);
    }
}
