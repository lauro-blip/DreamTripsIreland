<?php

namespace Tests\Feature;

use App\Models\AdminUser;
use App\Models\Enquiry;
use App\Models\Media;
use App\Models\Package;
use Database\Seeders\AdminUserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class AdminTest extends TestCase
{
    use RefreshDatabase;

    protected function admin(): AdminUser
    {
        return AdminUser::firstOrCreate(['email' => 'editor@test.local'], ['name' => 'Editor', 'password' => Hash::make('a-long-password-1'), 'is_active' => true]);
    }

    public function test_guests_are_redirected_to_login_and_admin_is_noindex(): void
    {
        $this->get('/admin')->assertRedirect(route('admin.login'));
        $this->get('/admin/enquiries')->assertRedirect(route('admin.login'));
        $this->get('/admin/login')->assertOk()
            ->assertHeader('X-Robots-Tag', 'noindex, nofollow')
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false);
    }

    public function test_seeded_admin_can_log_in_with_env_credentials(): void
    {
        $this->seed(AdminUserSeeder::class);
        $this->post('/admin/login', ['email' => 'admin@test.local', 'password' => 'test-password-123456'])
            ->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticated('admin');
    }

    public function test_wrong_password_and_inactive_accounts_are_refused(): void
    {
        $user = $this->admin();
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong-password'])->assertSessionHasErrors('email');
        $user->update(['is_active' => false]);
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'a-long-password-1'])->assertSessionHasErrors('email');
        $this->assertGuest('admin');
    }

    public function test_login_is_throttled(): void
    {
        RateLimiter::clear('admin-login');
        $user = $this->admin();
        for ($i = 0; $i < 5; $i++) {
            $this->post('/admin/login', ['email' => $user->email, 'password' => 'wrong'.$i]);
        }
        $this->post('/admin/login', ['email' => $user->email, 'password' => 'a-long-password-1'])->assertStatus(429);
    }

    public function test_every_admin_screen_loads(): void
    {
        $this->seed(\Database\Seeders\DatabaseSeeder::class);
        $e = Enquiry::create($this->enquiryData());
        $this->actingAs($this->admin(), 'admin');

        foreach (['/admin', '/admin/enquiries', '/admin/enquiries/'.$e->id, '/admin/pages', '/admin/media', '/admin/settings',
            '/admin/packages', '/admin/packages/create', '/admin/categories', '/admin/destinations', '/admin/faqs', '/admin/testimonials', '/admin/posts',
            '/admin/packages/'.Package::first()->id.'/edit', '/admin/pages/'.\App\Models\Page::where('slug', 'home')->value('id').'/edit',
            '/admin/pages/'.\App\Models\Page::where('slug', 'solo-tours')->value('id').'/edit', '/admin/pages/'.\App\Models\Page::where('slug', 'privacy-policy')->value('id').'/edit',
            '/admin/pages/create?template=style', '/admin/menus', '/admin/design', '/admin/quiz', '/admin/trust', '/admin/ghl', '/admin/sheets', '/admin/users', '/admin/users/create'] as $url) {
            $this->get($url)->assertOk();
        }
    }

    public function test_enquiry_status_notes_and_csv_export(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $e = Enquiry::create($this->enquiryData(['first_name' => '=HYPERLINK("http://evil")']));

        $this->patch('/admin/enquiries/'.$e->id, ['status' => 'quoted'])->assertRedirect();
        $this->assertSame('quoted', $e->fresh()->status);
        $this->assertNotNull($e->fresh()->actioned_at);

        $this->post('/admin/enquiries/'.$e->id.'/notes', ['body' => 'Called, sending quote'])->assertRedirect();
        $this->assertDatabaseHas('enquiry_notes', ['enquiry_id' => $e->id, 'body' => 'Called, sending quote']);

        $csv = $this->get('/admin/enquiries/export')->assertOk()->streamedContent();
        $this->assertStringContainsString("'=HYPERLINK", $csv, 'formula injection is neutralised');
        $this->assertStringNotContainsString(',=HYPERLINK', $csv);

        $this->delete('/admin/enquiries/'.$e->id)->assertRedirect(route('admin.enquiries.index'));
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_package_crud_duplicate_and_publish_toggle(): void
    {
        $this->seed([\Database\Seeders\TourCategorySeeder::class, \Database\Seeders\DestinationSeeder::class]);
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/packages', [
            'title' => 'Test Tour', 'slug' => 'test-tour', 'currency' => 'USD', 'rating' => 5, 'price' => 999,
            'is_published' => '1', 'highlights' => "Cliffs\nCastles",
        ])->assertRedirect();
        $p = Package::where('slug', 'test-tour')->sole();
        $this->assertSame(['Cliffs', 'Castles'], $p->highlights);
        $this->get('/package/test-tour/')->assertOk()->assertSee('Test Tour');

        $this->post('/admin/packages', ['title' => 'Dup', 'slug' => 'test-tour', 'currency' => 'USD', 'rating' => 5])
            ->assertSessionHasErrors('slug');

        $this->post('/admin/packages/'.$p->id.'/duplicate')->assertRedirect();
        $copy = Package::where('id', '!=', $p->id)->sole();
        $this->assertFalse($copy->is_published);

        $this->post('/admin/packages/'.$p->id.'/toggle', ['field' => 'is_published'])->assertRedirect();
        $this->assertFalse($p->fresh()->is_published);
        $this->get('/package/test-tour/')->assertNotFound();

        $this->post('/admin/packages/'.$p->id.'/toggle', ['field' => 'title'])->assertStatus(422);
    }

    public function test_html_fields_are_sanitised(): void
    {
        $this->seed(\Database\Seeders\TourCategorySeeder::class);
        $this->actingAs($this->admin(), 'admin');
        $this->post('/admin/packages', [
            'title' => 'XSS', 'slug' => 'xss', 'currency' => 'USD', 'rating' => 5,
            'description' => '<p onclick="steal()">Hi</p><script>alert(1)</script><a href="javascript:alert(1)">x</a>',
        ]);
        $d = Package::where('slug', 'xss')->value('description');
        $this->assertStringNotContainsString('<script', $d);
        $this->assertStringNotContainsString('onclick', $d);
        $this->assertStringNotContainsString('javascript:', $d);
    }

    public function test_media_upload_validation_and_webp_conversion(): void
    {
        $this->actingAs($this->admin(), 'admin');

        $this->post('/admin/media', ['file' => UploadedFile::fake()->create('evil.php', 10, 'application/x-php'), 'alt' => 'A file'])
            ->assertSessionHasErrors('file');
        $this->post('/admin/media', ['file' => UploadedFile::fake()->image('photo.jpg', 800, 600)])
            ->assertSessionHasErrors('alt');
        $this->post('/admin/media', ['file' => UploadedFile::fake()->image('huge.jpg')->size(20000), 'alt' => 'Too big'])
            ->assertSessionHasErrors('file');
        $this->assertDatabaseCount('media', 0);

        $this->post('/admin/media', ['file' => UploadedFile::fake()->image('cliffs.jpg', 2000, 1200), 'alt' => 'Cliffs of Moher'])
            ->assertSessionHasNoErrors();
        $m = Media::sole();
        try {
            $this->assertStringEndsWith('.webp', $m->path);
            $this->assertSame('Cliffs of Moher', $m->alt);
            $this->assertFileExists(public_path($m->path));
            $this->assertFileExists(public_path(preg_replace('/\.webp$/', '-960w.webp', $m->path)));
            $this->assertSame('image/webp', mime_content_type(public_path($m->path)));
        } finally {
            $this->delete('/admin/media/'.$m->id);
        }
        $this->assertFileDoesNotExist(public_path($m->path));
    }

    public function test_settings_update_and_secret_is_kept_when_blank(): void
    {
        $this->actingAs($this->admin(), 'admin');
        $this->put('/admin/settings', ['brand_name' => 'Dream Trips Ireland', 'legal_company_name' => 'Dream Trips Ireland Ltd'])->assertSessionHasNoErrors();
        $trust = ['phone' => '+1 866-217-6803', 'email' => 'info@example.com', 'address' => 'Mullingar', 'gtm_id' => 'GTM-ABC1234', 'recaptcha_secret_key' => 'new-secret'];
        $this->put('/admin/trust', $trust)->assertSessionHasNoErrors();
        $this->put('/admin/trust', array_merge($trust, ['recaptcha_secret_key' => '']))->assertSessionHasNoErrors();
        $this->assertSame('new-secret', setting('recaptcha_secret_key'));
        $this->assertSame('GTM-ABC1234', setting('gtm_id'));
        $this->put('/admin/trust', array_merge($trust, ['gtm_id' => '<script>']))->assertSessionHasErrors('gtm_id');
        $this->put('/admin/trust', array_merge($trust, ['meta_pixel_id' => 'abc']))->assertSessionHasErrors('meta_pixel_id');

        // the legal name flows into the consent text shown on forms
        $this->assertStringContainsString('Dream Trips Ireland Ltd', \App\Support\Consent::text());
    }

    protected function enquiryData(array $o = []): array
    {
        return array_merge([
            'form_key' => 'quote', 'form_name' => 'Get A Quote Modal', 'first_name' => 'Sam', 'last_name' => 'Lee',
            'email' => 'sam@example.com', 'phone_e164' => '+14155552671', 'consent_given' => true,
            'consent_text' => 'I agree…', 'consent_version' => '2026-12-01.1', 'consent_at' => now(), 'ghl_status' => 'skipped',
        ], $o);
    }
}
