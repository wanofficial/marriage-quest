<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;

class CoupleProfile extends Component
{
    public $couple;

    public function mount()
    {
        $this->loadCouple();
    }

    public function loadCouple()
    {
        $user = Auth::user();

        $this->couple = $user
            ->couples()
            ->with([
                'owner',
                'partner',
                'members',
                'goals',
            ])
            ->first();

        if (!$this->couple) {
            return redirect()->route('couple.setup');
        }
    }

    public function render()
    {
        return view('livewire.couple-profile');
    }
}
