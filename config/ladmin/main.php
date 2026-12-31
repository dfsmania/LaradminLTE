<?php

/*
|------------------------------------------------------------------------------
| LaradminLTE General Configuration
|------------------------------------------------------------------------------
|
| This file contains the general configuration settings of your admin panel.
| You can customize various aspects of the panel, including basic information,
| favicons, brand logo, multiple layout options, and more.
|
| For more details, refer to the online documentation:
| https://dfsmania.github.io/LaradminLTE/sections/config/general.html
|
*/
return [

    /*
    |--------------------------------------------------------------------------
    | Basic Information
    |--------------------------------------------------------------------------
    |
    | Here you can setup the basic information of your admin panel. By default,
    | most of this information will appear in the footer section.
    |
    */

    'basic' => [
        // The name of the company that owns and develops the admin panel.
        'company' => 'Your Company Name',

        // The url site of the company that owns and develops the admin panel.
        'company_url' => 'https://your-company-website.com',

        // The year when the development of your admin panel started.
        'start_year' => 2024,

        // The version of your admin panel.
        'version' => '1.0.0',
    ],

    /*
    |--------------------------------------------------------------------------
    | Favicons
    |--------------------------------------------------------------------------
    |
    | Here you can configure the favicons markup for your admin panel. Favicons
    | are small icons displayed in browser tabs, bookmarks, and other areas.
    | They will be searched in the "favicons" folder within your configured
    | Laravel asset_url, typically located in the public directory.
    |
    */

    'favicons' => [
        // Determines whether to include comprehensive favicon markup to ensure
        // compatibility across various browsers and platforms. If disabled,
        // only the basic favicon markup will be included.
        'full_support' => true,

        // The primary color of your brand logo. Used for maskable icons on
        // iOS and Android Chrome when full support is enabled.
        'brand_logo_color' => '#000000',

        // The background color of your brand logo. Used for Microsoft
        // application tiles and Android Chrome address bar when full support
        // is enabled.
        'brand_background_color' => '#ffffff',

        // The list of PNG favicon sizes that are served by your server. These
        // sizes are used to generate the markup for the PNG favicons discovery
        // when full support is enabled.
        'png_sizes' => ['16x16', '32x32', '96x96'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Brand Logo
    |--------------------------------------------------------------------------
    |
    | Here you can setup the brand logo of your admin panel. By default, the
    | logo will appear in the top-left corner of your admin panel.
    |
    */

    'logo' => [
        // The URL path to the logo image file. Can be a relative path to the
        // public directory or an absolute URL.
        'image' => '/vendor/ladmin/img/LaradminLTE.png',

        // The alternative text for the logo image, used for accessibility.
        'image_alt' => 'LaradminLTE Logo',

        // The CSS classes applied to style the logo image.
        'image_classes' => ['rounded-circle', 'shadow'],

        // The text displayed alongside the logo.
        'text' => 'LaradminLTE',

        // The CSS classes applied to style the logo text.
        'text_classes' => ['fw-bold'],

        // The URL path the logo links to when clicked. Can be a relative path
        // or an absolute URL.
        'url' => '#',
    ],

    /*
    |--------------------------------------------------------------------------
    | Default Icons
    |--------------------------------------------------------------------------
    |
    | Here you can setup the default icons used in your admin panel. By default,
    | this package works with Bootstrap Icons, but FontAwesome library is also
    | supported.
    |
    */

    'icons' => [
        // The icon used for the sidebar treeview menu items. This icon is used
        // to indicate that the menu can be expanded to show additional items.
        'treeview_toggler' => 'bi bi-chevron-right',
    ],

    /*
    |--------------------------------------------------------------------------
    | Layout
    |--------------------------------------------------------------------------
    |
    | Here you can change the layout options of your admin panel.
    |
    */

    'layout' => [
        // Specifies the default Bootstrap theme for the layout and auth pages.
        // Available options are 'light' or 'dark'. When the navbar color mode
        // toggler is available, a visitor's saved choice takes precedence.
        'bootstrap_theme' => 'light',

        // Whether to enable the compact mode, which reduces spacing between
        // elements in the layout to create a more compact interface.
        'compact_mode' => false,

        // Whether to enable a fixed footer.
        'fixed_footer' => false,

        // Whether to enable a fixed navbar header.
        'fixed_navbar' => true,

        // Whether to enable a fixed sidebar.
        'fixed_sidebar' => true,

        // Whether to enable the right-to-left (RTL) layout.
        'rtl' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Navbar
    |--------------------------------------------------------------------------
    |
    | Here you can customize the top navbar section of your admin panel.
    |
    */

    'navbar' => [
        // A list of additional CSS classes applied to the navbar, typically
        // used to configure its background color and styling.
        'classes' => ['bg-body'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Sidebar
    |--------------------------------------------------------------------------
    |
    | Here you can customize the sidebar section of your admin panel.
    |
    */

    'sidebar' => [
        // Toggles the accordion navigation feature. When enabled, expanding a
        // sidebar menu will automatically collapse any other open menus.
        'accordion' => false,

        // Specifies the Bootstrap theme for the sidebar. Available options are
        // 'light' or 'dark'. Setting this to null will disable a specific theme
        // for the sidebar, allowing it to inherit the global layout settings.
        'bootstrap_theme' => 'dark',

        // A list of additional CSS classes applied to the sidebar, typically
        // used to configure its background color and styling.
        'classes' => ['bg-body-secondary', 'shadow'],

        // Toggles the compact mode for the sidebar. When enabled, the sidebar
        // will have reduced vertical spacing between menu items.
        'compact' => false,

        // Determines if the sidebar should be collapsed by default when the
        // page loads. This is useful for creating a cleaner interface or
        // optimizing space on smaller screens.
        'default_collapsed' => false,

        // The Bootstrap breakpoint at which the sidebar automatically expands
        // or fully collapses. Valid options are: 'sm', 'md', 'lg', 'xl', 'xxl'.
        'expand_breakpoint' => 'lg',

        // Toggles the indentation of child menu items in the sidebar.
        'indent' => true,

        // Toggles the mini sidebar feature. When enabled, and it is manually
        // collapsed, the sidebar shrinks to a compact size displaying icons
        // only, instead of fully collapsing.
        'mini_sidebar' => true,

        // Determines if the sidebar should persist its state (collapsed or
        // expanded) across page reloads by saving the state in the browser's
        // local storage.
        'persistence' => false,

        // Determines whether to enable the sidebar search widget. When
        // enabled, a search input field will be displayed at the top of the
        // sidebar, allowing users to filter and search through the menu items.
        'search_widget' => true,

        // The animation speed in milliseconds to use when toggling a sidebar
        // treeview menu between expanded and collapsed states.
        'treeview_animation_speed' => 300,

        // Disables the hover effect on the mini sidebar when set to true.
        'without_hover' => false,
    ],

    /*
    |--------------------------------------------------------------------------
    | Footer
    |--------------------------------------------------------------------------
    |
    | Here you can customize the footer section of your admin panel.
    |
    */

    'footer' => [
        // A list of additional CSS classes applied to the footer, typically
        // used to configure its background color and styling.
        'classes' => ['bg-body'],
    ],

    /*
    |--------------------------------------------------------------------------
    | Main Content
    |--------------------------------------------------------------------------
    |
    | Here you can customize the main content section of your admin panel.
    |
    */

    'main_content' => [
        // A list of additional CSS classes applied to the main content,
        // typically used to configure its background color and styling.
        'classes' => ['bg-body-tertiary'],
    ],

    /*
    |--------------------------------------------------------------------------
    | AdminLTE Colors
    |--------------------------------------------------------------------------
    |
    | Here you can enable and configure the extended color palette provided by
    | AdminLTE. These additional colors are available through the corresponding
    | AdminLTE CSS extension.
    |
    | When using Vite, this configuration is ignored and the color extension
    | must be imported manually into your Vite CSS entry point.
    |
    */

    'colors' => [
        // Determines whether to enable the AdminLTE extended color palette.
        'enabled' => false,

        // Determines which AdminLTE color palette to use. Supported values are
        // 'default' for the AdminLTE 4 designed palette or 'v3' for the
        // original AdminLTE 3 color palette.
        'palette' => 'default',
    ],

    /*
    |--------------------------------------------------------------------------
    | Menu Translations
    |--------------------------------------------------------------------------
    |
    | Here you can enable and setup how to translate the menu items of your
    | admin panel. This will enhance user experience by allowing localization
    | of menu labels and other text elements to create multilingual interfaces.
    |
    */

    'menu_translations' => [
        // Determines whether to enable the menu translations feature.
        'enabled' => true,

        // The name of the PHP file that will be used to resolve menu
        // translations when using short keys translations syntax.
        'php_file' => 'ladmin_menu',
    ],

    /*
    |--------------------------------------------------------------------------
    | Vite Assets Bundling
    |--------------------------------------------------------------------------
    |
    | Here you can enable and setup Vite assets bundling for your admin panel.
    | Vite is a modern frontend build tool that provides fast and efficient
    | development and production builds for your CSS and JavaScript assets.
    | When using Vite, you are in charge of bundling your CSS and JS assets
    | into single files, so all the resources defined in the "plugins" config
    | of this package will be ignored. Avoid mixing Vite with the plugins
    | configuration of this package. Use one or the other, but not both.
    |
    */

    'vite' => [
        // Determines whether to enable Vite assets bundling.
        'enabled' => false,

        // The list of entry points that will be bundled by Vite, as configured
        // in your Vite setup. These entry points should include the CSS and JS
        // files that are required for your admin panel.
        'input' => [
            'resources/css/app.css',
            'resources/js/app.js',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Livewire Support
    |--------------------------------------------------------------------------
    |
    | Here you can enable support for Livewire components in your admin panel.
    | When enabled, the required Livewire styles and scripts will be injected
    | into the main layout automatically. Note the Livewire package must be
    | installed in your Laravel application.
    |
    */

    'livewire' => [
        // Determines whether to enable Livewire support, by adding the
        // Livewire styles and scripts to the main layout automatically.
        'enabled' => false,

        // Determines whether to enable SPA (Single Page Application)
        // navigation mode for Livewire. This requires Livewire to be also
        // enabled with the 'enabled' option above.
        'spa_navigation' => false,
    ],
];
