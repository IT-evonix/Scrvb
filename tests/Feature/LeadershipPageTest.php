<?php

namespace Tests\Feature;

use Tests\TestCase;

class LeadershipPageTest extends TestCase
{
    public function test_director_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('director'));

        $response->assertOk();
        $response->assertSee('Dr. Meera Ranade');
        $response->assertSee('Director, Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)');
        $response->assertSee('Message from the Director');
        $response->assertSee('images/leadership/director.jpg');
        $response->assertSee('images/contact-banner-art.png');
        $response->assertDontSee('Leadership at SCRVB');
        $response->assertDontSee('From the Desk of the');
        $response->assertDontSee('Areas of Focus');
        $response->assertDontSee('Professional Journey');
        $response->assertDontSee('Key Achievements');
        $response->assertDontSee('director@scrvb.siu.edu.in');
        $response->assertDontSee('Education &amp; Recognition', false);
        $response->assertDontSee('focus-vaccine.svg');
    }

    public function test_deputy_director_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('deputy-director'));

        $response->assertOk();
        $response->assertSee('Dr. Nilesh Sathe');
        $response->assertSee('Deputy Director, Symbiosis Centre for Research in Vaccines and Biologicals (SCRVB)');
        $response->assertSee('Message from the Deputy Director');
        $response->assertSee('images/leadership/deputy-director.jpg');
        $response->assertSee('images/contact-banner-art.png');
        $response->assertDontSee('Leadership at SCRVB');
        $response->assertDontSee('From the Desk of the');
        $response->assertDontSee('Areas of Focus');
        $response->assertDontSee('Professional Journey');
        $response->assertDontSee('Key Achievements');
        $response->assertDontSee('deputy.director@scrvb.siu.edu.in');
        $response->assertDontSee('Education &amp; Certifications', false);
        $response->assertDontSee('card-requirements.svg');
    }

    public function test_leadership_pages_reference_existing_images(): void
    {
        foreach (['director', 'deputy-director'] as $routeName) {
            $response = $this->get(route($routeName));

            $response->assertOk();

            preg_match_all('/images\/[A-Za-z0-9._\/-]+\.(?:png|jpg|jpeg|webp|svg)/', $response->getContent(), $matches);

            $this->assertNotEmpty($matches[0]);

            foreach (array_unique($matches[0]) as $imagePath) {
                $this->assertFileExists(public_path($imagePath));
            }
        }
    }

    public function test_leadership_pages_are_not_linked_from_public_navigation(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertDontSee(route('director'), false);
        $response->assertDontSee(route('deputy-director'), false);
    }
}
