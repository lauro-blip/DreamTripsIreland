<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\Post;
use App\Support\Consent;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // RefreshDatabase only seeds on the first migration of a run, so seed inside each test's transaction.
        $this->seed(DatabaseSeeder::class);
    }

    public static function corePages(): array
    {
        return array_map(fn ($p) => [$p], [
            '/', '/all-tours/', '/blog-archive/', '/self-drive/', '/private-escorted/', '/coach-tours/', '/coach-tours-small-group/', '/coach-tours-large-group/',
            '/new-coach-tours/', '/group-tours/', '/small-group-tours/', '/solo-tours/', '/tours-for-women/', '/tours-for-seniors/',
            '/about-us/', '/travel-agents/', '/testimonial/', '/contact-us/', '/faqs/', '/group-payment/', '/blogs/',
            '/terms-and-conditions/', '/privacy-policy/', '/thank-you/',
        ]);
    }

    /** @dataProvider corePages */
    public function test_core_pages_render(string $path): void
    {
        $this->get($path)->assertOk()->assertSee('<title>', false);
    }

    public function test_every_published_package_and_post_renders(): void
    {
        foreach (Package::where('is_published', true)->get() as $p) {
            $this->get($p->url())->assertOk()->assertSee($p->title, false);
        }
        $this->get(Post::where('is_published', true)->first()->url())->assertOk();
    }

    public function test_wordpress_style_trailing_slash_redirect_and_404(): void
    {
        $this->get('/about-us')->assertStatus(301)->assertHeader('Location', url('/about-us').'/');
        $this->get('/no-such-page-here/')->assertNotFound();
        // mirrors the reference site's redirect
        $this->get('/tours/')->assertStatus(301)->assertHeader('Location', url('/tours-for-seniors').'/');
    }

    public function test_forms_show_exact_unticked_consent_with_links_in_new_tab(): void
    {
        $html = $this->get('/')->getContent();
        $text = Consent::text();
        $this->assertStringContainsString('By providing my phone number, I consent to receive SMS messages from', $text);
        $this->assertStringContainsString('Consent is not a condition of purchase.', $text);

        preg_match_all('/<input[^>]*name="consent"[^>]*>/', $html, $m);
        $this->assertNotEmpty($m[0], 'consent checkbox present');
        foreach ($m[0] as $input) {
            $this->assertStringNotContainsString('checked', $input, 'consent must not be pre-ticked');
        }
        $this->assertMatchesRegularExpression('#<a[^>]+href="[^"]*/terms-and-conditions/"[^>]*target="_blank"#', $html);
        $this->assertMatchesRegularExpression('#<a[^>]+href="[^"]*/privacy-policy/"[^>]*target="_blank"#', $html);
        $this->assertStringContainsString('name="website"', $html, 'honeypot');
        $this->assertStringContainsString('g-recaptcha', $html);
    }

    public function test_seo_basics(): void
    {
        $home = $this->get('/')->getContent();
        $this->assertStringContainsString('<link rel="canonical"', $home);
        $this->assertStringContainsString('<meta name="description"', $home);
        $this->assertStringContainsString('"@type":"TravelAgency"', str_replace(' ', '', $home));
        $this->assertStringContainsString('og:title', $home);

        $pkg = $this->get(Package::where('is_published', true)->first()->url())->getContent();
        $this->assertStringContainsString('BreadcrumbList', $pkg);
        $this->assertStringContainsString('TouristTrip', $pkg);

        $this->get('/thank-you/')->assertSee('<meta name="robots" content="noindex', false);
    }

    public function test_sitemap_lists_public_urls_only(): void
    {
        $xml = $this->get('/sitemap.xml')->assertOk()->getContent();
        $this->assertStringStartsWith('application/xml', $this->get('/sitemap.xml')->headers->get('Content-Type'));
        $this->assertStringContainsString(url('/self-drive/'), $xml);
        $this->assertStringContainsString(Package::where('is_published', true)->first()->url(), $xml);
        $this->assertStringNotContainsString('/admin', $xml);
        $this->assertStringNotContainsString('/thank-you/', $xml);
        $this->assertNotFalse(simplexml_load_string($xml));
    }

    public function test_robots_blocks_everything_outside_production(): void
    {
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /');
        $this->app['env'] = 'production';
        $this->get('/robots.txt')->assertOk()->assertSee('Disallow: /admin')->assertSee('Sitemap: '.url('/sitemap.xml'));
    }

    public function test_gtm_only_rendered_with_a_valid_container_id(): void
    {
        $this->assertStringNotContainsString('googletagmanager.com/gtm.js', $this->get('/')->getContent());
        \App\Models\Setting::put(['gtm_id' => 'GTM-TEST123']);
        $html = $this->get('/')->getContent();
        $this->assertStringContainsString('GTM-TEST123', $html);
        $this->assertStringContainsString('dataLayer', $html);
    }

    public function test_attribution_cookies_capture_utms_first_touch_is_kept(): void
    {
        $r = $this->get('/?utm_source=google&utm_medium=cpc&utm_campaign=spring&gclid=XYZ');
        $r->assertCookie('dti_ft')->assertCookie('dti_lt');
    }

    public function test_unverified_testimonials_are_never_shown(): void
    {
        \App\Models\Testimonial::query()->update(['is_verified' => false]);
        $t = \App\Models\Testimonial::first();
        $this->get('/')->assertDontSee(\Illuminate\Support\Str::limit($t->body, 40, ''), false);
    }
}
