<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsEventDetailTest extends TestCase
{
    public function test_detail_page_renders_for_each_listing_item(): void
    {
        foreach ([
            'antimicrobial-drug-resistance',
            'viral-infectious-diseases',
            'host-pathogen-interactions',
        ] as $slug) {
            $response = $this->get(route('news-events.show', $slug));

            $response->assertOk();
            $response->assertSee('Event Details');
            $response->assertSee('Event Date');
            $response->assertSee('Event Time');
            $response->assertSee('Event Location');
            $response->assertSee('Recent Events & News');
            $response->assertSee('Follow Us On');
            $response->assertSee('Key Highlights');
        }
    }

    public function test_detail_page_shows_selected_item_content_and_sidebar(): void
    {
        $response = $this->get(route('news-events.show', 'viral-infectious-diseases'));

        $response->assertOk();
        $response->assertSee('Viral infectious diseases');
        $response->assertSee('05 December 2026');
        $response->assertSee('09:30 AM - 04:00 PM');
        $response->assertSee('Auditorium, Symbiosis Medical College for Women (SMCW), Lavale, Pune');
        $response->assertSee('Expert talks on emerging viral threats');
        $response->assertSee('Vaccine Innovation Summit 2026');
        $response->assertSee('news-detail__sidebar', false);

        $content = $response->getContent();

        $this->assertSame(4, substr_count($content, 'class="news-detail__recent-item"'));
        $this->assertSame(5, substr_count($content, 'class="news-detail__social-link"'));
    }

    public function test_featured_event_detail_page_renders(): void
    {
        $response = $this->get(route('news-events.show', 'vaccine-innovation-summit-2026'));

        $response->assertOk();
        $response->assertSee('Vaccine Innovation Summit 2026');
        $response->assertSee('22 January 2027');
        $response->assertSee('Convention Centre, Symbiosis International (Deemed) University, Lavale, Pune');
        $response->assertSee('Keynotes from leading vaccine scientists and industry experts');
    }

    public function test_unknown_news_or_event_slug_returns_not_found(): void
    {
        $this->get(route('news-events.show', 'unknown-slug'))->assertNotFound();
    }
}
