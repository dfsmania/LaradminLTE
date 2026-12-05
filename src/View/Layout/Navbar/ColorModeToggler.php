<?php

namespace DFSmania\LaradminLte\View\Layout\Navbar;

use Illuminate\View\Component;
use Illuminate\View\View;

class ColorModeToggler extends Component
{
    /**
     * Icon displayed for the light color mode.
     *
     * @var string
     */
    public string $iconLight;

    /**
     * Icon displayed for the dark color mode.
     *
     * @var string
     */
    public string $iconDark;

    /**
     * Icon displayed for the auto color mode.
     *
     * @var string
     */
    public string $iconAuto;

    /**
     * The set of CSS classes for the color mode toggler, as a space-separated
     * string.
     *
     * @var string
     */
    public string $linkClasses;

    /**
     * Create a new component instance.
     *
     * @param  string  $iconLight  The icon for the light color mode
     * @param  string  $iconDark  The icon for the dark color mode
     * @param  string  $iconAuto  The icon for the auto color mode
     * @param  ?string  $color  The Bootstrap color of the toggler
     * @return void
     */
    public function __construct(
        string $iconLight,
        string $iconDark,
        string $iconAuto,
        ?string $color = null
    ) {
        $this->iconLight = $iconLight;
        $this->iconDark = $iconDark;
        $this->iconAuto = $iconAuto;
        $this->linkClasses = $this->getLinkClasses($color);
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|string
     */
    public function render(): View|string
    {
        return view('ladmin::layout.navbar.color-mode-toggler');
    }

    /**
     * Gets the set of CSS classes for the color mode toggler link.
     *
     * @param  ?string  $color  The Bootstrap color for the toggler link
     * @return string
     */
    protected function getLinkClasses(?string $color): string
    {
        $classes = ['nav-link', 'd-flex', 'align-items-center'];

        if (! empty($color)) {
            $classes[] = "link-{$color}";
        }

        return implode(' ', $classes);
    }
}
