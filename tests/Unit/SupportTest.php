<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\HtmlSanitizer;
use PHPUnit\Framework\TestCase;

/** Utilitaires de sécurité sans dépendance au framework. */
class SupportTest extends TestCase
{
    public function test_sanitizer_removes_scripts_and_event_handlers_but_keeps_formatting(): void
    {
        $dirty = '<p onclick="alert(1)">Bonjour <strong>monde</strong></p><script>alert(1)</script><a href="javascript:alert(1)">x</a>';
        $clean = HtmlSanitizer::clean($dirty);

        $this->assertStringContainsString('<strong>monde</strong>', $clean);
        $this->assertStringNotContainsString('<script', $clean);
        $this->assertStringNotContainsString('onclick', $clean);
        $this->assertStringNotContainsString('javascript:', $clean);
    }
}
