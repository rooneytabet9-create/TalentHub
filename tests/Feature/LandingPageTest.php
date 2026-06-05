<?php

namespace Tests\Feature;

use Tests\TestCase;

class LandingPageTest extends TestCase
{
    /**
     * Test that the landing page is accessible and contains the correct content/modifications.
     */
    public function test_landing_page_displays_correct_content(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);

        // Header links validation
        $response->assertSee('TalentHub');
        $response->assertSee('RMS');
        $response->assertSee('Features');
        $response->assertSee('Benefits');
        $response->assertDontSee('Careers');

        // Hero validation
        $response->assertSee('Transform Your Recruitment Process');

        // Feature cards validation
        $response->assertDontSee('Candidate Management', false);
        $response->assertSee('Analytics & Reports', false);
        $response->assertSee('Secure & Compliant', false);
        $response->assertSee('Job Posting', false);
        $response->assertSee('Interview Scheduling', false);
        $response->assertSee('Team Collaboration', false);

        // Stats card validation
        $response->assertSee('Why Choose TalentHub?');
        $response->assertSee('50%');
        $response->assertSee('Faster Hiring');
        $response->assertSee('90%');
        $response->assertSee('Time Saved');
        $response->assertSee('500+');
        $response->assertSee('Happy Clients');

        // CTA card validation
        $response->assertSee('Ready to Transform Your Hiring?');
        $response->assertSee('Join thousands of companies using TalentHub');
        $response->assertDontSee('Get Started Free');
    }
}
