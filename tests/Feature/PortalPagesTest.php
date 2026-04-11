<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_portal_pages_are_accessible(): void
    {
        foreach (['/', '/services', '/subscriptions', '/appointments', '/about', '/contact', '/faq'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
