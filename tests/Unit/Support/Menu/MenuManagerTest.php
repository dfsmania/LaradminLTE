<?php

namespace DFSmania\LaradminLte\Tests\Unit\Support\Menu;

use DFSmania\LaradminLte\Support\Menu\Enums\MenuItemType;
use DFSmania\LaradminLte\Support\Menu\MenuManager;
use DFSmania\LaradminLte\Tests\TestCase;

class MenuManagerTest extends TestCase
{
    public function test_manager_classifies_navbar_and_sidebar_items(): void
    {
        $manager = new MenuManager([
            'navbar' => [
                [
                    'type' => MenuItemType::LINK,
                    'label' => 'Left',
                    'url' => '/left',
                ],
                [
                    'type' => MenuItemType::LINK,
                    'label' => 'Right',
                    'url' => '/right',
                    'position' => 'right',
                ],
                ['type' => 'invalid'],
            ],
            'sidebar' => [
                ['type' => MenuItemType::HEADER, 'label' => 'Sidebar'],
                ['type' => 'invalid'],
            ],
        ]);

        $this->assertCount(1, $manager->getLeftNavbarItems());
        $this->assertCount(1, $manager->getRightNavbarItems());
        $this->assertCount(1, $manager->getSidebarItems());

        $this->assertCount(3, array_merge(
            $manager->getLeftNavbarItems(),
            $manager->getRightNavbarItems(),
            $manager->getSidebarItems()
        ));

        $this->assertCount(1, $manager->getAllItems()['navbar-left']);
        $this->assertCount(1, $manager->getAllItems()['navbar-right']);
        $this->assertCount(1, $manager->getAllItems()['sidebar']);
    }

    public function test_color_mode_detection_uses_only_valid_items(): void
    {
        $toggler = [
            'type' => MenuItemType::COLOR_MODE_TOGGLER,
            'icon_light' => 'sun',
            'icon_dark' => 'moon',
            'icon_auto' => 'auto',
        ];

        // Test valid toggler in navbar.

        $this->assertTrue(
            (new MenuManager(['navbar' => [$toggler]]))->hasColorModeToggler()
        );

        $this->assertTrue(
            (new MenuManager(
                ['navbar' => [$toggler + ['position' => 'right']]]
            ))->hasColorModeToggler()
        );

        // Test invalid toggler in sidebar and disallowed toggler in navbar.

        $this->assertFalse(
            (new MenuManager(['sidebar' => [$toggler]]))->hasColorModeToggler()
        );

        $this->assertFalse(
            (new MenuManager(
                ['navbar' => [$toggler + ['is_allowed' => fn () => false]]]
            ))->hasColorModeToggler()
        );

        // Test invalid toggler due to missing required icon.

        unset($toggler['icon_dark']);

        $this->assertFalse(
            (new MenuManager(['navbar' => [$toggler]]))->hasColorModeToggler()
        );
    }
}
