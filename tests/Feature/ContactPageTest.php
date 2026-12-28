<?php

namespace Tests\Feature;

use Tests\TestCase;

class ContactPageTest extends TestCase
{
    public function test_contact_page_returns_a_successful_response(): void
    {
        $response = $this->get(route('contact'));

        $response->assertOk();
        $response->assertSee('Contact Us');
        $response->assertSee('Email Us');
        $response->assertSee('officeassistant@scrvb.siu.edu.in');
        $response->assertSee('Call Us');
        $response->assertSee('Our Address');
        $response->assertDontSee('Get In Touch');
        $response->assertDontSee('Send Message');
        $response->assertDontSee('id="contact-form"', false);
        $response->assertSee('images/contact-banner-art.png');
        $response->assertDontSee('images/contact-form-photo.jpg');
        $response->assertSee('class="contact-map__frame"', false);
        $response->assertSee('https://www.google.com/maps/embed?pb=', false);
        $response->assertSee('class="footer-map"', false);
    }

    public function test_contact_form_submission_redirects_with_status_message(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.submit'), [
            'name' => 'Dr. Asha Kulkarni',
            'email' => 'asha@example.com',
            'phone' => '+91 98765 43210',
            'message' => 'I would like to discuss a research collaboration.',
        ]);

        $response->assertRedirect(route('contact').'#contact-form');
        $response->assertSessionHas('status', 'Thank you for reaching out. Our team will get back to you shortly.');
    }

    public function test_contact_form_requires_valid_input(): void
    {
        $response = $this->from(route('contact'))->post(route('contact.submit'), [
            'name' => '',
            'email' => 'not-an-email',
            'phone' => '',
            'message' => '',
        ]);

        $response->assertSessionHasErrors(['name', 'email', 'phone', 'message']);
        $response->assertRedirect(route('contact'));
    }
}
