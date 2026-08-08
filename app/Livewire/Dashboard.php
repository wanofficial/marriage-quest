<?php

namespace App\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.app')]
class Dashboard extends Component
{

    public $couple;

    public $amount = 0;

    public $target = 0;

    public $progress = 0;


    public $level = 1;

    public $xp = 0;



    public function mount()
    {

        $this->couple = Auth::user()
            ->couples()
            ->with([
                'goals',
                'transactions'
            ])
            ->first();


        if($this->couple){

            $goal = $this->couple
                ->goals
                ->first();


            if($goal){

                $this->amount =
                    $goal->current_amount;


                $this->target =
                    $goal->target_amount;


                if($this->target > 0){

                    $this->progress =
                    ($this->amount / $this->target) * 100;

                }

            }

        }


        $this->level =
            Auth::user()->level ?? 1;


        $this->xp =
            Auth::user()->xp ?? 0;

    }



    public function render()
    {
        return view('livewire.dashboard.index');
    }

}
