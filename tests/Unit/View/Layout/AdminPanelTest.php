<?php

namespace DFSmania\LaradminLte\Tests\Unit\View\Layout;

use DFSmania\LaradminLte\Events\BuildingMenu;
use DFSmania\LaradminLte\Support\Menu\Enums\MenuItemType;
use DFSmania\LaradminLte\Tests\TestCase;
use DFSmania\LaradminLte\View\Layout\AdminPanel;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Event;
use Illuminate\View\View;

class AdminPanelTest extends TestCase
{
    public function test_default_menu_enables_color_mode(): void
    {
        $html = Blade::render('<x-ladmin-panel>Content</x-ladmin-panel>');

        $this->assertStringContainsString('data-lte-color-mode="on"', $html);
        $this->assertStringContainsString('data-bs-theme-value="auto"', $html);
    }

    public function test_color_mode_follows_the_built_menu(): void
    {
        // Ensure the color mode toggler is added to the menu and allowed.

        config([
            'ladmin.menu.navbar' => [],
            'ladmin.main.layout.bootstrap_theme' => 'dark',
        ]);

        Event::listen(
            BuildingMenu::class,
            function (BuildingMenu $event): void {
                $event->menu['navbar'][] = [
                    'type' => MenuItemType::COLOR_MODE_TOGGLER,
                    'icon_light' => 'sun',
                    'icon_dark' => 'moon',
                    'icon_auto' => 'auto',
                ];
            }
        );

        // Render the panel after setting up the menu and config, then check
        // the HTML output for the expected color mode attributes.

        $html = Blade::render('<x-ladmin-panel>Content</x-ladmin-panel>');

        $this->assertStringContainsString('data-lte-color-mode="on"', $html);
        $this->assertStringContainsString('data-bs-theme-value="auto"', $html);
    }

    public function test_color_mode_is_disabled_when_toggler_is_denied(): void
    {
        // Ensure the color mode toggler is present but denied in the menu
        // configuration.

        config([
            'ladmin.menu.navbar' => [
                [
                    'type' => MenuItemType::COLOR_MODE_TOGGLER,
                    'icon_light' => 'sun',
                    'icon_dark' => 'moon',
                    'icon_auto' => 'auto',
                    'is_allowed' => fn () => false,
                ],
            ],
        ]);

        $html = Blade::render('<x-ladmin-panel>Content</x-ladmin-panel>');

        $this->assertStringContainsString('data-lte-color-mode="off"', $html);
        $this->assertStringNotContainsString('data-bs-theme-value=', $html);
    }

    public function test_color_mode_initialization_is_present_with_vite(): void
    {
        $this->withoutVite();
        config(['ladmin.main.vite.enabled' => true]);

        $html = Blade::render('<x-ladmin-panel>Content</x-ladmin-panel>');

        $this->assertStringContainsString('data-lte-color-mode="on"', $html);
        $this->assertStringContainsString('data-bs-theme-value="auto"', $html);
    }

    public function test_it_defaults_to_ltr_when_rtl_is_disabled(): void
    {
        config(['ladmin.main.layout.rtl' => false]);

        $panel = new AdminPanel;

        $this->assertSame('ltr', $panel->htmlDir);

        $this->assertStringContainsString(
            'adminlte.min.css',
            $panel->adminlteCssFile
        );
    }

    public function test_it_uses_rtl_when_enabled(): void
    {
        config(['ladmin.main.layout.rtl' => true]);

        $panel = new AdminPanel;

        $this->assertSame('rtl', $panel->htmlDir);

        $this->assertStringContainsString(
            'adminlte.rtl.min.css',
            $panel->adminlteCssFile
        );
    }

    public function test_it_sets_the_html_lang_from_the_current_locale(): void
    {
        app()->setLocale('en_US');

        $panel = new AdminPanel;

        $this->assertSame('en-US', $panel->htmlLang);
    }

    public function test_it_accepts_a_valid_bootstrap_theme(): void
    {
        config(['ladmin.main.layout.bootstrap_theme' => 'dark']);

        $panel = new AdminPanel;

        $this->assertSame('dark', $panel->bootstrapTheme);
    }

    public function test_it_rejects_an_invalid_bootstrap_theme(): void
    {
        config(['ladmin.main.layout.bootstrap_theme' => 'invalid']);

        $panel = new AdminPanel;

        $this->assertSame('', $panel->bootstrapTheme);
    }

    public function test_it_uses_app_name_as_title_if_no_subtitle_given(): void
    {
        config(['app.name' => 'MyApp']);

        $panel = new AdminPanel;

        $this->assertSame('MyApp', $panel->title);
    }

    public function test_it_appends_the_subtitle_to_the_app_name(): void
    {
        config(['app.name' => 'MyApp']);

        $panel = new AdminPanel('Dashboard');

        $this->assertSame('MyApp - Dashboard', $panel->title);
    }

    public function test_it_uses_the_default_sidebar_expand_breakpoint(): void
    {
        config(['ladmin.main.sidebar.expand_breakpoint' => null]);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'sidebar-expand-lg',
            $panel->bodyClasses
        );
    }

    public function test_it_uses_a_valid_sidebar_expand_breakpoint(): void
    {
        config(['ladmin.main.sidebar.expand_breakpoint' => 'md']);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'sidebar-expand-md',
            $panel->bodyClasses
        );
    }

    public function test_it_falls_back_on_invalid_sidebar_expand_breakpoint(): void
    {
        config(['ladmin.main.sidebar.expand_breakpoint' => 'invalid']);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'sidebar-expand-lg',
            $panel->bodyClasses
        );
    }

    public function test_it_adds_the_mini_sidebar_class_when_enabled(): void
    {
        config(['ladmin.main.sidebar.mini_sidebar' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString('sidebar-mini', $panel->bodyClasses);
    }

    public function test_it_adds_the_sidebar_collapse_class_when_enabled(): void
    {
        config(['ladmin.main.sidebar.default_collapsed' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'sidebar-collapse',
            $panel->bodyClasses
        );
    }

    public function test_it_adds_the_sidebar_indent_class_when_enabled(): void
    {
        config(['ladmin.main.sidebar.indent' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString('nav-indent', $panel->bodyClasses);
    }

    public function test_it_adds_the_sidebar_compact_class_when_enabled(): void
    {
        config(['ladmin.main.sidebar.compact' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString('nav-compact', $panel->bodyClasses);
    }

    public function test_it_adds_the_sidebar_without_hover_class_when_enabled(): void
    {
        config(['ladmin.main.sidebar.without_hover' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'sidebar-without-hover',
            $panel->bodyClasses
        );
    }

    public function test_it_adds_the_compact_mode_class_when_enabled(): void
    {
        config(['ladmin.main.layout.compact_mode' => true]);

        $panel = new AdminPanel;

        $this->assertStringContainsString('compact-mode', $panel->bodyClasses);
    }

    public function test_it_adds_fixed_layout_classes_when_enabled(): void
    {
        config([
            'ladmin.main.layout.fixed_sidebar' => true,
            'ladmin.main.layout.fixed_navbar' => true,
            'ladmin.main.layout.fixed_footer' => true,
        ]);

        $panel = new AdminPanel;

        $this->assertStringContainsString('layout-fixed', $panel->bodyClasses);
        $this->assertStringContainsString('fixed-header', $panel->bodyClasses);
        $this->assertStringContainsString('fixed-footer', $panel->bodyClasses);
    }

    public function test_it_omits_optional_classes_when_disabled(): void
    {
        config([
            'ladmin.main.sidebar.mini_sidebar' => false,
            'ladmin.main.sidebar.default_collapsed' => false,
            'ladmin.main.sidebar.indent' => false,
            'ladmin.main.sidebar.compact' => false,
            'ladmin.main.sidebar.without_hover' => false,
            'ladmin.main.layout.compact_mode' => false,
            'ladmin.main.layout.fixed_sidebar' => false,
            'ladmin.main.layout.fixed_navbar' => false,
            'ladmin.main.layout.fixed_footer' => false,
        ]);

        $bodyClasses = (new AdminPanel)->bodyClasses;

        $this->assertStringNotContainsString('sidebar-mini', $bodyClasses);
        $this->assertStringNotContainsString('sidebar-collapse', $bodyClasses);
        $this->assertStringNotContainsString('nav-indent', $bodyClasses);
        $this->assertStringNotContainsString('nav-compact', $bodyClasses);

        $this->assertStringNotContainsString(
            'sidebar-without-hover',
            $bodyClasses
        );

        $this->assertStringNotContainsString('compact-mode', $bodyClasses);
        $this->assertStringNotContainsString('layout-fixed', $bodyClasses);
        $this->assertStringNotContainsString('fixed-header', $bodyClasses);
        $this->assertStringNotContainsString('fixed-footer', $bodyClasses);
    }

    public function test_it_disables_the_adminlte_color_palette(): void
    {
        config(['ladmin.main.colors.enabled' => false]);

        $panel = new AdminPanel;

        $this->assertNull($panel->adminlteColorsCssFile);
    }

    public function test_it_ignores_an_invalid_color_palette(): void
    {
        config([
            'ladmin.main.colors.enabled' => true,
            'ladmin.main.colors.palette' => 'invalid',
        ]);

        $panel = new AdminPanel;

        $this->assertNull($panel->adminlteColorsCssFile);
    }

    public function test_it_uses_the_default_color_palette_file(): void
    {
        config([
            'ladmin.main.colors.enabled' => true,
            'ladmin.main.colors.palette' => 'default',
        ]);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'adminlte-colors.min.css',
            $panel->adminlteColorsCssFile
        );
    }

    public function test_it_uses_the_v3_color_palette_file(): void
    {
        config([
            'ladmin.main.colors.enabled' => true,
            'ladmin.main.colors.palette' => 'v3',
        ]);

        $panel = new AdminPanel;

        $this->assertStringContainsString(
            'adminlte-colors-v3.min.css',
            $panel->adminlteColorsCssFile
        );
    }

    public function test_it_renders_the_expected_view(): void
    {
        $view = (new AdminPanel)->render();

        $this->assertInstanceOf(View::class, $view);
        $this->assertSame('ladmin::layout.admin-panel', $view->getName());
    }
}
