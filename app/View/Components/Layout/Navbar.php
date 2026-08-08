<?php

namespace App\View\Components\Layout;

use Illuminate\View\Component;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth;

class Navbar extends Component
{
    public int $xp = 0;

    public function __construct()
    {
        $this->xp = (int) (Auth::user()?->xp ?? 0);
    }

    public function render(): View
    {
        return view('components.layout.navbar');
    }
}
