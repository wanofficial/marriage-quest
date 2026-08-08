<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class ProgressBar extends Component
{

    public function __construct(

        public float $value

    ) {}



    public function render(): View|Closure|string
    {
        return view('components.ui.progress-bar');
    }

}
