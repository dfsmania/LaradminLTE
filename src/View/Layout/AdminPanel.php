<?php

namespace DFSmania\LaradminLte\View\Layout;

use Illuminate\View\Component;
use Illuminate\View\View;

class AdminPanel extends Component
{
    /**
     * The set of valid Bootstrap themes that can be applied to the entire
     * layout.
     *
     * @var string[]
     */
    protected array $validBootstrapThemes = [
        'light',
        'dark',
    ];

    /**
     * The set of valid Bootstrap screen breakpoints.
     *
     * @var string[]
     */
    protected array $validScreenBreakpoints = ['sm', 'md', 'lg', 'xl', 'xxl'];

    /**
     * The set of valid AdminLTE colors palettes.
     *
     * @var array<string, string>
     */
    protected array $validColorsPalette = [
        'default' => 'adminlte-colors.min.css',
        'v3' => 'adminlte-colors-v3.min.css',
    ];

    /**
     * The 'dir' attribute for the main HTML tag. This is used to switch between
     * LTR (left-to-right) and RTL (right-to-left) layouts.
     */
    public string $htmlDir;

    /**
     * The 'lang' attribute for the main HTML tag. This is used to specify the
     * language of the document.
     */
    public string $htmlLang;

    /**
     * The Bootstrap theme that will be applied to the entire layout.
     *
     * @var string
     */
    public string $bootstrapTheme;

    /**
     * The color mode for the layout (e.g., 'on' or 'off'). When set to 'off',
     * the layout will not use the AdminLTE Color Mode module to switch between
     * light and dark modes.
     *
     * @var string
     */
    public string $lteColorMode;

    /**
     * The title that will be displayed on the browser's window.
     *
     * @var string
     */
    public string $title;

    /**
     * The URL path to the AdminLTE stylesheet file. Different stylesheet files
     * are used to switch between LTR (left-to-right) and RTL (right-to-left)
     * layouts.
     *
     * @var string
     */
    public string $adminlteCssFile;

    /**
     * The URL path to the AdminLTE colors stylesheet file. This file is used
     * to apply the extended color palette provided by AdminLTE.
     *
     * @var ?string
     */
    public ?string $adminlteColorsCssFile;

    /**
     * The set of CSS classes for the body tag, as a space-separated string.
     * This is used to apply different layout styles.
     *
     * @var string
     */
    public string $bodyClasses;

    /**
     * Create a new component instance.
     *
     * @param  ?string  $title  The title for the browser's window.
     * @return void
     */
    public function __construct(?string $title = null)
    {
        $this->htmlDir = $this->getHtmlDir();
        $this->htmlLang = $this->getHtmlLang();
        $this->bootstrapTheme = $this->getBootstrapTheme();
        $this->lteColorMode = $this->getLteColorMode();
        $this->title = $this->getBrowserTitle($title);

        // Setup the AdminLTE stylesheet file path (LTR or RTL).

        $this->adminlteCssFile = $this->getAdminlteCssFile();

        // Setup the AdminLTE colors stylesheet file path.

        $this->adminlteColorsCssFile = $this->getAdminlteColorsCssFile();

        // Setup the body classes.

        $this->bodyClasses = $this->getBodyClasses();
    }

    /**
     * Get the view / contents that represent the component.
     *
     * @return View|string
     */
    public function render(): View|string
    {
        return view('ladmin::layout.admin-panel');
    }

    /**
     * Gets the 'dir' attribute for the main HTML tag. This property depends on
     * whether layout RTL configuration is enabled or not.
     *
     * @return string
     */
    protected function getHtmlDir(): string
    {
        return empty(config('ladmin.main.layout.rtl', false)) ? 'ltr' : 'rtl';
    }

    /**
     * Gets the 'lang' attribute for the main HTML tag. This property depends
     * on the current locale of the Laravel application.
     *
     * @return string
     */
    protected function getHtmlLang(): string
    {
        return str_replace('_', '-', app()->getLocale());
    }

    /**
     * Gets the Bootstrap theme for the entire layout.
     *
     * @return string
     */
    protected function getBootstrapTheme(): string
    {
        $bsTheme = config('ladmin.main.layout.bootstrap_theme', '');

        return in_array($bsTheme, $this->validBootstrapThemes) ? $bsTheme : '';
    }

    /**
     * Gets the color mode for the layout. Returns 'on' if the color mode
     * toggler is available, otherwise returns 'off'.
     *
     * @return string
     */
    protected function getLteColorMode(): string
    {
        return ladmin()->menu->hasColorModeToggler() ? 'on' : 'off';
    }

    /**
     * Gets the title for the browser's window. The title would be a combination
     * of the application name and the provided subtitle, if any.
     *
     * @param  ?string  $subtitle  The subtitle to be displayed.
     * @return string
     */
    protected function getBrowserTitle(?string $subtitle = null): string
    {
        $appName = config('app.name');

        return ! empty($subtitle) ? "{$appName} - {$subtitle}" : $appName;
    }

    /**
     * Gets the AdminLTE stylesheet file. The file to use depends on whether
     * layout RTL configuration is enabled or not.
     *
     * @return string
     */
    protected function getAdminlteCssFile(): string
    {
        $file = empty(config('ladmin.main.layout.rtl', false))
            ? 'adminlte.min.css'
            : 'adminlte.rtl.min.css';

        return asset("vendor/ladmin/css/{$file}");
    }

    /**
     * Gets the AdminLTE colors stylesheet file. This file is used to apply the
     * extended color palette provided by AdminLTE.
     *
     * @return ?string
     */
    protected function getAdminlteColorsCssFile(): ?string
    {
        // Check if the AdminLTE colors feature is enabled. If not, return null.

        if (empty(config('ladmin.main.colors.enabled', false))) {
            return null;
        }

        // Get the configured colors palette. If it's not valid, return null.

        $palette = config('ladmin.main.colors.palette', 'default');

        if (! in_array($palette, array_keys($this->validColorsPalette))) {
            return null;
        }

        // Otherwise, use the configured palette.

        $paletteFile = $this->validColorsPalette[$palette];

        return asset("vendor/ladmin/css/{$paletteFile}");
    }

    /**
     * Gets the set of CSS classes for the body tag. The set of classes to be
     * used depends mostly on the layout configuration.
     *
     * @return string
     */
    protected function getBodyClasses(): string
    {
        // Initialize the CSS classes with the default layout classes. Class
        // 'user-select-none' is used to prevent text selection on the layout.

        $classes = ['user-select-none'];

        // Merge the sidebar-related classes into the main body classes.

        $classes = array_merge($classes, $this->getSidebarRelatedClasses());

        // Add the compact mode class if the feature is enabled.

        if (! empty(config('ladmin.main.layout.compact_mode', false))) {
            $classes[] = 'compact-mode';
        }

        // Add CSS classes relative to fixed layout options.

        if (! empty(config('ladmin.main.layout.fixed_sidebar', false))) {
            $classes[] = 'layout-fixed';
        }

        if (! empty(config('ladmin.main.layout.fixed_navbar', false))) {
            $classes[] = 'fixed-header';
        }

        if (! empty(config('ladmin.main.layout.fixed_footer', false))) {
            $classes[] = 'fixed-footer';
        }

        return implode(' ', $classes);
    }

    /**
     * Gets the set of CSS classes related to the sidebar. This includes
     * classes for mini sidebar, collapsed state, indentation, compact mode,
     * and hover behavior.
     *
     * @return array<string>
     */
    protected function getSidebarRelatedClasses(): array
    {
        $classes = [$this->getSidebarExpandBreakpointClass()];

        // Add the mini sidebar class if the feature is enabled.

        if (! empty(config('ladmin.main.sidebar.mini_sidebar', false))) {
            $classes[] = 'sidebar-mini';
        }

        // Add the sidebar collapsed class if the feature is enabled.

        if (! empty(config('ladmin.main.sidebar.default_collapsed', false))) {
            $classes[] = 'sidebar-collapse';
        }

        // Add the sidebar indentation class if the feature is enabled.

        if (! empty(config('ladmin.main.sidebar.indent', false))) {
            $classes[] = 'nav-indent';
        }

        // Add the compact mode class for the sidebar if the feature is enabled.

        if (! empty(config('ladmin.main.sidebar.compact', false))) {
            $classes[] = 'nav-compact';
        }

        // Add the hover behavior class for the sidebar if the feature is
        // enabled.

        if (! empty(config('ladmin.main.sidebar.without_hover', false))) {
            $classes[] = 'sidebar-without-hover';
        }

        return $classes;
    }

    /**
     * Gets the sidebar expand breakpoint CSS class. This class depends on the
     * configured expand breakpoint for the sidebar, and determines the screen
     * width at which the sidebar transitions between expanded and collapsed
     * states.
     *
     * @return string
     */
    protected function getSidebarExpandBreakpointClass(): string
    {
        $breakpoint = config('ladmin.main.sidebar.expand_breakpoint', 'lg');

        if (! in_array($breakpoint, $this->validScreenBreakpoints)) {
            $breakpoint = 'lg';
        }

        return "sidebar-expand-{$breakpoint}";
    }
}
