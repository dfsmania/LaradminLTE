<?php

namespace DFSmania\LaradminLte\View\Layout\Scripts;

use Illuminate\View\Component;
use Illuminate\View\View;

class ColorModeInit extends Component
{
    /**
     * Get the view / contents that represent the component.
     *
     * @return View|string
     */
    public function render(): View|string
    {
        return view('ladmin::layout.scripts.color-mode-init');
    }
}
