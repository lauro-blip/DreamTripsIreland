<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class PageLayoutTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_pick_a_layout_and_canvas_hides_header_and_footer(): void
    {
        $this->seed();
        $admin = AdminUser::create(['name' => 'Ed', 'email' => 'ed@test.local', 'password' => Hash::make('a-long-password-1'), 'role' => 'admin', 'is_active' => true]);
        $page = Page::where('slug', 'about-us')->firstOrFail();

        $this->get('/about-us/')->assertOk()->assertSee('site-header', false)->assertSee('site-footer', false)->assertSee('layout-default', false);

        $this->actingAs($admin, 'admin')->get(route('admin.pages.edit', $page))->assertOk()->assertSee('Page layout')->assertSee('Canvas')->assertSee('Full Width');

        $this->actingAs($admin, 'admin')->put(route('admin.pages.update', $page), [
            'title' => $page->title, 'template' => $page->template, 'layout' => 'canvas', 'is_published' => 1,
            'blocks_json' => json_encode(\App\Support\PageSchema::blocksOf($page)),
        ])->assertRedirect();
        $this->assertSame('canvas', $page->fresh()->layout);
        $this->get('/about-us/')->assertOk()->assertSee('layout-canvas', false)->assertDontSee('site-header', false)->assertDontSee('site-footer', false);

        $this->actingAs($admin, 'admin')->put(route('admin.pages.update', $page), [
            'title' => $page->title, 'template' => $page->template, 'layout' => 'bogus', 'is_published' => 1,
            'blocks_json' => json_encode(\App\Support\PageSchema::blocksOf($page)),
        ])->assertRedirect();
        $this->assertSame('default', $page->fresh()->layout);

        $page->update(['layout' => 'full_width']);
        $this->get('/about-us/')->assertOk()->assertSee('layout-full-width', false)->assertSee('site-header', false);
    }
}
