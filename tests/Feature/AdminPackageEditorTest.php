<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\AdminUser;
use Illuminate\Support\Facades\Hash;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPackageEditorTest extends TestCase
{
    use RefreshDatabase;

    public function test_editor_saves_new_fields_overnights_and_itinerary_days(): void
    {
        $this->seed();
        $admin = AdminUser::create(["name" => "Ed", "email" => "ed@test.local", "password" => Hash::make("a-long-password-1"), "role" => "editor", "is_active" => true]);
        $p = Package::first();
        $this->actingAs($admin, 'admin')->get(route('admin.resource.edit', ['packages', $p->id]))->assertOk()->assertSee('Itinerary days')->assertSee('Badge on the package card');

        $payload = $p->only(['title', 'slug', 'currency', 'rating']) + [
            'badge' => 'Heritage', 'people_booked' => '12 booked', 'scarcity' => 'Only 3 left', 'reviews_text' => '5.0 on Google', 'review_link' => 'https://example.com/r',
            'overnights' => [['place' => 'Dublin', 'nights' => '2'], ['place' => '', 'nights' => '1']],
            'itineraryDays' => [
                ['title' => 'Arrive', 'content_title' => 'Welcome', 'description' => '<p>Hi</p><script>x()</script>', 'image_one' => 'images/a.webp', 'is_show_first' => 1],
                ['title' => 'Cliffs', 'description' => 'Plain text'],
            ],
            'is_published' => 1,
        ];
        $this->actingAs($admin, 'admin')->put(route('admin.resource.update', ['packages', $p->id]), $payload)->assertSessionHasNoErrors();

        $p->refresh();
        $this->assertSame('Heritage', $p->badge);
        $this->assertSame([['place' => 'Dublin', 'nights' => '2']], $p->overnights);
        $days = $p->itineraryDays;
        $this->assertCount(2, $days);
        $this->assertSame([1, 2], $days->pluck('day_number')->all());
        $this->assertSame('Welcome', $days[0]->content_title);
        $this->assertStringNotContainsString('script', $days[0]->description);
        $this->get($p->url())->assertOk()->assertSee('Only 3 left')->assertSee('Welcome');
    }
}
