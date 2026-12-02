<?php

namespace Tests\Feature;

use App\Mail\NewEnquiryNotification;
use App\Models\Enquiry;
use App\Support\Consent;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Tests\TestCase;

class EnquiryFormTest extends TestCase
{
    use RefreshDatabase;

    /** true | false | 'unreachable' — read lazily so each test can change it (the first matching Http::fake stub wins). */
    protected bool|string $recaptcha = true;

    protected function setUp(): void
    {
        parent::setUp();
        Mail::fake();
        RateLimiter::clear('enquiries');
        Http::fake(['www.google.com/recaptcha/*' => function () {
            if ($this->recaptcha === 'unreachable') {
                throw new \Illuminate\Http\Client\ConnectionException('timeout');
            }

            return Http::response(['success' => $this->recaptcha]);
        }]);
    }

    protected function fakeRecaptcha(bool|string $result): void
    {
        $this->recaptcha = $result;
    }

    protected function payload(array $overrides = []): array
    {
        return array_merge([
            'form_key' => 'quote',
            'first_name' => 'Mary',
            'last_name' => "O'Brien",
            'email' => 'Mary@Example.com',
            'phone_country' => 'US',
            'phone' => '(415) 555-2671',
            'travel_date' => now()->addMonths(3)->toDateString(),
            'group_size' => '2',
            'tour_type' => config('forms.options.tour_type')[0],
            'special_requests' => '<script>alert(1)</script>Window seat please',
            'consent' => '1',
            'website' => '',
            'g-recaptcha-response' => 'token-from-widget',
            'page_url' => 'http://localhost/self-drive/',
        ], $overrides);
    }

    public function test_valid_submission_is_stored_with_consent_evidence_and_redirects_to_thank_you(): void
    {
        $res = $this->withHeader('User-Agent', 'PHPUnit Browser')
            ->withCookie('dti_ft', json_encode(['utm_source' => 'google', 'utm_medium' => 'cpc', 'gclid' => 'abc123']))
            ->post('/enquiries', $this->payload());

        $res->assertRedirect(url('/thank-you/'));
        $res->assertSessionHas('enquiry_submitted');

        $e = Enquiry::sole();
        $this->assertSame('mary@example.com', $e->email);
        $this->assertSame('+14155552671', $e->phone_e164);
        $this->assertSame('Window seat please', $e->special_requests, 'HTML is stripped');
        $this->assertTrue($e->consent_given);
        $this->assertSame(Consent::text(), $e->consent_text);
        $this->assertSame(config('site.consent_version'), $e->consent_version);
        $this->assertNotNull($e->consent_at);
        $this->assertSame('127.0.0.1', $e->ip_address);
        $this->assertSame('PHPUnit Browser', $e->user_agent);
        $this->assertSame('http://localhost/self-drive/', $e->page_url);
        $this->assertSame('google', $e->first_touch['utm_source'] ?? null);
        $this->assertSame('abc123', $e->first_touch['gclid'] ?? null);
        $this->assertSame('new', $e->status);
        $this->assertSame('skipped', $e->ghl_status, 'GHL not configured → skipped, never blocks');
        Mail::assertSent(NewEnquiryNotification::class);
    }

    public function test_ajax_submission_returns_json_redirect(): void
    {
        $this->postJson('/enquiries', $this->payload())
            ->assertOk()
            ->assertJson(['ok' => true, 'redirect' => url('/thank-you/')]);
    }

    public function test_consent_is_required(): void
    {
        $this->postJson('/enquiries', $this->payload(['consent' => null]))
            ->assertStatus(422)->assertJsonValidationErrors('consent');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_failed_recaptcha_is_rejected(): void
    {
        $this->fakeRecaptcha(false);
        $this->postJson('/enquiries', $this->payload())
            ->assertStatus(422)->assertJsonValidationErrors('recaptcha');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_missing_recaptcha_token_is_rejected(): void
    {
        $this->postJson('/enquiries', $this->payload(['g-recaptcha-response' => '']))
            ->assertStatus(422)->assertJsonValidationErrors('recaptcha');
    }

    public function test_recaptcha_fails_closed_when_google_is_unreachable(): void
    {
        $this->fakeRecaptcha('unreachable');
        $this->postJson('/enquiries', $this->payload())
            ->assertStatus(422)->assertJsonValidationErrors('recaptcha');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_recaptcha_fails_closed_without_secret_key(): void
    {
        config(['site.defaults.recaptcha_secret_key' => '']);
        $this->postJson('/enquiries', $this->payload())
            ->assertStatus(422)->assertJsonValidationErrors('recaptcha');
    }

    public function test_google_test_keys_are_rejected_in_production(): void
    {
        config(['site.defaults.recaptcha_secret_key' => \App\Services\Recaptcha::TEST_SECRET]);
        $this->app['env'] = 'production';
        $this->withoutMiddleware(\Illuminate\Foundation\Http\Middleware\ValidateCsrfToken::class)
            ->postJson('/enquiries', $this->payload())
            ->assertStatus(422)->assertJsonValidationErrors('recaptcha');
    }

    public function test_honeypot_blocks_bots(): void
    {
        $this->postJson('/enquiries', $this->payload(['website' => 'http://spam.example']))
            ->assertStatus(422)->assertJsonValidationErrors('website');
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_invalid_phone_is_rejected(): void
    {
        $this->postJson('/enquiries', $this->payload(['phone' => '123']))
            ->assertStatus(422)->assertJsonValidationErrors('phone');
    }

    public function test_required_fields_and_unknown_options_are_validated(): void
    {
        $this->postJson('/enquiries', $this->payload(['first_name' => '', 'email' => 'not-an-email', 'tour_type' => 'Hot air balloon', 'form_key' => 'nope']))
            ->assertStatus(422)->assertJsonValidationErrors(['first_name', 'email', 'tour_type', 'form_key']);
    }

    public function test_csrf_token_is_enforced(): void
    {
        $this->app['env'] = 'local'; // CSRF middleware is bypassed only while running unit tests
        $this->post('/enquiries', $this->payload())->assertStatus(419);
        $this->assertDatabaseCount('enquiries', 0);
    }

    public function test_submissions_are_rate_limited_per_ip(): void
    {
        for ($i = 0; $i < 5; $i++) {
            $this->postJson('/enquiries', $this->payload(['email' => "p{$i}@example.com"]))->assertOk();
        }
        $this->postJson('/enquiries', $this->payload(['email' => 'p6@example.com']))->assertStatus(429);
    }

    public function test_gohighlevel_sync_is_attempted_and_failure_never_blocks_the_visitor(): void
    {
        config(['site.ghl.token' => 'test-token', 'site.ghl.location_id' => 'loc123']);
        Http::fake([
            'services.leadconnectorhq.com/*' => Http::response(['message' => 'Server error'], 500),
        ]);

        $this->postJson('/enquiries', $this->payload())->assertOk();

        $e = Enquiry::sole();
        $this->assertSame('failed', $e->ghl_status);
        $this->assertSame(1, $e->ghl_attempts);
        $this->assertNotEmpty($e->ghl_error);
    }

    public function test_gohighlevel_upsert_by_email_with_attribution(): void
    {
        config(['site.ghl.token' => 'test-token', 'site.ghl.location_id' => 'loc123']);
        Http::fake([
            'services.leadconnectorhq.com/contacts/upsert' => Http::response(['contact' => ['id' => 'c_789']]),
            'services.leadconnectorhq.com/*' => Http::response(['ok' => true]),
        ]);

        $this->postJson('/enquiries', $this->payload())->assertOk();

        $e = Enquiry::sole();
        $this->assertSame('synced', $e->ghl_status);
        $this->assertSame('c_789', $e->ghl_contact_id);
        Http::assertSent(fn ($req) => str_ends_with($req->url(), '/contacts/upsert')
            && $req['email'] === 'mary@example.com'
            && $req['locationId'] === 'loc123'
            && $req['phone'] === '+14155552671'
            && $req->hasHeader('Authorization', 'Bearer test-token'));
    }

    public function test_thank_you_page_fires_conversion_event_once_and_is_noindex(): void
    {
        $this->seed(\Database\Seeders\PageSeeder::class);
        $this->post('/enquiries', $this->payload());

        $first = $this->get('/thank-you/');
        $first->assertOk()->assertSee('noindex', false)->assertSee('generate_lead', false);

        $this->get('/thank-you/')->assertOk()->assertDontSee('generate_lead', false);
    }

    public function test_popup_fields_and_the_clicked_button_are_stored_and_sent_to_the_crm_as_a_tag(): void
    {
        config(['site.ghl.token' => 'test-token', 'site.ghl.location_id' => 'loc123']);
        Http::fake([
            'services.leadconnectorhq.com/contacts/upsert' => Http::response(['contact' => ['id' => 'c_1']]),
            'services.leadconnectorhq.com/*' => Http::response(['ok' => true]),
        ]);

        $this->postJson('/enquiries', $this->payload([
            'nights' => '7', 'group_size' => '4', 'budget' => config('forms.options.budget')[1],
            'cta_button' => 'Get A Quote', 'cta_location' => 'Package card',
        ]))->assertOk();

        $e = Enquiry::sole();
        $this->assertSame('7', $e->nights);
        $this->assertSame(config('forms.options.budget')[1], $e->budget);
        $this->assertSame('Get A Quote', $e->cta_button);
        $this->assertSame('Package card', $e->cta_location);
        $this->assertSame('button: package card - get a quote', $e->ctaTag());

        Http::assertSent(fn ($req) => str_ends_with($req->url(), '/contacts/upsert')
            && in_array('button: package card - get a quote', $req['tags'], true)
            && in_array('website enquiry', $req['tags'], true));
    }

    public function test_enquiry_without_a_button_gets_no_button_tag_and_a_bad_budget_is_rejected(): void
    {
        $this->postJson('/enquiries', $this->payload())->assertOk();
        $this->assertNull(Enquiry::sole()->ctaTag());

        $this->postJson('/enquiries', $this->payload(['email' => 'b@example.com', 'budget' => '1 million']))
            ->assertStatus(422)->assertJsonValidationErrors(['budget']);
    }
}
