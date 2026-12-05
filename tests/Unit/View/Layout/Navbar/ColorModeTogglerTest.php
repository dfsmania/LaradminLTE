<?php

namespace DFSmania\LaradminLte\Tests\Unit\View\Layout\Navbar;

use DFSmania\LaradminLte\Support\Menu\Enums\MenuItemType;
use DFSmania\LaradminLte\Support\Menu\Enums\MenuPlacement;
use DFSmania\LaradminLte\Support\Menu\MenuItemFactory;
use DFSmania\LaradminLte\Tests\TestCase;

class ColorModeTogglerTest extends TestCase
{
    public function test_it_renders_config_accessible_mode_controls(): void
    {
        // Create a color mode toggler menu item from the configuration.

        $item = MenuItemFactory::createFromConfig(
            [
                'type' => MenuItemType::COLOR_MODE_TOGGLER,
                'icon_light' => 'sun-icon',
                'icon_dark' => 'moon-icon',
                'icon_auto' => 'auto-icon',
                'color' => 'info',
                'id' => 'theme-control',
            ],
            MenuPlacement::NAVBAR
        );

        $this->assertNotNull($item);

        // Render the menu item to HTML and verify its contents.

        $html = $item->renderToHtml()->toHtml();

        $this->assertStringContainsString('link-info', $html);
        $this->assertStringContainsString('id="theme-control"', $html);
        $this->assertStringContainsString(
            'aria-label="Toggle color mode"',
            $html
        );

        // Verify that each icon and its corresponding data attributes are
        // present in the HTML.

        $icons = [
            'light' => 'sun-icon',
            'dark' => 'moon-icon',
            'auto' => 'auto-icon',
        ];

        foreach ($icons as $mode => $icon) {
            $this->assertStringContainsString(
                "data-bs-theme-value=\"$mode\"",
                $html
            );

            $this->assertStringContainsString(
                "data-lte-theme-icon=\"$mode\"",
                $html
            );

            $this->assertStringContainsString($icon, $html);
        }

        $this->assertSame(3, substr_count($html, 'aria-pressed="false"'));
    }
}
