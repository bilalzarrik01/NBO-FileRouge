<?php

namespace Tests\Feature;

use Tests\TestCase;

class PortalPagesTest extends TestCase
{
    public function test_portal_pages_are_accessible(): void
    {
        foreach (['/', '/services', '/subscriptions', '/appointments', '/about', '/contact', '/faq'] as $path) {
            $this->get($path)->assertOk();
        }
    }
}
