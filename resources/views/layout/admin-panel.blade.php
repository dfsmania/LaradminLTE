<!DOCTYPE html>
<html lang="{{ $htmlLang }}" dir="{{ $htmlDir }}" data-bs-theme="{{ $bootstrapTheme }}"
    data-lte-color-mode="{{ $lteColorMode }}">

    <head>

        {{-- Color mode initialization --}}
        @if($lteColorMode === 'on')
            <x-ladmin-color-mode-init/>
        @endif

        {{-- Primary meta tags --}}
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <meta name="title" content="{{ $title }}">

        {{-- Title --}}
        <title>{{ $title }}</title>

        {{-- Stylesheets / Vite assets --}}
        @if(ladmin()->isViteEnabled)
            {{-- Vite assets --}}
            @vite(ladmin()->viteInput)
        @else
            {{-- Pre AdminLTE plugins links --}}
            @foreach(ladmin()->plugins->getPreAdminlteLinks() as $resource)
                {{ $resource->renderToHtml() }}
            @endforeach

            {{-- AdminLTE theme style --}}
            <link rel="stylesheet" href="{{ $adminlteCssFile }}">

            {{-- AdminLTE extra colors palette stylesheet --}}
            @if($adminlteColorsCssFile)
                <link rel="stylesheet" href="{{ $adminlteColorsCssFile }}">
            @endif

            {{-- Post AdminLTE plugins links --}}
            @foreach(ladmin()->plugins->getPostAdminlteLinks() as $resource)
                {{ $resource->renderToHtml() }}
            @endforeach
        @endif

        {{-- Favicons markup --}}
        <x-ladmin-favicons/>

        {{-- Livewire styles --}}
        @if(ladmin()->isLivewireEnabled)
            @livewireStyles
        @endif

        {{-- Inline CSS injected from child views using @push('css') --}}
        @stack('css')

    </head>

    <body class="{{ $bodyClasses }}">

        <div class="app-wrapper">

            {{-- Top navbar --}}
            <x-ladmin-navbar/>

            {{-- Sidebar --}}
            <x-ladmin-sidebar/>

            {{-- Main content --}}
            <x-ladmin-main-content>
                @isset($contentHeader)
                    <x-slot name="contentHeader">
                        {{ $contentHeader }}
                    </x-slot>
                @endisset

                {{ $slot }}
            </x-ladmin-main-content>

            {{-- Footer --}}
            <x-ladmin-footer>
                @isset($footer)
                    {{ $footer }}
                @endisset
            </x-ladmin-footer>

        </div>

        {{-- Scripts --}}
        @unless(ladmin()->isViteEnabled)
            {{-- Pre AdminLTE plugins scripts --}}
            @foreach(ladmin()->plugins->getPreAdminlteScripts() as $resource)
                {{ $resource->renderToHtml() }}
            @endforeach

            {{-- AdminLTE JavaScript --}}
            @if(ladmin()->isLivewireSpaEnabled)
                {{-- Load AdminLTE only once when using Livewire SPA navigation --}}
                <script src="{{ asset('vendor/ladmin/js/adminlte.min.js') }}" data-navigate-once></script>
            @else
                <script src="{{ asset('vendor/ladmin/js/adminlte.min.js') }}"></script>
            @endif

            {{-- Post AdminLTE plugins scripts --}}
            @foreach(ladmin()->plugins->getPostAdminlteScripts() as $resource)
                {{ $resource->renderToHtml() }}
            @endforeach
        @endunless

        {{-- OverlayScrollbars plugin initialization script --}}
        <x-ladmin-os-init/>

        {{-- Livewire scripts --}}
        @if(ladmin()->isLivewireEnabled)
            @livewireScripts
        @endif

        {{-- Re-initialize AdminLTE after Livewire SPA navigation --}}
        @if(ladmin()->isLivewireSpaEnabled)
            <script is:inline>
                globalThis.adminlte?.initialize();
            </script>
        @endif

        {{-- Inline JavaScript injected from child views using @push('js') --}}
        @stack('js')

    </body>

</html>
