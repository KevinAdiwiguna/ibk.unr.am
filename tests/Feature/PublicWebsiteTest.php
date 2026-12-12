<?php

namespace Tests\Feature;

use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicWebsiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_every_reference_page_renders(): void
    {
        $pages = [
            '/' => 'Connecting',
            '/about' => 'A scholar at the intersection',
            '/research' => 'Intelligent systems for',
            '/publications' => 'A record of',
            '/teaching' => 'Teaching & Student',
            '/community' => 'Technology for Community',
            '/international' => 'International Academic',
            '/gallery' => 'Moments from research',
            '/contact' => "Let's",
        ];

        foreach ($pages as $url => $text) {
            $this->get($url)
                ->assertOk()
                ->assertSeeText($text);
        }
    }

    public function test_reference_content_is_present_on_public_pages(): void
    {
        $this->get('/publications')
            ->assertSee('Incremental CNN-k-NN Hybrid Facial Recognition')
            ->assertSee('Jurnal Teknik Informatika (JUTIF)');

        $this->get('/research')
            ->assertSee('AI-Based Smart Parking System')
            ->assertSee('Intellectual property');

        $this->get('/teaching')
            ->assertSee('Algorithms and Data Structures')
            ->assertSee('Fuzzy Logic');

        $this->get('/gallery')
            ->assertSee('Profile photograph');
    }

    public function test_contact_page_has_no_form(): void
    {
        $this->get('/contact')
            ->assertOk()
            ->assertSee('This website does not use a contact form.')
            ->assertDontSee('<form', false);
    }

    public function test_unknown_and_unpublished_pages_return_not_found(): void
    {
        $this->get('/does-not-exist')->assertNotFound();

        $page = Page::where('template', 'about')->firstOrFail();
        $page->update(['is_published' => false]);

        $this->get('/about')->assertNotFound();
    }

    public function test_custom_page_route_works(): void
    {
        $page = Page::create([
            'slug' => 'privacy',
            'title' => 'Privacy',
            'template' => 'standard',
            'heading' => 'Privacy policy',
            'is_published' => true,
            'robots' => 'index, follow',
            'sort' => 99,
        ]);

        $page->sections()->create([
            'key' => 'content',
            'heading' => 'Privacy policy',
            'body' => 'This is the privacy policy.',
            'is_visible' => true,
            'sort' => 0,
        ]);

        $this->get('/p/privacy')
            ->assertOk()
            ->assertSee('Privacy policy');
    }
}
