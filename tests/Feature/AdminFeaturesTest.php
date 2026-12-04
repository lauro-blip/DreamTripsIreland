<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\Page;
use App\Models\QuizStep;
use App\Models\Setting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

/** Features ported from the GoAustriaTours admin: roles, users, menus, design, quiz builder, page builder, Google Sheet. */
class AdminFeaturesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(DatabaseSeeder::class);
    }

    protected function user(string $role, string $email = null): AdminUser
    {
        return AdminUser::create(['name' => ucfirst($role), 'email' => $email ?? $role.'@test.local', 'password' => Hash::make('a-long-password-1'), 'role' => $role, 'is_active' => true]);
    }

    public function test_roles_limit_what_each_user_can_open(): void
    {
        $this->actingAs($this->user('editor'), 'admin');
        $this->get('/admin/pages')->assertOk();
        $this->get('/admin/packages')->assertOk();
        $this->get('/admin/menus')->assertOk();
        $this->get('/admin/enquiries')->assertRedirect(route('admin.pages.index'));
        $this->get('/admin/settings')->assertRedirect(route('admin.pages.index'));
        $this->put('/admin/settings', [])->assertForbidden();

        $this->actingAs($this->user('sales'), 'admin');
        $this->get('/admin/enquiries')->assertOk();
        $this->get('/admin/pages')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/enquiries/export')->assertRedirect(route('admin.dashboard'));
        $this->get('/admin/users')->assertRedirect(route('admin.dashboard'));
    }

    public function test_users_keep_at_least_one_admin(): void
    {
        $admin = AdminUser::where('role', 'admin')->first();
        $this->actingAs($admin, 'admin');
        $this->put('/admin/users/'.$admin->id, ['name' => 'A', 'email' => $admin->email, 'role' => 'editor', 'is_active' => 1])->assertSessionHasErrors('role');
        $this->delete('/admin/users/'.$admin->id)->assertSessionHasErrors('delete');

        $this->post('/admin/users', ['name' => 'Ed', 'email' => 'ed@test.local', 'role' => 'editor', 'password' => 'short', 'is_active' => 1])->assertSessionHasErrors('password');
        $this->post('/admin/users', ['name' => 'Ed', 'email' => 'ed@test.local', 'role' => 'editor', 'password' => 'a-long-password-2', 'is_active' => 1])->assertRedirect();
        $this->assertSame('editor', AdminUser::where('email', 'ed@test.local')->value('role'));
    }

    public function test_menus_editor_changes_header_mobile_and_footer(): void
    {
        $this->actingAs(AdminUser::first(), 'admin');
        $nav = \App\Support\Menus::defaults();
        $nav['main'][1]['label'] = 'Drive Yourself';
        $nav['main'][6]['hidden'] = true; // Contact Us
        $nav['main'][] = ['label' => 'Bad', 'url' => 'javascript:alert(1)', 'mega' => '', 'hidden' => false, 'mobile' => true, 'all_label' => ''];
        $nav['header_button'] = 'Get in touch';
        $nav['footer_quick_links'][] = ['label' => 'FAQs', 'url' => '/faqs/'];
        $this->put('/admin/menus', ['nav_json' => json_encode($nav)])->assertRedirect(route('admin.menus.edit'));

        $html = $this->get('/self-drive/')->getContent();
        $this->assertStringContainsString('Drive Yourself', $html);
        $this->assertStringContainsString('Get in touch', $html);
        $this->assertStringContainsString('>FAQs</a>', $html);
        $this->assertStringNotContainsString('javascript:alert', $html, 'unsafe links are dropped');

        $this->post('/admin/menus/reset')->assertRedirect();
        $this->assertStringContainsString('>Self Drive<', $this->get('/self-drive/')->getContent());
    }

    public function test_design_saves_only_changes_and_previews_for_the_admin_only(): void
    {
        $this->actingAs(AdminUser::first(), 'admin');
        $d = \App\Support\Design::DEFAULTS;
        $this->assertStringNotContainsString('design-overrides', $this->get('/')->getContent(), 'brand default adds no CSS');

        $this->post('/admin/design/preview', array_merge($d, ['orange' => '#123456']))->assertRedirect();
        $this->assertStringContainsString('--color-orange: #123456', $this->get('/')->getContent());
        $this->assertNull(Setting::get('design_orange'), 'preview saves nothing');

        $this->put('/admin/design', array_merge($d, ['orange' => '#123456', 'buttons' => 'pill']))->assertRedirect();
        $this->assertSame('#123456', Setting::get('design_orange'));
        $this->assertNull(Setting::get('design_green_900'), 'unchanged colours are not stored');
        auth('admin')->logout();
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('--color-orange: #123456', $html);
        $this->assertStringContainsString('border-radius: 999px', $html);

        $this->actingAs(AdminUser::first(), 'admin');
        $this->put('/admin/design', array_merge($d, ['orange' => 'red']))->assertSessionHasErrors('orange');
    }

    public function test_quiz_builder_drives_the_homepage_quiz_and_validation(): void
    {
        $this->actingAs(AdminUser::first(), 'admin');
        $this->assertGreaterThan(0, QuizStep::count(), 'seeded from the original quiz');
        $budget = QuizStep::where('key', 'budget')->firstOrFail();
        $this->post('/admin/quiz/'.$budget->id.'/options', ['label' => '5k pp', 'is_active' => 1])->assertRedirect();
        $this->assertStringContainsString('5k pp', $this->get('/')->getContent());

        // a new custom step is shown and its answer accepted; unknown answers are rejected
        $this->post('/admin/quiz', ['question' => 'Who is travelling?', 'key' => 'travellers', 'kind' => 'tiles', 'is_active' => 1])->assertRedirect();
        $step = QuizStep::where('key', 'travellers')->firstOrFail();
        $this->post('/admin/quiz/'.$step->id.'/options', ['label' => 'Couple', 'is_active' => 1]);
        $this->assertStringContainsString('Who is travelling?', $this->get('/')->getContent());

        Mail::fake();
        Http::fake(['www.google.com/recaptcha/*' => Http::response(['success' => true])]);
        $base = ['form_key' => 'hero_quiz', 'first_name' => 'A', 'last_name' => 'B', 'email' => 'q@example.com', 'phone_country' => 'US', 'phone' => '4155552671', 'consent' => '1', 'g-recaptcha-response' => 'x'];
        $this->postJson('/enquiries', $base + ['quiz' => ['travellers' => 'Couple', 'budget' => '5k pp']])->assertOk();
        $this->assertSame('Couple', Enquiry::latest('id')->first()->quiz_answers['travellers']);
        $this->postJson('/enquiries', $base + ['quiz' => ['travellers' => 'Aliens']])->assertStatus(422)->assertJsonValidationErrors('quiz.travellers');
        $this->postJson('/enquiries', $base + ['quiz' => ['unknown_key' => 'x']])->assertStatus(422);
    }

    public function test_page_builder_saves_sections_keeps_history_and_restores(): void
    {
        $admin = AdminUser::first();
        $this->actingAs($admin, 'admin');
        $page = Page::where('slug', 'solo-tours')->firstOrFail();
        $blocks = \App\Support\PageSchema::blocksOf($page);
        $original = $blocks[0]['data']['title'];
        $blocks[0]['data']['title'] = 'Solo Adventures <script>x</script>';
        $blocks[1]['hidden'] = true;
        $blocks[] = ['type' => 'no_such_block', 'data' => ['x' => 1]];

        $this->put('/admin/pages/'.$page->id, ['title' => $page->title, 'is_published' => 1, 'blocks_json' => json_encode($blocks)])->assertRedirect();
        $page->refresh();
        $this->assertSame('Solo Adventures x', $page->content['blocks'][0]['title'], 'tags stripped');
        $this->assertTrue($page->content['blocks'][1]['hidden']);
        $this->assertCount(count($blocks) - 1, $page->content['blocks'], 'unknown block types dropped');
        $this->assertSame(1, $page->revisions()->count());

        $html = $this->get('/solo-tours/')->getContent();
        $this->assertStringContainsString('Solo Adventures x', $html);
        $this->assertStringNotContainsString('Why Solo Travelers Choose', $html, 'hidden section not rendered');

        $this->post('/admin/pages/'.$page->id.'/revisions/'.$page->revisions()->first()->id.'/restore')->assertRedirect();
        $this->assertSame($original, $page->fresh()->content['blocks'][0]['title']);
        $this->assertSame(2, $page->revisions()->count(), 'restore keeps the replaced version');
    }

    public function test_page_preview_renders_unsaved_changes_without_saving(): void
    {
        $this->actingAs(AdminUser::first(), 'admin');
        $page = Page::where('slug', 'home')->firstOrFail();
        $blocks = \App\Support\PageSchema::blocksOf($page);
        $blocks[0]['data']['title'] = 'Unsaved Preview Title';
        $html = $this->post('/admin/pages/'.$page->id.'/preview', ['title' => 'Home', 'blocks_json' => json_encode($blocks)])->assertOk()->getContent();
        $this->assertStringContainsString('Unsaved Preview Title', $html);
        $this->assertStringContainsString('data-blk="0"', $html);
        $this->assertStringNotContainsString('Unsaved Preview Title', $this->get('/')->getContent());
    }

    public function test_new_page_duplicate_and_delete(): void
    {
        $this->actingAs(AdminUser::first(), 'admin');
        $hero = collect(\App\Support\PageSchema::types('info'))->get('lp_hero');
        $this->post('/admin/pages', ['template' => 'info', 'title' => 'Winter in Ireland', 'is_published' => 1, 'blocks_json' => json_encode([['type' => 'lp_hero', 'data' => $hero['example']]])])->assertRedirect();
        $page = Page::where('slug', 'winter-in-ireland')->firstOrFail();
        $this->assertFalse($page->is_system);
        $this->get('/winter-in-ireland/')->assertOk();

        $this->post('/admin/pages', ['template' => 'info', 'title' => 'X', 'slug' => 'admin'])->assertSessionHasErrors('slug');

        $this->delete('/admin/pages/'.Page::where('slug', 'about-us')->value('id'))->assertForbidden();
        $this->delete('/admin/pages/'.$page->id)->assertRedirect();
        $this->get('/winter-in-ireland/')->assertNotFound();
    }

    public function test_google_sheet_gets_every_enquiry_and_never_blocks(): void
    {
        Setting::put(['sheets_webhook_url' => 'https://script.google.com/macros/s/abc/exec', 'sheets_secret' => \Illuminate\Support\Facades\Crypt::encryptString('a-long-secret-123')]);
        Mail::fake();
        $sheetUp = true; // first matching fake wins, so switch the sheet's answer with a flag
        Http::fake([
            'www.google.com/recaptcha/*' => Http::response(['success' => true]),
            'script.google.com/*' => function () use (&$sheetUp) { return $sheetUp ? Http::response(['ok' => true]) : Http::response('nope', 500); },
        ]);
        $payload = ['form_key' => 'contact', 'first_name' => 'S', 'last_name' => 'T', 'email' => 's@example.com', 'phone_country' => 'US', 'phone' => '4155552671', 'consent' => '1', 'g-recaptcha-response' => 'x'];
        $this->postJson('/enquiries', $payload)->assertOk();
        $e = Enquiry::latest('id')->first();
        $this->assertSame('synced', $e->sheet_status);
        Http::assertSent(fn ($r) => str_contains($r->url(), 'script.google.com') && $r['secret'] === 'a-long-secret-123' && $r['row']['Email'] === 's@example.com' && $r['tab'] === 'Contact Page');

        $sheetUp = false;
        $this->postJson('/enquiries', array_merge($payload, ['email' => 't@example.com']))->assertOk();
        $this->assertSame('failed', Enquiry::latest('id')->first()->sheet_status);
    }

    public function test_tracking_tags_only_load_when_configured(): void
    {
        $this->assertStringNotContainsString('clarity.ms', $this->get('/')->getContent());
        Setting::put(['clarity_id' => 'abc123xyz', 'meta_pixel_id' => '1234567890', 'google_ads_id' => 'AW-123456789']);
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('clarity.ms', $html);
        $this->assertStringContainsString('gtag/js?id=AW-123456789', $html);
        $this->assertStringContainsString('dtiTrackers', $html, 'pixel and clarity wait for cookie consent');
    }

    public function test_gohighlevel_connection_can_be_saved_in_the_admin_and_the_token_is_never_shown_again(): void
    {
        $this->actingAs($this->user('admin', 'ghl-admin@test.local'), 'admin');
        config(['site.ghl.token' => null, 'site.ghl.location_id' => null]);
        $this->assertFalse(\App\Services\GoHighLevel::configured());

        $this->put('/admin/ghl', ['ghl_location_id' => 'AbCd1234EfGh5678', 'ghl_token' => 'pit-0123456789abcdef0123456789abcdef'])->assertRedirect();

        $this->assertTrue(\App\Services\GoHighLevel::configured());
        $this->assertSame('AbCd1234EfGh5678', \App\Services\GoHighLevel::currentLocationId());
        $this->assertSame('pit-0123456789abcdef0123456789abcdef', \App\Services\GoHighLevel::token());
        $stored = Setting::get('ghl_token');
        $this->assertStringNotContainsString('0123456789abcdef', (string) $stored, 'token is stored encrypted');

        $page = $this->get('/admin/ghl')->assertOk();
        $page->assertDontSee('0123456789abcdef', false);
        $page->assertSee('...cdef', false);

        // leaving the token blank keeps it; the Location ID can change
        $this->put('/admin/ghl', ['ghl_location_id' => 'ZzZz9999YyYy8888', 'ghl_token' => ''])->assertRedirect();
        $this->assertSame('pit-0123456789abcdef0123456789abcdef', \App\Services\GoHighLevel::token());
        $this->assertSame('ZzZz9999YyYy8888', \App\Services\GoHighLevel::currentLocationId());

        $this->put('/admin/ghl', ['ghl_location_id' => 'bad id!', 'ghl_token' => ''])->assertSessionHasErrors('ghl_location_id');

        // saved values override .env; removing them falls back to .env
        config(['site.ghl.token' => 'env-token-0123456789abcdef', 'site.ghl.location_id' => 'EnvLocation12345']);
        $this->assertSame('ZzZz9999YyYy8888', \App\Services\GoHighLevel::currentLocationId());
        $this->put('/admin/ghl', ['clear' => '1'])->assertRedirect();
        $this->assertSame('EnvLocation12345', \App\Services\GoHighLevel::currentLocationId());
        $this->assertSame('env-token-0123456789abcdef', \App\Services\GoHighLevel::token());
    }

    public function test_only_admins_can_change_the_gohighlevel_connection(): void
    {
        $this->actingAs($this->user('sales'), 'admin');
        $this->put('/admin/ghl', ['ghl_location_id' => 'AbCd1234EfGh5678', 'ghl_token' => 'pit-0123456789abcdef0123456789abcdef'])->assertForbidden();
        $this->assertNull(Setting::get('ghl_token'));
    }
}
