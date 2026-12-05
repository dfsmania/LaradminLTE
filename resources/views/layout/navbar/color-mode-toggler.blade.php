{{-- Color mode toggler link --}}
<li class="nav-item dropdown">

    {{-- Toggler button --}}
    <button type="button" data-bs-toggle="dropdown" aria-expanded="false"
        aria-label="{{ __('ladmin::layout.color_mode.toggle') }}"
        {{ $attributes->merge(['class' => $linkClasses]) }}>
        <i class="{{ $iconLight }}" data-lte-theme-icon="light" aria-hidden="true"></i>
        <i class="{{ $iconDark }} d-none" data-lte-theme-icon="dark" aria-hidden="true"></i>
        <i class="{{ $iconAuto }} d-none" data-lte-theme-icon="auto" aria-hidden="true"></i>
    </button>

    {{-- Dropdown menu for selecting color mode --}}
    <ul class="dropdown-menu dropdown-menu-end" aria-label="{{ __('ladmin::layout.color_mode.toggle') }}">
        @foreach(['light' => $iconLight, 'dark' => $iconDark, 'auto' => $iconAuto] as $mode => $icon)
            <li>
                <button type="button" class="dropdown-item d-flex align-items-center"
                    data-bs-theme-value="{{ $mode }}" aria-pressed="false">
                    <i class="{{ $icon }} me-2" aria-hidden="true"></i>
                    {{ __("ladmin::layout.color_mode.{$mode}") }}
                    <i class="bi bi-check-lg ms-auto d-none" aria-hidden="true"></i>
                </button>
            </li>
        @endforeach
    </ul>

</li>
