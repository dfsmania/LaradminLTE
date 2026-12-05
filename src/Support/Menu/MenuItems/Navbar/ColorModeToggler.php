<?php

namespace DFSmania\LaradminLte\Support\Menu\MenuItems\Navbar;

use DFSmania\LaradminLte\Support\Menu\MenuItems\Abstracts\LeafMenuItem;
use DFSmania\LaradminLte\View\Layout;
use Illuminate\View\Component;

class ColorModeToggler extends LeafMenuItem
{
    /**
     * Defines the validation rules for the menu item configuration. These
     * rules are used with the Laravel Validator to ensure the configuration
     * adheres to the expected schema.
     *
     * @var array<string, string|array<array-key, mixed>>
     */
    protected static array $cfgValidationRules = [
        'color' => 'sometimes|string',
        'icon_auto' => 'required|string',
        'icon_dark' => 'required|string',
        'icon_light' => 'required|string',
        'is_allowed' => 'sometimes',
        'position' => 'sometimes|in:left,right',
        'type' => 'required',
    ];

    /**
     * Creates a new instance of the blade component for the menu item.
     *
     * This method is responsible for creating the appropriate blade component
     * based on the provided configuration. It should return an instance of the
     * component that will be used to render the menu item.
     *
     * @param  array<array-key, mixed>  $config  The menu item configuration
     * @param  bool  $isActive  Whether the component should be marked as active
     * @return Component
     */
    protected static function makeBladeComponent(
        array $config,
        bool $isActive = false
    ): Component {
        return new Layout\Navbar\ColorModeToggler(
            iconLight: $config['icon_light'],
            iconDark: $config['icon_dark'],
            iconAuto: $config['icon_auto'],
            color: $config['color'] ?? null,
        );
    }
}
