<?php

namespace Tests\Feature;

use App\Models\Faq;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class FaqTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_v1_faqs_endpoint_returns_faqs(): void
    {
        Faq::create([
            'question' => 'How do I contact support?',
            'answer' => 'You can email support@zilaseba.com or call 01700-000000.',
            'category' => 'general',
        ]);

        $response = $this->getJson('/api/v1/faqs');

        $response->assertStatus(200)
            ->assertJsonFragment([
                'question' => 'How do I contact support?',
                'answer' => 'You can email support@zilaseba.com or call 01700-000000.',
            ]);
    }

    public function test_faq_page_renders_dynamic_faqs(): void
    {
        \App\Models\Page::create([
            'title' => 'FAQ',
            'slug' => 'faq',
            'status' => 'published',
            'content' => 'Static description of FAQs.',
        ]);

        Faq::create([
            'question' => 'Is registration free?',
            'answer' => 'Yes, registration is completely free.',
            'category' => 'general',
        ]);

        $response = $this->get('/p/faq');

        $response->assertStatus(200);
        $response->assertSee('Is registration free?');
    }
}
