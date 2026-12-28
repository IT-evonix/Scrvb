<?php

namespace Tests\Feature;

use Tests\TestCase;

class NewsEventsPageTest extends TestCase
{
    public function test_news_and_events_listing_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('news-events'));

        $response->assertOk();
        $response->assertSee('News & Events');
        $response->assertSee('Antimicrobial drug resistance');
        $response->assertSee('Viral infectious diseases');
        $response->assertSee('Host-pathogen interactions');
        $response->assertSee('news-card__badge--news', false);
        $response->assertSee('news-card__badge--event', false);

        $content = $response->getContent();

        $this->assertSame(12, substr_count($content, 'class="news-card"'));
        $this->assertSame(4, substr_count($content, '<h3 class="news-card__title">Antimicrobial drug resistance</h3>'));
        $this->assertSame(4, substr_count($content, '<h3 class="news-card__title">Viral infectious diseases</h3>'));
        $this->assertSame(4, substr_count($content, '<h3 class="news-card__title">Host-pathogen interactions</h3>'));
        $this->assertSame(8, substr_count($content, '>News</span>'));
        $this->assertSame(4, substr_count($content, '>Event</span>'));

        $response->assertSee(route('news-events.show', 'antimicrobial-drug-resistance'), false);
        $response->assertSee(route('news-events.show', 'viral-infectious-diseases'), false);
        $response->assertSee(route('news-events.show', 'host-pathogen-interactions'), false);
    }

    public function test_news_and_events_listing_page_is_not_linked_from_home_page(): void
    {
        $this->get(route('home'))
            ->assertOk()
            ->assertDontSee(route('news-events'), false);
    }
}
