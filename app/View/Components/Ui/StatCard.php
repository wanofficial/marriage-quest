<?php

namespace App\View\Components\Ui;

use Closure;
use Illuminate\Contracts\View\View;
use Illuminate\View\Component;

class StatCard extends Component
{

    public function __construct(

        public string $title,

        public string $value,

        public mixed $icon = null

    ) {}



    public function render(): View|Closure|string
    {
        return view('components.ui.stat-card');
    }

}
