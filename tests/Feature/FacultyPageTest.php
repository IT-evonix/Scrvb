<?php

namespace Tests\Feature;

use Tests\TestCase;

class FacultyPageTest extends TestCase
{
    public function test_faculty_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('faculty'));

        $response->assertOk();
        $response->assertSee('Faculty');
        $response->assertDontSee('Our Team');
        $response->assertDontSee('Meet Our Faculty');
        $response->assertSee('Dr. Ananya Deshmukh');
        $response->assertSee('Dr. Rajesh Kulkarni');
        $response->assertSee('Dr. Priya Nair');
        $response->assertSee('Dr. Vikram Patil');
        $response->assertSee('Dr. Sneha Iyer');
        $response->assertSee('Dr. Arjun Mehta');
        $response->assertSee('Dr. Kavita Joshi');
        $response->assertSee('Dr. Siddharth Rao');
        $response->assertSee('images/faculty/girl-1.webp');
        $response->assertDontSee('faculty-card__corner');

        $content = $response->getContent();

        $this->assertSame(8, substr_count($content, 'class="faculty-card"'));
        $this->assertSame(8, substr_count($content, 'class="faculty-card__link btn-scrvb" href="#"'));
    }

    public function test_faculty_cards_reference_existing_images_and_placeholder_profile_links(): void
    {
        $response = $this->get(route('faculty'));

        $response->assertOk();

        preg_match_all('/images\/faculty\/[A-Za-z0-9._-]+/', $response->getContent(), $matches);

        $this->assertNotEmpty($matches[0]);

        foreach (array_unique($matches[0]) as $imagePath) {
            $this->assertFileExists(public_path($imagePath));
        }

        $this->assertSame(8, substr_count($response->getContent(), 'class="faculty-card__link btn-scrvb" href="#"'));
    }
}
