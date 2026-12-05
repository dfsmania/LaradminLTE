<?php

namespace DFSmania\LaradminLte\Tests\Unit\View\Layout\Scripts;

use DFSmania\LaradminLte\Tests\TestCase;
use Illuminate\Support\Facades\Blade;

class ColorModeInitTest extends TestCase
{
    public function test_it_renders_the_initialization_script(): void
    {
        $html = Blade::render('<x-ladmin-color-mode-init/>');

        $this->assertStringContainsString(
            "localStorage.getItem('lte-theme')",
            $html
        );

        $this->assertStringContainsString(
            "root.setAttribute('data-bs-theme', resolved)",
            $html
        );

        $this->assertStringContainsString(
            "root.setAttribute('data-lte-theme-resolved', '')",
            $html
        );
    }
}
